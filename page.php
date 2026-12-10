<?php
/**
 * Halaman statis.
 *
 * @package FreshConsultant
 */

get_header();
?>
<section class="page-section">
	<div class="container container-narrow">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1 class="page-title"><?php the_title(); ?></h1>
				<div class="prose"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	</div>
</section>
<?php
get_footer();
