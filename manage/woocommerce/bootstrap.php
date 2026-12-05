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
