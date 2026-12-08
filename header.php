<?php
/**
 * Document head and site header. Opens <main>, closed in footer.php.
 *
 * @package fresh-consultant-theme
 */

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
<a class="skip-link" href="#main">Langsung ke konten</a>
<header class="site-header<?php echo in_array( 'has-hero', get_body_class(), true ) ? ' site-header--overlay' : ''; ?>">
	<div class="site-header__inner container">
		<a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img class="site-header__logo-img site-header__logo-img--color" src="<?php echo esc_url( fc_img( 'logo.png' ) ); ?>" width="126" height="64" alt="Fresh Consultant">
			<img class="site-header__logo-img site-header__logo-img--white" src="<?php echo esc_url( fc_img( 'logo-white.png' ) ); ?>" width="126" height="64" alt="Fresh Consultant">
		</a>
		<button type="button" class="site-header__burger" aria-expanded="false" aria-controls="fc-menu" aria-label="Menu">
			<span class="site-header__burger-bars"></span>
		</button>
		<nav class="site-header__menu" id="fc-menu" aria-label="Menu utama">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'bem'            => 'nav',
					'container'      => false,
					'items_wrap'     => '<ul class="nav">%3$s</ul>',
					'depth'          => 2,
					'fallback_cb'    => false,
				)
			);
			?>
			<a class="btn btn--primary btn--block site-header__panel-cta" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Hubungi Kami</a>
		</nav>
		<div class="site-header__actions">
			<button type="button" class="btn btn--icon site-header__search" popovertarget="fc-search" aria-label="Cari pelatihan">
				<?php echo fc_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<a class="btn btn--primary site-header__cta" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>">Hubungi Kami</a>
		</div>
	</div>
</header>
<div class="search-popover" id="fc-search" popover>
	<form class="search-popover__form" role="search" method="get" action="<?php echo esc_url( home_url( '/pelatihan/' ) ); ?>">
		<input class="search-popover__input" type="search" name="q" placeholder="Cari pelatihan atau kompetensi..." aria-label="Cari pelatihan atau kompetensi" autofocus>
		<button class="btn btn--primary" type="submit">Cari</button>
	</form>
</div>
<main id="main">
