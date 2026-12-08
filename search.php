<?php
/**
 * Core search results (?s=): pelatihan as cards, everything else as a list.
 *
 * @package fresh-consultant-theme
 */

get_header();

$fc_types   = wp_list_pluck( $wp_query->posts, 'post_type' );
$fc_current = max( 1, (int) get_query_var( 'paged' ) );
$fc_total   = (int) $wp_query->max_num_pages;
?>
<div class="section">
	<div class="container">
		<h1>
			<?php
			/* translators: %s: search query. */
			printf( esc_html__( 'Hasil pencarian untuk "%s"', 'fresh-consultant-theme' ), esc_html( get_search_query( false ) ) );
			?>
		</h1>
		<p>
			<?php
			/* translators: %d: number of results. */
			printf( esc_html( _n( '%d hasil ditemukan', '%d hasil ditemukan', (int) $wp_query->found_posts, 'fresh-consultant-theme' ) ), (int) $wp_query->found_posts );
			?>
		</p>

		<?php if ( ! have_posts() ) : ?>
			<div class="search-group">
				<p><?php esc_html_e( 'Tidak ada hasil yang cocok. Coba kata kunci lain.', 'fresh-consultant-theme' ); ?></p>
				<?php get_search_form(); ?>
				<p><a href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat semua pelatihan', 'fresh-consultant-theme' ); ?></a></p>
			</div>
		<?php endif; ?>

		<?php if ( in_array( 'pelatihan', $fc_types, true ) ) : ?>
			<section class="search-group">
				<h2 class="section__title"><?php esc_html_e( 'Pelatihan', 'fresh-consultant-theme' ); ?></h2>
				<div class="card-grid">
					<?php
					while ( have_posts() ) :
						the_post();
						if ( 'pelatihan' === get_post_type() ) {
							get_template_part( 'template-parts/card', 'pelatihan' );
						}
					endwhile;
					rewind_posts();
					?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( array_diff( $fc_types, array( 'pelatihan' ) ) ) : ?>
			<section class="search-group">
				<h2 class="section__title"><?php esc_html_e( 'Halaman & Artikel', 'fresh-consultant-theme' ); ?></h2>
				<ul class="search-result">
					<?php
					while ( have_posts() ) :
						the_post();
						if ( 'pelatihan' === get_post_type() ) {
							continue;
						}
						?>
						<li class="search-result__item">
							<h3 class="search-result__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="search-result__excerpt"><?php the_excerpt(); ?></div>
						</li>
					<?php endwhile; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php if ( $fc_total > 1 ) : ?>
			<?php
			$fc_arrow = static function ( $page, $rel, $icon, $label ) use ( $fc_total ) {
				if ( $page < 1 || $page > $fc_total ) {
					printf( '<span class="pagination__link pagination__link--arrow pagination__link--disabled" aria-hidden="true">%s</span>', fc_icon( $icon ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					return;
				}
				printf( '<a class="pagination__link pagination__link--arrow" href="%s" rel="%s" aria-label="%s">%s</a>', esc_url( get_pagenum_link( $page, false ) ), esc_attr( $rel ), esc_attr( $label ), fc_icon( $icon ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			};
			// Five numbers around the current page.
			$fc_first = max( 1, min( $fc_current - 2, $fc_total - 4 ) );
			?>
			<nav class="pagination" aria-label="<?php esc_attr_e( 'Halaman hasil pencarian', 'fresh-consultant-theme' ); ?>">
				<?php $fc_arrow( $fc_current - 1, 'prev', 'chevron-left', __( 'Halaman sebelumnya', 'fresh-consultant-theme' ) ); ?>
				<?php for ( $fc_page = $fc_first; $fc_page <= min( $fc_total, $fc_first + 4 ); $fc_page++ ) : ?>
					<a class="pagination__link" href="<?php echo esc_url( get_pagenum_link( $fc_page, false ) ); ?>"<?php echo $fc_page === $fc_current ? ' aria-current="page"' : ''; ?>><?php echo (int) $fc_page; ?></a>
				<?php endfor; ?>
				<?php $fc_arrow( $fc_current + 1, 'next', 'chevron-right', __( 'Halaman berikutnya', 'fresh-consultant-theme' ) ); ?>
			</nav>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
