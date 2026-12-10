<?php
/**
 * Footer situs.
 *
 * @package FreshConsultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$fc_socials = array(
	'linkedin'  => 'LinkedIn',
	'instagram' => 'Instagram',
	'facebook'  => 'Facebook',
	'youtube'   => 'YouTube',
	'tiktok'    => 'TikTok',
);
$fc_phone = fc_opt( 'fc_phone', '(0274) 422-1986' );
$fc_mail  = fc_opt( 'fc_email', 'fresh_consultant@yahoo.com' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-about">
				<img class="footer-logo" src="<?php echo esc_url( fc_asset( 'images/logo-footer.png' ) ); ?>" alt="Fresh Consultant" width="133" height="73" loading="lazy">
				<p class="footer-company"><?php echo esc_html( fc_opt( 'fc_company', 'PT FRESH GALANG MANDIRI' ) ); ?></p>
				<p class="footer-address"><?php echo nl2br( esc_html( fc_opt( 'fc_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ) ) ); ?></p>
				<div class="footer-certs">
					<div>
						<p class="footer-label">Terdaftar di</p>
						<img src="<?php echo esc_url( fc_asset( 'images/alpk3.png' ) ); ?>" alt="ALPK3 Indonesia" width="131" height="45" loading="lazy">
					</div>
					<div>
						<p class="footer-label">Tersertifikasi</p>
						<div class="iso-row">
							<img src="<?php echo esc_url( fc_asset( 'images/iso-9001.png' ) ); ?>" alt="ISO 9001:2015" width="47" height="45" loading="lazy">
							<img src="<?php echo esc_url( fc_asset( 'images/iso-45001.png' ) ); ?>" alt="ISO 45001:2018" width="47" height="45" loading="lazy">
						</div>
					</div>
				</div>
			</div>

			<nav class="footer-col" aria-label="Navigasi footer">
				<h2 class="footer-title">Navigasi</h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'fallback_cb'    => 'fc_fallback_footer_menu',
						'depth'          => 1,
					)
				);
				?>
			</nav>

			<div class="footer-col">
				<h2 class="footer-title">Butuh bantuan?</h2>
				<ul class="contact-list">
					<li>
						<span class="contact-icon"><?php echo fc_icon( 'phone', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span><strong>Kontak</strong><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $fc_phone ) ); ?>"><?php echo esc_html( $fc_phone ); ?></a></span>
					</li>
					<li>
						<span class="contact-icon"><?php echo fc_icon( 'mail', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
						<span><strong>Email</strong><a href="mailto:<?php echo esc_attr( $fc_mail ); ?>"><?php echo esc_html( $fc_mail ); ?></a></span>
					</li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<p><?php echo esc_html( fc_opt( 'fc_copyright', 'Copyright ' . gmdate( 'Y' ) . '. PT FRESH GALANG MANDIRI' ) ); ?></p>
			<ul class="social-list">
				<?php foreach ( $fc_socials as $key => $label ) : ?>
					<?php $url = fc_opt( 'fc_social_' . $key, '' ); ?>
					<li>
						<a href="<?php echo esc_url( $url ? $url : '#' ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" <?php echo $url ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
							<?php echo fc_icon( $key, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</footer>

<div class="toast-region" aria-live="polite" aria-atomic="true"></div>
<?php wp_footer(); ?>
</body>
</html>
