<?php
/**
 * Bootstrap the child theme's WooCommerce customizations.
 *
 * @package Shadcn_Child
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

require_once __DIR__ . '/account.php';
require_once __DIR__ . '/product-datagrid.php';

/**
 * Match the loading skeleton to WooCommerce routes.
 *
 * @param string $layout Default page skeleton layout.
 * @return string
 */
function shadcn_child_woocommerce_skeleton_layout( $layout ) {
	if ( is_cart() ) {
		$cart = WC()->cart;
		return $cart && $cart->is_empty() ? 'empty-cart' : 'cart';
	}

	if ( is_checkout() && ! is_order_received_page() ) {
		return 'checkout';
	}

	if ( is_account_page() ) {
		return 'account';
	}

	if ( is_product() ) {
		return 'product';
	}

	if ( is_shop() || is_product_taxonomy() ) {
		return 'collection';
	}

	return $layout;
}
add_filter( 'shadcn_child_page_skeleton_layout', 'shadcn_child_woocommerce_skeleton_layout' );

/**
 * Enqueue WooCommerce styles after the shared child-theme styles.
 *
 * @return void
 */
function shadcn_child_enqueue_woocommerce_styles() {
	$is_editor = doing_action( 'enqueue_block_assets' );
	if ( $is_editor && ! is_admin() ) {
		return;
	}

	$relative_path = '/dist/woocommerce.css';
	$path          = get_stylesheet_directory() . $relative_path;

	if ( ! is_file( $path ) ) {
		return;
	}

	$shared_handle = $is_editor ? 'shadcn-child-editor' : 'shadcn-child-app';
	$dependencies  = wp_style_is( $shared_handle, 'registered' ) ? array( $shared_handle ) : array();

	wp_enqueue_style(
		'shadcn-child-woocommerce',
		get_stylesheet_directory_uri() . $relative_path,
		$dependencies,
		(string) filemtime( $path )
	);
}
add_action( 'wp_enqueue_scripts', 'shadcn_child_enqueue_woocommerce_styles', 100 );
add_action( 'enqueue_block_assets', 'shadcn_child_enqueue_woocommerce_styles', 11 );
