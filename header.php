<?php
/**
 * Header situs.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$fc_hubungi = fc_opt( 'fc_hubungi_url', '' );
$fc_hubungi = $fc_hubungi ? $fc_hubungi : home_url( '/kontak/' );
$fc_arsip   = get_post_type_archive_link( 'pelatihan' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Lompat ke konten</a>

<header class="site-header" id="masthead">
	<div class="container header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> – Beranda">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_kses_post( get_custom_logo() ); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( fc_asset( 'images/logo.png' ) ); ?>" alt="Fresh Consultant" width="133" height="70">
			<?php endif; ?>
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Buka menu">
			<span class="when-closed"><?php echo fc_icon( 'menu', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<span class="when-open"><?php echo fc_icon( 'close', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
		</button>

		<nav id="primary-nav" class="primary-nav" aria-label="Menu utama">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'menu',
					'fallback_cb'    => 'fc_fallback_menu',
					'depth'          => 2,
				)
			);
			?>
			<div class="nav-actions">
				<button class="icon-btn search-toggle" type="button" aria-expanded="false" aria-controls="header-search" aria-label="Cari pelatihan">
					<?php echo fc_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</button>
				<a class="btn btn-primary" href="<?php echo esc_url( $fc_hubungi ); ?>">Hubungi Kami</a>
			</div>
		</nav>

		<form class="header-search" id="header-search" role="search" method="get" action="<?php echo esc_url( $fc_arsip ? $fc_arsip : home_url( '/' ) ); ?>" hidden>
			<label class="screen-reader-text" for="header-search-input">Cari pelatihan</label>
			<input type="search" id="header-search-input" name="q" placeholder="Cari pelatihan atau kompetensi..." autocomplete="off">
			<button class="btn btn-primary" type="submit">Cari</button>
		</form>
	</div>
</header>

<main id="main" class="site-main">
