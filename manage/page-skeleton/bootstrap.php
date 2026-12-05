<?php
/**
 * Shared frontend loading skeleton.
 *
 * @package Shadcn_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Start the loading state in the document head.
 */
function shadcn_child_enqueue_page_skeleton() {
	$asset = '/manage/page-skeleton/page-skeleton.js';

	wp_enqueue_script(
		'shadcn-child-page-skeleton',
		get_stylesheet_directory_uri() . $asset,
		array(),
		(string) filemtime( get_stylesheet_directory() . $asset ),
		false
	);
}
add_action( 'wp_enqueue_scripts', 'shadcn_child_enqueue_page_skeleton' );

/**
 * Choose the placeholder shape for the current request.
 *
 * @return string
 */
function shadcn_child_get_page_skeleton_layout() {
	$layout = 'article';

	if ( is_front_page() ) {
		$layout = 'home';
	} elseif ( is_singular() && has_block( 'domain-editor/form', get_queried_object_id() ) ) {
		$layout = 'tool';
	} elseif ( is_home() || is_archive() || is_search() ) {
		$layout = 'collection';
	}

	/**
	 * Filters the frontend skeleton layout for the current page.
	 *
	 * @param string $layout Skeleton layout.
	 */
	$layout = apply_filters( 'shadcn_child_page_skeleton_layout', $layout );

	return in_array( $layout, array( 'article', 'home', 'tool', 'collection', 'product', 'cart', 'empty-cart', 'checkout', 'account' ), true ) ? $layout : 'article';
}

/**
 * Render the decorative placeholder before the block template.
 */
function shadcn_child_render_page_skeleton() {
	$layout = shadcn_child_get_page_skeleton_layout();

	?>
	<div class="shadcn-child-page-skeleton fixed inset-0 z-[100] overflow-hidden bg-background" data-skeleton-layout="<?php echo esc_attr( $layout ); ?>" aria-hidden="true" hidden>
		<div class="border-b border-solid border-border">
			<div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
				<div class="shadcn-child-skeleton h-6 w-28"></div>
				<div class="hidden gap-4 sm:flex">
					<div class="shadcn-child-skeleton h-4 w-16"></div>
					<div class="shadcn-child-skeleton h-4 w-16"></div>
				</div>
				<div class="shadcn-child-skeleton size-8"></div>
			</div>
		</div>
		<div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6">
			<?php require __DIR__ . '/layout.php'; ?>
		</div>
	</div>
	<?php
}
add_action( 'wp_body_open', 'shadcn_child_render_page_skeleton', 5 );
