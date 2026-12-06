<?php
/**
 * Shadcn Child theme functions.
 *
 * @package Shadcn_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Remove the parent theme's Shadcn Blocks notice from the site dashboard.
 *
 * @return void
 */
function shadcn_child_remove_dashboard_blocks_notice() {
	if ( class_exists( \Shadcn\BlocksPlugin\Caller::class, false ) ) {
		remove_action( 'admin_notices', array( \Shadcn\BlocksPlugin\Caller::get_instance(), 'render_notice' ) );
	}
}
add_action( 'load-index.php', 'shadcn_child_remove_dashboard_blocks_notice' );

/**
 * Give the horizontal site wordmark more room in inherited logo blocks.
 *
 * @param array $parsed_block Parsed block data.
 * @return array Updated block data.
 */
function shadcn_child_size_site_wordmark( $parsed_block ) {
	if ( 'core/site-logo' !== $parsed_block['blockName'] || 40 !== ( $parsed_block['attrs']['width'] ?? 0 ) ) {
		return $parsed_block;
	}

	$logo = wp_get_attachment_metadata( (int) get_theme_mod( 'custom_logo' ) );

	if ( ! empty( $logo['width'] ) && ! empty( $logo['height'] ) && $logo['width'] > 2 * $logo['height'] ) {
		$parsed_block['attrs']['width']     = 220;
		$parsed_block['attrs']['className'] = trim( ( $parsed_block['attrs']['className'] ?? '' ) . ' shadcn-child-wordmark' );
	}

	return $parsed_block;
}
add_filter( 'render_block_data', 'shadcn_child_size_site_wordmark' );

/**
 * Add a dark-mode wordmark inside the existing Site Logo link.
 *
 * @param string $content Rendered Site Logo block.
 * @param array  $block   Parsed block data.
 * @return string Site Logo markup.
 */
function shadcn_child_add_dark_wordmark( $content, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	$logo_id = absint( get_theme_mod( 'shadcn_child_dark_wordmark' ) );

	if ( ! $logo_id || ! in_array( 'shadcn-child-wordmark', $classes, true ) ) {
		return $content;
	}

	$logo = new WP_HTML_Tag_Processor( $content );
	if ( ! $logo->next_tag( array( 'class_name' => 'custom-logo' ) ) ) {
		return $content;
	}

	$dark_image = wp_get_attachment_image(
		$logo_id,
		'medium',
		false,
		array(
			'class'   => 'shadcn-child-wordmark-dark',
			'alt'     => (string) $logo->get_attribute( 'alt' ),
			'loading' => 'lazy',
			'sizes'   => '(min-width: 640px) 220px, 144px',
		)
	);

	if ( '' === $dark_image ) {
		return $content;
	}

	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $matches ) use ( $dark_image ) {
			return $matches[0] . $dark_image;
		},
		$content,
		1
	) ?? $content;
}
add_filter( 'render_block_core/site-logo', 'shadcn_child_add_dark_wordmark', 10, 2 );

/**
 * Enqueue the compiled child-theme stylesheet.
 *
 * The parent theme owns its own assets. This child only adds its compiled
 * layer, so parent updates remain safe.
 *
 * @return void
 */
function shadcn_child_enqueue_assets() {
	$stylesheet_path = get_stylesheet_directory() . '/dist/app.css';
	$stylesheet_uri  = get_stylesheet_directory_uri() . '/dist/app.css';

	// The parent calls get_stylesheet_uri(), which resolves to the child
	// stylesheet in a child-theme context. Restore the parent's CSS under its
	// existing handle so all parent styles and dark-mode tokens are preserved.
	wp_dequeue_style( 'shadcn-style' );
	wp_deregister_style( 'shadcn-style' );
	wp_enqueue_style(
		'shadcn-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	if ( file_exists( $stylesheet_path ) ) {
		wp_enqueue_style(
			'shadcn-child-app',
			$stylesheet_uri,
			array( 'shadcn-style' ),
			(string) filemtime( $stylesheet_path )
		);
	}

	wp_enqueue_script(
		'shadcn-child-toggle',
		get_stylesheet_directory_uri() . '/assets/js/toggle.js',
		array( 'shadcn-dark-mode' ),
		(string) filemtime( get_stylesheet_directory() . '/assets/js/toggle.js' ),
		true
	);
	wp_localize_script(
		'shadcn-child-toggle',
		'shadcnChildToggle',
		array(
			'lightMode' => __( 'Switch to light mode', 'shadcn-child' ),
			'darkMode'  => __( 'Switch to dark mode', 'shadcn-child' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'shadcn_child_enqueue_assets', 99 );

/**
 * Enqueue the same compiled styles in the block editor.
 *
 * @return void
 */
function shadcn_child_enqueue_editor_assets() {
	if ( ! is_admin() ) {
		return;
	}

	$stylesheet_path = get_stylesheet_directory() . '/dist/app.css';
	$stylesheet_uri  = get_stylesheet_directory_uri() . '/dist/app.css';

	if ( file_exists( $stylesheet_path ) ) {
		wp_enqueue_style(
			'shadcn-child-editor',
			$stylesheet_uri,
			array(),
			(string) filemtime( $stylesheet_path )
		);
	}
}
add_action( 'enqueue_block_assets', 'shadcn_child_enqueue_editor_assets' );

require_once __DIR__ . '/manage/page-skeleton/bootstrap.php';

// Comment out the next line to disable child-theme WooCommerce customizations.
require_once __DIR__ . '/manage/woocommerce/bootstrap.php';
