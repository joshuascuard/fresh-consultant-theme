<?php
/**
 * Fungsi bantu tema.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL aset tema.
 *
 * @param string $path Path relatif dari folder assets/.
 * @return string
 */
function fc_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Nilai Customizer dengan default.
 *
 * @param string $key     Kunci.
 * @param string $default Nilai default.
 * @return string
 */
function fc_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Nilai meta pelatihan.
 *
 * @param string   $key Kunci tanpa awalan _fc_.
 * @param int|null $id  ID post.
 * @return string
 */
function fc_meta( $key, $id = null ) {
	$id = $id ? $id : get_the_ID();
	return (string) get_post_meta( $id, '_fc_' . $key, true );
}

/**
 * Pecah teks menjadi baris tidak kosong.
 *
 * @param string $text Teks.
 * @return string[]
 */
function fc_lines( $text ) {
	$out = array();
	foreach ( preg_split( '/\R/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' !== $line ) {
			$out[] = $line;
		}
	}
	return $out;
}

/**
 * Urai teks modul. Baris berawalan "#" menjadi judul kelompok.
 *
 * @param string $text Teks modul.
 * @return array
 */
function fc_parse_modul( $text ) {
	$groups = array();
	$cur    = null;
	foreach ( fc_lines( $text ) as $line ) {
		if ( 0 === strpos( $line, '#' ) ) {
			$groups[] = array(
				'judul' => trim( ltrim( $line, '# ' ) ),
				'items' => array(),
			);
			$cur      = count( $groups ) - 1;
			continue;
		}
		if ( null === $cur ) {
			$groups[] = array(
				'judul' => 'Modul',
				'items' => array(),
			);
			$cur      = 0;
		}
		$groups[ $cur ]['items'][] = $line;
	}
	return $groups;
}

/**
 * Urai jadwal: "tanggal | tempat | kota" per baris.
 *
 * @param string $text Teks jadwal.
 * @return array
 */
function fc_parse_jadwal( $text ) {
	$rows = array();
	foreach ( fc_lines( $text ) as $line ) {
		$p      = array_map( 'trim', explode( '|', $line ) );
		$rows[] = array(
			'tanggal' => $p[0],
			'tempat'  => isset( $p[1] ) ? $p[1] : '-',
			'kota'    => isset( $p[2] ) ? $p[2] : '-',
		);
	}
	return $rows;
}

/**
 * Format rentang tanggal berbahasa Indonesia, mis. "2 - 4 September 2026".
 *
 * @param string $start Y-m-d.
 * @param string $end   Y-m-d (opsional).
 * @return string
 */
function fc_format_tanggal( $start, $end = '' ) {
	$bulan = array( '', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember' );
	$s     = $start ? strtotime( $start ) : false;
	if ( ! $s ) {
		return '';
	}
	$e = $end ? strtotime( $end ) : false;
	$d1 = (int) gmdate( 'j', $s );
	$m1 = (int) gmdate( 'n', $s );
	$y1 = gmdate( 'Y', $s );
	if ( ! $e || $e <= $s ) {
		return $d1 . ' ' . $bulan[ $m1 ] . ' ' . $y1;
	}
	$d2 = (int) gmdate( 'j', $e );
	$m2 = (int) gmdate( 'n', $e );
	$y2 = gmdate( 'Y', $e );
	if ( $m1 === $m2 && $y1 === $y2 ) {
		return $d1 . ' - ' . $d2 . ' ' . $bulan[ $m1 ] . ' ' . $y1;
	}
	if ( $y1 === $y2 ) {
		return $d1 . ' ' . $bulan[ $m1 ] . ' - ' . $d2 . ' ' . $bulan[ $m2 ] . ' ' . $y1;
	}
	return $d1 . ' ' . $bulan[ $m1 ] . ' ' . $y1 . ' - ' . $d2 . ' ' . $bulan[ $m2 ] . ' ' . $y2;
}

/**
 * Pilihan metode pelatihan.
 *
 * @return array
 */
function fc_metode_options() {
	return array(
		'online'  => 'Online',
		'offline' => 'Tatap Muka (Offline)',
		'hybrid'  => 'Hybrid',
	);
}

/**
 * Label pendek metode (untuk badge kartu).
 *
 * @param string $metode Kunci metode.
 * @return string
 */
function fc_metode_badge( $metode ) {
	$short = array(
		'online'  => 'Online',
		'offline' => 'Offline',
		'hybrid'  => 'Hybrid',
	);
	return isset( $short[ $metode ] ) ? $short[ $metode ] : 'Online';
}

/**
 * Nama kategori pertama sebuah pelatihan.
 *
 * @param int $id ID post.
 * @return string
 */
function fc_kategori_nama( $id ) {
	$terms = get_the_terms( $id, 'kategori_pelatihan' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * URL halaman pendaftaran pelatihan (kebutuhan pelatihan).
 *
 * @return string
 */
function fc_url_pendaftaran() {
	$page = get_page_by_path( 'pendaftaran-pelatihan' );
	return $page ? get_permalink( $page ) : home_url( '/pendaftaran-pelatihan/' );
}

/**
 * Menu cadangan jika menu utama belum diatur.
 */
function fc_fallback_menu() {
	$arsip = get_post_type_archive_link( 'pelatihan' );
	$arsip = $arsip ? $arsip : home_url( '/pelatihan/' );
	echo '<ul id="primary-menu" class="menu">';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/tentang-kami/' ) ) . '">Tentang Kami</a></li>';
	echo '<li class="menu-item menu-item-has-children"><a href="' . esc_url( $arsip ) . '">Pelatihan' . fc_icon( 'chevron-down', 18 ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	echo '<ul class="sub-menu">';
	echo '<li class="menu-item"><a href="' . esc_url( $arsip ) . '">Semua Pelatihan</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( add_query_arg( 'sertifikasi', 'sertifikasi', $arsip ) ) . '">Sertifikasi</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( add_query_arg( 'sertifikasi', 'non', $arsip ) ) . '">Non Sertifikasi</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( fc_url_pendaftaran() ) . '">Daftar Kebutuhan Pelatihan</a></li>';
	echo '</ul></li>';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/artikel/' ) ) . '">Artikel</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/aktivitas/' ) ) . '">Aktivitas</a></li>';
	echo '<li class="menu-item"><a href="' . esc_url( home_url( '/kontak/' ) ) . '">Kontak</a></li>';
	echo '</ul>';
}

/**
 * Menu footer cadangan.
 */
function fc_fallback_footer_menu() {
	$items = array(
		'Beranda'      => home_url( '/' ),
		'Tentang Kami' => home_url( '/tentang-kami/' ),
		'Kontak'       => home_url( '/kontak/' ),
		'Artikel'      => home_url( '/artikel/' ),
		'Aktivitas'    => home_url( '/aktivitas/' ),
	);
	echo '<ul class="footer-menu">';
	foreach ( $items as $label => $url ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

/**
 * Tambahkan ikon panah pada menu yang punya submenu.
 *
 * @param string  $title Judul menu.
 * @param WP_Post $item  Item menu.
 * @return string
 */
function fc_menu_chevron( $title, $item ) {
	if ( in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		$title .= fc_icon( 'chevron-down', 18 );
	}
	return $title;
}
add_filter( 'nav_menu_item_title', 'fc_menu_chevron', 10, 2 );

/**
 * Class body tambahan: header transparan di atas hero.
 *
 * @param array $classes Class body.
 * @return array
 */
function fc_body_classes( $classes ) {
	if ( is_post_type_archive( 'pelatihan' ) || is_tax( 'kategori_pelatihan' ) || is_front_page() ) {
		$classes[] = 'header-overlay';
	}
	return $classes;
}
add_filter( 'body_class', 'fc_body_classes' );

/**
 * Pesan hasil pengiriman formulir (dari redirect tanpa JavaScript).
 */
function fc_form_notice() {
	// phpcs:ignore WordPress.Security.NonceVerification -- hanya menampilkan status, tidak memproses data.
	$status = isset( $_GET['fc_status'] ) ? sanitize_key( wp_unslash( $_GET['fc_status'] ) ) : '';
	if ( 'sukses' === $status ) {
		echo '<div class="form-notice is-success" role="status">' . fc_icon( 'check', 20 ) . '<span>Terima kasih! Pendaftaran Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.</span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( 'gagal' === $status ) {
		echo '<div class="form-notice is-error" role="alert">' . fc_icon( 'alert', 20 ) . '<span>Pendaftaran belum terkirim. Periksa kembali data yang wajib diisi lalu coba lagi.</span></div>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
