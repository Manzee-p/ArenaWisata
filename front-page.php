<?php
get_header();
$training_archive = get_post_type_archive_link( 'training' );
$featured_training = new WP_Query(
	array(
		'post_type'      => 'training',
		'post_status'    => 'publish',
		'posts_per_page' => 3,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>
<main id="main-content" class="home-page">
	<section class="home-masthead" aria-labelledby="home-title">
		<div class="home-masthead__shade" aria-hidden="true"></div>
		<div class="content-shell home-masthead__content">
			<p class="eyebrow"><?php esc_html_e( 'Program Pelatihan', 'arena-wisata' ); ?></p>
			<h1 id="home-title"><span><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan', 'arena-wisata' ); ?></span> <span><?php esc_html_e( 'Diri untuk Tantangan Profesional', 'arena-wisata' ); ?></span></h1>
			<a class="button home-masthead__button" href="<?php echo esc_url( $training_archive ); ?>"><?php esc_html_e( 'Jelajahi Program Pelatihan', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</section>

	<section class="home-intro content-shell">
		<div class="home-intro__label"><span><?php esc_html_e( 'Tentang layanan kami', 'arena-wisata' ); ?></span><i></i></div>
		<div><h2><?php esc_html_e( 'Pelatihan yang membantu tim memahami risiko dan bertindak lebih siap.', 'arena-wisata' ); ?></h2>
			<p><?php esc_html_e( 'Kebutuhan kompetensi setiap perusahaan dapat berbeda, mulai dari pengenalan bahaya, penggunaan alat pelindung diri, hingga pemahaman prosedur kerja yang aman. Karena itu, program pelatihan perlu disampaikan dengan tujuan yang jelas dan contoh yang dekat dengan kondisi pekerjaan peserta.', 'arena-wisata' ); ?></p>
			<p><?php esc_html_e( 'Fresh Consultant menyediakan pilihan pelatihan dengan metode daring maupun tatap muka. Pengunjung dapat membandingkan jadwal, lokasi, kurikulum, fasilitas, dan persyaratan pada halaman setiap program sebelum mengirimkan kebutuhan pendaftaran.', 'arena-wisata' ); ?></p>
		</div>
	</section>

	<section class="home-benefits">
		<div class="content-shell"><div class="home-section-heading"><p class="eyebrow"><?php esc_html_e( 'Dari kebutuhan hingga pembelajaran', 'arena-wisata' ); ?></p><h2><?php esc_html_e( 'Pilih program dengan informasi yang mudah dipahami.', 'arena-wisata' ); ?></h2></div>
			<div class="home-benefit-grid">
				<article><span>01</span><h3><?php esc_html_e( 'Kenali kebutuhan', 'arena-wisata' ); ?></h3><p><?php esc_html_e( 'Gunakan informasi program, metode, dan persyaratan untuk menentukan pelatihan yang paling sesuai dengan peran peserta.', 'arena-wisata' ); ?></p></article>
				<article><span>02</span><h3><?php esc_html_e( 'Pelajari kurikulum', 'arena-wisata' ); ?></h3><p><?php esc_html_e( 'Setiap halaman pelatihan memuat pokok materi serta informasi fasilitas dan jadwal yang tersedia untuk ditinjau sebelum mendaftar.', 'arena-wisata' ); ?></p></article>
				<article><span>03</span><h3><?php esc_html_e( 'Rencanakan bersama tim', 'arena-wisata' ); ?></h3><p><?php esc_html_e( 'Kirim jumlah peserta dan kebutuhan perusahaan agar tim kami dapat membantu menindaklanjuti rencana pelatihan Anda.', 'arena-wisata' ); ?></p></article>
			</div>
		</div>
	</section>

	<section class="home-featured content-shell">
		<div class="home-section-heading home-section-heading--row"><div><p class="eyebrow"><?php esc_html_e( 'Program pilihan', 'arena-wisata' ); ?></p><h2><?php esc_html_e( 'Mulai dari pelatihan yang Anda butuhkan.', 'arena-wisata' ); ?></h2></div><a class="home-text-link" href="<?php echo esc_url( $training_archive ); ?>"><?php esc_html_e( 'Lihat semua pelatihan', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></a></div>
		<div class="training-grid">
			<?php if ( $featured_training->have_posts() ) : while ( $featured_training->have_posts() ) : $featured_training->the_post(); get_template_part( 'template-parts/training-card' ); endwhile; wp_reset_postdata(); else : ?><p><?php esc_html_e( 'Pilihan pelatihan akan segera tersedia.', 'arena-wisata' ); ?></p><?php endif; ?>
		</div>
	</section>

	<section class="home-contact-cta"><div class="content-shell"><div><p class="eyebrow"><?php esc_html_e( 'Butuh rekomendasi?', 'arena-wisata' ); ?></p><h2><?php esc_html_e( 'Ceritakan kebutuhan pelatihan perusahaan Anda.', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Sampaikan topik, jumlah peserta, atau jadwal yang diharapkan. Tim kami akan membantu memberi informasi langkah selanjutnya.', 'arena-wisata' ); ?></p></div><a class="button button--light" href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ?: home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></a></div></section>
</main>
<?php get_footer(); ?>
