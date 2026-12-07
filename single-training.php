<?php
get_header();
while ( have_posts() ) :
	the_post();
	$post_id       = get_the_ID();
	$location      = get_post_meta( $post_id, '_arena_location', true );
	$dates         = get_post_meta( $post_id, '_arena_dates', true );
	$mode          = get_post_meta( $post_id, '_arena_mode', true );
	$certificate   = get_post_meta( $post_id, '_arena_certificate', true );
	$modules       = arena_wisata_get_training_lines( $post_id, '_arena_modules' );
	$requirements  = arena_wisata_get_training_lines( $post_id, '_arena_requirements' );
	$facilities    = arena_wisata_get_training_lines( $post_id, '_arena_facilities' );
	$methods       = arena_wisata_get_training_lines( $post_id, '_arena_methods' );
	$schedules     = arena_wisata_get_training_lines( $post_id, '_arena_schedules' );
	$module_groups = array();
	$current_group = __( 'Kelompok Materi', 'arena-wisata' );
	foreach ( $modules as $module_line ) {
		if ( 0 === strpos( $module_line, '# ' ) ) {
			$current_group = trim( substr( $module_line, 2 ) );
			if ( ! isset( $module_groups[ $current_group ] ) ) {
				$module_groups[ $current_group ] = array();
			}
			continue;
		}
		$module_groups[ $current_group ][] = $module_line;
	}
	$register_page = get_page_by_path( 'pendaftaran' );
	$register_url  = $register_page ? get_permalink( $register_page ) : home_url( '/pendaftaran/' );
	?>
	<main id="main-content" class="training-detail">
		<section class="detail-hero content-shell">
			<div class="detail-hero__copy">
				<h1><?php the_title(); ?></h1>
				<?php if ( $certificate ) : ?><p class="detail-certificate"><span aria-hidden="true">✓</span><?php echo esc_html( $certificate ); ?></p><?php endif; ?>
				<a class="button" href="<?php echo esc_url( add_query_arg( 'training_id', $post_id, $register_url ) ); ?>"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'arena-wisata' ); ?></a>
			</div>
			<div class="detail-hero__image">
				<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'fetchpriority' => 'high' ) ); else : ?><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/training-workers.png' ); ?>" alt="<?php esc_attr_e( 'Dua tenaga kerja berdiskusi di lokasi konstruksi', 'arena-wisata' ); ?>" fetchpriority="high"><?php endif; ?>
			</div>
		</section>
		<div class="detail-facts">
			<div class="content-shell detail-facts__inner">
				<p><span aria-hidden="true">▦</span><?php echo esc_html( $dates ?: get_the_date() ); ?></p>
				<p><span aria-hidden="true">▣</span><?php echo esc_html( $mode ?: __( 'Informasi metode belum tersedia', 'arena-wisata' ) ); ?></p>
				<p><span aria-hidden="true">⌖</span><?php echo esc_html( $location ?: __( 'Lokasi akan diumumkan', 'arena-wisata' ) ); ?></p>
			</div>
		</div>
		<nav class="detail-tabs" aria-label="<?php esc_attr_e( 'Bagian halaman pelatihan', 'arena-wisata' ); ?>" data-detail-tabs>
			<div class="content-shell detail-tabs__inner">
				<a href="#overview" class="is-active"><?php esc_html_e( 'Overview', 'arena-wisata' ); ?></a>
				<?php if ( $modules ) : ?><a href="#modules"><?php esc_html_e( 'Kurikulum', 'arena-wisata' ); ?></a><?php endif; ?>
				<?php if ( $requirements ) : ?><a href="#requirements"><?php esc_html_e( 'Persyaratan', 'arena-wisata' ); ?></a><?php endif; ?>
				<?php if ( $facilities ) : ?><a href="#facilities"><?php esc_html_e( 'Fasilitas', 'arena-wisata' ); ?></a><?php endif; ?>
				<?php if ( $methods ) : ?><a href="#methods"><?php esc_html_e( 'Metode Pelatihan', 'arena-wisata' ); ?></a><?php endif; ?>
				<?php if ( $schedules ) : ?><a href="#schedules"><?php esc_html_e( 'Jadwal', 'arena-wisata' ); ?></a><?php endif; ?>
			</div>
		</nav>
		<div class="content-shell detail-layout">
			<div class="detail-content">
				<section id="overview" class="detail-section">
					<h2><?php esc_html_e( 'Tentang Pelatihan', 'arena-wisata' ); ?></h2>
					<div class="entry-content"><?php the_content(); ?></div>
				</section>
				<?php
			$lists = array(
				'modules' => array( 'title' => __( 'Modul yang Dipelajari', 'arena-wisata' ), 'items' => $modules, 'class' => 'accordion' ),
				'requirements' => array( 'title' => __( 'Persyaratan Peserta', 'arena-wisata' ), 'items' => $requirements, 'class' => 'detail-list' ),
				'facilities' => array( 'title' => __( 'Fasilitas', 'arena-wisata' ), 'items' => $facilities, 'class' => 'detail-list' ),
				'methods' => array( 'title' => __( 'Metode Pelatihan', 'arena-wisata' ), 'items' => $methods, 'class' => 'detail-list' ),
			);
			foreach ( $lists as $anchor => $list ) :
				if ( ! $list['items'] ) {
					continue;
				}
				?>
				<section id="<?php echo esc_attr( $anchor ); ?>" class="detail-section">
					<h2><?php echo esc_html( $list['title'] ); ?></h2>
					<?php if ( 'accordion' === $list['class'] ) : ?>
						<?php foreach ( $module_groups as $group_title => $group_items ) : if ( ! $group_items ) { continue; } ?><details class="curriculum" open><summary><?php echo esc_html( $group_title ); ?></summary><ul><?php foreach ( $group_items as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?></ul></details><?php endforeach; ?>
					<?php else : ?>
						<ul class="detail-list"><?php foreach ( $list['items'] as $item ) : ?><li><?php echo esc_html( $item ); ?></li><?php endforeach; ?></ul>
					<?php endif; ?>
				</section>
				<?php
			endforeach;
			if ( $schedules ) :
				?>
				<section id="schedules" class="detail-section">
					<h2><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'arena-wisata' ); ?></h2>
					<div class="schedule-table" role="table" aria-label="<?php esc_attr_e( 'Jadwal pelatihan', 'arena-wisata' ); ?>">
						<div class="schedule-table__row schedule-table__row--head" role="row"><span role="columnheader"><?php esc_html_e( 'Tanggal', 'arena-wisata' ); ?></span><span role="columnheader"><?php esc_html_e( 'Tempat', 'arena-wisata' ); ?></span><span role="columnheader"><?php esc_html_e( 'Kota', 'arena-wisata' ); ?></span></div>
						<?php foreach ( $schedules as $schedule ) : $cells = array_pad( array_map( 'trim', explode( '|', $schedule ) ), 3, '—' ); ?><div class="schedule-table__row" role="row"><span role="cell"><?php echo esc_html( $cells[0] ); ?></span><span role="cell"><?php echo esc_html( $cells[1] ); ?></span><span role="cell"><?php echo esc_html( $cells[2] ); ?></span></div><?php endforeach; ?>
					</div>
				</section>
				<?php endif; ?>
			</div>
			<aside class="registration-card" id="registration-card" aria-labelledby="registration-card-title">
				<h2 id="registration-card-title"><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'arena-wisata' ); ?></h2>
				<?php if ( 'sent' === sanitize_key( $_GET['registration'] ?? '' ) ) : ?><p class="form-notice form-notice--success" role="status"><?php esc_html_e( 'Pendaftaran terkirim. Tim kami akan menghubungi Anda.', 'arena-wisata' ); ?></p><?php elseif ( 'failed' === sanitize_key( $_GET['registration'] ?? '' ) ) : ?><p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'Email belum terkirim. Silakan coba kembali atau hubungi kami.', 'arena-wisata' ); ?></p><?php elseif ( 'invalid' === sanitize_key( $_GET['registration'] ?? '' ) ) : ?><p class="form-notice form-notice--error" role="alert"><?php esc_html_e( 'Periksa kembali kelengkapan formulir.', 'arena-wisata' ); ?></p><?php endif; ?>
				<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="contact-form">
					<input type="hidden" name="action" value="arena_training_registration">
					<input type="hidden" name="training_title" value="<?php echo esc_attr( get_the_title() ); ?>">
					<?php wp_nonce_field( 'arena_training_registration', 'arena_registration_nonce' ); ?>
					<label><?php esc_html_e( 'Nama Lengkap', 'arena-wisata' ); ?> <span>*</span><input type="text" name="full_name" autocomplete="name" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'arena-wisata' ); ?>" required></label>
					<label><?php esc_html_e( 'Nama Perusahaan', 'arena-wisata' ); ?> <span>*</span><input type="text" name="company" autocomplete="organization" placeholder="<?php esc_attr_e( 'Masukkan nama perusahaan', 'arena-wisata' ); ?>" required></label>
					<label><?php esc_html_e( 'Email', 'arena-wisata' ); ?> <span>*</span><input type="email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'arena-wisata' ); ?>" required></label>
					<label><?php esc_html_e( 'No Hp', 'arena-wisata' ); ?> <span>*</span><input type="tel" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'arena-wisata' ); ?>" required></label>
					<label><?php esc_html_e( 'Judul Pelatihan', 'arena-wisata' ); ?><input type="text" value="<?php echo esc_attr( get_the_title() ); ?>" readonly></label>
					<label><?php esc_html_e( 'Pesan', 'arena-wisata' ); ?><textarea name="message" rows="3" placeholder="<?php esc_attr_e( 'Tulis pesan Anda', 'arena-wisata' ); ?>"></textarea></label>
					<button class="button button--wide" type="submit"><?php esc_html_e( 'Daftar Pelatihan Sekarang', 'arena-wisata' ); ?></button>
				</form>
			</aside>
		</div>
		<section class="related-training">
			<div class="content-shell"><h2><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'arena-wisata' ); ?></h2>
				<div class="training-grid training-grid--related">
					<?php $related = new WP_Query( array( 'post_type' => 'training', 'post_status' => 'publish', 'posts_per_page' => 3, 'post__not_in' => array( $post_id ), 'orderby' => 'date', 'order' => 'DESC' ) ); if ( $related->have_posts() ) : while ( $related->have_posts() ) : $related->the_post(); get_template_part( 'template-parts/training-card' ); endwhile; wp_reset_postdata(); else : ?><p><?php esc_html_e( 'Belum ada pelatihan lain yang tersedia.', 'arena-wisata' ); ?></p><?php endif; ?>
				</div>
			</div>
		</section>
	</main>
	<?php
endwhile;
get_footer();
