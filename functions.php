<?php
/**
 * Theme setup and training content helpers.
 *
 * @package Arena_Wisata_Theme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! current_user_can( 'manage_options' ) ) {
	add_filter( 'show_admin_bar', '__return_false' );
}

function arena_wisata_setup() {
	load_theme_textdomain( 'arena-wisata', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus(
		array(
			'primary' => __( 'Navigasi utama', 'arena-wisata' ),
			'footer'  => __( 'Navigasi footer', 'arena-wisata' ),
		)
	);
}
add_action( 'after_setup_theme', 'arena_wisata_setup' );

function arena_wisata_register_training() {
	register_post_type(
		'training',
		array(
			'labels'       => array(
				'name'          => __( 'Pelatihan', 'arena-wisata' ),
				'singular_name' => __( 'Pelatihan', 'arena-wisata' ),
				'add_new_item'  => __( 'Tambah pelatihan', 'arena-wisata' ),
				'edit_item'     => __( 'Edit pelatihan', 'arena-wisata' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
		)
	);
	register_taxonomy(
		'training_category',
		'training',
		array(
			'labels'       => array( 'name' => __( 'Kategori pelatihan', 'arena-wisata' ) ),
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'kategori-pelatihan' ),
		)
	);
	register_post_type(
		'arena_activity',
		array(
			'labels'       => array(
				'name'          => __( 'Aktivitas', 'arena-wisata' ),
				'singular_name' => __( 'Aktivitas', 'arena-wisata' ),
				'add_new_item'  => __( 'Tambah aktivitas', 'arena-wisata' ),
				'edit_item'     => __( 'Edit aktivitas', 'arena-wisata' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-calendar-alt',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			'rewrite'      => array( 'slug' => 'aktivitas' ),
		)
	);
	register_post_type(
		'arena_inquiry',
		array(
			'labels'          => array( 'name' => __( 'Pesan Masuk', 'arena-wisata' ), 'singular_name' => __( 'Pesan', 'arena-wisata' ) ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => false,
			'menu_icon'       => 'dashicons-email-alt',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'arena_wisata_register_training' );

function arena_wisata_enqueue_assets() {
	$theme_version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'arena-wisata-style', get_stylesheet_uri(), array(), $theme_version );
	wp_enqueue_style( 'arena-wisata-main', get_template_directory_uri() . '/assets/css/main.css', array( 'arena-wisata-style' ), $theme_version );
	wp_enqueue_script( 'arena-wisata-main', get_template_directory_uri() . '/assets/js/main.js', array(), $theme_version, true );
	wp_localize_script(
		'arena-wisata-main',
		'arenaWisata',
		array(
			'menuOpen'  => __( 'Buka menu', 'arena-wisata' ),
			'menuClose' => __( 'Tutup menu', 'arena-wisata' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'arena_wisata_enqueue_assets' );

function arena_wisata_enqueue_form_alerts() {
	if ( ! is_page_template( 'page-contact.php' ) && ! is_page_template( 'page-register.php' ) ) {
		return;
	}
	wp_enqueue_script( 'sweetalert2', 'https://cdn.jsdelivr.net/npm/sweetalert2@11.26.26/dist/sweetalert2.all.min.js', array(), '11.26.26', true );
	wp_enqueue_script( 'arena-form-alerts', get_template_directory_uri() . '/assets/js/forms.js', array( 'sweetalert2' ), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'arena_wisata_enqueue_form_alerts' );

function arena_wisata_store_inquiry( $kind, $fields ) {
	$lines = array();
	foreach ( $fields as $label => $value ) {
		$lines[] = sanitize_text_field( $label ) . ': ' . sanitize_textarea_field( $value );
	}
	return wp_insert_post(
		array(
			'post_type'    => 'arena_inquiry',
			'post_status'  => 'private',
			'post_title'   => sprintf( '%s — %s', sanitize_text_field( $kind ), sanitize_text_field( $fields['Nama'] ?? 'Pengunjung' ) ),
			'post_content' => implode( "\n", $lines ),
		),
		true
	);
}

function arena_wisata_form_return_url( $field_name, $template_file ) {
	$pages     = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => $template_file, 'number' => 1 ) );
	$fallback  = $pages ? get_permalink( $pages[0] ) : home_url( '/' );
	$requested = isset( $_POST[ $field_name ] ) ? esc_url_raw( wp_unslash( $_POST[ $field_name ] ) ) : '';
	return wp_validate_redirect( $requested, $fallback );
}

function arena_wisata_handle_contact() {
	if ( ! isset( $_POST['arena_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arena_contact_nonce'] ) ), 'arena_contact_form' ) ) {
		wp_die( esc_html__( 'Permintaan tidak dapat diverifikasi. Silakan muat ulang halaman.', 'arena-wisata' ) );
	}
	$fields = array(
		'Nama'    => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'Email'   => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'Telepon' => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
		'Subjek'  => sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) ),
		'Pesan'   => sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ),
	);
	$back = arena_wisata_form_return_url( 'return_url', 'page-contact.php' );
	if ( ! $fields['Nama'] || ! is_email( $fields['Email'] ) || ! $fields['Subjek'] || ! $fields['Pesan'] ) {
		wp_safe_redirect( add_query_arg( 'contact', 'invalid', $back ) );
		exit;
	}
	$saved = arena_wisata_store_inquiry( 'Kontak', $fields );
	wp_safe_redirect( add_query_arg( 'contact', is_wp_error( $saved ) ? 'failed' : 'sent', $back ) );
	exit;
}
add_action( 'admin_post_arena_contact', 'arena_wisata_handle_contact' );
add_action( 'admin_post_nopriv_arena_contact', 'arena_wisata_handle_contact' );

function arena_wisata_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'arena_company',
		array(
			'title'    => __( 'Informasi perusahaan Arena Wisata', 'arena-wisata' ),
			'priority' => 130,
		)
	);
	$settings = array(
		'arena_company_name'    => array( __( 'Nama perusahaan', 'arena-wisata' ), 'PT FRESH GALANG MANDIRI', 'sanitize_text_field' ),
		'arena_company_address' => array( __( 'Alamat perusahaan', 'arena-wisata' ), 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'sanitize_textarea_field' ),
		'arena_phone'           => array( __( 'Nomor telepon', 'arena-wisata' ), '(0274) 422-1986', 'sanitize_text_field' ),
		'arena_email'           => array( __( 'Alamat email', 'arena-wisata' ), 'fresh_consultant@yahoo.com', 'sanitize_email' ),
	);
	foreach ( $settings as $id => $setting ) {
		$wp_customize->add_setting( $id, array( 'default' => $setting[1], 'sanitize_callback' => $setting[2], 'transport' => 'refresh' ) );
		$wp_customize->add_control( $id, array( 'label' => $setting[0], 'section' => 'arena_company', 'type' => 'text' ) );
	}
	foreach ( array( 'linkedin', 'instagram', 'facebook', 'youtube', 'tiktok' ) as $network ) {
		$id = 'arena_social_' . $network;
		$wp_customize->add_setting( $id, array( 'default' => '', 'sanitize_callback' => 'esc_url_raw', 'transport' => 'refresh' ) );
		$wp_customize->add_control( $id, array( 'label' => sprintf( __( 'URL %s', 'arena-wisata' ), ucfirst( $network ) ), 'section' => 'arena_company', 'type' => 'url' ) );
	}
}
add_action( 'customize_register', 'arena_wisata_customize_register' );

function arena_wisata_training_meta_fields() {
	return array(
		'_arena_mode'       => __( 'Metode (contoh: Tatap Muka / Online)', 'arena-wisata' ),
		'_arena_location'   => __( 'Kota / lokasi', 'arena-wisata' ),
		'_arena_dates'      => __( 'Tanggal pelatihan', 'arena-wisata' ),
		'_arena_certificate'=> __( 'Sertifikat (kosongkan untuk non sertifikasi)', 'arena-wisata' ),
		'_arena_modules'    => __( 'Modul yang dipelajari (satu baris per item)', 'arena-wisata' ),
		'_arena_requirements'=> __( 'Persyaratan peserta (satu baris per item)', 'arena-wisata' ),
		'_arena_facilities' => __( 'Fasilitas (satu baris per item)', 'arena-wisata' ),
		'_arena_methods'    => __( 'Training method (satu baris per item)', 'arena-wisata' ),
		'_arena_schedules'  => __( 'Jadwal tersedia, format Tanggal | Tempat | Kota (satu baris per jadwal)', 'arena-wisata' ),
	);
}

function arena_wisata_add_training_meta_box() {
	add_meta_box( 'arena-training-details', __( 'Informasi pelatihan', 'arena-wisata' ), 'arena_wisata_render_training_meta_box', 'training', 'normal', 'default' );
}
add_action( 'add_meta_boxes_training', 'arena_wisata_add_training_meta_box' );

function arena_wisata_render_training_meta_box( $post ) {
	wp_nonce_field( 'arena_save_training_details', 'arena_training_nonce' );
	foreach ( arena_wisata_training_meta_fields() as $key => $label ) {
		$value = get_post_meta( $post->ID, $key, true );
		$is_list = in_array( $key, array( '_arena_modules', '_arena_requirements', '_arena_facilities', '_arena_methods', '_arena_schedules' ), true );
		printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $key ), esc_html( $label ) );
		if ( $is_list ) {
			printf( '<textarea class="widefat" rows="4" id="%1$s" name="%1$s">%2$s</textarea></p>', esc_attr( $key ), esc_textarea( $value ) );
		} else {
			printf( '<input class="widefat" type="text" id="%1$s" name="%1$s" value="%2$s"></p>', esc_attr( $key ), esc_attr( $value ) );
		}
	}
}

function arena_wisata_save_training_meta( $post_id ) {
	if ( ! isset( $_POST['arena_training_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arena_training_nonce'] ) ), 'arena_save_training_details' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( arena_wisata_training_meta_fields() as $key => $label ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$value = sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
		if ( '' === trim( $value ) ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post_training', 'arena_wisata_save_training_meta' );

function arena_wisata_get_training_lines( $post_id, $meta_key ) {
	$value = get_post_meta( $post_id, $meta_key, true );
	if ( ! $value ) {
		return array();
	}
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $value ) ) ) );
}

function arena_wisata_handle_registration() {
	if ( ! isset( $_POST['arena_registration_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arena_registration_nonce'] ) ), 'arena_training_registration' ) ) {
		wp_die( esc_html__( 'Permintaan tidak dapat diverifikasi. Silakan kembali dan coba lagi.', 'arena-wisata' ) );
	}
	$fields = array(
		'training_title' => sanitize_text_field( wp_unslash( $_POST['training_title'] ?? '' ) ),
		'participants'   => max( 1, absint( $_POST['participants'] ?? 1 ) ),
		'company'        => sanitize_text_field( wp_unslash( $_POST['company'] ?? '' ) ),
		'full_name'      => sanitize_text_field( wp_unslash( $_POST['full_name'] ?? '' ) ),
		'email'          => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'          => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
		'message'        => sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ),
	);
	$back = arena_wisata_form_return_url( 'return_url', 'page-register.php' );
	if ( ! $fields['training_title'] || ! $fields['participants'] || ! $fields['company'] || ! $fields['full_name'] || ! is_email( $fields['email'] ) || ! $fields['phone'] ) {
		wp_safe_redirect( add_query_arg( 'registration', 'invalid', $back ) );
		exit;
	}
	$saved = arena_wisata_store_inquiry(
		'Pendaftaran pelatihan',
		array(
			'Nama'           => $fields['full_name'],
			'Email'          => $fields['email'],
			'No. HP'         => $fields['phone'],
			'Perusahaan'     => $fields['company'],
			'Pelatihan'      => $fields['training_title'],
			'Jumlah peserta' => (string) $fields['participants'],
			'Pesan'          => $fields['message'],
		)
	);
	if ( is_wp_error( $saved ) ) {
		wp_safe_redirect( add_query_arg( 'registration', 'failed', $back ) );
		exit;
	}
	$body = sprintf(
		"Pendaftaran pelatihan baru\n\nPelatihan: %s\nJumlah peserta: %d\nPerusahaan: %s\nNama: %s\nEmail: %s\nNo. HP: %s\nPesan: %s\n",
		$fields['training_title'], $fields['participants'], $fields['company'], $fields['full_name'], $fields['email'], $fields['phone'], $fields['message']
	);
	$sent = wp_mail( get_option( 'admin_email' ), sprintf( __( 'Pendaftaran pelatihan: %s', 'arena-wisata' ), $fields['training_title'] ), $body, array( 'Reply-To: ' . $fields['full_name'] . ' <' . $fields['email'] . '>' ) );
	wp_safe_redirect( add_query_arg( 'registration', $sent ? 'sent' : 'saved', $back ) );
	exit;
}
add_action( 'admin_post_arena_training_registration', 'arena_wisata_handle_registration' );
add_action( 'admin_post_nopriv_arena_training_registration', 'arena_wisata_handle_registration' );
