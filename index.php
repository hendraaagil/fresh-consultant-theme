<?php
/**
 * Generic fallback for lists and any view without its own template.
 *
 * @package fresh-consultant-theme
 */

get_header();
?>
<div class="section">
	<div class="container prose">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article>
					<?php if ( is_singular() ) : ?>
						<h1><?php the_title(); ?></h1>
						<?php the_content(); ?>
					<?php else : ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					<?php endif; ?>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<h1><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant-theme' ); ?></h1>
			<p><?php esc_html_e( 'Konten yang Anda cari belum tersedia.', 'fresh-consultant-theme' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
