<?php
/**
 * Meta box untuk data Pelatihan dan tampilan data Pendaftaran.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Daftarkan meta box.
 */
function fc_add_meta_boxes() {
	add_meta_box( 'fc_detail', 'Detail Pelatihan', 'fc_render_detail_box', 'pelatihan', 'normal', 'high' );
	add_meta_box( 'fc_isi', 'Konten Halaman Detail', 'fc_render_isi_box', 'pelatihan', 'normal', 'default' );
	add_meta_box( 'fc_data', 'Data Pendaftar', 'fc_render_data_box', 'fc_pendaftaran', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_add_meta_boxes' );

/**
 * Kotak detail dasar.
 *
 * @param WP_Post $post Post.
 */
function fc_render_detail_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan', 'fc_pelatihan_nonce' );
	$metode = fc_meta( 'metode', $post->ID );
	?>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="fc_metode">Metode</label></th>
			<td>
				<select name="fc_metode" id="fc_metode">
					<?php foreach ( fc_metode_options() as $val => $label ) : ?>
						<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $metode, $val ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="fc_lokasi">Lokasi (kota)</label></th>
			<td><input type="text" class="regular-text" name="fc_lokasi" id="fc_lokasi" value="<?php echo esc_attr( fc_meta( 'lokasi', $post->ID ) ); ?>" placeholder="Yogyakarta"></td>
		</tr>
		<tr>
			<th><label for="fc_mulai">Tanggal mulai</label></th>
			<td><input type="date" name="fc_mulai" id="fc_mulai" value="<?php echo esc_attr( fc_meta( 'mulai', $post->ID ) ); ?>"></td>
		</tr>
		<tr>
			<th><label for="fc_selesai">Tanggal selesai</label></th>
			<td><input type="date" name="fc_selesai" id="fc_selesai" value="<?php echo esc_attr( fc_meta( 'selesai', $post->ID ) ); ?>"> <span class="description">Kosongkan jika hanya satu hari.</span></td>
		</tr>
		<tr>
			<th>Sertifikasi</th>
			<td><label><input type="checkbox" name="fc_sertifikasi" value="1" <?php checked( fc_meta( 'sertifikasi', $post->ID ), '1' ); ?>> Pelatihan ini termasuk sertifikasi (tampil di bagian "Sertifikasi")</label></td>
		</tr>
		<tr>
			<th><label for="fc_badge">Teks lencana</label></th>
			<td><input type="text" class="large-text" name="fc_badge" id="fc_badge" value="<?php echo esc_attr( fc_meta( 'badge', $post->ID ) ); ?>" placeholder="Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)"></td>
		</tr>
	</table>
	<?php
}

/**
 * Kotak konten tambahan.
 *
 * @param WP_Post $post Post.
 */
function fc_render_isi_box( $post ) {
	$fields = array(
		'modul'        => array( 'Modul yang dipelajari', "Satu modul per baris. Baris berawalan # menjadi judul kelompok.\nContoh:\n# Kelompok Dasar\nPeraturan Perundang-Undangan K3 (2JP)" ),
		'persyaratan'  => array( 'Persyaratan peserta', 'Satu persyaratan per baris.' ),
		'fasilitas'    => array( 'Fasilitas', 'Satu fasilitas per baris.' ),
		'metode_train' => array( 'Training method', 'Satu metode per baris.' ),
		'jadwal'       => array( 'Jadwal pelatihan tersedia', 'Format per baris: tanggal | tempat | kota. Contoh: 12 – 16 Agustus 2026 | - | Yogyakarta' ),
	);
	echo '<p class="description">Deskripsi "Tentang Pelatihan" diisi lewat editor utama di atas.</p>';
	foreach ( $fields as $key => $f ) {
		printf(
			'<p><label for="fc_%1$s"><strong>%2$s</strong></label><br><textarea class="large-text" rows="6" name="fc_%1$s" id="fc_%1$s">%3$s</textarea><span class="description">%4$s</span></p>',
			esc_attr( $key ),
			esc_html( $f[0] ),
			esc_textarea( fc_meta( $key, $post->ID ) ),
			nl2br( esc_html( $f[1] ) ) // phpcs:ignore WordPress.Security.EscapeOutput -- sudah di-escape.
		);
	}
}

/**
 * Simpan meta pelatihan.
 *
 * @param int $post_id ID post.
 */
function fc_save_pelatihan( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_nonce'] ) ), 'fc_save_pelatihan' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$metode = isset( $_POST['fc_metode'] ) ? sanitize_key( wp_unslash( $_POST['fc_metode'] ) ) : 'online';
	if ( ! array_key_exists( $metode, fc_metode_options() ) ) {
		$metode = 'online';
	}
	update_post_meta( $post_id, '_fc_metode', $metode );
	update_post_meta( $post_id, '_fc_lokasi', isset( $_POST['fc_lokasi'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_lokasi'] ) ) : '' );
	update_post_meta( $post_id, '_fc_sertifikasi', empty( $_POST['fc_sertifikasi'] ) ? '0' : '1' );
	update_post_meta( $post_id, '_fc_badge', isset( $_POST['fc_badge'] ) ? sanitize_text_field( wp_unslash( $_POST['fc_badge'] ) ) : '' );

	foreach ( array( 'mulai', 'selesai' ) as $k ) {
		$v = isset( $_POST[ 'fc_' . $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'fc_' . $k ] ) ) : '';
		if ( $v && ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ) {
			$v = '';
		}
		update_post_meta( $post_id, '_fc_' . $k, $v );
	}
	foreach ( array( 'modul', 'persyaratan', 'fasilitas', 'metode_train', 'jadwal' ) as $k ) {
		$v = isset( $_POST[ 'fc_' . $k ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ 'fc_' . $k ] ) ) : '';
		update_post_meta( $post_id, '_fc_' . $k, $v );
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan' );

/**
 * Tampilkan data pendaftar (hanya baca).
 *
 * @param WP_Post $post Post.
 */
function fc_render_data_box( $post ) {
	$data = get_post_meta( $post->ID, '_fc_data', true );
	if ( ! is_array( $data ) || ! $data ) {
		echo '<p>Tidak ada data.</p>';
		return;
	}
	echo '<table class="widefat striped"><tbody>';
	foreach ( $data as $label => $value ) {
		printf( '<tr><th style="width:220px">%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '</tbody></table>';
}
