<?php
/**
 * Hero + pencarian + dua bagian daftar pelatihan (Sertifikasi dan Non Sertifikasi).
 *
 * @package FreshConsultant
 */

$f        = fc_listing_filters();
$arsip    = get_post_type_archive_link( 'pelatihan' );
$action   = is_tax( 'kategori_pelatihan' ) ? get_term_link( get_queried_object() ) : $arsip;
$kategori = get_terms(
	array(
		'taxonomy'   => 'kategori_pelatihan',
		'hide_empty' => false,
	)
);
$lokasi   = fc_lokasi_options();

// phpcs:disable WordPress.Security.NonceVerification
$page_sert = isset( $_GET['hal_sert'] ) ? max( 1, absint( $_GET['hal_sert'] ) ) : 1;
$page_non  = isset( $_GET['hal_non'] ) ? max( 1, absint( $_GET['hal_non'] ) ) : 1;
// phpcs:enable

$sections = array();
if ( 'non' !== $f['sertifikasi'] ) {
	$sections[] = array( 'sertifikasi', 'Sertifikasi', true, 'hal_sert', $page_sert, '' );
}
if ( 'sertifikasi' !== $f['sertifikasi'] ) {
	$sections[] = array( 'non-sertifikasi', 'Non Sertifikasi', false, 'hal_non', $page_non, ' section-tint' );
}
?>
<section class="hero hero-program">
	<img class="hero-bg" src="<?php echo esc_url( fc_asset( 'images/hero-program.jpg' ) ); ?>" alt="" fetchpriority="high">
	<div class="container hero-content">
		<p class="hero-eyebrow">Program Pelatihan</p>
		<h1 class="hero-title"><span class="hero-bar" aria-hidden="true"></span>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
	</div>
</section>

<section class="search-section">
	<div class="container">
		<form class="filter-form" method="get" action="<?php echo esc_url( $action ); ?>" role="search">
			<div class="search-row">
				<label class="search-field">
					<?php echo fc_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<span class="screen-reader-text">Cari pelatihan</span>
					<input type="search" name="q" value="<?php echo esc_attr( $f['q'] ); ?>" placeholder="Cari pelatihan atau kompetensi...">
				</label>
				<button class="btn btn-primary" type="submit">Cari Pelatihan</button>
			</div>

			<div class="filter-row">
				<?php if ( ! is_tax( 'kategori_pelatihan' ) ) : ?>
					<label class="select-pill">
						<span class="screen-reader-text">Kategori</span>
						<select name="kategori">
							<option value="">Kategori</option>
							<?php foreach ( $kategori as $t ) : ?>
								<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( $f['kategori'], $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				<?php endif; ?>
				<label class="select-pill">
					<span class="screen-reader-text">Metode</span>
					<select name="metode">
						<option value="">Metode</option>
						<?php foreach ( fc_metode_options() as $val => $label ) : ?>
							<option value="<?php echo esc_attr( $val ); ?>" <?php selected( $f['metode'], $val ); ?>><?php echo esc_html( $label ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="select-pill">
					<span class="screen-reader-text">Sertifikasi</span>
					<select name="sertifikasi">
						<option value="">Sertifikasi</option>
						<option value="sertifikasi" <?php selected( $f['sertifikasi'], 'sertifikasi' ); ?>>Sertifikasi</option>
						<option value="non" <?php selected( $f['sertifikasi'], 'non' ); ?>>Non Sertifikasi</option>
					</select>
				</label>
				<label class="select-pill">
					<span class="screen-reader-text">Lokasi</span>
					<select name="lokasi">
						<option value="">Lokasi</option>
						<?php foreach ( $lokasi as $kota ) : ?>
							<option value="<?php echo esc_attr( $kota ); ?>" <?php selected( $f['lokasi'], $kota ); ?>><?php echo esc_html( $kota ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label class="select-pill">
					<span class="screen-reader-text">Urutkan</span>
					<select name="urut">
						<option value="">Urutkan</option>
						<option value="terbaru" <?php selected( $f['urut'], 'terbaru' ); ?>>Terbaru</option>
						<option value="judul" <?php selected( $f['urut'], 'judul' ); ?>>Judul A–Z</option>
						<option value="jadwal" <?php selected( $f['urut'], 'jadwal' ); ?>>Jadwal terdekat</option>
					</select>
				</label>
			</div>
		</form>
	</div>
</section>

<?php foreach ( $sections as $s ) : ?>
	<?php
	list( $sid, $stitle, $is_cert, $param, $spage, $extra ) = $s;
	$q = new WP_Query( fc_listing_args( $is_cert, $f, $spage ) );
	?>
	<section class="listing-section<?php echo esc_attr( $extra ); ?>" id="<?php echo esc_attr( $sid ); ?>">
		<div class="container">
			<h2 class="section-title"><?php echo esc_html( $stitle ); ?></h2>
			<?php if ( $q->have_posts() ) : ?>
				<div class="card-grid">
					<?php
					while ( $q->have_posts() ) :
						$q->the_post();
						get_template_part( 'template-parts/card', 'pelatihan' );
					endwhile;
					?>
				</div>
				<?php fc_render_pagination( $q, $param, $sid ); ?>
			<?php else : ?>
				<p class="empty-state">Belum ada pelatihan yang cocok dengan pencarian Anda. Ubah kata kunci atau filter, atau <a href="<?php echo esc_url( fc_url_pendaftaran() ); ?>">daftarkan kebutuhan pelatihan Anda</a>.</p>
			<?php endif; ?>
		</div>
	</section>
	<?php wp_reset_postdata(); ?>
<?php endforeach; ?>
