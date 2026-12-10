<?php
/**
 * Kartu pelatihan (dipakai di daftar dan "Pelatihan yang Mungkin Anda Butuhkan").
 *
 * @package FreshConsultant
 */

$fc_id     = get_the_ID();
$fc_metode = fc_meta( 'metode', $fc_id );
$fc_kat    = fc_kategori_nama( $fc_id );
$fc_kota   = fc_meta( 'lokasi', $fc_id );
$fc_tgl    = fc_format_tanggal( fc_meta( 'mulai', $fc_id ), '' );
$fc_info   = array_filter( array( $fc_kat, $fc_kota ) );
?>
<article class="card-pelatihan">
	<a class="card-link" href="<?php the_permalink(); ?>">
		<span class="card-thumb">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'fc-card', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( fc_asset( 'images/pelatihan-hero.jpg' ) ); ?>" alt="" width="240" height="240" loading="lazy">
			<?php endif; ?>
			<span class="badge-metode"><?php echo esc_html( fc_metode_badge( $fc_metode ) ); ?></span>
		</span>
		<span class="card-body">
			<h3 class="card-title"><?php the_title(); ?></h3>
			<?php if ( $fc_info ) : ?>
				<span class="card-meta"><?php echo esc_html( implode( '  |  ', $fc_info ) ); ?></span>
			<?php endif; ?>
			<?php if ( $fc_tgl ) : ?>
				<span class="card-date"><?php echo fc_icon( 'calendar', 15 ); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html( $fc_tgl ); ?></span>
			<?php endif; ?>
		</span>
	</a>
</article>
