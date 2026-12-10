<?php
/**
 * Pemrosesan formulir pendaftaran (AJAX dan non-JavaScript).
 *
 * Keamanan: nonce, honeypot, pembatasan jumlah kiriman per IP, sanitasi, dan validasi di server.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Definisi field per jenis formulir: kunci => [label, wajib, tipe].
 *
 * @param string $jenis detail|kebutuhan.
 * @return array
 */
function fc_form_fields( $jenis ) {
	if ( 'detail' === $jenis ) {
		return array(
			'nama'       => array( 'Nama Lengkap', true, 'text' ),
			'perusahaan' => array( 'Nama Perusahaan', true, 'text' ),
			'email'      => array( 'Email', true, 'email' ),
			'hp'         => array( 'No Hp', true, 'phone' ),
			'judul'      => array( 'Judul Pelatihan', true, 'text' ),
			'pesan'      => array( 'Pesan', true, 'textarea' ),
		);
	}
	return array(
		'judul'      => array( 'Judul Pelatihan', false, 'text' ),
		'jumlah'     => array( 'Jumlah Peserta', false, 'text' ),
		'perusahaan' => array( 'Nama Perusahaan', true, 'text' ),
		'nama'       => array( 'Nama Penanggung Jawab', true, 'text' ),
		'jabatan'    => array( 'Jabatan', false, 'text' ),
		'email'      => array( 'Email', true, 'email' ),
		'hp'         => array( 'No Hp', true, 'phone' ),
		'lokasi'     => array( 'Lokasi Pelaksanaan', false, 'text' ),
		'waktu'      => array( 'Perkiraan Waktu', false, 'text' ),
		'catatan'    => array( 'Catatan Tambahan', false, 'textarea' ),
		'setuju'     => array( 'Persetujuan', true, 'checkbox' ),
	);
}

/**
 * Kirim respons: JSON untuk AJAX, redirect untuk non-JS.
 *
 * @param bool   $ok      Berhasil atau tidak.
 * @param string $message Pesan.
 * @param array  $errors  Galat per field.
 * @param int    $code    Kode HTTP.
 */
function fc_form_respond( $ok, $message, $errors = array(), $code = 200 ) {
	if ( wp_doing_ajax() ) {
		wp_send_json(
			array(
				'success' => $ok,
				'message' => $message,
				'errors'  => $errors,
			),
			$code
		);
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( 'fc_status', $back );
	wp_safe_redirect( add_query_arg( 'fc_status', $ok ? 'sukses' : 'gagal', $back ) );
	exit;
}

/**
 * Proses kiriman formulir.
 */
function fc_proses_form() {
	$jenis = isset( $_POST['fc_jenis'] ) ? sanitize_key( wp_unslash( $_POST['fc_jenis'] ) ) : '';
	if ( ! in_array( $jenis, array( 'detail', 'kebutuhan' ), true ) ) {
		fc_form_respond( false, 'Jenis formulir tidak dikenal.', array(), 400 );
	}

	$nonce = isset( $_POST['fc_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'fc_form_' . $jenis ) ) {
		fc_form_respond( false, 'Sesi formulir kedaluwarsa. Muat ulang halaman lalu coba lagi.', array(), 403 );
	}

	// Honeypot: field ini harus kosong. Bot biasanya mengisinya.
	if ( ! empty( $_POST['fc_website'] ) ) {
		fc_form_respond( true, 'Terima kasih.' );
	}

	// Batasi 5 kiriman per jam per alamat IP.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	$key = 'fc_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		fc_form_respond( false, 'Terlalu banyak percobaan. Silakan coba lagi dalam satu jam.', array(), 429 );
	}

	$fields = fc_form_fields( $jenis );
	$clean  = array();
	$errors = array();

	foreach ( $fields as $name => $def ) {
		list( $label, $required, $type ) = $def;
		$raw = isset( $_POST[ 'fc_' . $name ] ) ? wp_unslash( $_POST[ 'fc_' . $name ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- disanitasi per tipe di bawah.
		$raw = is_string( $raw ) ? $raw : '';

		switch ( $type ) {
			case 'email':
				$val = sanitize_email( $raw );
				break;
			case 'textarea':
				$val = sanitize_textarea_field( $raw );
				break;
			case 'checkbox':
				$val = $raw ? 'Ya' : '';
				break;
			default:
				$val = sanitize_text_field( $raw );
		}

		if ( $required && '' === $val ) {
			$errors[ $name ] = $label . ' wajib diisi.';
			continue;
		}
		if ( '' !== $val && 'email' === $type && ! is_email( $val ) ) {
			$errors[ $name ] = 'Format email tidak valid.';
		}
		if ( '' !== $val && 'phone' === $type && ! preg_match( '/^[0-9+\-\s()]{8,20}$/', $val ) ) {
			$errors[ $name ] = 'Nomor HP tidak valid (8–20 digit).';
		}
		if ( strlen( $val ) > 2000 ) {
			$errors[ $name ] = $label . ' terlalu panjang.';
		}
		$clean[ $name ] = $val;
	}

	if ( $errors ) {
		fc_form_respond( false, 'Periksa kembali data yang ditandai.', $errors, 422 );
	}

	// Susun data berlabel untuk disimpan dan dikirim.
	$labeled = array();
	foreach ( $fields as $name => $def ) {
		if ( isset( $clean[ $name ] ) && '' !== $clean[ $name ] ) {
			$labeled[ $def[0] ] = $clean[ $name ];
		}
	}
	if ( 'detail' === $jenis && ! empty( $_POST['fc_pelatihan_id'] ) ) {
		$pid = absint( $_POST['fc_pelatihan_id'] );
		if ( $pid && 'pelatihan' === get_post_type( $pid ) ) {
			$labeled['Halaman Pelatihan'] = get_permalink( $pid );
		}
	}

	$jenis_label = 'detail' === $jenis ? 'Form halaman pelatihan' : 'Form kebutuhan pelatihan';
	$labeled     = array_merge( array( 'Sumber' => $jenis_label ), $labeled );

	$title   = sprintf( '%s – %s', $clean['perusahaan'], $clean['nama'] );
	$post_id = wp_insert_post(
		array(
			'post_type'   => 'fc_pendaftaran',
			'post_status' => 'publish',
			'post_title'  => $title,
			'meta_input'  => array( '_fc_data' => $labeled ),
		),
		true
	);

	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	// Kirim email ke admin. Kegagalan email tidak membatalkan penyimpanan data.
	$to      = fc_opt( 'fc_form_email', get_option( 'admin_email' ) );
	$to      = is_email( $to ) ? $to : get_option( 'admin_email' );
	$body    = "Pendaftaran baru dari website:\n\n";
	foreach ( $labeled as $label => $value ) {
		$body .= $label . ': ' . $value . "\n";
	}
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( ! empty( $clean['email'] ) ) {
		$headers[] = 'Reply-To: ' . $clean['email'];
	}
	wp_mail( $to, '[' . get_bloginfo( 'name' ) . '] Pendaftaran pelatihan baru – ' . $clean['perusahaan'], $body, $headers );

	if ( is_wp_error( $post_id ) ) {
		fc_form_respond( false, 'Data belum tersimpan. Silakan coba lagi.', array(), 500 );
	}

	fc_form_respond( true, 'Terima kasih! Pendaftaran Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.' );
}
add_action( 'admin_post_nopriv_fc_form', 'fc_proses_form' );
add_action( 'admin_post_fc_form', 'fc_proses_form' );
add_action( 'wp_ajax_nopriv_fc_form', 'fc_proses_form' );
add_action( 'wp_ajax_fc_form', 'fc_proses_form' );


/** Proses formulir kontak publik. */
function fc_handle_contact_message() {
 if ( ! isset($_POST['fc_contact_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fc_contact_nonce'])), 'fc_contact_message') ) { wp_die('Permintaan tidak valid. Silakan kembali dan coba lagi.'); }
 $name = isset($_POST['fc_name']) ? sanitize_text_field(wp_unslash($_POST['fc_name'])) : '';
 $email = isset($_POST['fc_email']) ? sanitize_email(wp_unslash($_POST['fc_email'])) : '';
 $phone = isset($_POST['fc_phone']) ? sanitize_text_field(wp_unslash($_POST['fc_phone'])) : '';
 $subject = isset($_POST['fc_subject']) ? sanitize_text_field(wp_unslash($_POST['fc_subject'])) : 'Pesan dari halaman Kontak';
 $message = isset($_POST['fc_message']) ? sanitize_textarea_field(wp_unslash($_POST['fc_message'])) : '';
 if ( ! $name || ! is_email($email) || ! $message ) { wp_die('Mohon lengkapi nama, email yang valid, dan pesan.'); }
 $to = fc_opt('fc_form_email', get_option('admin_email'));
 $body = "Nama: {$name}\nEmail: {$email}\nTelepon: {$phone}\n\nPesan:\n{$message}";
 wp_mail($to, '[Fresh Consultant] ' . $subject, $body, array('Reply-To: ' . $name . ' <' . $email . '>'));
 wp_safe_redirect(add_query_arg('kontak','terkirim',home_url('/kontak/'))); exit;
}
add_action('admin_post_nopriv_fc_contact_message','fc_handle_contact_message');
add_action('admin_post_fc_contact_message','fc_handle_contact_message');
