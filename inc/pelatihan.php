<?php
/**
 * Pelatihan content model: post type, taxonomies, meta box and getters.
 *
 * @package fresh-consultant-theme
 */

defined( 'ABSPATH' ) || exit;

function fc_register_pelatihan() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'                  => 'Pelatihan',
				'singular_name'         => 'Pelatihan',
				'add_new'               => 'Tambah Baru',
				'add_new_item'          => 'Tambah Pelatihan Baru',
				'edit_item'             => 'Sunting Pelatihan',
				'new_item'              => 'Pelatihan Baru',
				'view_item'             => 'Lihat Pelatihan',
				'view_items'            => 'Lihat Pelatihan',
				'search_items'          => 'Cari Pelatihan',
				'not_found'             => 'Pelatihan tidak ditemukan.',
				'not_found_in_trash'    => 'Tidak ada pelatihan di tong sampah.',
				'all_items'             => 'Semua Pelatihan',
				'archives'              => 'Arsip Pelatihan',
				'featured_image'        => 'Gambar Pelatihan',
				'set_featured_image'    => 'Atur gambar pelatihan',
				'remove_featured_image' => 'Hapus gambar pelatihan',
			),
			'public'       => true,
			'has_archive'  => true,
			'rewrite'      => array( 'with_front' => false ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);

	$taxonomies = array(
		'kategori_pelatihan' => 'Kategori',
		'metode_pelatihan'   => 'Metode',
		'lokasi_pelatihan'   => 'Lokasi',
	);
	foreach ( $taxonomies as $taxonomy => $name ) {
		register_taxonomy(
			$taxonomy,
			'pelatihan',
			array(
				'labels'            => array(
					'name'          => $name,
					'singular_name' => $name,
					'search_items'  => "Cari {$name}",
					'all_items'     => "Semua {$name}",
					'parent_item'   => "Induk {$name}",
					'edit_item'     => "Sunting {$name}",
					'update_item'   => "Perbarui {$name}",
					'add_new_item'  => "Tambah {$name} Baru",
					'new_item_name' => "Nama {$name} Baru",
					'not_found'     => "{$name} tidak ditemukan.",
				),
				'hierarchical'      => true,
				'show_admin_column' => true,
				'show_in_rest'      => true,
			)
		);
	}
}
add_action( 'init', 'fc_register_pelatihan' );
add_action( 'after_switch_theme', 'flush_rewrite_rules' );

/** Meta box fields: key => [ input type, label, help ]. */
function fc_pelatihan_fields() {
	$per_line = 'Satu butir per baris.';
	return array(
		'_fc_sertifikasi'  => array( 'checkbox', 'Pelatihan bersertifikasi', '' ),
		'_fc_date_start'   => array( 'date', 'Tanggal mulai', '' ),
		'_fc_date_end'     => array( 'date', 'Tanggal selesai', '' ),
		'_fc_cert_note'    => array( 'text', 'Catatan sertifikat', '' ),
		'_fc_modules'      => array( 'textarea', 'Modul yang dipelajari', 'Satu modul per baris. Baris yang diawali "# " membuka kelompok baru, contoh: # Kelompok Dasar' ),
		'_fc_requirements' => array( 'textarea', 'Persyaratan peserta', $per_line ),
		'_fc_facilities'   => array( 'textarea', 'Fasilitas', $per_line ),
		'_fc_methods'      => array( 'textarea', 'Training method', $per_line ),
		'_fc_schedule'     => array( 'textarea', 'Jadwal tersedia', 'Satu jadwal per baris dengan format: Tanggal | Tempat | Kota' ),
	);
}

function fc_add_pelatihan_meta_box() {
	add_meta_box( 'fc-detail', 'Detail Pelatihan', 'fc_render_pelatihan_meta_box', 'pelatihan', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'fc_add_pelatihan_meta_box' );

function fc_render_pelatihan_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan', 'fc_pelatihan_nonce' );

	foreach ( fc_pelatihan_fields() as $key => [ $type, $label, $help ] ) {
		$value = (string) get_post_meta( $post->ID, $key, true );
		$id    = esc_attr( $key );

		echo '<p>';
		if ( 'checkbox' === $type ) {
			printf( '<label><input type="checkbox" id="%1$s" name="%1$s" value="1"%2$s> %3$s</label>', $id, checked( $value, '1', false ), esc_html( $label ) );
		} else {
			printf( '<label for="%s"><strong>%s</strong></label><br>', $id, esc_html( $label ) );
			if ( 'textarea' === $type ) {
				printf( '<textarea class="widefat" rows="6" id="%1$s" name="%1$s">%2$s</textarea>', $id, esc_textarea( $value ) );
			} else {
				printf( '<input class="%1$s" type="%2$s" id="%3$s" name="%3$s" value="%4$s">', 'text' === $type ? 'widefat' : '', esc_attr( $type ), $id, esc_attr( $value ) );
			}
		}
		if ( $help ) {
			printf( '<br><span class="description">%s</span>', esc_html( $help ) );
		}
		echo '</p>';
	}
}

function fc_save_pelatihan( $post_id ) {
	if (
		( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| ! isset( $_POST['fc_pelatihan_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( $_POST['fc_pelatihan_nonce'] ), 'fc_save_pelatihan' )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		return;
	}

	foreach ( fc_pelatihan_fields() as $key => [ $type ] ) {
		$value = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per type below.
		$value = 'textarea' === $type ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );

		if ( 'checkbox' === $type ) {
			$value = '1' === $value ? '1' : '';
		} elseif ( 'date' === $type && ! ( preg_match( '/^(\d{4})-(\d\d)-(\d\d)$/D', $value, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) ) {
			$value = '';
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, wp_slash( $value ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fc_save_pelatihan' );

/*
 * Getters. Return values are unescaped: escape on output.
 * (WordPress stores "&" in term names as "&amp;"; esc_html() does not double-encode it.)
 */

/** Non-empty, trimmed lines of a textarea meta value. */
function fc_lines( $post_id, $key ): array {
	$lines = preg_split( '/\R/', (string) get_post_meta( $post_id, $key, true ) );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/** Module groups: list of [ 'title' => string, 'items' => string[] ]. */
function fc_modules( $post_id ): array {
	$groups = array();
	foreach ( fc_lines( $post_id, '_fc_modules' ) as $line ) {
		if ( str_starts_with( $line, '# ' ) ) {
			$groups[] = array(
				'title' => trim( substr( $line, 2 ) ),
				'items' => array(),
			);
			continue;
		}
		if ( ! $groups ) {
			$groups[] = array(
				'title' => 'Modul',
				'items' => array(),
			);
		}
		$groups[ array_key_last( $groups ) ]['items'][] = $line;
	}
	return $groups;
}

/** Schedule rows: list of [ 'tanggal', 'tempat', 'kota' ], missing cells as "-". */
function fc_schedule( $post_id ): array {
	return array_map(
		static function ( $line ) {
			$cells = array_map( 'trim', explode( '|', $line ) );
			return array(
				'tanggal' => ( $cells[0] ?? '' ) ?: '-',
				'tempat'  => ( $cells[1] ?? '' ) ?: '-',
				'kota'    => ( $cells[2] ?? '' ) ?: '-',
			);
		},
		fc_lines( $post_id, '_fc_schedule' )
	);
}

/** Name of the first term, or ''. */
function fc_term( $post_id, $tax ): string {
	$terms = get_the_terms( $post_id, $tax );
	return is_array( $terms ) ? $terms[0]->name : '';
}

/** Featured image URL, or the theme fallback. */
function fc_thumb_url( $post_id, $size = 'large' ): string {
	return get_the_post_thumbnail_url( $post_id, $size ) ?: fc_img( 'training.jpg' );
}

function fc_is_sertifikasi( $post_id ): bool {
	return '1' === get_post_meta( $post_id, '_fc_sertifikasi', true );
}
