<?php
/**
 * Pelatihan detail (Design 1.2).
 *
 * @package fresh-consultant-theme
 */

get_header();

while ( have_posts() ) :
	the_post();

	$fc_id      = get_the_ID();
	$fc_note    = (string) get_post_meta( $fc_id, '_fc_cert_note', true );
	$fc_info    = array_filter(
		array(
			'calendar' => fc_date_id( get_post_meta( $fc_id, '_fc_date_start', true ), get_post_meta( $fc_id, '_fc_date_end', true ) ),
			'book'     => fc_term( $fc_id, 'metode_pelatihan' ),
			'map-pin'  => fc_term( $fc_id, 'lokasi_pelatihan' ),
		)
	);
	$fc_modules  = fc_modules( $fc_id );
	$fc_lists    = array(
		// anchor => [ title, items ].
		'persyaratan'     => array( __( 'Persyaratan Peserta', 'fresh-consultant-theme' ), fc_lines( $fc_id, '_fc_requirements' ) ),
		'fasilitas'       => array( __( 'Fasilitas', 'fresh-consultant-theme' ), fc_lines( $fc_id, '_fc_facilities' ) ),
		'training-method' => array( __( 'Training Method', 'fresh-consultant-theme' ), fc_lines( $fc_id, '_fc_methods' ) ),
	);
	$fc_schedule = fc_schedule( $fc_id );

	// anchor => label; empty sections get no tab.
	$fc_tabs = array_filter(
		array(
			'overview'        => '' === trim( get_the_content() ) ? '' : __( 'Overview', 'fresh-consultant-theme' ),
			'kurikulum'       => $fc_modules ? __( 'Kurikulum', 'fresh-consultant-theme' ) : '',
			'persyaratan'     => $fc_lists['persyaratan'][1] ? __( 'Persyaratan', 'fresh-consultant-theme' ) : '',
			'fasilitas'       => $fc_lists['fasilitas'][1] ? __( 'Fasilitas', 'fresh-consultant-theme' ) : '',
			'training-method' => $fc_lists['training-method'][1] ? __( 'Training Method', 'fresh-consultant-theme' ) : '',
			'jadwal'          => $fc_schedule ? __( 'Jadwal', 'fresh-consultant-theme' ) : '',
		)
	);
	?>
	<div class="training-hero">
		<div class="training-hero__inner container">
			<div class="training-hero__body">
				<h1 class="training-hero__title" style="view-transition-name: pelatihan-title-<?php echo (int) $fc_id; ?>"><?php the_title(); ?></h1>
				<?php if ( $fc_note ) : ?>
					<p class="training-hero__note">
						<?php echo fc_icon( 'badge-check', 'training-hero__note-icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php echo esc_html( $fc_note ); ?>
					</p>
				<?php endif; ?>
				<a class="btn btn--primary training-hero__cta" href="#daftar"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant-theme' ); ?></a>
			</div>
			<img class="training-hero__img" src="<?php echo esc_url( fc_thumb_url( $fc_id ) ); ?>" width="960" height="700" alt="" fetchpriority="high" style="view-transition-name: pelatihan-<?php echo (int) $fc_id; ?>">
		</div>
	</div>

	<?php if ( $fc_info ) : ?>
		<div class="info-bar">
			<ul class="info-bar__list container">
				<?php foreach ( $fc_info as $fc_icon_name => $fc_text ) : ?>
					<li class="info-bar__item">
						<?php echo fc_icon( $fc_icon_name, 'info-bar__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $fc_text ); ?></span>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<div class="training-layout">
		<?php if ( $fc_tabs ) : ?>
			<nav class="tabs" aria-label="<?php esc_attr_e( 'Bagian halaman', 'fresh-consultant-theme' ); ?>">
				<div class="tabs__inner container">
					<ul class="tabs__list">
						<?php foreach ( $fc_tabs as $fc_anchor => $fc_label ) : ?>
							<li><a class="tabs__link" href="#<?php echo esc_attr( $fc_anchor ); ?>"<?php echo array_key_first( $fc_tabs ) === $fc_anchor ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $fc_label ); ?></a></li>
						<?php endforeach; ?>
						<li class="tabs__indicator" aria-hidden="true"></li>
					</ul>
				</div>
			</nav>
		<?php endif; ?>

		<div class="training-layout__grid container">
			<div class="training-layout__main">
				<?php if ( isset( $fc_tabs['overview'] ) ) : ?>
					<section class="content-section" id="overview" aria-labelledby="overview-title">
						<h2 class="content-section__title content-section__title--tight" id="overview-title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant-theme' ); ?></h2>
						<div class="prose"><?php the_content(); ?></div>
					</section>
				<?php endif; ?>

				<?php if ( $fc_modules ) : ?>
					<section class="content-section" id="kurikulum" aria-labelledby="kurikulum-title">
						<h2 class="content-section__title" id="kurikulum-title"><?php esc_html_e( 'Modul yang Dipelajari', 'fresh-consultant-theme' ); ?></h2>
						<?php foreach ( $fc_modules as $fc_group ) : ?>
							<details class="accordion" open>
								<summary class="accordion__summary">
									<h3 class="accordion__title"><?php echo esc_html( $fc_group['title'] ); ?></h3>
									<?php echo fc_icon( 'chevron-down', 'accordion__chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</summary>
								<ul class="check-list">
									<?php foreach ( $fc_group['items'] as $fc_item ) : ?>
										<li class="check-list__item">
											<?php echo fc_icon( 'badge-check', 'check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											<span><?php echo esc_html( $fc_item ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</details>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>

				<?php foreach ( $fc_lists as $fc_anchor => [ $fc_title, $fc_items ] ) : ?>
					<?php if ( $fc_items ) : ?>
						<section class="content-section" id="<?php echo esc_attr( $fc_anchor ); ?>" aria-labelledby="<?php echo esc_attr( $fc_anchor ); ?>-title">
							<h2 class="content-section__title" id="<?php echo esc_attr( $fc_anchor ); ?>-title"><?php echo esc_html( $fc_title ); ?></h2>
							<ul class="check-list check-list--card">
								<?php foreach ( $fc_items as $fc_item ) : ?>
									<li class="check-list__item">
										<?php echo fc_icon( 'badge-check', 'check-list__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										<span><?php echo esc_html( $fc_item ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</section>
					<?php endif; ?>
				<?php endforeach; ?>

				<?php if ( $fc_schedule ) : ?>
					<section class="content-section" id="jadwal" aria-labelledby="jadwal-title">
						<h2 class="content-section__title" id="jadwal-title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant-theme' ); ?></h2>
						<?php // Explicit roles: the stacked mobile layout changes `display`, which can drop table semantics. ?>
						<table class="schedule-table" role="table" aria-labelledby="jadwal-title">
							<thead class="schedule-table__head" role="rowgroup">
								<tr role="row">
									<th class="schedule-table__heading" role="columnheader" scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant-theme' ); ?></th>
									<th class="schedule-table__heading" role="columnheader" scope="col"><?php esc_html_e( 'Tempat', 'fresh-consultant-theme' ); ?></th>
									<th class="schedule-table__heading" role="columnheader" scope="col"><?php esc_html_e( 'Kota', 'fresh-consultant-theme' ); ?></th>
								</tr>
							</thead>
							<tbody class="schedule-table__body" role="rowgroup">
								<?php foreach ( $fc_schedule as $fc_row ) : ?>
									<tr class="schedule-table__row" role="row">
										<td class="schedule-table__cell schedule-table__cell--date" role="cell" data-label="<?php esc_attr_e( 'Tanggal', 'fresh-consultant-theme' ); ?>"><?php echo esc_html( $fc_row['tanggal'] ); ?></td>
										<td class="schedule-table__cell" role="cell" data-label="<?php esc_attr_e( 'Tempat', 'fresh-consultant-theme' ); ?>"><?php echo esc_html( $fc_row['tempat'] ); ?></td>
										<td class="schedule-table__cell" role="cell" data-label="<?php esc_attr_e( 'Kota', 'fresh-consultant-theme' ); ?>"><?php echo esc_html( $fc_row['kota'] ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</section>
				<?php endif; ?>
			</div>

			<aside class="training-layout__aside" id="daftar" aria-label="<?php esc_attr_e( 'Formulir pendaftaran', 'fresh-consultant-theme' ); ?>">
				<div class="form-card training-layout__card">
					<?php
					fc_form_open( 'detail', array( 'pelatihan_id' => $fc_id ) );
					foreach ( array_keys( fc_form_schema( 'detail' ) ) as $fc_name ) {
						fc_field( 'detail', $fc_name, array( 'value' => 'judul' === $fc_name ? get_the_title() : '' ) );
					}
					?>
					<button type="submit" class="btn btn--primary btn--block training-layout__submit"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant-theme' ); ?></button>
					<?php fc_form_close(); ?>
				</div>
			</aside>
		</div>
	</div>

	<?php
	// Same kategori first, topped up with the latest trainings.
	$fc_query_args = array(
		'post_type'   => 'pelatihan',
		'numberposts' => 3,
		'exclude'     => array( $fc_id ),
	);
	$fc_related    = array();
	$fc_terms      = get_the_terms( $fc_id, 'kategori_pelatihan' );
	if ( is_array( $fc_terms ) ) {
		$fc_related = get_posts(
			$fc_query_args + array(
				'tax_query' => array(
					array(
						'taxonomy' => 'kategori_pelatihan',
						'terms'    => wp_list_pluck( $fc_terms, 'term_id' ),
					),
				),
			)
		);
	}
	if ( count( $fc_related ) < 3 ) {
		$fc_query_args['exclude'] = array_merge( array( $fc_id ), wp_list_pluck( $fc_related, 'ID' ) );
		$fc_related               = array_slice( array_merge( $fc_related, get_posts( $fc_query_args ) ), 0, 3 );
	}
	?>
	<?php if ( $fc_related ) : ?>
		<section class="section section--roomy" aria-labelledby="related-title">
			<div class="container">
				<h2 class="section__title" id="related-title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant-theme' ); ?></h2>
				<div class="card-grid">
					<?php
					foreach ( $fc_related as $post ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride -- reset below.
						setup_postdata( $post );
						get_template_part( 'template-parts/card', 'pelatihan' );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;

get_footer();
