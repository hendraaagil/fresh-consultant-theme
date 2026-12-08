<?php
/**
 * Kontak: 3-step training registration (Design 1.3).
 *
 * Without JS every step is shown at once; assets/js/main.js turns them into steps.
 *
 * @package fresh-consultant-theme
 */

get_header();

// step => [ title, caption ].
$fc_steps  = array(
	1 => array( __( 'Informasi Pelatihan', 'fresh-consultant-theme' ), __( 'Kebutuhan Pelatihan', 'fresh-consultant-theme' ) ),
	2 => array( __( 'Kontak Person', 'fresh-consultant-theme' ), __( 'Data Kontak', 'fresh-consultant-theme' ) ),
	3 => array( __( 'Detail Kebutuhan', 'fresh-consultant-theme' ), __( 'Detail & Kirim', 'fresh-consultant-theme' ) ),
);
$fc_fields = fc_form_schema( 'kontak' );
?>
<div class="register">
	<div class="register__card container">
		<div class="register__panel">
			<h1 class="register__heading"><?php esc_html_e( 'Pendaftaran Pelatihan', 'fresh-consultant-theme' ); ?></h1>
			<p class="register__subtitle"><?php esc_html_e( 'Lengkapi data secara bertahap', 'fresh-consultant-theme' ); ?></p>
		</div>

		<div class="register__body">
			<h2 class="register__title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'fresh-consultant-theme' ); ?></h2>

			<?php fc_form_open( 'kontak' ); ?>
			<div class="register__progress" hidden>
				<div class="register__bars" aria-hidden="true">
					<?php foreach ( $fc_steps as $fc_number => $fc_step ) : ?>
						<span class="register__bar<?php echo 1 === $fc_number ? ' register__bar--filled' : ''; ?>"></span>
					<?php endforeach; ?>
				</div>
				<p class="register__caption" aria-live="polite" aria-atomic="true">
					<span class="register__count"><?php echo esc_html( sprintf( fc_step_count_template(), 1, count( $fc_steps ) ) ); ?></span>
					<span class="register__name"><?php echo esc_html( $fc_steps[1][1] ); ?></span>
				</p>
			</div>

			<?php foreach ( $fc_steps as $fc_number => [ $fc_title, $fc_caption ] ) : ?>
				<fieldset class="register__step" data-caption="<?php echo esc_attr( $fc_caption ); ?>">
					<legend class="register__legend">
						<span class="register__step-title" tabindex="-1"><?php echo esc_html( $fc_title ); ?></span>
					</legend>
					<div class="form__grid register__fields">
						<?php
						foreach ( $fc_fields as $fc_name => $fc_definition ) {
							if ( $fc_definition['step'] === $fc_number ) {
								fc_field( 'kontak', $fc_name );
							}
						}
						?>
					</div>
				</fieldset>
			<?php endforeach; ?>

			<div class="register__actions">
				<button type="button" class="btn btn--outline register__button register__button--prev" hidden><?php esc_html_e( 'Kembali', 'fresh-consultant-theme' ); ?></button>
				<button type="button" class="btn btn--primary register__button register__button--next" hidden>
					<?php esc_html_e( 'Selanjutnya', 'fresh-consultant-theme' ); ?>
					<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="submit" class="btn btn--primary register__button register__button--submit"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant-theme' ); ?></button>
			</div>
			<?php fc_form_close(); ?>

			<a class="btn btn--outline register__back" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Kembali ke Pelatihan', 'fresh-consultant-theme' ); ?></a>
		</div>
	</div>
</div>
<?php
get_footer();
