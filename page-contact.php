<?php
/** Template Name: Kontak */
get_header();

$contact_status = sanitize_key( $_GET['contact'] ?? '' );
$phone   = get_theme_mod( 'arena_phone', '(0274) 422-1986' );
$email   = sanitize_email( get_theme_mod( 'arena_email', 'fresh_consultant@yahoo.com' ) );
$address = get_theme_mod( 'arena_company_address', 'No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162' );
$tel     = preg_replace( '/[^0-9+]/', '', $phone );
$map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
?>
<main id="main-content" class="kt-page contact-page">

	<!-- HERO -->
	<section class="kt-hero">
		<div class="kt-hero__shade"></div>
		<div class="kt-hero__content content-shell">
			<p class="eyebrow"><?php esc_html_e( 'Kami siap membantu', 'arena-wisata' ); ?></p>
			<h1><?php esc_html_e( 'Kontak', 'arena-wisata' ); ?> <span><?php esc_html_e( 'Fresh Consultant', 'arena-wisata' ); ?></span></h1>
			<p class="kt-hero__lead"><?php esc_html_e( 'Ceritakan kebutuhan pelatihan Anda. Tim Fresh Consultant akan menghubungi Anda.', 'arena-wisata' ); ?></p>
			<div class="kt-hero__actions">
				<a class="button" href="#kirim-pesan"><?php esc_html_e( 'Kirim Pesan', 'arena-wisata' ); ?> <span aria-hidden="true">↓</span></a>
				<a class="kt-hero__link" href="tel:<?php echo esc_attr( $tel ); ?>"><?php esc_html_e( 'Atau telepon langsung', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</div>
	</section>

	<!-- KARTU INFO -->
	<section class="kt-info content-shell" aria-label="<?php esc_attr_e( 'Informasi kontak', 'arena-wisata' ); ?>">
		<a class="kt-info__card" href="tel:<?php echo esc_attr( $tel ); ?>" data-reveal>
			<span class="kt-info__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
			</span>
			<span class="kt-info__text"><strong><?php esc_html_e( 'Telepon', 'arena-wisata' ); ?></strong><span><?php echo esc_html( $phone ); ?></span></span>
		</a>
		<a class="kt-info__card" href="mailto:<?php echo esc_attr( $email ); ?>" data-reveal>
			<span class="kt-info__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
			</span>
			<span class="kt-info__text"><strong><?php esc_html_e( 'Email', 'arena-wisata' ); ?></strong><span><?php echo esc_html( $email ); ?></span></span>
		</a>
		<a class="kt-info__card" href="<?php echo esc_url( $map_url ); ?>" target="_blank" rel="noopener" data-reveal>
			<span class="kt-info__icon" aria-hidden="true">
				<svg viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
			</span>
			<span class="kt-info__text"><strong><?php esc_html_e( 'Alamat', 'arena-wisata' ); ?></strong><span><?php echo esc_html( $address ); ?></span></span>
			<span class="kt-info__go" aria-hidden="true">↗</span>
		</a>
	</section>

	<!-- PANEL FORM -->
	<section class="kt-contact content-shell" id="kirim-pesan">
		<div class="kt-wrap" data-reveal>
			<aside class="kt-aside">
				<h2><?php esc_html_e( 'Ceritakan kebutuhan Anda', 'arena-wisata' ); ?></h2>
				<p><?php esc_html_e( 'Pesan Anda akan tersimpan agar tim kami dapat menindaklanjutinya.', 'arena-wisata' ); ?></p>
				<ol class="kt-steps">
					<li><span>1</span><div><strong><?php esc_html_e( 'Kirim pesan', 'arena-wisata' ); ?></strong><small><?php esc_html_e( 'Isi formulir dengan kebutuhan pelatihan Anda.', 'arena-wisata' ); ?></small></div></li>
					<li><span>2</span><div><strong><?php esc_html_e( 'Kami menghubungi Anda', 'arena-wisata' ); ?></strong><small><?php esc_html_e( 'Tim kami menindaklanjuti lewat email atau telepon.', 'arena-wisata' ); ?></small></div></li>
					<li><span>3</span><div><strong><?php esc_html_e( 'Rencanakan pelatihan', 'arena-wisata' ); ?></strong><small><?php esc_html_e( 'Diskusikan jadwal dan program yang paling sesuai.', 'arena-wisata' ); ?></small></div></li>
				</ol>
			</aside>

			<div class="kt-form-card">
				<?php if ( 'sent' === $contact_status ) : ?>
					<div class="form-notice form-notice--success" role="status"><p><?php esc_html_e( 'Pesan Anda tersimpan. Tim kami akan segera menghubungi Anda.', 'arena-wisata' ); ?></p></div>
				<?php elseif ( in_array( $contact_status, array( 'invalid', 'failed' ), true ) ) : ?>
					<div class="form-notice form-notice--error" role="alert"><p><?php echo 'invalid' === $contact_status ? esc_html__( 'Periksa kembali nama, email, subjek, dan pesan Anda.', 'arena-wisata' ) : esc_html__( 'Pesan belum dapat disimpan. Silakan coba kembali.', 'arena-wisata' ); ?></p></div>
				<?php endif; ?>

				<form class="kt-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" data-alert-form="contact">
					<h2><?php esc_html_e( 'Kirim pesan', 'arena-wisata' ); ?></h2>
					<input type="hidden" name="action" value="arena_contact">
					<?php wp_nonce_field( 'arena_contact_form', 'arena_contact_nonce' ); ?>
					<input type="hidden" name="return_url" value="<?php echo esc_url( get_permalink() ); ?>">

					<div class="kt-form__grid">
						<label class="kt-field">
							<span class="kt-field__label"><?php esc_html_e( 'Nama lengkap', 'arena-wisata' ); ?> <b>*</b></span>
							<input name="name" type="text" autocomplete="name" placeholder="Nama Anda" required>
						</label>
						<label class="kt-field">
							<span class="kt-field__label"><?php esc_html_e( 'Email', 'arena-wisata' ); ?> <b>*</b></span>
							<input name="email" type="email" autocomplete="email" placeholder="nama@email.com" required>
						</label>
						<label class="kt-field">
							<span class="kt-field__label"><?php esc_html_e( 'Nomor telepon', 'arena-wisata' ); ?></span>
							<input name="phone" type="tel" autocomplete="tel" placeholder="Nomor yang dapat dihubungi">
						</label>
						<label class="kt-field">
							<span class="kt-field__label"><?php esc_html_e( 'Subjek', 'arena-wisata' ); ?> <b>*</b></span>
							<input name="subject" type="text" placeholder="Kebutuhan pelatihan Anda" required>
						</label>
					</div>

					<label class="kt-field kt-field--full">
						<span class="kt-field__label"><?php esc_html_e( 'Pesan', 'arena-wisata' ); ?> <b>*</b></span>
						<textarea name="message" rows="5" maxlength="1500" placeholder="Tuliskan pesan Anda" required></textarea>
						<small class="kt-count" data-count>0 / 1500</small>
					</label>

					<button class="button kt-submit" type="submit"><?php esc_html_e( 'Kirim pesan', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></button>
				</form>
			</div>
		</div>
	</section>
</main>

<script>
(() => {
	const form = document.querySelector('[data-alert-form="contact"]');
	if (!form) return;
	const area = form.querySelector('textarea');
	const counter = form.querySelector('[data-count]');
	if (area && counter) {
		const update = () => { counter.textContent = `${area.value.length} / ${area.maxLength}`; };
		area.addEventListener('input', update);
		update();
	}
	form.addEventListener('submit', () => {
		if (form.checkValidity()) form.querySelector('button[type="submit"]')?.classList.add('is-loading');
	});
	const notice = document.querySelector('.kt-form-card .form-notice');
	if (notice) setTimeout(() => notice.scrollIntoView({ block: 'center', behavior: 'smooth' }), 250);
})();
</script>
<?php get_footer(); ?>
