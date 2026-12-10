<?php
/**
 * Custom post type & taksonomi.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Mendaftarkan CPT Pelatihan, Pendaftaran, dan taksonomi Kategori Pelatihan.
 */
function fc_register_types() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'               => 'Pelatihan',
				'singular_name'      => 'Pelatihan',
				'add_new'            => 'Tambah Pelatihan',
				'add_new_item'       => 'Tambah Pelatihan Baru',
				'edit_item'          => 'Edit Pelatihan',
				'new_item'           => 'Pelatihan Baru',
				'view_item'          => 'Lihat Pelatihan',
				'search_items'       => 'Cari Pelatihan',
				'not_found'          => 'Belum ada pelatihan.',
				'not_found_in_trash' => 'Tidak ada pelatihan di tempat sampah.',
				'all_items'          => 'Semua Pelatihan',
			),
			'public'       => true,
			'has_archive'  => 'pelatihan',
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'menu_position' => 5,
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	register_taxonomy(
		'kategori_pelatihan',
		'pelatihan',
		array(
			'labels'            => array(
				'name'          => 'Kategori Pelatihan',
				'singular_name' => 'Kategori Pelatihan',
				'add_new_item'  => 'Tambah Kategori',
				'search_items'  => 'Cari Kategori',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'kategori-pelatihan' ),
		)
	);

	register_post_type(
		'fc_pendaftaran',
		array(
			'labels'          => array(
				'name'          => 'Pendaftaran Masuk',
				'singular_name' => 'Pendaftaran',
				'all_items'     => 'Semua Pendaftaran',
				'edit_item'     => 'Lihat Pendaftaran',
				'not_found'     => 'Belum ada pendaftaran masuk.',
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => true,
			'menu_icon'       => 'dashicons-clipboard',
			'menu_position'   => 6,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'fc_register_types' );

/**
 * Saat tema diaktifkan: refresh permalink dan buat halaman Pendaftaran Pelatihan bila belum ada.
 */
function fc_on_activation() {
	fc_register_types();

	if ( ! get_page_by_path( 'pendaftaran-pelatihan' ) ) {
		wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => 'Pendaftaran Pelatihan',
				'post_name'    => 'pendaftaran-pelatihan',
				'post_content' => '',
				'meta_input'   => array( '_wp_page_template' => 'page-pendaftaran.php' ),
			)
		);
	}
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'fc_on_activation' );

/**
 * Halaman arsip pelatihan memakai query sendiri, jadi query utama dibuat ringan.
 *
 * @param WP_Query $query Query utama.
 */
function fc_lighten_archive_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'pelatihan' ) || $query->is_tax( 'kategori_pelatihan' ) ) {
		$query->set( 'posts_per_page', 1 );
		$query->set( 'no_found_rows', true );
	}
}
add_action( 'pre_get_posts', 'fc_lighten_archive_query' );
