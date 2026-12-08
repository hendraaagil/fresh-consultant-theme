<?php
/**
 * Demo content, seeded once on theme activation.
 *
 * Force a re-seed with: npm run wp -- eval "fc_seed( true );"
 * Everything created here carries the `_fc_seed` meta; nothing without it is deleted.
 *
 * @package fresh-consultant-theme
 */

defined( 'ABSPATH' ) || exit;

// The hook passes the old theme name, which must not reach $force.
add_action(
	'after_switch_theme',
	static function () {
		fc_seed();
	}
);

/**
 * @param bool $force Delete previously seeded posts and seed again.
 */
function fc_seed( $force = false ) {
	// add_option() fails when already seeded; setting the guard first also blocks a second concurrent run.
	if ( ! add_option( 'fc_seeded', '1', '', false ) && ! $force ) {
		return;
	}

	if ( $force ) {
		fc_seed_delete();
	}

	fc_seed_pelatihan( fc_seed_terms() );
	fc_seed_menus( fc_seed_pages() );
	flush_rewrite_rules();
}

/** Delete posts, pages and menu items created by a previous run. */
function fc_seed_delete() {
	$ids = get_posts(
		array(
			'post_type'   => array( 'nav_menu_item', 'pelatihan', 'page' ),
			'post_status' => array_values( get_post_stati() ),
			'meta_key'    => '_fc_seed',
			'numberposts' => -1,
			'fields'      => 'ids',
		)
	);

	// Core would also delete hand-made menu items that point at a deleted post.
	remove_action( 'delete_post', '_wp_delete_post_menu_item' );
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
	add_action( 'delete_post', '_wp_delete_post_menu_item' );
}

/** Insert a published post marked as seeded. Returns the ID, or 0 on failure. */
function fc_seed_insert( array $post, array $meta = array() ): int {
	$post['post_status'] = 'publish';
	$post['meta_input']  = $meta + array( '_fc_seed' => '1' );
	return (int) wp_insert_post( wp_slash( $post ) );
}

/** Create missing terms. Returns [ slug => term ID ]. */
function fc_seed_terms(): array {
	$taxonomies = array(
		'kategori_pelatihan' => array(
			'k3-safety'  => 'K3 & Safety',
			'manajemen'  => 'Manajemen',
			'lingkungan' => 'Lingkungan',
		),
		'metode_pelatihan'   => array(
			'online'             => 'Online',
			'tatap-muka-offline' => 'Tatap Muka (Offline)',
		),
		'lokasi_pelatihan'   => array(
			'yogyakarta' => 'Yogyakarta',
			'jakarta'    => 'Jakarta',
			'surabaya'   => 'Surabaya',
		),
	);

	$ids = array();
	foreach ( $taxonomies as $taxonomy => $terms ) {
		foreach ( $terms as $slug => $name ) {
			// Look up by slug: stored names are HTML-encoded ("K3 &amp; Safety").
			$term = get_term_by( 'slug', $slug, $taxonomy );
			if ( $term ) {
				$ids[ $slug ] = $term->term_id;
				continue;
			}
			$new = wp_insert_term( $name, $taxonomy, array( 'slug' => $slug ) );
			if ( ! is_wp_error( $new ) ) {
				$ids[ $slug ] = (int) $new['term_id'];
			}
		}
	}
	return $ids;
}

/** 12 certified + 12 non-certified trainings. The first one is the Design 1.2 mockup. */
function fc_seed_pelatihan( array $terms ) {
	// [ title, kategori, metode, lokasi, start date, duration in days ].
	$sertifikasi = array(
		array( 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI', 'k3-safety', 'tatap-muka-offline', 'yogyakarta', '2026-09-02', 3 ),
		array( 'Pelatihan Ahli K3 Umum', 'k3-safety', 'online', 'yogyakarta', '2026-09-12', 12 ),
		array( 'Sertifikasi Operator Forklift', 'k3-safety', 'tatap-muka-offline', 'surabaya', '2026-10-05', 4 ),
		array( 'Sertifikasi Petugas P3K di Tempat Kerja', 'k3-safety', 'tatap-muka-offline', 'jakarta', '2026-10-19', 3 ),
		array( 'Sertifikasi Teknisi K3 Listrik', 'k3-safety', 'online', 'jakarta', '2026-11-09', 5 ),
		array( 'Sertifikasi Petugas Penanggulangan Kebakaran Kelas D', 'k3-safety', 'tatap-muka-offline', 'yogyakarta', '2027-01-18', 3 ),
		array( 'Sertifikasi Auditor SMK3', 'manajemen', 'online', 'jakarta', '2027-02-08', 5 ),
		array( 'Sertifikasi Pengawas Operasional Pertama (POP)', 'manajemen', 'tatap-muka-offline', 'surabaya', '2027-03-15', 4 ),
		array( 'Sertifikasi Penanggung Jawab Pengendalian Pencemaran Air', 'lingkungan', 'online', 'yogyakarta', '2027-04-12', 4 ),
		array( 'Sertifikasi Pengelolaan Limbah B3', 'lingkungan', 'tatap-muka-offline', 'jakarta', '2027-06-07', 3 ),
		array( 'Sertifikasi Ahli K3 Konstruksi', 'k3-safety', 'online', 'surabaya', '2027-07-26', 6 ),
		array( 'Sertifikasi Petugas K3 Ruang Terbatas', 'k3-safety', 'tatap-muka-offline', 'yogyakarta', '2027-09-06', 3 ),
	);
	$non_sertifikasi = array(
		array( 'Awareness SMK3 PP 50 Tahun 2012', 'k3-safety', 'online', 'yogyakarta', '2026-09-21', 2 ),
		array( 'Basic Safety Training', 'k3-safety', 'tatap-muka-offline', 'surabaya', '2026-10-12', 2 ),
		array( 'Pemahaman ISO 9001:2015', 'manajemen', 'online', 'jakarta', '2026-11-02', 2 ),
		array( 'Internal Audit ISO 45001:2018', 'manajemen', 'tatap-muka-offline', 'jakarta', '2026-12-14', 3 ),
		array( 'Pemahaman ISO 14001:2015', 'lingkungan', 'online', 'yogyakarta', '2027-01-25', 2 ),
		array( 'Hazard Identification and Risk Assessment', 'k3-safety', 'online', 'surabaya', '2027-02-22', 2 ),
		array( 'Investigasi Kecelakaan Kerja', 'k3-safety', 'tatap-muka-offline', 'yogyakarta', '2027-03-29', 2 ),
		array( 'Manajemen Risiko Perusahaan', 'manajemen', 'online', 'jakarta', '2027-05-10', 2 ),
		array( 'Defensive Driving', 'k3-safety', 'tatap-muka-offline', 'surabaya', '2027-06-21', 1 ),
		array( 'Pengelolaan Sampah di Lingkungan Industri', 'lingkungan', 'tatap-muka-offline', 'yogyakarta', '2027-08-09', 2 ),
		array( 'Kepemimpinan untuk Supervisor', 'manajemen', 'tatap-muka-offline', 'jakarta', '2027-10-04', 2 ),
		array( 'Tanggap Darurat Tumpahan Bahan Kimia', 'lingkungan', 'online', 'surabaya', '2027-11-15', 2 ),
	);

	$cities = array(
		'yogyakarta' => 'Yogyakarta',
		'jakarta'    => 'Jakarta',
		'surabaya'   => 'Surabaya',
	);

	foreach ( array_merge( $sertifikasi, $non_sertifikasi ) as $i => [ $title, $kategori, $metode, $lokasi, $start, $days ] ) {
		$certified = $i < count( $sertifikasi );
		$end       = gmdate( 'Y-m-d', strtotime( $start . ' UTC' ) + ( $days - 1 ) * DAY_IN_SECONDS );
		$content   = "{$title} membekali peserta dengan pengetahuan dan keterampilan praktis yang dapat langsung diterapkan di tempat kerja, melalui pemaparan materi, diskusi, dan studi kasus.";
		$meta      = array(
			'_fc_date_start'   => $start,
			'_fc_date_end'     => $end,
			'_fc_cert_note'    => $certified ? 'Termasuk Sertifikat Kompetensi (Lulus Ujian Evaluasi)' : 'Termasuk Sertifikat Keikutsertaan Pelatihan',
			'_fc_modules'      => "# Kelompok Dasar\nKebijakan dan Peraturan Terkait (2JP)\nKonsep Dasar dan Istilah (2JP)\n# Kelompok Inti\nPenerapan di Tempat Kerja (4JP)\nStudi Kasus dan Praktik (4JP)",
			'_fc_requirements' => "Berpendidikan minimal SMA/sederajat\nBerbadan sehat\nMengikuti seluruh sesi pelatihan",
			'_fc_facilities'   => "Training Kit\nHandout\nSertifikat",
			'_fc_methods'      => "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test",
			'_fc_schedule'     => fc_date_id( $start, $end ) . " | - | {$cities[ $lokasi ]}",
		);

		if ( 0 === $i ) {
			// Verbatim from .design/Design1.2.png, including "(IJP)". The fifth module of the
			// second group is clipped after "(1" in the mockup.
			$content = 'Terjatuh dari ketinggian adalah salah satu penyebab kematian paling umum di lokasi konstruksi, tetapi dalam setiap jenis usaha, bekerja di ketinggian adalah kegiatan berisiko tinggi. Bekerja dari tangga, perancah dan platform adalah contoh yang jelas, tetapi ada banyak kegiatan yang lebih di mana orang dituntut untuk bekerja di ketinggian. Contohnya termasuk bekerja pada atap dan di atas tangki, lubang dan struktur. Bahkan mengubah lampu langit-langit di kantor melibatkan bekerja di ketinggian. Pelatihan Kesadaran "Bekerja di Ketinggian" dirancang untuk menyediakan personil dengan kemampuan untuk mengenali potensi cedera serius saat bekerja di ketinggian dan menentukan metode yang aman yang tersedia untuk meminimalkan risiko. Mengurangi kecelakaan di tempat kerja adalah praktik manajemen yang baik. Bukan hanya tidak membuat tenaga kerja Anda bahagia, tetapi Anda akan menghemat uang melalui meningkatkan output dan mengurangi risiko denda dan klaim kompensasi. Aktivitas kerja banyak yang melibatkan bekerja di ketinggian. Pelatihan ini dirancang untuk membekali pekerja dengan pengetahuan dan keterampilan untuk bekerja dengan aman dalam setiap situasi ketinggian.';

			$meta['_fc_cert_note']    = 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
			$meta['_fc_modules']      = implode(
				"\n",
				array(
					'# Kelompok Dasar',
					'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
					'# Kelompok Dasar',
					'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
					'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
					'Prinsip Penerapan Faktor Jatuh (IJP)',
					'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
					'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Bekerja dengan Posisi Miring dan Struktur Miring (1JP)',
					'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
					'# Kelompok Penunjang',
					'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
				)
			);
			$meta['_fc_requirements'] = "Berpendidikan sekurang-kurangnya berpendidikan SD\nBerbadan sehat\nBerkelakuan baik\nBekerja penuh di instansi yang bersangkutan";
			$meta['_fc_facilities']   = "Training Kit\nHandout\nSertifikat\n1x Makan Siang & 2x Coffee Break\nSouvenir";
			$meta['_fc_methods']      = "Pre Test\nPresentation\nDiscussion\nCase Study\nPost Test\nEvaluation";
			$meta['_fc_schedule']     = '12 – 16 Agustus 2026 | - | Yogyakarta';
		}

		if ( $certified ) {
			$meta['_fc_sertifikasi'] = '1';
		}

		$id = fc_seed_insert(
			array(
				'post_type'    => 'pelatihan',
				'post_title'   => $title,
				'post_content' => $content,
				// Newest first keeps the order above, so the mockup training leads the list.
				'post_date'    => wp_date( 'Y-m-d H:i:s', time() - $i * MINUTE_IN_SECONDS ),
			),
			$meta
		);
		if ( ! $id ) {
			continue;
		}

		foreach (
			array(
				'kategori_pelatihan' => $kategori,
				'metode_pelatihan'   => $metode,
				'lokasi_pelatihan'   => $lokasi,
			) as $taxonomy => $slug
		) {
			if ( isset( $terms[ $slug ] ) ) {
				wp_set_object_terms( $id, $terms[ $slug ], $taxonomy );
			}
		}
	}
}

/** Create missing pages; an existing page with the same slug is reused. Returns [ slug => page ID ]. */
function fc_seed_pages(): array {
	$pages = array(
		'tentang-kami' => 'Tentang Kami',
		'artikel'      => 'Artikel',
		'aktivitas'    => 'Aktivitas',
		'kontak'       => 'Kontak',
	);

	$ids = array();
	foreach ( $pages as $slug => $title ) {
		$page         = get_page_by_path( $slug );
		$ids[ $slug ] = $page ? $page->ID : fc_seed_insert(
			array(
				'post_type'  => 'page',
				'post_title' => $title,
				'post_name'  => $slug,
			)
		);
	}
	return $ids;
}

/** Build the header and footer menus and assign them to their locations. */
function fc_seed_menus( array $pages ) {
	$link = static fn( $title, $path ) => array(
		'menu-item-type'  => 'custom',
		'menu-item-title' => $title,
		'menu-item-url'   => home_url( $path ),
	);
	$page = static fn( $slug ) => array(
		'menu-item-type'      => 'post_type',
		'menu-item-object'    => 'page',
		'menu-item-object-id' => $pages[ $slug ],
	);

	$menus = array(
		'primary' => array(
			'Menu Utama',
			array(
				$link( 'Beranda', '/' ),
				$page( 'tentang-kami' ),
				array(
					'menu-item-type'   => 'post_type_archive',
					'menu-item-object' => 'pelatihan',
					'menu-item-title'  => 'Pelatihan',
					'children'         => array(
						$link( 'Sertifikasi', '/pelatihan/#sertifikasi' ),
						$link( 'Non Sertifikasi', '/pelatihan/#non-sertifikasi' ),
					),
				),
				$page( 'artikel' ),
				$page( 'aktivitas' ),
				$page( 'kontak' ),
			),
		),
		'footer'  => array(
			'Menu Footer',
			array(
				$link( 'Beranda', '/' ),
				$page( 'tentang-kami' ),
				$page( 'kontak' ),
				$page( 'artikel' ),
				$page( 'aktivitas' ),
			),
		),
	);

	$locations = get_nav_menu_locations();
	foreach ( $menus as $location => [ $name, $items ] ) {
		$menu    = wp_get_nav_menu_object( $name );
		$menu_id = $menu ? $menu->term_id : wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		$locations[ $location ] = $menu_id;

		$position = 0;
		$add      = static function ( array $item, int $parent = 0 ) use ( $menu_id, &$position ) {
			$id = wp_update_nav_menu_item(
				$menu_id,
				0,
				$item + array(
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $parent,
					'menu-item-position'  => ++$position,
				)
			);
			if ( is_wp_error( $id ) ) {
				return 0;
			}
			update_post_meta( $id, '_fc_seed', '1' );
			return $id;
		};

		foreach ( $items as $item ) {
			$parent = $add( $item );
			foreach ( $item['children'] ?? array() as $child ) {
				$add( $child, $parent );
			}
		}
	}
	set_theme_mod( 'nav_menu_locations', $locations );
}
