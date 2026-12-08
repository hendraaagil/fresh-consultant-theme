<?php
/**
 * Training card for the current post in the loop (list, related).
 *
 * @package fresh-consultant-theme
 */

$fc_id     = get_the_ID();
// The badge has the width of the thumbnail: "Tatap Muka (Offline)" shows as "Tatap Muka".
$fc_metode = preg_replace( '/\s*\(.*\)$/', '', fc_term( $fc_id, 'metode_pelatihan' ) );
$fc_meta   = array_filter( array( fc_term( $fc_id, 'kategori_pelatihan' ), fc_term( $fc_id, 'lokasi_pelatihan' ) ) );
$fc_start  = (string) get_post_meta( $fc_id, '_fc_date_start', true );
$fc_date   = fc_date_id( $fc_start );
?>
<a class="training-card" href="<?php the_permalink(); ?>">
	<div class="training-card__media">
		<img class="training-card__img" src="<?php echo esc_url( fc_thumb_url( $fc_id, 'medium' ) ); ?>" width="100" height="100" alt="" loading="lazy" style="view-transition-name: pelatihan-<?php echo (int) $fc_id; ?>">
		<?php if ( $fc_metode ) : ?>
			<span class="training-card__badge"><?php echo esc_html( $fc_metode ); ?></span>
		<?php endif; ?>
	</div>
	<div class="training-card__body">
		<h3 class="training-card__title" style="view-transition-name: pelatihan-title-<?php echo (int) $fc_id; ?>"><?php the_title(); ?></h3>
		<?php if ( $fc_meta ) : ?>
			<p class="training-card__meta">
				<?php foreach ( $fc_meta as $fc_item ) : ?>
					<span class="training-card__term"><?php echo esc_html( $fc_item ); ?></span>
				<?php endforeach; ?>
			</p>
		<?php endif; ?>
		<?php if ( $fc_date ) : ?>
			<p class="training-card__date">
				<?php echo fc_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<time datetime="<?php echo esc_attr( $fc_start ); ?>"><?php echo esc_html( $fc_date ); ?></time>
			</p>
		<?php endif; ?>
	</div>
</a>
