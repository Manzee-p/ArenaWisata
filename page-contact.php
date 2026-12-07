<?php
/** Template Name: Kontak */
get_header();
$contact_status = sanitize_key( $_GET['contact'] ?? '' );
?>
<main id="main-content" class="content-page contact-page">
	<section class="content-page__intro content-shell">
		<p class="eyebrow"><?php esc_html_e( 'Kami siap membantu', 'arena-wisata' ); ?></p>
		<h1><?php esc_html_e( 'Kontak', 'arena-wisata' ); ?></h1>
		<p><?php esc_html_e( 'Ceritakan kebutuhan pelatihan Anda. Tim Fresh Consultant akan menghubungi Anda.', 'arena-wisata' ); ?></p>
	</section>
	<section class="contact-layout content-shell">
		<div class="contact-details">
			<h2><?php esc_html_e( 'Hubungi Fresh Consultant', 'arena-wisata' ); ?></h2>
			<p><?php esc_html_e( 'Kirim pertanyaan atau kebutuhan pelatihan melalui formulir. Pesan akan tersimpan agar tim kami dapat menindaklanjutinya.', 'arena-wisata' ); ?></p>
			<div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true">☎</span><div><strong><?php esc_html_e( 'Telepon', 'arena-wisata' ); ?></strong><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', get_theme_mod( 'arena_phone', '(0274) 422-1986' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'arena_phone', '(0274) 422-1986' ) ); ?></a></div></div>
			<div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true">✉</span><div><strong><?php esc_html_e( 'Email', 'arena-wisata' ); ?></strong><a href="mailto:<?php echo esc_attr( sanitize_email( get_theme_mod( 'arena_email', 'fresh_consultant@yahoo.com' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'arena_email', 'fresh_consultant@yahoo.com' ) ); ?></a></div></div>
			<div class="contact-detail"><span class="contact-detail__icon" aria-hidden="true">⌖</span><div><strong><?php esc_html_e( 'Alamat', 'arena-wisata' ); ?></strong><span><?php echo esc_html( get_theme_mod( 'arena_company_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' ) ); ?></span></div></div>
		</div>
		<div class="contact-form-card">
			<?php if ( 'sent' === $contact_status ) : ?><div class="form-notice form-notice--success" role="status"><p><?php esc_html_e( 'Pesan Anda tersimpan. Tim kami akan segera menghubungi Anda.', 'arena-wisata' ); ?></p></div><?php elseif ( in_array( $contact_status, array( 'invalid', 'failed' ), true ) ) : ?><div class="form-notice form-notice--error" role="alert"><p><?php echo 'invalid' === $contact_status ? esc_html__( 'Periksa kembali nama, email, subjek, dan pesan Anda.', 'arena-wisata' ) : esc_html__( 'Pesan belum dapat disimpan. Silakan coba kembali.', 'arena-wisata' ); ?></p></div><?php endif; ?>
			<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-alert-form="contact">
				<h2><?php esc_html_e( 'Kirim pesan', 'arena-wisata' ); ?></h2>
				<input type="hidden" name="action" value="arena_contact"><?php wp_nonce_field( 'arena_contact_form', 'arena_contact_nonce' ); ?>
				<label><?php esc_html_e( 'Nama lengkap', 'arena-wisata' ); ?> <span>*</span><input name="name" type="text" autocomplete="name" placeholder="Nama Anda" required></label>
				<label><?php esc_html_e( 'Email', 'arena-wisata' ); ?> <span>*</span><input name="email" type="email" autocomplete="email" placeholder="nama@email.com" required></label>
				<label><?php esc_html_e( 'Nomor telepon', 'arena-wisata' ); ?><input name="phone" type="tel" autocomplete="tel" placeholder="Nomor yang dapat dihubungi"></label>
				<label><?php esc_html_e( 'Subjek', 'arena-wisata' ); ?> <span>*</span><input name="subject" type="text" placeholder="Kebutuhan pelatihan Anda" required></label>
				<label><?php esc_html_e( 'Pesan', 'arena-wisata' ); ?> <span>*</span><textarea name="message" rows="5" placeholder="Tuliskan pesan Anda" required></textarea></label>
				<button class="button" type="submit"><?php esc_html_e( 'Kirim pesan', 'arena-wisata' ); ?></button>
			</form>
		</div>
	</section>
</main>
<?php get_footer(); ?>
