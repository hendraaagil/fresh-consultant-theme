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
		<h1>Halaman tidak ditemukan</h1>
		<p>Alamat yang Anda buka tidak tersedia atau sudah dipindahkan.</p>
		<?php get_search_form(); ?>
		<div class="not-found__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">Kembali ke Beranda</a>
			<a class="btn btn--outline" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Lihat Pelatihan</a>
		</div>
	</div>
</div>
<?php
get_footer();
