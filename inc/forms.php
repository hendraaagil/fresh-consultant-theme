<?php
/**
 * Forms: schema, field renderer, submit handler and the `pendaftaran` post type.
 *
 * @package fresh-consultant-theme
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions of a form (single source of truth for markup and validation).
 *
 * @param string $form 'detail' or 'kontak'.
 * @return array name => definition; empty for an unknown form.
 */
function fc_form_schema( $form ): array {
	$field = static fn( $label, $type, $placeholder = '', $extra = array() ) => array_merge(
		array(
			'label'       => $label,
			'type'        => $type,
			'placeholder' => $placeholder,
			'required'    => false,
			'maxlength'   => 'textarea' === $type ? 2000 : 200,
		),
		$extra
	);

	$required = array( 'required' => true );
	// Patterns are used by PHP and JS, and as HTML `pattern`: keep "-" escaped inside classes.
	$email = $required + array(
		'pattern'      => "[A-Za-z0-9._%+'\\-]+@(?:[A-Za-z0-9](?:[A-Za-z0-9\\-]*[A-Za-z0-9])?\\.)+[A-Za-z]{2,}",
		'autocomplete' => 'email',
	);
	$phone = $required + array(
		'pattern'      => '(\+62|62|0)8[0-9 \-]{7,14}',
		'autocomplete' => 'tel',
	);
	$name  = $required + array( 'autocomplete' => 'name' );
	$firm  = $required + array( 'autocomplete' => 'organization' );

	if ( 'detail' === $form ) {
		return array(
			'nama'       => $field( __( 'Nama Lengkap', 'fresh-consultant-theme' ), 'text', __( 'Masukkan nama lengkap Anda', 'fresh-consultant-theme' ), $name ),
			'perusahaan' => $field( __( 'Nama Perusahaan', 'fresh-consultant-theme' ), 'text', __( 'Masukkan nama perusahaan', 'fresh-consultant-theme' ), $firm ),
			'email'      => $field( __( 'Email', 'fresh-consultant-theme' ), 'email', __( 'Masukkan email Anda', 'fresh-consultant-theme' ), $email ),
			'hp'         => $field( __( 'No Hp', 'fresh-consultant-theme' ), 'tel', __( 'Masukkan nomor HP Anda', 'fresh-consultant-theme' ), $phone ),
			'judul'      => $field( __( 'Judul Pelatihan', 'fresh-consultant-theme' ), 'text', __( 'Masukkan judul pelatihan', 'fresh-consultant-theme' ), $required ),
			'pesan'      => $field( _x( 'Pesan', 'form field label', 'fresh-consultant-theme' ), 'textarea', __( 'Tulis pesan Anda', 'fresh-consultant-theme' ), $required + array( 'rows' => 1 ) ),
		);
	}

	if ( 'kontak' === $form ) {
		$step = static fn( $number, $extra = array() ) => array( 'step' => $number ) + $extra;
		$wide = array( 'wide' => true );
		// value (validated and stored) => label.
		$methods = array(
			'Online'     => __( 'Online', 'fresh-consultant-theme' ),
			'Tatap Muka' => __( 'Tatap Muka', 'fresh-consultant-theme' ),
			'In-House'   => __( 'In-House', 'fresh-consultant-theme' ),
		);
		return array(
			'judul'      => $field( __( 'Judul Pelatihan', 'fresh-consultant-theme' ), 'text', __( 'Masukkan judul pelatihan', 'fresh-consultant-theme' ), $step( 1 ) ),
			'peserta'    => $field(
				__( 'Jumlah Peserta', 'fresh-consultant-theme' ),
				'number',
				__( 'Contoh : 10 Peserta', 'fresh-consultant-theme' ),
				$step(
					1,
					array(
						'min' => 1,
						'max' => 1000,
					)
				)
			),
			'perusahaan' => $field( __( 'Nama Perusahaan', 'fresh-consultant-theme' ), 'text', __( 'Masukkan nama perusahaan', 'fresh-consultant-theme' ), $step( 1, $firm + $wide ) ),
			'nama'       => $field( __( 'Nama Lengkap', 'fresh-consultant-theme' ), 'text', __( 'Masukkan nama lengkap Anda', 'fresh-consultant-theme' ), $step( 2, $name ) ),
			'jabatan'    => $field( __( 'Jabatan', 'fresh-consultant-theme' ), 'text', __( 'Masukkan jabatan Anda', 'fresh-consultant-theme' ), $step( 2, array( 'autocomplete' => 'organization-title' ) ) ),
			'email'      => $field( __( 'Email', 'fresh-consultant-theme' ), 'email', __( 'Masukkan email Anda', 'fresh-consultant-theme' ), $step( 2, $email ) ),
			'hp'         => $field( __( 'No HP', 'fresh-consultant-theme' ), 'tel', __( 'Masukkan nomor HP Anda', 'fresh-consultant-theme' ), $step( 2, $phone ) ),
			'metode'     => $field( __( 'Metode', 'fresh-consultant-theme' ), 'select', __( 'Pilih metode', 'fresh-consultant-theme' ), $step( 3, array( 'options' => $methods ) ) ),
			'tanggal'    => $field( __( 'Rencana Tanggal', 'fresh-consultant-theme' ), 'date', '', $step( 3, array( 'min' => current_time( 'Y-m-d' ) ) ) ),
			'lokasi'     => $field( __( 'Lokasi', 'fresh-consultant-theme' ), 'text', __( 'Masukkan lokasi pelatihan', 'fresh-consultant-theme' ), $step( 3, $wide ) ),
			'pesan'      => $field(
				_x( 'Pesan', 'form field label', 'fresh-consultant-theme' ),
				'textarea',
				__( 'Tulis pesan Anda', 'fresh-consultant-theme' ),
				$step(
					3,
					$required + $wide + array(
						'minlength' => 10,
						'rows'      => 4,
					)
				)
			),
		);
	}

	return array();
}

/** Error messages of one field. Printed on the control so JS shows exactly the same text. */
function fc_field_messages( array $field ): array {
	$label    = $field['label'];
	$messages = array();

	if ( $field['required'] ) {
		/* translators: %s: field label. */
		$messages['required'] = sprintf( __( '%s wajib diisi.', 'fresh-consultant-theme' ), $label );
	}
	if ( 'email' === $field['type'] ) {
		$messages['pattern'] = __( 'Format email tidak valid, contoh: nama@perusahaan.com.', 'fresh-consultant-theme' );
	} elseif ( 'tel' === $field['type'] ) {
		$messages['pattern'] = __( 'Nomor HP tidak valid, contoh: 0812 3456 7890.', 'fresh-consultant-theme' );
	} elseif ( 'number' === $field['type'] ) {
		/* translators: %s: field label. */
		$messages['invalid'] = sprintf( __( '%s harus berupa angka bulat.', 'fresh-consultant-theme' ), $label );
		/* translators: 1: field label, 2: lowest allowed number. */
		$messages['min'] = sprintf( __( '%1$s minimal %2$d.', 'fresh-consultant-theme' ), $label, $field['min'] );
		/* translators: 1: field label, 2: highest allowed number. */
		$messages['max'] = sprintf( __( '%1$s maksimal %2$d.', 'fresh-consultant-theme' ), $label, $field['max'] );
	} elseif ( 'date' === $field['type'] ) {
		$messages['invalid'] = __( 'Tanggal tidak valid.', 'fresh-consultant-theme' );
		$messages['min']     = __( 'Tanggal tidak boleh sebelum hari ini.', 'fresh-consultant-theme' );
	}
	if ( isset( $field['minlength'] ) ) {
		/* translators: 1: field label, 2: minimum number of characters. */
		$messages['minlength'] = sprintf( __( '%1$s minimal %2$d karakter.', 'fresh-consultant-theme' ), $label, $field['minlength'] );
	}

	return $messages;
}

/** Error message for a sanitized value, or ''. Mirrors the checks in assets/js/main.js. */
function fc_field_error( array $field, string $value ): string {
	$messages = fc_field_messages( $field );

	if ( '' === $value ) {
		return $messages['required'] ?? '';
	}
	if ( isset( $field['pattern'] ) && ! preg_match( '~^(?:' . $field['pattern'] . ')$~D', $value ) ) {
		return $messages['pattern'];
	}
	if ( isset( $field['minlength'] ) && mb_strlen( $value ) < $field['minlength'] ) {
		return $messages['minlength'];
	}
	if ( 'number' === $field['type'] ) {
		if ( ! preg_match( '/^-?\d+$/D', $value ) ) {
			return $messages['invalid'];
		}
		if ( (int) $value < $field['min'] ) {
			return $messages['min'];
		}
		if ( (int) $value > $field['max'] ) {
			return $messages['max'];
		}
	}
	if ( 'date' === $field['type'] ) {
		if ( ! preg_match( '/^(\d{4})-(\d\d)-(\d\d)$/D', $value, $m ) || ! checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
			return $messages['invalid'];
		}
		if ( $value < $field['min'] ) {
			return $messages['min'];
		}
	}
	if ( 'select' === $field['type'] && ! isset( $field['options'][ $value ] ) ) {
		/* translators: %s: field label. */
		return sprintf( __( '%s tidak valid.', 'fresh-consultant-theme' ), $field['label'] );
	}

	return '';
}

/**
 * Print one field: label, control and its (empty) error slot.
 *
 * @param string $form Form name.
 * @param string $name Field name.
 * @param array  $args 'value' => prefill, 'class' => extra wrapper class(es).
 */
function fc_field( $form, $name, $args = array() ) {
	$field = fc_form_schema( $form )[ $name ] ?? null;
	if ( ! $field ) {
		return;
	}

	$id    = "fc-{$form}-{$name}";
	$value = (string) ( $args['value'] ?? '' );
	$type  = $field['type'];
	$attrs = array(
		'class'            => 'form__control',
		'id'               => $id,
		'name'             => $name,
		'aria-describedby' => "{$id}-error",
		'data-messages'    => wp_json_encode( fc_field_messages( $field ) ),
	);

	if ( $field['required'] ) {
		$attrs['required'] = 'required';
	}
	foreach ( array( 'autocomplete', 'min', 'max', 'minlength', 'pattern', 'rows' ) as $key ) {
		if ( isset( $field[ $key ] ) ) {
			$attrs[ $key ] = $field[ $key ];
		}
	}
	if ( in_array( $type, array( 'text', 'email', 'tel', 'textarea' ), true ) ) {
		$attrs['maxlength']   = $field['maxlength'];
		$attrs['placeholder'] = $field['placeholder'];
	} elseif ( 'number' === $type ) {
		$attrs['placeholder'] = $field['placeholder'];
		$attrs['inputmode']   = 'numeric';
	}

	$html = '';
	foreach ( $attrs as $key => $attr ) {
		$html .= sprintf( ' %s="%s"', $key, esc_attr( $attr ) );
	}

	$class = 'form__field' . ( empty( $field['wide'] ) ? '' : ' form__field--wide' ) . ' ' . ( $args['class'] ?? '' );

	printf( '<div class="%s">', esc_attr( trim( $class ) ) );
	printf(
		'<label class="form__label" for="%s">%s%s</label>',
		esc_attr( $id ),
		esc_html( $field['label'] ),
		$field['required'] ? ' <span class="form__required" aria-hidden="true">*</span>' : ''
	);

	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- $html is escaped above.
	if ( 'textarea' === $type ) {
		printf( '<textarea%s>%s</textarea>', $html, esc_textarea( $value ) );
	} elseif ( 'select' === $type ) {
		printf( '<select%s><option value="">%s</option>', $html, esc_html( $field['placeholder'] ) );
		foreach ( $field['options'] as $option => $text ) {
			printf( '<option value="%s"%s>%s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( $text ) );
		}
		echo '</select>';
	} else {
		printf( '<input type="%s" value="%s"%s>', esc_attr( $type ), esc_attr( $value ), $html );
	}
	// phpcs:enable

	printf( '<p class="form__error" id="%s-error"></p></div>', esc_attr( $id ) );
}

/** Progress caption of the Kontak form, shared by the template and main.js. */
function fc_step_count_template(): string {
	/* translators: 1: current step, 2: number of steps. */
	return __( 'Langkah %1$d dari %2$d', 'fresh-consultant-theme' );
}

/** User-facing status texts. */
function fc_form_message( $key ): string {
	$messages = array(
		'success' => __( 'Terima kasih, pendaftaran Anda sudah kami terima. Tim kami akan segera menghubungi Anda.', 'fresh-consultant-theme' ),
		'error'   => __( 'Pendaftaran belum terkirim. Periksa kembali isian Anda lalu coba lagi.', 'fresh-consultant-theme' ),
		'network' => __( 'Pendaftaran gagal dikirim. Periksa koneksi internet Anda lalu coba lagi.', 'fresh-consultant-theme' ),
		'invalid' => __( 'Periksa kembali isian yang ditandai.', 'fresh-consultant-theme' ),
		'expired' => __( 'Sesi formulir sudah berakhir. Muat ulang halaman lalu coba lagi.', 'fresh-consultant-theme' ),
		'save'    => __( 'Pendaftaran gagal disimpan. Silakan coba lagi.', 'fresh-consultant-theme' ),
	);
	return $messages[ $key ] ?? $messages['error'];
}

/**
 * Open a form: hidden inputs, nonce, honeypot and status banner.
 *
 * @param string $form         Form name.
 * @param array  $extra_hidden name => value.
 */
function fc_form_open( $form, $extra_hidden = array() ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only flag from the no-JS redirect.
	$status = isset( $_GET['fc_status'] ) && is_string( $_GET['fc_status'] ) ? sanitize_key( $_GET['fc_status'] ) : '';
	$status = in_array( $status, array( 'success', 'error' ), true ) ? $status : '';

	printf(
		'<form class="form form--%1$s" id="fc-form-%1$s" method="post" action="%2$s" novalidate data-fc-form>',
		esc_attr( $form ),
		esc_url( admin_url( 'admin-post.php' ) )
	);

	$hidden = array_merge(
		$extra_hidden,
		array(
			'action' => 'fc_submit',
			'form'   => $form,
		)
	);
	foreach ( $hidden as $name => $value ) {
		printf( '<input type="hidden" name="%s" value="%s">', esc_attr( $name ), esc_attr( $value ) );
	}
	wp_nonce_field( 'fc_submit', 'fc_nonce' );

	printf( '<div class="form__trap" aria-hidden="true"><label>%s <input type="text" name="fc_trap" tabindex="-1" autocomplete="off"></label></div>', esc_html__( 'Kosongkan kolom ini', 'fresh-consultant-theme' ) );
	printf(
		'<p class="form__status%s" role="status">%s</p>',
		esc_attr( $status ? " form__status--{$status}" : '' ),
		$status ? esc_html( fc_form_message( $status ) ) : ''
	);
}

/** Close a form. The template is the success panel that JS swaps in. */
function fc_form_close() {
	echo '<template class="form__template"><div class="form__success" tabindex="-1">';
	echo '<span class="form__success-icon">' . fc_icon( 'check' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<p class="form__success-text"></p></div></template></form>';
}

function fc_register_pendaftaran() {
	$admin = 'manage_options';
	register_post_type(
		'pendaftaran',
		array(
			'labels'       => array(
				'name'               => __( 'Pendaftaran', 'fresh-consultant-theme' ),
				'singular_name'      => __( 'Pendaftaran', 'fresh-consultant-theme' ),
				'edit_item'          => __( 'Detail Pendaftaran', 'fresh-consultant-theme' ),
				'search_items'       => __( 'Cari Pendaftaran', 'fresh-consultant-theme' ),
				'not_found'          => __( 'Belum ada pendaftaran.', 'fresh-consultant-theme' ),
				'not_found_in_trash' => __( 'Tidak ada pendaftaran di tong sampah.', 'fresh-consultant-theme' ),
				'all_items'          => __( 'Semua Pendaftaran', 'fresh-consultant-theme' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email-alt',
			'supports'     => array( 'title', 'editor' ),
			'map_meta_cap' => true,
			// Personal data: administrators only, and nothing is created by hand.
			'capabilities' => array(
				'create_posts'           => 'do_not_allow',
				'edit_posts'             => $admin,
				'edit_others_posts'      => $admin,
				'edit_private_posts'     => $admin,
				'edit_published_posts'   => $admin,
				'publish_posts'          => $admin,
				'read_private_posts'     => $admin,
				'delete_posts'           => $admin,
				'delete_others_posts'    => $admin,
				'delete_private_posts'   => $admin,
				'delete_published_posts' => $admin,
			),
		)
	);
}
add_action( 'init', 'fc_register_pendaftaran' );

/** AJAX gets JSON; a plain POST is redirected back with ?fc_status=. */
function fc_respond( $form, $message_key, $code = 200, $errors = array() ) {
	$ok = 200 === $code;

	if ( wp_doing_ajax() ) {
		$data = array( 'message' => fc_form_message( $message_key ) );
		if ( $ok ) {
			wp_send_json_success( $data );
		}
		wp_send_json_error( $data + array( 'errors' => (object) $errors ), $code );
	}

	$url = remove_query_arg( 'fc_status', wp_get_referer() ?: home_url( '/' ) );
	$url = add_query_arg( 'fc_status', $ok ? 'success' : 'error', $url );
	wp_safe_redirect( $url . ( fc_form_schema( $form ) ? "#fc-form-{$form}" : '' ) );
	exit;
}

/** Raw POST string, '' when absent or not a string. */
function fc_post( $key ): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- verified and sanitized by the caller.
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
}

function fc_handle_submit() {
	$form   = sanitize_key( fc_post( 'form' ) );
	$schema = fc_form_schema( $form );

	if ( ! wp_verify_nonce( sanitize_key( fc_post( 'fc_nonce' ) ), 'fc_submit' ) ) {
		fc_respond( $form, 'expired', 403 );
	}
	if ( ! $schema || '' !== fc_post( 'fc_trap' ) ) {
		fc_respond( $form, 'error', 422 );
	}

	$values = array();
	$errors = array();
	foreach ( $schema as $name => $field ) {
		// Browsers post CRLF but count a line break as one character.
		$value = mb_substr( str_replace( "\r\n", "\n", fc_post( $name ) ), 0, $field['maxlength'] );
		$value = 'textarea' === $field['type'] ? sanitize_textarea_field( $value ) : sanitize_text_field( $value );
		$error = fc_field_error( $field, $value );

		$values[ $name ] = $value;
		if ( $error ) {
			$errors[ $name ] = $error;
		}
	}
	if ( $errors ) {
		fc_respond( $form, 'invalid', 422, $errors );
	}

	$title = "{$values['nama']} — {$values['perusahaan']}";
	/* translators: %s: form the submission came from. */
	$lines = array( sprintf( __( 'Formulir: %s', 'fresh-consultant-theme' ), 'detail' === $form ? __( 'Halaman pelatihan', 'fresh-consultant-theme' ) : _x( 'Kontak', 'form name', 'fresh-consultant-theme' ) ) );
	$meta  = array( '_fc_form' => $form );
	foreach ( $schema as $name => $field ) {
		$lines[]               = $field['label'] . ': ' . ( '' === $values[ $name ] ? '-' : $values[ $name ] );
		$meta[ "_fc_{$name}" ] = $values[ $name ];
	}
	// Hidden input, so untrusted: kept only when it names a published training.
	$pelatihan_id = 'detail' === $form ? absint( fc_post( 'pelatihan_id' ) ) : 0;
	if ( $pelatihan_id && 'pelatihan' === get_post_type( $pelatihan_id ) && 'publish' === get_post_status( $pelatihan_id ) ) {
		/* translators: %d: post ID. */
		$lines[]                  = sprintf( __( 'ID Pelatihan: %d', 'fresh-consultant-theme' ), $pelatihan_id );
		$meta['_fc_pelatihan_id'] = $pelatihan_id;
	}
	$content = implode( "\n", $lines );

	$post_id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'pendaftaran',
				'post_status'  => 'private',
				'post_title'   => $title,
				'post_content' => $content,
				'meta_input'   => $meta,
			)
		),
		true
	);
	if ( is_wp_error( $post_id ) ) {
		fc_respond( $form, 'save', 500 );
	}

	// Best effort: the submission is already stored.
	wp_mail(
		get_option( 'admin_email' ),
		/* translators: 1: site name, 2: registrant and company. */
		wp_specialchars_decode( sprintf( __( '[%1$s] Pendaftaran baru: %2$s', 'fresh-consultant-theme' ), get_option( 'blogname' ), $title ), ENT_QUOTES ),
		wp_specialchars_decode( $content, ENT_QUOTES ),
		array( "Reply-To: {$values['email']}" )
	);

	fc_respond( $form, 'success' );
}
foreach ( array( 'wp_ajax_', 'wp_ajax_nopriv_', 'admin_post_', 'admin_post_nopriv_' ) as $fc_hook ) {
	add_action( "{$fc_hook}fc_submit", 'fc_handle_submit' );
}
