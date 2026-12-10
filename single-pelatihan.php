<?php
/**
 * Detail pelatihan.
 *
 * @package FreshConsultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$fc_id      = get_the_ID();
	$fc_badge   = fc_meta( 'badge', $fc_id );
	$fc_metode  = fc_meta( 'metode', $fc_id );
	$fc_opts    = fc_metode_options();
	$fc_metode_label = isset( $fc_opts[ $fc_metode ] ) ? $fc_opts[ $fc_metode ] : $fc_opts['online'];
	$fc_tanggal = fc_format_tanggal( fc_meta( 'mulai', $fc_id ), fc_meta( 'selesai', $fc_id ) );
	$fc_lokasi  = fc_meta( 'lokasi', $fc_id );
	$fc_modul   = fc_parse_modul( fc_meta( 'modul', $fc_id ) );
	$fc_syarat  = fc_lines( fc_meta( 'persyaratan', $fc_id ) );
	$fc_fasil   = fc_lines( fc_meta( 'fasilitas', $fc_id ) );
	$fc_method  = fc_lines( fc_meta( 'metode_train', $fc_id ) );
	$fc_jadwal  = fc_parse_jadwal( fc_meta( 'jadwal', $fc_id ) );

	$fc_tabs = array( 'overview' => 'Overview' );
	if ( $fc_modul ) {
		$fc_tabs['kurikulum'] = 'Kurikulum';
	}
	if ( $fc_syarat ) {
		$fc_tabs['persyaratan'] = 'Persyaratan';
	}
	if ( $fc_fasil ) {
		$fc_tabs['fasilitas'] = 'Fasilitas';
	}
	if ( $fc_method ) {
		$fc_tabs['training-method'] = 'Training Method';
	}
	if ( $fc_jadwal ) {
		$fc_tabs['jadwal'] = 'Jadwal';
	}
	?>

	<section class="detail-hero">
		<div class="container detail-hero-grid">
			<div class="detail-hero-text">
				<h1 class="detail-title"><?php the_title(); ?></h1>
				<?php if ( $fc_badge ) : ?>
					<p class="detail-badge"><?php echo fc_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php echo esc_html( $fc_badge ); ?></span></p>
				<?php endif; ?>
				<a class="btn btn-primary" href="#daftar">Daftar Pelatihan Sekarang</a>
			</div>
			<div class="detail-hero-media">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'fc-hero', array( 'fetchpriority' => 'high', 'alt' => '' ) ); ?>
				<?php else : ?>
					<img src="<?php echo esc_url( fc_asset( 'images/pelatihan-hero.jpg' ) ); ?>" alt="" width="879" height="642" fetchpriority="high">
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="info-bar" aria-label="Ringkasan pelatihan">
		<div class="container info-bar-grid">
			<?php if ( $fc_tanggal ) : ?>
				<div class="info-item"><?php echo fc_icon( 'calendar', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fc_tanggal ); ?></span></div>
			<?php endif; ?>
			<div class="info-item"><?php echo fc_icon( 'book', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fc_metode_label ); ?></span></div>
			<?php if ( $fc_lokasi ) : ?>
				<div class="info-item"><?php echo fc_icon( 'pin', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $fc_lokasi ); ?></span></div>
			<?php endif; ?>
		</div>
	</section>

	<nav class="tabs" aria-label="Bagian halaman">
		<div class="container tabs-inner">
			<?php foreach ( $fc_tabs as $slug => $label ) : ?>
				<a href="#<?php echo esc_attr( $slug ); ?>" data-tab="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</div>
	</nav>

	<div class="container detail-layout">
		<div class="detail-main">

			<section id="overview" class="detail-block">
				<h2>Tentang Pelatihan</h2>
				<div class="prose"><?php the_content(); ?></div>
			</section>

			<?php if ( $fc_modul ) : ?>
				<section id="kurikulum" class="detail-block">
					<h2>Modul yang Dipelajari</h2>
					<?php foreach ( $fc_modul as $i => $grp ) : ?>
						<div class="accordion is-open">
							<button class="accordion-head" type="button" aria-expanded="true" aria-controls="acc-<?php echo esc_attr( $i ); ?>">
								<span><?php echo esc_html( $grp['judul'] ); ?></span>
								<?php echo fc_icon( 'chevron-up', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</button>
							<div class="accordion-panel" id="acc-<?php echo esc_attr( $i ); ?>">
								<ul class="check-list">
									<?php foreach ( $grp['items'] as $item ) : ?>
										<li><?php echo fc_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $item ); ?></span></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					<?php endforeach; ?>
				</section>
			<?php endif; ?>

			<?php
			$fc_lists = array(
				array( 'persyaratan', 'Persyaratan Peserta', $fc_syarat ),
				array( 'fasilitas', 'Fasilitas', $fc_fasil ),
				array( 'training-method', 'Training Method', $fc_method ),
			);
			foreach ( $fc_lists as $lst ) :
				if ( ! $lst[2] ) {
					continue;
				}
				?>
				<section id="<?php echo esc_attr( $lst[0] ); ?>" class="detail-block">
					<h2><?php echo esc_html( $lst[1] ); ?></h2>
					<ul class="check-list check-panel">
						<?php foreach ( $lst[2] as $item ) : ?>
							<li><?php echo fc_icon( 'check', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $item ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				</section>
			<?php endforeach; ?>

			<?php if ( $fc_jadwal ) : ?>
				<section id="jadwal" class="detail-block">
					<h2>Jadwal Pelatihan Tersedia</h2>
					<div class="table-wrap">
						<table class="jadwal-table">
							<thead><tr><th scope="col">Tanggal</th><th scope="col">Tempat</th><th scope="col">Kota</th></tr></thead>
							<tbody>
								<?php foreach ( $fc_jadwal as $row ) : ?>
									<tr>
										<td data-label="Tanggal"><strong><?php echo esc_html( $row['tanggal'] ); ?></strong></td>
										<td data-label="Tempat"><?php echo esc_html( $row['tempat'] ); ?></td>
										<td data-label="Kota"><?php echo esc_html( $row['kota'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</section>
			<?php endif; ?>
		</div>

		<div class="detail-side">
			<?php get_template_part( 'template-parts/form', 'detail' ); ?>
		</div>
	</div>

	<?php
	$fc_cats    = wp_get_post_terms( $fc_id, 'kategori_pelatihan', array( 'fields' => 'ids' ) );
	$fc_related = array(
		'post_type'           => 'pelatihan',
		'posts_per_page'      => 3,
		'post__not_in'        => array( $fc_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	if ( $fc_cats && ! is_wp_error( $fc_cats ) ) {
		$fc_related['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'kategori_pelatihan',
				'terms'    => $fc_cats,
			),
		);
	}
	$fc_rq = new WP_Query( $fc_related );
	if ( $fc_rq->have_posts() ) :
		?>
		<section class="related-section">
			<div class="container">
				<h2 class="section-title">Pelatihan yang Mungkin Anda Butuhkan</h2>
				<div class="card-grid">
					<?php
					while ( $fc_rq->have_posts() ) :
						$fc_rq->the_post();
						get_template_part( 'template-parts/card', 'pelatihan' );
					endwhile;
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
	wp_reset_postdata();
endwhile;

get_footer();
