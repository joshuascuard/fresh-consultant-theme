<?php
/**
 * Halaman tidak ditemukan.
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="page-section">
	<div class="container container-narrow">
		<h1 class="page-title">Halaman tidak ditemukan</h1>
		<p>Alamat yang Anda buka tidak tersedia. Coba lihat daftar pelatihan kami.</p>
		<p><a class="btn btn-primary" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Lihat Pelatihan</a></p>
	</div>
</section>
<?php
get_footer();
