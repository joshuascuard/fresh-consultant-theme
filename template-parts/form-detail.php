<?php
/**
 * Formulir pendaftaran di sidebar halaman detail pelatihan.
 *
 * @package FreshConsultant
 */

$fc_fields = array(
	array( 'nama', 'Nama Lengkap', 'text', 'Masukkan nama lengkap Anda', true, 'name' ),
	array( 'perusahaan', 'Nama Perusahaan', 'text', 'Masukkan nama perusahaan', true, 'organization' ),
	array( 'email', 'Email', 'email', 'Masukkan email Anda', true, 'email' ),
	array( 'hp', 'No Hp', 'tel', 'Masukkan nomor HP Anda', true, 'tel' ),
);
?>
<aside class="signup-card" id="daftar" aria-label="Formulir pendaftaran pelatihan">
	<?php fc_form_notice(); ?>
	<form class="fc-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-fc-form>
		<input type="hidden" name="action" value="fc_form">
		<input type="hidden" name="fc_jenis" value="detail">
		<input type="hidden" name="fc_pelatihan_id" value="<?php echo esc_attr( get_the_ID() ); ?>">
		<input type="hidden" name="fc_nonce" value="<?php echo esc_attr( wp_create_nonce( 'fc_form_detail' ) ); ?>">
		<div class="hp-field" aria-hidden="true"><label>Website<input type="text" name="fc_website" tabindex="-1" autocomplete="off"></label></div>

		<?php foreach ( $fc_fields as $fld ) : ?>
			<div class="field">
				<label for="fc-d-<?php echo esc_attr( $fld[0] ); ?>"><?php echo esc_html( $fld[1] ); ?> <span class="req" aria-hidden="true">*</span></label>
				<input id="fc-d-<?php echo esc_attr( $fld[0] ); ?>" type="<?php echo esc_attr( $fld[2] ); ?>" name="fc_<?php echo esc_attr( $fld[0] ); ?>" placeholder="<?php echo esc_attr( $fld[3] ); ?>" autocomplete="<?php echo esc_attr( $fld[5] ); ?>" required <?php echo 'tel' === $fld[2] ? 'inputmode="tel" pattern="[0-9+\-\s()]{8,20}"' : ''; ?>>
				<span class="field-error" role="alert"></span>
			</div>
		<?php endforeach; ?>

		<div class="field">
			<label for="fc-d-judul">Judul Pelatihan <span class="req" aria-hidden="true">*</span></label>
			<input id="fc-d-judul" type="text" name="fc_judul" value="<?php echo esc_attr( get_the_title() ); ?>" placeholder="Masukkan judul pelatihan" required>
			<span class="field-error" role="alert"></span>
		</div>
		<div class="field">
			<label for="fc-d-pesan">Pesan <span class="req" aria-hidden="true">*</span></label>
			<textarea id="fc-d-pesan" name="fc_pesan" rows="2" placeholder="Tulis pesan Anda" required></textarea>
			<span class="field-error" role="alert"></span>
		</div>

		<button class="btn btn-primary btn-block" type="submit"><span class="btn-label">Daftar Pelatihan Sekarang</span></button>
	</form>
</aside>
