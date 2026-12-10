<?php
/**
 * Template cadangan (blog, pencarian, arsip umum).
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="page-section">
	<div class="container container-narrow">
		<h1 class="page-title">
			<?php
			if ( is_search() ) {
				printf( 'Hasil pencarian: %s', esc_html( get_search_query() ) );
			} elseif ( is_archive() ) {
				the_archive_title();
			} else {
				echo 'Artikel';
			}
			?>
		</h1>
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-item' ); ?>>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p class="post-date"><?php echo esc_html( get_the_date() ); ?></p>
						<div class="prose"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile; ?>
			</div>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p>Belum ada konten yang cocok.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
