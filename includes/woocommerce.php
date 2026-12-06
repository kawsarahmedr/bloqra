<?php
/**
 * WooCommerce integration.
 *
 * Loaded from functions.php only when WooCommerce is active. Declares theme
 * support, refines product gallery features and enqueues a small stylesheet
 * that aligns WooCommerce UI with the Bloqra design system.
 *
 * @link https://woocommerce.com/document/woocommerce-theme-developer-handbook/
 * @package Bloqra
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'bloqra_woocommerce_setup' );
add_action( 'wp_enqueue_scripts', 'bloqra_woocommerce_enqueue_styles', 20 );
add_filter( 'hooked_block_types', 'bloqra_woocommerce_hooked_blocks', 20, 4 );

/**
 * Declare WooCommerce theme support.
 *
 * @since 1.0.0
 * @return void
 */
function bloqra_woocommerce_setup(): void {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Show product grids in the editor the way they look on the site.
	add_editor_style( 'assets/css/woocommerce.css' );
}

/**
 * Stop WooCommerce auto-inserting store icons into the Bloqra header.
 *
 * WooCommerce hooks its Customer Account and Mini-Cart blocks after the
 * navigation block of a block theme's header. The Bloqra header pattern already
 * places both, styled and grouped, when WooCommerce is active — but the pattern
 * is expanded after WooCommerce looks for them, so without this the header
 * shows a second account icon. Headers the user has rebuilt without the
 * pattern still get WooCommerce's automatic icons.
 *
 * @since 1.0.7
 * @param string[]                        $hooked_blocks Block types to insert.
 * @param string                          $position      Relative position.
 * @param string                          $anchor_block  Anchor block type.
 * @param array|\WP_Block_Template|\WP_Post $context     Where the blocks are inserted.
 * @return string[]
 */
function bloqra_woocommerce_hooked_blocks( $hooked_blocks, $position, $anchor_block, $context ) {
	if ( ! is_array( $context ) || empty( $context['slug'] ) || 'bloqra/header' !== $context['slug'] ) {
		return $hooked_blocks;
	}

	return array_values( array_diff( $hooked_blocks, array( 'woocommerce/customer-account', 'woocommerce/mini-cart' ) ) );
}

/**
 * Enqueue the WooCommerce stylesheet.
 *
 * Loaded on every front-end page rather than only on store pages: product
 * collections, the mini-cart and the account icon in the header can appear
 * anywhere, and they need the same styling there as in the shop.
 *
 * @since 1.0.0
 * @since 1.0.7 Loaded site-wide instead of on store pages only.
 * @return void
 */
function bloqra_woocommerce_enqueue_styles(): void {
	wp_enqueue_style(
		'bloqra-woocommerce',
		BLOQRA_THEME_URI . 'assets/css/woocommerce.css',
		array( 'bloqra-style' ),
		BLOQRA_THEME_VERSION
	);
}
