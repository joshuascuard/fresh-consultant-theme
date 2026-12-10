<?php
/**
 * Pengaturan Customizer: identitas perusahaan, kontak, dan media sosial.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftarkan pengaturan.
 *
 * @param WP_Customize_Manager $wp_customize Objek Customizer.
 */
function fc_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'fc_perusahaan',
		array(
			'title'    => 'Info Perusahaan (Fresh Consultant)',
			'priority' => 30,
		)
	);

	$fields = array(
		'fc_company'      => array( 'Nama perusahaan', 'PT FRESH GALANG MANDIRI', 'text', 'sanitize_text_field' ),
		'fc_address'      => array( 'Alamat', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'textarea', 'sanitize_textarea_field' ),
		'fc_phone'        => array( 'Telepon', '(0274) 422-1986', 'text', 'sanitize_text_field' ),
		'fc_email'        => array( 'Email kontak', 'fresh_consultant@yahoo.com', 'text', 'sanitize_email' ),
		'fc_form_email'   => array( 'Email penerima formulir pendaftaran', '', 'text', 'sanitize_email' ),
		'fc_hubungi_url'  => array( 'Tautan tombol "Hubungi Kami"', '', 'text', 'esc_url_raw' ),
		'fc_copyright'    => array( 'Teks hak cipta', 'Copyright ' . gmdate( 'Y' ) . '. PT FRESH GALANG MANDIRI', 'text', 'sanitize_text_field' ),
		'fc_social_linkedin'  => array( 'URL LinkedIn', '', 'text', 'esc_url_raw' ),
		'fc_social_instagram' => array( 'URL Instagram', '', 'text', 'esc_url_raw' ),
		'fc_social_facebook'  => array( 'URL Facebook', '', 'text', 'esc_url_raw' ),
		'fc_social_youtube'   => array( 'URL YouTube', '', 'text', 'esc_url_raw' ),
		'fc_social_tiktok'    => array( 'URL TikTok', '', 'text', 'esc_url_raw' ),
	);

	foreach ( $fields as $id => $f ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $f[1],
				'sanitize_callback' => $f[3],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $f[0],
				'section' => 'fc_perusahaan',
				'type'    => $f[2],
			)
		);
	}
}
add_action( 'customize_register', 'fc_customize_register' );
