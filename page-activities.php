<?php
/** Template Name: Aktivitas */
get_header();

$paged = max( 1, absint( get_query_var( 'paged' ) ) );
$activity_query = new WP_Query(
	array(
		'post_type'      => 'arena_activity',
		'post_status'    => 'publish',
		'posts_per_page' => 9,
		'paged'          => $paged,
		'orderby'        => 'date',
		'order'          => 'DESC',
	)
);
?>
<main id="main-content" class="activities-page">
	<section class="activity-hero">
		<div class="content-shell activity-hero__inner">
			<div class="activity-hero__copy">
				<p class="eyebrow"><?php esc_html_e( 'Cerita dan dokumentasi', 'arena-wisata' ); ?></p>
				<h1><?php esc_html_e( 'Aktivitas', 'arena-wisata' ); ?><span><?php esc_html_e( 'di lapangan', 'arena-wisata' ); ?></span></h1>
				<p><?php esc_html_e( 'Lihat kegiatan, sesi pembelajaran, dan kolaborasi Fresh Consultant bersama para peserta dan mitra. Setiap cerita menunjukkan proses berbagi pengetahuan keselamatan kerja.', 'arena-wisata' ); ?></p>
				<a class="activity-hero__link" href="#kegiatan-terbaru"><?php esc_html_e( 'Jelajahi kegiatan', 'arena-wisata' ); ?> <span aria-hidden="true">↓</span></a>
			</div>
			<aside class="activity-hero__note" aria-label="<?php esc_attr_e( 'Tentang aktivitas Fresh Consultant', 'arena-wisata' ); ?>">
				<span class="activity-hero__note-mark" aria-hidden="true">FC</span>
				<p class="activity-hero__note-label"><?php esc_html_e( 'Di balik setiap program', 'arena-wisata' ); ?></p>
				<p><?php esc_html_e( 'Edukasi, simulasi, dan pelatihan menjadi ruang untuk saling belajar dan membangun kepedulian terhadap keselamatan kerja.', 'arena-wisata' ); ?></p>
				<span class="activity-hero__note-rule" aria-hidden="true"></span>
			</aside>
		</div>
	</section>
	<section class="activity-list content-shell" id="kegiatan-terbaru" aria-labelledby="activity-list-title">
		<div class="activity-list__heading">
			<div><p class="eyebrow"><?php esc_html_e( 'Dokumentasi terbaru', 'arena-wisata' ); ?></p><h2 id="activity-list-title"><?php esc_html_e( 'Cerita dari setiap kegiatan', 'arena-wisata' ); ?></h2></div>
			<p><?php esc_html_e( 'Jelajahi momen dan pengalaman yang dibagikan dalam program kami.', 'arena-wisata' ); ?></p>
		</div>
		<?php if ( $activity_query->have_posts() ) : ?>
			<div class="activity-grid">
				<?php $activity_index = 0; while ( $activity_query->have_posts() ) : $activity_query->the_post(); $activity_class = 0 === $activity_index ? 'activity-card activity-card--featured' : 'activity-card activity-card--secondary'; ?>
					<article <?php post_class( $activity_class ); ?>>
						<a class="activity-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'alt' => '' ) ); else : ?><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/training-workers.png' ); ?>" alt=""><?php endif; ?>
						</a>
						<div class="activity-card__body">
							<p class="activity-card__date"><span><?php echo esc_html( get_the_date( 'd' ) ); ?></span> <?php echo esc_html( get_the_date( 'F Y' ) ); ?></p>
							<?php if ( 0 === $activity_index ) : ?><p class="activity-card__tag"><?php esc_html_e( 'Sorotan kegiatan', 'arena-wisata' ); ?></p><?php endif; ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<div class="activity-card__excerpt"><?php the_excerpt(); ?></div>
							<a class="activity-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Baca cerita kegiatan', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></a>
						</div>
					</article>
				<?php $activity_index++; endwhile; wp_reset_postdata(); ?>
			</div>
			<?php if ( $activity_query->max_num_pages > 1 ) : ?><nav class="activity-pagination" aria-label="<?php esc_attr_e( 'Halaman aktivitas', 'arena-wisata' ); ?>"><?php echo wp_kses_post( paginate_links( array( 'total' => $activity_query->max_num_pages, 'current' => $paged, 'type' => 'list' ) ) ); ?></nav><?php endif; ?>
		<?php else : ?>
			<div class="activity-empty"><span aria-hidden="true">✦</span><h2><?php esc_html_e( 'Kegiatan segera hadir', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Cerita dan dokumentasi kegiatan akan ditampilkan di sini setelah tersedia.', 'arena-wisata' ); ?></p></div>
		<?php endif; ?>
	</section>
	<section class="activity-contact">
		<div class="content-shell activity-contact__inner">
			<div><p class="eyebrow"><?php esc_html_e( 'Rencanakan bersama kami', 'arena-wisata' ); ?></p><h2><?php esc_html_e( 'Punya kebutuhan kegiatan atau pelatihan?', 'arena-wisata' ); ?></h2><p><?php esc_html_e( 'Ceritakan topik dan kebutuhan tim Anda. Kami siap membantu membahas program yang sesuai.', 'arena-wisata' ); ?></p></div>
			<a class="button button--light" href="<?php echo esc_url( get_permalink( get_page_by_path( 'kontak' ) ) ?: home_url( '/?page_id=10' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
