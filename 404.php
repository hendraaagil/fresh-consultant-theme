<?php
/**
 * Not found.
 *
 * @package fresh-consultant-theme
 */

get_header();
?>
<div class="section">
	<div class="container not-found">
		<p class="not-found__code" aria-hidden="true">404</p>
		<h1><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant-theme' ); ?></h1>
		<p><?php esc_html_e( 'Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.', 'fresh-consultant-theme' ); ?></p>
		<?php get_search_form(); ?>
		<div class="not-found__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant-theme' ); ?></a>
			<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Pelatihan', 'fresh-consultant-theme' ); ?></a>
		</div>
	</div>
</div>
<?php
get_footer();
