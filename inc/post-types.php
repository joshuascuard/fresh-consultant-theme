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
		'aktivitas',
		array(
			'labels' => array( 'name' => 'Aktivitas', 'singular_name' => 'Aktivitas', 'add_new_item' => 'Tambah Aktivitas', 'edit_item' => 'Edit Aktivitas', 'all_items' => 'Semua Aktivitas', 'not_found' => 'Belum ada aktivitas.' ),
			'public' => true, 'has_archive' => false, 'rewrite' => array( 'slug' => 'aktivitas-item' ),
			'menu_icon' => 'dashicons-calendar-alt', 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ), 'show_in_rest' => true,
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

/** Buat halaman informasi bawaan bila belum tersedia (juga berjalan setelah update tema). */
function fc_ensure_content_pages() {
 $pages = array(
  'tentang-kami' => array( 'Tentang Kami', 'page-tentang-kami.php' ),
  'artikel' => array( 'Artikel', 'page-artikel.php' ),
  'aktivitas' => array( 'Aktivitas', 'page-aktivitas.php' ),
  'kontak' => array( 'Kontak', 'page-kontak.php' ),
  'pendaftaran-pelatihan' => array( 'Pendaftaran Pelatihan', 'page-pendaftaran.php' ),
 );
 foreach ( $pages as $slug => $data ) {
  $page = get_page_by_path( $slug );
  if ( ! $page ) {
   $id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $data[0], 'post_name' => $slug, 'post_content' => '' ) );
   if ( $id && ! is_wp_error( $id ) ) { update_post_meta( $id, '_wp_page_template', $data[1] ); }
  } elseif ( ! get_page_template_slug( $page->ID ) ) {
   update_post_meta( $page->ID, '_wp_page_template', $data[1] );
  }
 }
}

add_action( 'admin_init', 'fc_ensure_content_pages' );

/** Buat menu navigasi dasar dan hubungkan ke lokasi tema jika belum ada. */
function fc_ensure_default_menus() {
 $locations = get_nav_menu_locations();
 $menu_id = ! empty( $locations['primary'] ) ? (int) $locations['primary'] : 0;
 if ( ! $menu_id ) {
  $menu = wp_get_nav_menu_object( 'Fresh Consultant - Menu Utama' );
  $menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( 'Fresh Consultant - Menu Utama' );
  if ( $menu_id && ! is_wp_error( $menu_id ) ) {
   $items = array(
    array( 'Beranda', home_url( '/' ), 0 ),
    array( 'Tentang Kami', home_url( '/tentang-kami/' ), 0 ),
    array( 'Pelatihan', get_post_type_archive_link( 'pelatihan' ) ? get_post_type_archive_link( 'pelatihan' ) : home_url( '/pelatihan/' ), 0 ),
    array( 'Artikel', home_url( '/artikel/' ), 0 ),
    array( 'Aktivitas', home_url( '/aktivitas/' ), 0 ),
    array( 'Kontak', home_url( '/kontak/' ), 0 ),
   );
   $existing = wp_get_nav_menu_items( $menu_id );
   if ( empty( $existing ) ) {
    foreach ( $items as $item ) {
     wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-title' => $item[0], 'menu-item-url' => $item[1], 'menu-item-status' => 'publish', 'menu-item-type' => 'custom' ) );
    }
   }
   $locations['primary'] = $menu_id;
   set_theme_mod( 'nav_menu_locations', $locations );
  }
 }
}
add_action( 'admin_init', 'fc_ensure_default_menus', 30 );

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
	fc_ensure_content_pages();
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
