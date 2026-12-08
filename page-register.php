<?php
/** Template Name: Pendaftaran Pelatihan */
get_header();
$training_id = absint( $_GET['training_id'] ?? 0 );
$training    = $training_id ? get_post( $training_id ) : null;
$training_title = ( $training && 'training' === $training->post_type ) ? get_the_title( $training ) : '';
$registration_page_id      = get_queried_object_id();
$registration_return_url = $registration_page_id ? get_permalink( $registration_page_id ) : home_url( '/' );
if ( $training_id ) {
	$registration_return_url = add_query_arg( 'training_id', $training_id, $registration_return_url );
}
$registration_status = sanitize_key( $_GET['registration'] ?? '' );
while ( have_posts() ) : the_post();
	?>
	<main id="main-content" class="registration-page">
		<section class="registration-wrap content-shell">
			<aside class="registration-aside">
				<h1><?php esc_html_e( 'Pendaftaran Pelatihan', 'arena-wisata' ); ?></h1>
				<p><?php esc_html_e( 'Lengkapi data secara bertahap', 'arena-wisata' ); ?></p>
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/registration-worker.png' ); ?>" alt="<?php esc_attr_e( 'Tenaga kerja menggunakan tablet', 'arena-wisata' ); ?>" loading="lazy">
			</aside>
			<div class="registration-form-panel">
				<?php if ( 'sent' === $registration_status ) : ?>
					<div class="form-notice form-notice--success" role="status"><h2><?php esc_html_e( 'Pendaftaran terkirim', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Terima kasih. Tim kami akan menghubungi Anda setelah menerima pendaftaran ini.', 'arena-wisata' ); ?></p></div>
				<?php elseif ( 'saved' === $registration_status ) : ?>
					<div class="form-notice form-notice--success" role="status"><h2><?php esc_html_e( 'Pendaftaran tersimpan', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Data pendaftaran masuk ke database. Notifikasi email belum terkirim, tetapi tim kami tetap dapat melihatnya di Pesan Masuk.', 'arena-wisata' ); ?></p></div>
				<?php elseif ( 'failed' === $registration_status ) : ?>
					<div class="form-notice form-notice--error" role="alert"><h2><?php esc_html_e( 'Pendaftaran belum terkirim', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Sistem email belum dapat mengirim pesan. Silakan hubungi kami melalui kontak di footer.', 'arena-wisata' ); ?></p></div>
				<?php elseif ( 'invalid' === $registration_status ) : ?>
					<div class="form-notice form-notice--error" role="alert"><p><?php esc_html_e( 'Periksa kembali nama, email, nomor telepon, perusahaan, dan jumlah peserta.', 'arena-wisata' ); ?></p></div>
				<?php endif; ?>
				<form class="multistep-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-multistep-form>
					<h2><?php esc_html_e( 'Daftarkan kebutuhan pelatihan Anda', 'arena-wisata' ); ?></h2>
					<div class="step-progress" aria-label="<?php esc_attr_e( 'Langkah 1 dari 3', 'arena-wisata' ); ?>" data-progress>
						<div class="step-progress__bars"><span class="is-current"></span><span></span><span></span></div>
						<div class="step-progress__labels"><span data-step-label><?php esc_html_e( 'Langkah 1 dari 3', 'arena-wisata' ); ?></span><span><?php esc_html_e( 'Kebutuhan Pelatihan', 'arena-wisata' ); ?></span></div>
					</div>
					<input type="hidden" name="action" value="arena_training_registration">
					<?php wp_nonce_field( 'arena_training_registration', 'arena_registration_nonce' ); ?>
					<input type="hidden" name="return_url" value="<?php echo esc_url( $registration_return_url ); ?>">
					<fieldset class="form-step is-active" data-form-step>
						<legend><?php esc_html_e( 'Informasi Pelatihan', 'arena-wisata' ); ?></legend>
						<div class="form-step__grid">
							<label><?php esc_html_e( 'Judul Pelatihan', 'arena-wisata' ); ?><input type="text" name="training_title" value="<?php echo esc_attr( $training_title ); ?>" placeholder="<?php esc_attr_e( 'Masukan judul pelatihan', 'arena-wisata' ); ?>" required></label>
							<label><?php esc_html_e( 'Jumlah Peserta', 'arena-wisata' ); ?><input type="number" name="participants" min="1" placeholder="<?php esc_attr_e( 'Contoh: 10 Peserta', 'arena-wisata' ); ?>" required></label>
						</div>
						<label><?php esc_html_e( 'Nama Perusahaan', 'arena-wisata' ); ?> <span>*</span><input type="text" name="company" autocomplete="organization" placeholder="<?php esc_attr_e( 'Masukan nama perusahaan', 'arena-wisata' ); ?>" required></label>
					</fieldset>
					<fieldset class="form-step" data-form-step hidden>
						<legend><?php esc_html_e( 'Informasi Kontak', 'arena-wisata' ); ?></legend>
						<label><?php esc_html_e( 'Nama Lengkap', 'arena-wisata' ); ?> <span>*</span><input type="text" name="full_name" autocomplete="name" placeholder="<?php esc_attr_e( 'Masukkan nama lengkap Anda', 'arena-wisata' ); ?>" required></label>
						<label><?php esc_html_e( 'Email', 'arena-wisata' ); ?> <span>*</span><input type="email" name="email" autocomplete="email" placeholder="<?php esc_attr_e( 'Masukkan email Anda', 'arena-wisata' ); ?>" required></label>
						<label><?php esc_html_e( 'No Hp', 'arena-wisata' ); ?> <span>*</span><input type="tel" name="phone" autocomplete="tel" placeholder="<?php esc_attr_e( 'Masukkan nomor HP Anda', 'arena-wisata' ); ?>" required></label>
					</fieldset>
					<fieldset class="form-step" data-form-step hidden>
						<legend><?php esc_html_e( 'Konfirmasi Kebutuhan', 'arena-wisata' ); ?></legend>
						<label><?php esc_html_e( 'Pesan (opsional)', 'arena-wisata' ); ?><textarea name="message" rows="5" placeholder="<?php esc_attr_e( 'Tambahkan kebutuhan atau pertanyaan Anda', 'arena-wisata' ); ?>"></textarea></label>
						<p class="review-summary" data-registration-summary></p>
					</fieldset>
					<div class="form-step__actions"><button class="button button--back" type="button" data-step-back hidden><?php esc_html_e( 'Sebelumnya', 'arena-wisata' ); ?></button><button class="button" type="button" data-step-next><?php esc_html_e( 'Selanjutnya', 'arena-wisata' ); ?><span aria-hidden="true">›</span></button><button class="button" type="submit" data-step-submit hidden><?php esc_html_e( 'Kirim Pendaftaran', 'arena-wisata' ); ?></button></div>
				</form>
			</div>
		</section>
	</main>
	<?php
endwhile;
get_footer();
