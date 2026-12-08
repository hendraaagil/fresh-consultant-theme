<?php
/**
 * Pelatihan list (Design 1.1). Each section runs its own query; the main query is not used.
 *
 * @package fresh-consultant-theme
 */

$fc_filters = fc_pelatihan_filters();
$fc_archive = get_post_type_archive_link( 'pelatihan' );

// name => [ chip label, options (value => label) ].
$fc_selects = array(
	'kategori'    => array( __( 'Kategori', 'fresh-consultant-theme' ), array() ),
	'metode'      => array( __( 'Metode', 'fresh-consultant-theme' ), array() ),
	'sertifikasi' => array(
		__( 'Sertifikasi', 'fresh-consultant-theme' ),
		array(
			''                => _x( 'Semua', 'filter option', 'fresh-consultant-theme' ),
			'sertifikasi'     => __( 'Sertifikasi', 'fresh-consultant-theme' ),
			'non-sertifikasi' => __( 'Non Sertifikasi', 'fresh-consultant-theme' ),
		),
	),
	'lokasi'      => array( __( 'Lokasi', 'fresh-consultant-theme' ), array() ),
	'urutkan'     => array(
		__( 'Urutkan', 'fresh-consultant-theme' ),
		array(
			''        => _x( 'Terbaru', 'sort option', 'fresh-consultant-theme' ),
			'tanggal' => __( 'Tanggal terdekat', 'fresh-consultant-theme' ),
			'judul'   => __( 'Judul A–Z', 'fresh-consultant-theme' ),
		),
	),
);
foreach ( array( 'kategori', 'metode', 'lokasi' ) as $fc_name ) {
	$fc_terms                  = get_terms( array( 'taxonomy' => "{$fc_name}_pelatihan" ) );
	$fc_selects[ $fc_name ][1] = array( '' => _x( 'Semua', 'filter option', 'fresh-consultant-theme' ) ) + ( is_array( $fc_terms ) ? wp_list_pluck( $fc_terms, 'name', 'slug' ) : array() );
}

// anchor => [ title, is sertifikasi, page param, modifier ].
$fc_sections = array(
	'sertifikasi'     => array( __( 'Sertifikasi', 'fresh-consultant-theme' ), true, 'hal_s', 'section--surface' ),
	'non-sertifikasi' => array( __( 'Non Sertifikasi', 'fresh-consultant-theme' ), false, 'hal_n', 'section--tint' ),
);
if ( isset( $fc_sections[ $fc_filters['sertifikasi'] ] ) ) {
	$fc_sections = array( $fc_filters['sertifikasi'] => $fc_sections[ $fc_filters['sertifikasi'] ] );
}

// Both queries run up front: each pagination link carries the other section's page.
$fc_queries = array();
$fc_pages   = array();
foreach ( $fc_sections as $fc_anchor => [ , $fc_is_cert, $fc_param ] ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- page number only.
	$fc_queries[ $fc_anchor ] = fc_pelatihan_query( $fc_is_cert, isset( $_GET[ $fc_param ] ) ? absint( $_GET[ $fc_param ] ) : 1 );
	$fc_pages[ $fc_param ]    = (int) $fc_queries[ $fc_anchor ]->get( 'paged' );
}

get_header();
?>
<div class="page-hero">
	<img class="page-hero__img" src="<?php echo esc_url( fc_img( 'hero-pelatihan.jpg' ) ); ?>" width="2880" height="1300" alt="" fetchpriority="high">
	<div class="container">
		<p class="page-hero__eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant-theme' ); ?></p>
		<h1 class="page-hero__title"><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant-theme' ); ?></h1>
	</div>
</div>

<div class="filter-bar">
	<form class="filter-bar__form container" role="search" method="get" action="<?php echo esc_url( $fc_archive ); ?>">
		<div class="filter-bar__search">
			<?php echo fc_icon( 'search', 'filter-bar__search-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<input class="filter-bar__input" type="search" name="q" value="<?php echo esc_attr( $fc_filters['q'] ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant-theme' ); ?>" aria-label="<?php esc_attr_e( 'Cari pelatihan atau kompetensi', 'fresh-consultant-theme' ); ?>">
		</div>
		<button class="btn btn--primary filter-bar__submit" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant-theme' ); ?></button>
		<div class="filter-bar__chips">
			<?php foreach ( $fc_selects as $fc_name => [ $fc_label, $fc_options ] ) : ?>
				<?php $fc_value = isset( $fc_options[ $fc_filters[ $fc_name ] ] ) ? $fc_filters[ $fc_name ] : ''; ?>
				<div class="filter-bar__chip">
					<select class="filter-bar__select<?php echo '' === $fc_value ? '' : ' filter-bar__select--active'; ?>" name="<?php echo esc_attr( $fc_name ); ?>" aria-label="<?php echo esc_attr( $fc_label ); ?>">
						<?php // Hidden placeholder: names the chip while nothing is chosen. ?>
						<option value="" hidden<?php selected( $fc_value, '' ); ?>><?php echo esc_html( $fc_label ); ?></option>
						<?php foreach ( $fc_options as $fc_option => $fc_text ) : ?>
							<option value="<?php echo esc_attr( $fc_option ); ?>"<?php echo '' !== $fc_value ? selected( $fc_value, (string) $fc_option, false ) : ''; ?>><?php echo esc_html( $fc_text ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php echo fc_icon( 'chevron-down', 'filter-bar__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endforeach; ?>
		</div>
	</form>
</div>

<?php foreach ( $fc_sections as $fc_anchor => [ $fc_title, , $fc_param, $fc_modifier ] ) : ?>
	<?php
	$fc_query   = $fc_queries[ $fc_anchor ];
	$fc_current = $fc_pages[ $fc_param ];
	$fc_total   = (int) $fc_query->max_num_pages;
	$fc_url     = static function ( $page ) use ( $fc_archive, $fc_filters, $fc_pages, $fc_param, $fc_anchor ) {
		$args = array_merge( $fc_filters, $fc_pages, array( $fc_param => $page ) );
		// Drop empty filters and first pages.
		$args = array_filter( $args, static fn( $value ) => '' !== $value && 1 !== $value );
		return add_query_arg( rawurlencode_deep( $args ), $fc_archive ) . '#' . $fc_anchor;
	};
	?>
	<section class="section section--roomy <?php echo esc_attr( $fc_modifier ); ?>" id="<?php echo esc_attr( $fc_anchor ); ?>" aria-labelledby="<?php echo esc_attr( $fc_anchor ); ?>-title">
		<div class="container">
			<h2 class="section__title" id="<?php echo esc_attr( $fc_anchor ); ?>-title"><?php echo esc_html( $fc_title ); ?></h2>

			<?php if ( $fc_query->have_posts() ) : ?>
				<div class="card-grid">
					<?php
					while ( $fc_query->have_posts() ) :
						$fc_query->the_post();
						get_template_part( 'template-parts/card', 'pelatihan' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php else : ?>
				<p><?php esc_html_e( 'Belum ada pelatihan yang sesuai filter.', 'fresh-consultant-theme' ); ?> <a href="<?php echo esc_url( $fc_archive ); ?>"><?php esc_html_e( 'Reset filter', 'fresh-consultant-theme' ); ?></a></p>
			<?php endif; ?>

			<?php if ( $fc_total > 1 ) : ?>
				<?php
				// Five numbers around the current page.
				$fc_first = max( 1, min( $fc_current - 2, $fc_total - 4 ) );
				$fc_arrows = array(
					'prev' => array( $fc_current - 1, 'chevron-left', __( 'Halaman sebelumnya', 'fresh-consultant-theme' ) ),
					'next' => array( $fc_current + 1, 'chevron-right', __( 'Halaman berikutnya', 'fresh-consultant-theme' ) ),
				);
				$fc_arrow  = static function ( $key ) use ( $fc_arrows, $fc_total, $fc_url ) {
					[ $page, $icon, $label ] = $fc_arrows[ $key ];
					if ( $page < 1 || $page > $fc_total ) {
						printf( '<span class="pagination__link pagination__link--arrow pagination__link--disabled" aria-hidden="true">%s</span>', fc_icon( $icon ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						return;
					}
					printf( '<a class="pagination__link pagination__link--arrow" href="%s" rel="%s" aria-label="%s">%s</a>', esc_url( $fc_url( $page ) ), esc_attr( $key ), esc_attr( $label ), fc_icon( $icon ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				};
				?>
				<?php /* translators: %s: section title. */ ?>
				<nav class="pagination" aria-label="<?php echo esc_attr( sprintf( __( 'Halaman %s', 'fresh-consultant-theme' ), $fc_title ) ); ?>">
					<?php $fc_arrow( 'prev' ); ?>
					<?php for ( $fc_page = $fc_first; $fc_page <= min( $fc_total, $fc_first + 4 ); $fc_page++ ) : ?>
						<a class="pagination__link" href="<?php echo esc_url( $fc_url( $fc_page ) ); ?>"<?php echo $fc_page === $fc_current ? ' aria-current="page"' : ''; ?>><?php echo (int) $fc_page; ?></a>
					<?php endfor; ?>
					<?php $fc_arrow( 'next' ); ?>
				</nav>
			<?php endif; ?>
		</div>
	</section>
<?php endforeach; ?>
<?php
get_footer();
