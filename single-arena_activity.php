<?php
get_header();
while ( have_posts() ) :
	the_post();
	$activities_page = get_page_by_path( 'aktivitas' );
	$activities_url  = $activities_page ? get_permalink( $activities_page ) : home_url( '/aktivitas/' );
	$contact_page    = get_page_by_path( 'kontak' );
	$contact_url     = $contact_page ? get_permalink( $contact_page ) : home_url( '/?page_id=10' );
	?>
	<main id="main-content" class="activity-reading-page">
		<section class="activity-story-hero">
			<div class="content-shell activity-story-hero__inner">
				<div class="activity-story-hero__copy">
					<a class="activity-story-hero__back" href="<?php echo esc_url( $activities_url ); ?>"><span aria-hidden="true">←</span> <?php esc_html_e( 'Kembali ke Aktivitas', 'arena-wisata' ); ?></a>
					<p class="activity-story-hero__eyebrow"><?php esc_html_e( 'Catatan dari lapangan', 'arena-wisata' ); ?></p>
					<p class="activity-story-hero__date"><span aria-hidden="true">▦</span> <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></time><span class="activity-story-hero__separator" aria-hidden="true"></span><?php esc_html_e( 'Dokumentasi kegiatan', 'arena-wisata' ); ?></p>
					<h1><?php the_title(); ?></h1>
					<div class="activity-story-hero__lead"><?php the_excerpt(); ?></div>
					<a class="activity-story-hero__jump" href="#cerita-kegiatan"><?php esc_html_e( 'Baca cerita lengkap', 'arena-wisata' ); ?><span aria-hidden="true">↓</span></a>
				</div>
				<figure class="activity-story-hero__visual">
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/training-workers.png' ); ?>" alt="<?php esc_attr_e( 'Pekerja konstruksi berdiskusi tentang keselamatan kerja', 'arena-wisata' ); ?>">
					<?php endif; ?>
					<figcaption><span class="activity-story-hero__caption-mark" aria-hidden="true">FC</span><span><?php esc_html_e( 'Belajar bersama, bekerja lebih aman', 'arena-wisata' ); ?></span></figcaption>
				</figure>
			</div>
			<div class="activity-story-hero__ornament" aria-hidden="true"></div>
		</section>

		<section class="content-shell activity-story-layout" id="cerita-kegiatan" aria-label="<?php esc_attr_e( 'Cerita kegiatan dan catatan keselamatan', 'arena-wisata' ); ?>">
			<article <?php post_class( 'activity-reading' ); ?>>
				<div class="activity-reading__topline"><span><?php esc_html_e( 'Cerita kegiatan', 'arena-wisata' ); ?></span><span class="activity-reading__line" aria-hidden="true"></span></div>
				<div class="activity-single__content"><?php the_content(); ?></div>
				<div class="activity-reading__end"><span aria-hidden="true">✳</span><p><?php esc_html_e( 'Keselamatan tumbuh dari perhatian kecil yang dilakukan dengan konsisten.', 'arena-wisata' ); ?></p></div>
			</article>
			<aside class="activity-story-note" aria-labelledby="activity-note-title">
				<p class="activity-story-note__eyebrow"><?php esc_html_e( 'Untuk diterapkan', 'arena-wisata' ); ?></p>
				<h2 id="activity-note-title"><?php esc_html_e( 'Pengetahuan menjadi kebiasaan saat dipraktikkan.', 'arena-wisata' ); ?></h2>
				<p><?php esc_html_e( 'Gunakan pembelajaran dari kegiatan ini sebagai bahan diskusi tim. Sesuaikan setiap langkah dengan potensi bahaya, prosedur keselamatan, dan kondisi nyata di tempat kerja.', 'arena-wisata' ); ?></p>
				<ul>
					<li><span aria-hidden="true">01</span><?php esc_html_e( 'Kenali risiko sebelum memulai pekerjaan.', 'arena-wisata' ); ?></li>
					<li><span aria-hidden="true">02</span><?php esc_html_e( 'Pastikan perlengkapan dan prosedur siap digunakan.', 'arena-wisata' ); ?></li>
					<li><span aria-hidden="true">03</span><?php esc_html_e( 'Bangun kebiasaan saling mengingatkan.', 'arena-wisata' ); ?></li>
				</ul>
			</aside>
		</section>

		<section class="activity-story-cta">
			<div class="content-shell activity-story-cta__inner">
				<div><p class="activity-story-cta__eyebrow"><?php esc_html_e( 'Rencanakan kegiatan berikutnya', 'arena-wisata' ); ?></p><h2><?php esc_html_e( 'Perkuat budaya keselamatan di tempat kerja Anda.', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Diskusikan kebutuhan edukasi atau pelatihan tim bersama Fresh Consultant. Kami siap membantu merancang program yang sesuai dengan kebutuhan organisasi.', 'arena-wisata' ); ?></p></div>
				<a class="button" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Hubungi tim kami', 'arena-wisata' ); ?><span aria-hidden="true">↗</span></a>
			</div>
		</section>
	</main>
	<?php
endwhile;
get_footer();
