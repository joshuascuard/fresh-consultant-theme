<?php
/**
 * Logika daftar pelatihan: filter, query, dan paginasi.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Baca filter dari URL (GET). Hanya membaca, tidak mengubah data.
 *
 * @return array
 */
function fc_listing_filters() {
	// phpcs:disable WordPress.Security.NonceVerification -- filter publik read-only.
	$get = function ( $k ) {
		return isset( $_GET[ $k ] ) ? sanitize_text_field( wp_unslash( $_GET[ $k ] ) ) : '';
	};
	$f = array(
		'q'           => $get( 'q' ),
		'kategori'    => sanitize_title( $get( 'kategori' ) ),
		'metode'      => sanitize_key( $get( 'metode' ) ),
		'sertifikasi' => sanitize_key( $get( 'sertifikasi' ) ),
		'lokasi'      => $get( 'lokasi' ),
		'urut'        => sanitize_key( $get( 'urut' ) ),
	);
	// phpcs:enable

	if ( is_tax( 'kategori_pelatihan' ) ) {
		$f['kategori'] = get_queried_object()->slug;
	}
	if ( ! in_array( $f['sertifikasi'], array( 'sertifikasi', 'non' ), true ) ) {
		$f['sertifikasi'] = '';
	}
	if ( ! array_key_exists( $f['metode'], fc_metode_options() ) ) {
		$f['metode'] = '';
	}
	if ( ! in_array( $f['urut'], array( 'terbaru', 'judul', 'jadwal' ), true ) ) {
		$f['urut'] = ''; // Kosong = urutan bawaan (terbaru).
	}
	return $f;
}

/**
 * Daftar kota unik dari pelatihan terbit.
 *
 * @return string[]
 */
function fc_lokasi_options() {
	global $wpdb;
	// Query statis tanpa input pengguna.
	$rows = $wpdb->get_col( "SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_fc_lokasi' AND pm.meta_value <> '' AND p.post_type = 'pelatihan' AND p.post_status = 'publish' ORDER BY pm.meta_value ASC" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	return $rows ? $rows : array();
}

/**
 * Susun argumen WP_Query untuk satu bagian (sertifikasi / non).
 *
 * @param bool  $sertifikasi Bagian sertifikasi atau bukan.
 * @param array $f           Filter.
 * @param int   $paged       Halaman.
 * @param int   $per_page    Jumlah per halaman.
 * @return array
 */
function fc_listing_args( $sertifikasi, $f, $paged, $per_page = 12 ) {
	$args = array(
		'post_type'      => 'pelatihan',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => max( 1, (int) $paged ),
	);

	if ( $f['q'] ) {
		$args['s'] = $f['q'];
	}
	if ( $f['kategori'] ) {
		$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'kategori_pelatihan',
				'field'    => 'slug',
				'terms'    => $f['kategori'],
			),
		);
	}

	$meta = array( 'relation' => 'AND' );
	if ( $sertifikasi ) {
		$meta[] = array(
			'key'   => '_fc_sertifikasi',
			'value' => '1',
		);
	} else {
		$meta[] = array(
			'relation' => 'OR',
			array(
				'key'     => '_fc_sertifikasi',
				'compare' => 'NOT EXISTS',
			),
			array(
				'key'     => '_fc_sertifikasi',
				'value'   => '1',
				'compare' => '!=',
			),
		);
	}
	if ( $f['metode'] ) {
		$meta[] = array(
			'key'   => '_fc_metode',
			'value' => $f['metode'],
		);
	}
	if ( $f['lokasi'] ) {
		$meta[] = array(
			'key'   => '_fc_lokasi',
			'value' => $f['lokasi'],
		);
	}
	$args['meta_query'] = $meta; // phpcs:ignore WordPress.DB.SlowDBQuery

	if ( 'judul' === $f['urut'] ) {
		$args['orderby'] = 'title';
		$args['order']   = 'ASC';
	} elseif ( 'jadwal' === $f['urut'] ) {
		$args['meta_key'] = '_fc_mulai'; // phpcs:ignore WordPress.DB.SlowDBQuery
		$args['orderby']  = 'meta_value';
		$args['order']    = 'ASC';
	} else {
		$args['orderby'] = 'date';
		$args['order']   = 'DESC';
	}
	return $args;
}

/**
 * Cetak paginasi bulat sesuai desain.
 *
 * @param WP_Query $query    Query.
 * @param string   $param    Nama parameter halaman di URL.
 * @param string   $fragment Anchor tujuan (tanpa #).
 */
function fc_render_pagination( $query, $param, $fragment ) {
	if ( $query->max_num_pages < 2 ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification -- hanya membaca nomor halaman.
	$current = isset( $_GET[ $param ] ) ? max( 1, absint( $_GET[ $param ] ) ) : 1;
	$links   = paginate_links(
		array(
			'base'         => add_query_arg( $param, '%#%' ),
			'format'       => '',
			'current'      => $current,
			'total'        => $query->max_num_pages,
			'type'         => 'array',
			'prev_text'    => fc_icon( 'chevron-left', 18 ),
			'next_text'    => fc_icon( 'chevron-right', 18 ),
			'mid_size'     => 2,
			'add_fragment' => '#' . $fragment,
		)
	);
	if ( ! $links ) {
		return;
	}
	echo '<nav class="pagination" aria-label="Halaman ' . esc_attr( $fragment ) . '"><ul>';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}
