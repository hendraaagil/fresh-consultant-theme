<?php
/**
 * Theme setup, assets and shared helpers.
 *
 * @package fresh-consultant-theme
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'pelatihan', 'forms', 'seed' ) as $fc_inc ) {
	if ( file_exists( __DIR__ . "/inc/{$fc_inc}.php" ) ) {
		require __DIR__ . "/inc/{$fc_inc}.php";
	}
}

function fc_setup() {
	load_theme_textdomain( 'fresh-consultant-theme', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Menu Utama', 'fresh-consultant-theme' ),
			'footer'  => __( 'Menu Footer', 'fresh-consultant-theme' ),
		)
	);
}
add_action( 'after_setup_theme', 'fc_setup' );

function fc_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	// Version must be null: a ?ver= arg would collapse the repeated `family` parameters.
	wp_enqueue_style( 'fc-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@500;600;700&display=swap', array(), null );

	// style.css only holds the theme header and is not enqueued. Each file depends on the previous one: order matters.
	$styles = array( 'base', 'layout', 'components', 'motion' );
	// 404/search come first: a search can also be a post type archive. searchform.php uses filter-bar from archive.css.
	if ( is_404() || is_search() ) {
		array_push( $styles, 'archive', 'utility-pages' );
	} elseif ( is_post_type_archive( 'pelatihan' ) ) {
		$styles[] = 'archive';
	} elseif ( is_singular( 'pelatihan' ) ) {
		$styles[] = 'single-pelatihan';
	} elseif ( is_page( 'kontak' ) ) {
		$styles[] = 'kontak';
	}
	$previous = 'fc-fonts';
	foreach ( $styles as $name ) {
		$path = "/assets/css/{$name}.css";
		wp_enqueue_style( "fc-{$name}", $uri . $path, array( $previous ), (string) filemtime( $dir . $path ) );
		$previous = "fc-{$name}";
	}

	wp_enqueue_script(
		'fc-main',
		$uri . '/assets/js/main.js',
		array(),
		(string) filemtime( $dir . '/assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => false,
		)
	);
	wp_add_inline_script( 'fc-main', fc_transition_script(), 'before' );
	wp_localize_script(
		'fc-main',
		'fcData',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			// Field messages and step captions are per element, so templates print them as data attributes.
			'i18n'    => array(
				'network'   => fc_form_message( 'network' ),
				'stepCount' => fc_step_count_template(),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'fc_assets' );

/**
 * Printed parser-blocking in <head>, not part of main.js: `pagereveal` fires at the first
 * rendering opportunity, which can come before deferred scripts run.
 */
function fc_transition_script() {
	return <<<'JS'
/*
 * training-card: during a page transition only the thumbnail and title of the card
 * being opened (or returned from) keep their view-transition-name. A named element is
 * lifted out of the page, which would cover the badge and leave it behind the slide.
 */
(() => {
  'use strict';

  const keepOnly = (url) => {
    document.querySelectorAll('.training-card__img, .training-card__title').forEach((el) => {
      el.dataset.transitionName ||= el.style.viewTransitionName;
      const paired = el.closest('a').href === url?.split('#')[0];
      el.style.viewTransitionName = paired ? el.dataset.transitionName : 'none';
    });
  };

  window.addEventListener('pageswap', (event) => {
    if (event.viewTransition) keepOnly(event.activation?.entry.url);
  });
  window.addEventListener('pagereveal', (event) => {
    if (event.viewTransition) keepOnly(window.navigation?.activation?.from?.url);
  });
})();
JS;
}

/*
 * Hold the first frame until the whole page content is parsed, or the transition can miss the
 * paired card. The target is a marker after <main>: Chrome unblocks on a target's start tag.
 */
function fc_transition_expect() {
	echo '<link rel="expect" href="#fc-parsed" blocking="render" media="(prefers-reduced-motion: no-preference)">' . "\n";
}
add_action( 'wp_head', 'fc_transition_expect' );

function fc_transition_marker() {
	echo '<span id="fc-parsed" hidden></span>' . "\n";
}
add_action( 'wp_footer', 'fc_transition_marker', 1 );

function fc_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'fc_resource_hints', 10, 2 );

/**
 * Inline SVG icon (24px grid, stroke follows the text color). Decorative: label the parent control.
 *
 * @param string $name  Icon name.
 * @param string $class Extra class(es).
 * @return string Safe SVG markup, or '' for an unknown name.
 */
function fc_icon( $name, $class = '' ) {
	$paths = array(
		'search'        => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'calendar'      => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4M16 3v4M3 10h18"/>',
		'map-pin'       => '<path d="M19 10c0 5-7 11-7 11s-7-6-7-11a7 7 0 0 1 14 0Z"/><circle cx="12" cy="10" r="2.5"/>',
		'book'          => '<path d="M5 19.5v-15A1.5 1.5 0 0 1 6.5 3H19v18H6.5a1.5 1.5 0 0 1 0-3H19"/>',
		'badge-check'   => '<path d="M21 12a9 9 0 1 1-5-8"/><path d="m8 11 4 4 9-9"/>',
		'menu'          => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'x'             => '<path d="M6 6l12 12M18 6 6 18"/>',
		'alert'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v6M12 17h.01"/>',
		'check'         => '<path d="m5 12 5 5 9-10"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="%s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%s</svg>',
		esc_attr( trim( 'icon ' . $class ) ),
		$paths[ $name ]
	);
}

/**
 * URL of a file in assets/img/. Escape with esc_url() on output.
 *
 * @param string $file File name.
 * @return string
 */
function fc_img( $file ) {
	return get_template_directory_uri() . '/assets/img/' . $file;
}

/**
 * Indonesian date or date range, e.g. "2 - 4 September 2026".
 *
 * @param string $start Y-m-d.
 * @param string $end   Optional Y-m-d.
 * @return string Plain text; '' when $start is not a valid date.
 */
function fc_date_id( $start, $end = '' ) {
	$months = array(
		1 => __( 'Januari', 'fresh-consultant-theme' ),
		__( 'Februari', 'fresh-consultant-theme' ),
		__( 'Maret', 'fresh-consultant-theme' ),
		__( 'April', 'fresh-consultant-theme' ),
		__( 'Mei', 'fresh-consultant-theme' ),
		__( 'Juni', 'fresh-consultant-theme' ),
		__( 'Juli', 'fresh-consultant-theme' ),
		__( 'Agustus', 'fresh-consultant-theme' ),
		__( 'September', 'fresh-consultant-theme' ),
		__( 'Oktober', 'fresh-consultant-theme' ),
		__( 'November', 'fresh-consultant-theme' ),
		__( 'Desember', 'fresh-consultant-theme' ),
	);
	$parse  = static function ( $value ) {
		$date = DateTimeImmutable::createFromFormat( '!Y-m-d', (string) $value );
		return $date && $date->format( 'Y-m-d' ) === $value ? $date : null;
	};
	$full   = static fn( $date ) => $date->format( 'j ' ) . $months[ (int) $date->format( 'n' ) ] . $date->format( ' Y' );

	$from = $parse( $start );
	if ( ! $from ) {
		return '';
	}

	$to = $parse( $end );
	if ( ! $to || $to <= $from ) {
		return $full( $from );
	}

	if ( $from->format( 'Y-m' ) === $to->format( 'Y-m' ) ) {
		$head = $from->format( 'j' );
	} elseif ( $from->format( 'Y' ) === $to->format( 'Y' ) ) {
		$head = $from->format( 'j ' ) . $months[ (int) $from->format( 'n' ) ];
	} else {
		$head = $full( $from );
	}

	return $head . ' - ' . $full( $to );
}

/** Transparent header over the hero (site-header--overlay). */
function fc_body_class( $classes ) {
	// A pelatihan search is also a post type archive, but renders search.php without a hero.
	if ( is_post_type_archive( 'pelatihan' ) && ! is_search() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
}
add_filter( 'body_class', 'fc_body_class' );

/*
 * Menu markup as BEM. Only menus that pass a `bem` => '<block>' argument to
 * wp_nav_menu() are touched.
 */
function fc_nav_item_class( $classes, $item, $args, $depth ) {
	if ( empty( $args->bem ) ) {
		return $classes;
	}
	$base = $args->bem . ( $depth ? '__subitem' : '__item' );
	$bem  = array( $base );
	if ( in_array( 'menu-item-has-children', $classes, true ) ) {
		$bem[] = $base . '--has-children';
	}
	return $bem;
}
add_filter( 'nav_menu_css_class', 'fc_nav_item_class', 10, 4 );

function fc_nav_item_id( $id, $item, $args ) {
	return empty( $args->bem ) ? $id : '';
}
add_filter( 'nav_menu_item_id', 'fc_nav_item_id', 10, 3 );

function fc_nav_link_attributes( $atts, $item, $args, $depth ) {
	if ( empty( $args->bem ) ) {
		return $atts;
	}
	$base    = $args->bem . ( $depth ? '__sublink' : '__link' );
	$current = $item->current || $item->current_item_ancestor;
	// Core marks every anchor into the current page as current, so submenu anchors never are.
	if ( $depth && str_contains( $item->url, '#' ) ) {
		$current = false;
		unset( $atts['aria-current'] );
	}
	$atts['class'] = $base . ( $current ? " {$base}--current" : '' );
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'fc_nav_link_attributes', 10, 4 );

function fc_nav_submenu_class( $classes, $args ) {
	return empty( $args->bem ) ? $classes : array( $args->bem . '__submenu' );
}
add_filter( 'nav_menu_submenu_css_class', 'fc_nav_submenu_class', 10, 2 );

/** Submenu toggle button, placed between the link and its submenu. */
function fc_nav_toggle( $output, $item, $depth, $args ) {
	if ( empty( $args->bem ) || ! in_array( 'menu-item-has-children', (array) $item->classes, true ) || 1 === (int) $args->depth ) {
		return $output;
	}
	return $output . sprintf(
		'<button type="button" class="%s" aria-expanded="false" aria-label="%s">%s</button>',
		esc_attr( $args->bem . '__toggle' ),
		/* translators: %s: menu item title. */
		esc_attr( sprintf( __( 'Submenu %s', 'fresh-consultant-theme' ), wp_strip_all_tags( $item->title ) ) ),
		fc_icon( 'chevron-down' )
	);
}
add_filter( 'walker_nav_menu_start_el', 'fc_nav_toggle', 10, 4 );
