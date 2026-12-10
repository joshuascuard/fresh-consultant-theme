<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * Formulir 3 langkah. Langkah 1 mengikuti desain; langkah 2 dan 3 adalah asumsi
 * karena desain hanya menampilkan langkah 1 (lihat README).
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="reg-section">
	<div class="container">
		<div class="reg-card">
			<div class="reg-aside">
				<h1 class="reg-aside-title">Pendaftaran Pelatihan</h1>
				<p class="reg-aside-sub">Lengkapi data secara bertahap</p>
				<img class="reg-aside-img" src="<?php echo esc_url( fc_asset( 'images/pendaftaran-pekerja.jpg' ) ); ?>" alt="" width="754" height="728" loading="lazy">
			</div>

			<div class="reg-main">
				<h2 class="reg-heading">Daftarkan kebutuhan pelatihan Anda</h2>
				<?php fc_form_notice(); ?>

				<form class="fc-form fc-steps" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate data-fc-form data-steps="3">
					<input type="hidden" name="action" value="fc_form">
					<input type="hidden" name="fc_jenis" value="kebutuhan">
					<input type="hidden" name="fc_nonce" value="<?php echo esc_attr( wp_create_nonce( 'fc_form_kebutuhan' ) ); ?>">
					<div class="hp-field" aria-hidden="true"><label>Website<input type="text" name="fc_website" tabindex="-1" autocomplete="off"></label></div>

					<div class="progress" aria-hidden="true">
						<span class="bar is-active"></span><span class="bar"></span><span class="bar"></span>
					</div>
					<div class="progress-meta">
						<span class="progress-count" aria-live="polite">Langkah 1 dari 3</span>
						<span class="progress-name">Kebutuhan Pelatihan</span>
					</div>

					<fieldset class="step is-active" data-step="1" data-name="Kebutuhan Pelatihan">
						<legend class="step-title">Informasi Pelatihan</legend>
						<div class="grid-2">
							<div class="field">
								<label for="fc-k-judul">Judul Pelatihan</label>
								<input id="fc-k-judul" class="pill" type="text" name="fc_judul" placeholder="Masukkan judul pelatihan">
								<span class="field-error" role="alert"></span>
							</div>
							<div class="field">
								<label for="fc-k-jumlah">Jumlah Peserta</label>
								<input id="fc-k-jumlah" class="pill" type="text" name="fc_jumlah" placeholder="Contoh : 10 Peserta" inputmode="numeric">
								<span class="field-error" role="alert"></span>
							</div>
						</div>
						<div class="field">
							<label for="fc-k-perusahaan">Nama Perusahaan <span class="req" aria-hidden="true">*</span></label>
							<input id="fc-k-perusahaan" class="pill" type="text" name="fc_perusahaan" placeholder="Masukkan nama perusahaan" autocomplete="organization" required>
							<span class="field-error" role="alert"></span>
						</div>
					</fieldset>

					<fieldset class="step" data-step="2" data-name="Data Kontak">
						<legend class="step-title">Data Kontak</legend>
						<div class="grid-2">
							<div class="field">
								<label for="fc-k-nama">Nama Penanggung Jawab <span class="req" aria-hidden="true">*</span></label>
								<input id="fc-k-nama" class="pill" type="text" name="fc_nama" placeholder="Masukkan nama lengkap" autocomplete="name" required>
								<span class="field-error" role="alert"></span>
							</div>
							<div class="field">
								<label for="fc-k-jabatan">Jabatan</label>
								<input id="fc-k-jabatan" class="pill" type="text" name="fc_jabatan" placeholder="Contoh : HRD Manager" autocomplete="organization-title">
								<span class="field-error" role="alert"></span>
							</div>
							<div class="field">
								<label for="fc-k-email">Email <span class="req" aria-hidden="true">*</span></label>
								<input id="fc-k-email" class="pill" type="email" name="fc_email" placeholder="Masukkan email aktif" autocomplete="email" required>
								<span class="field-error" role="alert"></span>
							</div>
							<div class="field">
								<label for="fc-k-hp">No Hp <span class="req" aria-hidden="true">*</span></label>
								<input id="fc-k-hp" class="pill" type="tel" name="fc_hp" placeholder="Masukkan nomor HP" autocomplete="tel" inputmode="tel" pattern="[0-9+\-\s()]{8,20}" required>
								<span class="field-error" role="alert"></span>
							</div>
						</div>
					</fieldset>

					<fieldset class="step" data-step="3" data-name="Konfirmasi">
						<legend class="step-title">Konfirmasi</legend>
						<div class="grid-2">
							<div class="field">
								<label for="fc-k-lokasi">Lokasi Pelaksanaan</label>
								<input id="fc-k-lokasi" class="pill" type="text" name="fc_lokasi" placeholder="Contoh : Yogyakarta">
								<span class="field-error" role="alert"></span>
							</div>
							<div class="field">
								<label for="fc-k-waktu">Perkiraan Waktu</label>
								<input id="fc-k-waktu" class="pill" type="text" name="fc_waktu" placeholder="Contoh : Oktober 2026">
								<span class="field-error" role="alert"></span>
							</div>
						</div>
						<div class="field">
							<label for="fc-k-catatan">Catatan Tambahan</label>
							<textarea id="fc-k-catatan" class="pill-area" name="fc_catatan" rows="3" placeholder="Tulis kebutuhan khusus Anda"></textarea>
							<span class="field-error" role="alert"></span>
						</div>
						<div class="field field-check">
							<label class="check">
								<input type="checkbox" name="fc_setuju" value="1" required>
								<span>Saya menyatakan data di atas benar dan bersedia dihubungi oleh tim Fresh Consultant. <span class="req" aria-hidden="true">*</span></span>
							</label>
							<span class="field-error" role="alert"></span>
						</div>
					</fieldset>

					<div class="form-actions">
						<button class="btn btn-ghost" type="button" data-prev hidden>Kembali</button>
						<button class="btn btn-primary" type="button" data-next><span class="btn-label">Selanjutnya</span> <?php echo fc_icon( 'chevron-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
						<button class="btn btn-primary" type="submit" data-submit hidden><span class="btn-label">Kirim Pendaftaran</span></button>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>
<?php
get_footer();
