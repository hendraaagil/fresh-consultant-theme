<?php
/**
 * Site search (get_search_form()). The pill input look is borrowed from filter-bar (archive.css).
 *
 * @package fresh-consultant-theme
 */

$fc_input_id = wp_unique_id( 'search-form-' );
?>
<form class="search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="search-form__label" for="<?php echo esc_attr( $fc_input_id ); ?>"><?php esc_html_e( 'Cari di situs', 'fresh-consultant-theme' ); ?></label>
	<div class="search-form__field filter-bar__search">
		<?php echo fc_icon( 'search', 'filter-bar__search-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<input class="filter-bar__input" type="search" id="<?php echo esc_attr( $fc_input_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query( false ) ); ?>" placeholder="<?php esc_attr_e( 'Ketik kata kunci...', 'fresh-consultant-theme' ); ?>">
	</div>
	<button class="btn btn--primary filter-bar__submit" type="submit"><?php echo esc_html_x( 'Cari', 'search button', 'fresh-consultant-theme' ); ?></button>
</form>
