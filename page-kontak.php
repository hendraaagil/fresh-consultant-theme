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
	1 => array( 'Informasi Pelatihan', 'Kebutuhan Pelatihan' ),
	2 => array( 'Kontak Person', 'Data Kontak' ),
	3 => array( 'Detail Kebutuhan', 'Detail & Kirim' ),
);
$fc_fields = fc_form_schema( 'kontak' );
?>
<div class="register">
	<div class="register__card container">
		<div class="register__panel">
			<h1 class="register__heading">Pendaftaran Pelatihan</h1>
			<p class="register__subtitle">Lengkapi data secara bertahap</p>
		</div>

		<div class="register__body">
			<h2 class="register__title">Daftarkan kebutuhan pelatihan Anda</h2>

			<?php fc_form_open( 'kontak' ); ?>
			<div class="register__progress" hidden>
				<div class="register__bars" aria-hidden="true">
					<?php foreach ( $fc_steps as $fc_number => $fc_step ) : ?>
						<span class="register__bar<?php echo 1 === $fc_number ? ' register__bar--filled' : ''; ?>"></span>
					<?php endforeach; ?>
				</div>
				<p class="register__caption" aria-live="polite" aria-atomic="true">
					<span class="register__count">Langkah 1 dari <?php echo count( $fc_steps ); ?></span>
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
				<button type="button" class="btn btn--outline register__button register__button--prev" hidden>Kembali</button>
				<button type="button" class="btn btn--primary register__button register__button--next" hidden>
					Selanjutnya
					<?php echo fc_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="submit" class="btn btn--primary register__button register__button--submit">Kirim Pendaftaran</button>
			</div>
			<?php fc_form_close(); ?>

			<a class="btn btn--outline register__back" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Kembali ke Pelatihan</a>
		</div>
	</div>
</div>
<?php
get_footer();
