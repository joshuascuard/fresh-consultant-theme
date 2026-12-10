<?php
/**
 * Fungsi dan definisi tema Fresh Consultant.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/post-types.php';
require_once get_template_directory() . '/inc/meta-boxes.php';
require_once get_template_directory() . '/inc/forms.php';
require_once get_template_directory() . '/inc/listing.php';
require_once get_template_directory() . '/inc/customizer.php';

/**
 * Pengaturan dasar tema.
 */
function fc_setup() {
	load_theme_textdomain( 'fresh-consultant', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_image_size( 'fc-card', 240, 240, true );
	add_image_size( 'fc-hero', 900, 660, true );

	register_nav_menus(
		array(
			'primary' => 'Menu Utama',
			'footer'  => 'Menu Footer (Navigasi)',
		)
	);
}
add_action( 'after_setup_theme', 'fc_setup' );

/**
 * Muat CSS dan JavaScript.
 */
function fc_enqueue_assets() {
	wp_enqueue_style(
		'fc-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- versi diatur Google Fonts.
	);
	wp_enqueue_style( 'fc-main', fc_asset( 'css/main.css' ), array( 'fc-fonts' ), FC_VERSION );
	wp_enqueue_style( 'fc-style', get_stylesheet_uri(), array( 'fc-main' ), FC_VERSION );

	wp_enqueue_script(
		'fc-main',
		fc_asset( 'js/main.js' ),
		array(),
		FC_VERSION,
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	wp_localize_script(
		'fc-main',
		'fcData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );

/**
 * Preconnect ke Google Fonts agar font lebih cepat dimuat.
 *
 * @param array  $urls          URL.
 * @param string $relation_type Jenis relasi.
 * @return array
 */
function fc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fc_resource_hints', 10, 2 );
