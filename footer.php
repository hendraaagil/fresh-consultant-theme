<?php
/**
 * Closes <main>, site footer and document end.
 *
 * @package fresh-consultant-theme
 */

// Icon sizes are half the pixel size of the files.
$fc_socials = array(
	// label => array( url, icon, width, height ). TODO: real profile URLs are not provided yet.
	'LinkedIn'  => array( '#', 'icon-linkedin.png', 15, 14 ),
	'Instagram' => array( '#', 'icon-instagram.png', 15, 15 ),
	'Facebook'  => array( '#', 'icon-facebook.png', 9, 15 ),
	'YouTube'   => array( '#', 'icon-youtube.png', 15, 11 ),
	'TikTok'    => array( '#', 'icon-tiktok.png', 14, 16 ),
);
?>
</main>
<footer class="site-footer">
	<div class="site-footer__top container">
		<div class="site-footer__brand">
			<a class="site-footer__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( fc_img( 'logo-white.png' ) ); ?>" width="126" height="64" alt="Fresh Consultant">
			</a>
			<p class="site-footer__company">PT FRESH GALANG MANDIRI</p>
			<address class="site-footer__address">No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</address>
			<div class="site-footer__badges">
				<div>
					<p class="site-footer__label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant-theme' ); ?></p>
					<div class="site-footer__pill">
						<img src="<?php echo esc_url( fc_img( 'badge-alpk3.png' ) ); ?>" width="112" height="35" alt="ALPK3 Indonesia">
					</div>
				</div>
				<div>
					<p class="site-footer__label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant-theme' ); ?></p>
					<div class="site-footer__iso">
						<img src="<?php echo esc_url( fc_img( 'badge-iso-9001.png' ) ); ?>" width="48" height="48" alt="ISO 9001:2015">
						<img src="<?php echo esc_url( fc_img( 'badge-iso-45001.png' ) ); ?>" width="48" height="48" alt="ISO 45001:2018">
					</div>
				</div>
			</div>
		</div>

		<nav class="site-footer__nav" aria-labelledby="fc-footer-nav">
			<h2 class="site-footer__heading" id="fc-footer-nav"><?php esc_html_e( 'Navigasi', 'fresh-consultant-theme' ); ?></h2>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'bem'            => 'site-footer',
					'container'      => false,
					'items_wrap'     => '<ul class="site-footer__list">%3$s</ul>',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>

		<div class="site-footer__help">
			<h2 class="site-footer__heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant-theme' ); ?></h2>
			<ul class="site-footer__contacts">
				<li>
					<a class="site-footer__contact" href="tel:+622744221986">
						<span class="site-footer__circle"><img src="<?php echo esc_url( fc_img( 'icon-phone.png' ) ); ?>" width="19" height="19" alt=""></span>
						<span><span class="site-footer__contact-title"><?php echo esc_html_x( 'Kontak', 'footer phone title', 'fresh-consultant-theme' ); ?></span>(0274) 422-1986</span>
					</a>
				</li>
				<li>
					<a class="site-footer__contact" href="mailto:fresh_consultant@yahoo.com">
						<span class="site-footer__circle"><img src="<?php echo esc_url( fc_img( 'icon-mail.png' ) ); ?>" width="19" height="19" alt=""></span>
						<span><span class="site-footer__contact-title"><?php esc_html_e( 'Email', 'fresh-consultant-theme' ); ?></span>fresh_consultant@yahoo.com</span>
					</a>
				</li>
			</ul>
		</div>
	</div>

	<div class="site-footer__bottom container">
		<p class="site-footer__copyright"><?php
			/* translators: %s: current year. */
			printf( esc_html__( 'Copyright %s. PT FRESH GALANG MANDIRI', 'fresh-consultant-theme' ), esc_html( wp_date( 'Y' ) ) );
		?></p>
		<ul class="site-footer__socials">
			<?php foreach ( $fc_socials as $fc_label => list( $fc_url, $fc_file, $fc_w, $fc_h ) ) : ?>
				<li>
					<a class="site-footer__circle site-footer__circle--social" href="<?php echo esc_url( $fc_url ); ?>" aria-label="<?php echo esc_attr( $fc_label ); ?>">
						<img src="<?php echo esc_url( fc_img( $fc_file ) ); ?>" width="<?php echo esc_attr( $fc_w ); ?>" height="<?php echo esc_attr( $fc_h ); ?>" alt="">
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
