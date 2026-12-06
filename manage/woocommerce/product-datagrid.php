<?php
/**
 * Product DataGrid integration for the shop archive.
 *
 * @package Shadcn_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the public shop product grid with DataGrid TanStack.
 *
 * @return void
 */
function shadcn_child_register_product_datagrid() {
	if ( ! function_exists( 'datagrid_tanstack_register_grid' ) ) {
		return;
	}

	datagrid_tanstack_register_grid(
		'shadcn-child-shop-products',
		array(
			'label'            => __( 'Shop products', 'shadcn-child' ),
			'description'      => __( 'Browse, search, filter, and sort products.', 'shadcn-child' ),
			'allow_guest'      => true,
			'row_id'           => 'id',
			'columns'          => array(
				array(
					'field'      => 'name',
					'label'      => __( 'Product', 'shadcn-child' ),
					'type'       => 'url',
					'link_field' => 'product_url',
					'width'      => 280,
				),
				array(
					'field'      => 'sku',
					'label'      => __( 'SKU', 'shadcn-child' ),
					'searchable' => false,
					'width'      => 120,
				),
				array(
					'field'      => 'price',
					'label'      => __( 'Price', 'shadcn-child' ),
					'searchable' => false,
					'align'      => 'right',
					'width'      => 130,
				),
				array(
					'field'      => 'availability',
					'label'      => __( 'Availability', 'shadcn-child' ),
					'type'       => 'badge',
					'sortable'   => false,
					'searchable' => false,
					'badge_map'  => array(
						__( 'In stock', 'shadcn-child' ) => 'success',
						__( 'Available on backorder', 'shadcn-child' ) => 'warning',
						__( 'Out of stock', 'shadcn-child' ) => 'error',
					),
					'width'      => 140,
				),
				array(
					'field'    => 'categories',
					'label'    => __( 'Categories', 'shadcn-child' ),
					'sortable' => false,
					'width'    => 200,
				),
				array(
					'field'      => 'rating',
					'label'      => __( 'Rating', 'shadcn-child' ),
					'type'       => 'number',
					'searchable' => false,
					'align'      => 'right',
					'decimals'   => 1,
					'width'      => 90,
				),
			),
			'features'         => array(
				'search'            => true,
				'sorting'           => true,
				'pagination'        => true,
				'ajax_pagination'   => true,
				'server_side'       => true,
				'filters'           => true,
				'column_visibility' => true,
				'sticky_header'     => true,
			),
			'per_page'         => 25,
			'per_page_options' => array( 10, 25, 50, 100 ),
			'default_orderby'  => 'name',
			'default_order'    => 'asc',
			'filters'          => array(
				array(
					'key'       => 'stock_status',
					'field'     => 'stock_status',
					'label'     => __( 'Availability', 'shadcn-child' ),
					'type'      => 'select',
					'operator'  => 'equals',
					'all_label' => __( 'All availability', 'shadcn-child' ),
					'options'   => array(
						'instock'     => __( 'In stock', 'shadcn-child' ),
						'onbackorder' => __( 'Available on backorder', 'shadcn-child' ),
						'outofstock'  => __( 'Out of stock', 'shadcn-child' ),
					),
				),
			),
			'row_actions'      => array(
				array(
					'key'       => 'purchase',
					'label'     => __( 'Choose', 'shadcn-child' ),
					'url_field' => 'action_url',
					'new_tab'   => false,
				),
			),
			'source'           => array(
				'type'     => 'callback',
				'callback' => 'shadcn_child_query_product_datagrid',
			),
			'empty_message'    => __( 'No products matched your search or filters.', 'shadcn-child' ),
			'css_class'        => 'shadcn-child-product-datagrid',
		)
	);
}
add_action( 'datagrid_tanstack_register_grids', 'shadcn_child_register_product_datagrid' );

/**
 * Query a bounded page of public WooCommerce products for the DataGrid.
 *
 * @param array<string, mixed> $query Normalized DataGrid query.
 * @param array<string, mixed> $grid  Registered grid configuration.
 * @return array{rows: array<int, array<string, mixed>>, total: int, meta: array<string, mixed>}
 */
function shadcn_child_query_product_datagrid( $query, $grid ) {
	if ( ! function_exists( 'wc_get_products' ) ) {
		return array(
			'rows'  => array(),
			'total' => 0,
			'meta'  => array(),
		);
	}

	$orderby = isset( $query['orderby'] ) ? (string) $query['orderby'] : 'name';
	$order   = isset( $query['order'] ) && 'desc' === $query['order'] ? 'DESC' : 'ASC';

	$query_args = array(
		'status'     => 'publish',
		'visibility' => 'catalog',
		'limit'      => isset( $query['per_page'] ) ? max( 1, min( 100, absint( $query['per_page'] ) ) ) : 25,
		'page'       => isset( $query['page'] ) ? max( 1, absint( $query['page'] ) ) : 1,
		'paginate'   => true,
		'return'     => 'objects',
		'order'      => $order,
		'orderby'    => 'title',
	);

	$search = isset( $query['search'] ) ? sanitize_text_field( (string) $query['search'] ) : '';

	if ( '' !== $search ) {
		$data_store = WC_Data_Store::load( 'product' );
		$matches    = is_callable( array( $data_store, 'search_products' ) )
			? $data_store->search_products( $search, '', false, false, 5000 )
			: array();

		if ( array() === $matches ) {
			return array(
				'rows'  => array(),
				'total' => 0,
				'meta'  => array(),
			);
		}

		$query_args['include'] = array_map( 'absint', $matches );
	}

	$filters      = isset( $query['filters'] ) && is_array( $query['filters'] ) ? $query['filters'] : array();
	$stock_status = isset( $filters['stock_status'] ) ? sanitize_key( (string) $filters['stock_status'] ) : '';

	if ( in_array( $stock_status, array( 'instock', 'onbackorder', 'outofstock' ), true ) ) {
		if ( 'outofstock' === $stock_status && 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
			return array(
				'rows'  => array(),
				'total' => 0,
				'meta'  => array(),
			);
		}

		$query_args['stock_status'] = $stock_status;
	} elseif ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
		$query_args['stock_status'] = array( 'instock', 'onbackorder' );
	}

	/**
	 * Filters the WC_Product_Query arguments used by the shop product DataGrid.
	 *
	 * @param array<string, mixed> $query_args WC_Product_Query arguments.
	 * @param array<string, mixed> $query      Normalized DataGrid query.
	 * @param array<string, mixed> $grid       Registered grid configuration.
	 */
	$query_args = apply_filters( 'shadcn_child_product_datagrid_query_args', $query_args, $query, $grid );
	$query_args = is_array( $query_args ) ? $query_args : array();

	$sort_query = static function ( $wp_query_args ) use ( $orderby ) {
		if ( 'sku' === $orderby ) {
			$wp_query_args['orderby']  = 'meta_value';
			$wp_query_args['meta_key'] = '_sku'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		} elseif ( 'price' === $orderby ) {
			$wp_query_args['orderby']  = 'meta_value_num';
			$wp_query_args['meta_key'] = '_price'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		} elseif ( 'rating' === $orderby ) {
			$wp_query_args['orderby']  = 'meta_value_num';
			$wp_query_args['meta_key'] = '_wc_average_rating'; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		} else {
			$wp_query_args['orderby'] = 'title';
		}

		return $wp_query_args;
	};

	add_filter( 'woocommerce_product_data_store_cpt_get_products_query', $sort_query );

	try {
		$product_query = wc_get_products( $query_args );
	} finally {
		remove_filter( 'woocommerce_product_data_store_cpt_get_products_query', $sort_query );
	}

	$products = is_object( $product_query ) && isset( $product_query->products ) && is_array( $product_query->products )
		? $product_query->products
		: array();
	$rows     = array();

	foreach ( $products as $product ) {
		if ( ! $product instanceof WC_Product ) {
			continue;
		}

		$category_terms = get_the_terms( $product->get_id(), 'product_cat' );
		$categories     = is_array( $category_terms ) ? implode( ', ', wp_list_pluck( $category_terms, 'name' ) ) : '';
		$price          = html_entity_decode(
			wp_strip_all_tags( $product->get_price_html() ),
			ENT_QUOTES,
			get_bloginfo( 'charset' )
		);

		$stock_labels = array(
			'instock'     => __( 'In stock', 'shadcn-child' ),
			'onbackorder' => __( 'Available on backorder', 'shadcn-child' ),
			'outofstock'  => __( 'Out of stock', 'shadcn-child' ),
		);
		$stock_status = $product->get_stock_status();
		$row          = array(
			'id'           => $product->get_id(),
			'name'         => $product->get_name(),
			'product_url'  => get_permalink( $product->get_id() ),
			'sku'          => $product->get_sku(),
			'price'        => $price,
			'stock_status' => $stock_status,
			'availability' => isset( $stock_labels[ $stock_status ] ) ? $stock_labels[ $stock_status ] : $stock_status,
			'categories'   => $categories,
			'rating'       => round( (float) $product->get_average_rating(), 1 ),
			'action_url'   => $product->add_to_cart_url(),
		);

		/**
		 * Filters a product row before it is reduced to the registered fields.
		 *
		 * @param array<string, mixed> $row     Product row.
		 * @param WC_Product          $product Product object.
		 */
		$row = apply_filters( 'shadcn_child_product_datagrid_row', $row, $product );

		if ( is_array( $row ) ) {
			$rows[] = $row;
		}
	}

	return array(
		'rows'  => $rows,
		'total' => is_object( $product_query ) && isset( $product_query->total ) ? (int) $product_query->total : count( $rows ),
		'meta'  => array(),
	);
}

/**
 * Render the product DataGrid shortcode used by the block shop template.
 *
 * Falls back to WooCommerce's product shortcode when DataGrid TanStack is not
 * active so the shop never becomes empty because an optional plugin is off.
 *
 * @return string
 */
function shadcn_child_render_product_datagrid_shortcode() {
	if ( function_exists( 'datagrid_tanstack_render' ) ) {
		return datagrid_tanstack_render(
			array(
				'grid'      => 'shadcn-child-shop-products',
				'html_id'   => 'shadcn-child-shop-products',
				'css_class' => 'alignwide',
			)
		);
	}

	return do_shortcode( '[products limit="12" columns="4" paginate="true"]' );
}

/**
 * Register the theme-owned shop product shortcode after plugin shortcodes.
 *
 * @return void
 */
function shadcn_child_register_product_datagrid_shortcode() {
	add_shortcode( 'shadcn_child_product_datagrid', 'shadcn_child_render_product_datagrid_shortcode' );
}
add_action( 'init', 'shadcn_child_register_product_datagrid_shortcode', 20 );
