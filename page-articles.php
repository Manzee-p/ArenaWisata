<?php
/** Template Name: Artikel */
get_header();

if ( ! function_exists( 'arena_reading_minutes' ) ) {
	/** Perkiraan waktu baca (200 kata/menit). */
	function arena_reading_minutes( $post_id ) {
		$text  = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
		$words = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
		return max( 1, (int) ceil( count( $words ) / 200 ) );
	}
}
if ( ! function_exists( 'arena_primary_category_name' ) ) {
	/** Nama kategori pertama artikel (fallback: Wawasan K3). */
	function arena_primary_category_name( $post_id ) {
		$cats = get_the_category( $post_id );
		return $cats ? $cats[0]->name : __( 'Wawasan K3', 'arena-wisata' );
	}
}

$paged       = max( 1, absint( get_query_var( 'paged' ) ), absint( get_query_var( 'page' ) ) );
$search      = sanitize_text_field( wp_unslash( $_GET['artikel_q'] ?? '' ) );
$cat_slug    = sanitize_title( wp_unslash( $_GET['kategori'] ?? '' ) );
$has_filters = ( '' !== $search || '' !== $cat_slug );
$page_url    = get_permalink( get_queried_object_id() );
$categories  = get_categories( array( 'hide_empty' => true ) );
$fallback_img = get_template_directory_uri() . '/assets/images/training-workers.png';

// Artikel unggulan: artikel terbaru, hanya tampil di halaman 1 tanpa filter.
$featured_query = null;
$featured_id    = 0;
if ( ! $has_filters ) {
	$featured_query = new WP_Query(
		array(
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => 1,
			'ignore_sticky_posts' => true,
		)
	);
	if ( $featured_query->have_posts() ) {
		$featured_id = (int) $featured_query->posts[0]->ID;
	}
}

$args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 9,
	'paged'               => $paged,
	'ignore_sticky_posts' => true,
);
if ( $search ) {
	$args['s'] = $search;
}
if ( $cat_slug ) {
	$args['category_name'] = $cat_slug;
}
if ( $featured_id ) {
	$args['post__not_in'] = array( $featured_id );
}
$articles = new WP_Query( $args );
$total    = (int) $articles->found_posts + ( $featured_id ? 1 : 0 );

$add_args = array_filter(
	array(
		'artikel_q' => $search,
		'kategori'  => $cat_slug,
	),
	static function ( $value ) {
		return '' !== $value;
	}
);
?>
<main id="main-content" class="page-artikel">
	<section class="blog-head" aria-labelledby="blog-title">
		<div class="blog-head__inner content-shell">
			<div class="blog-head__copy">
				<p class="eyebrow"><?php esc_html_e( 'Wawasan keselamatan kerja', 'arena-wisata' ); ?></p>
				<h1 id="blog-title"><?php esc_html_e( 'Artikel', 'arena-wisata' ); ?></h1>
				<p class="blog-head__lead"><?php esc_html_e( 'Informasi dan panduan seputar pelatihan, kompetensi, dan keselamatan kerja.', 'arena-wisata' ); ?></p>
			</div>
			<form class="blog-search" role="search" method="get" action="<?php echo esc_url( $page_url ); ?>">
				<label class="screen-reader-text" for="blog-search"><?php esc_html_e( 'Cari artikel', 'arena-wisata' ); ?></label>
				<input id="blog-search" type="search" name="artikel_q" value="<?php echo esc_attr( $search ); ?>" autocomplete="off" enterkeyhint="search" placeholder="<?php esc_attr_e( 'Cari artikel...', 'arena-wisata' ); ?>">
				<?php if ( $cat_slug ) : ?>
					<input type="hidden" name="kategori" value="<?php echo esc_attr( $cat_slug ); ?>">
				<?php endif; ?>
				<?php if ( ! get_option( 'permalink_structure' ) ) : ?>
					<input type="hidden" name="page_id" value="<?php echo esc_attr( get_queried_object_id() ); ?>">
				<?php endif; ?>
				<button class="button" type="submit"><?php esc_html_e( 'Cari', 'arena-wisata' ); ?></button>
			</form>
		</div>

		<?php if ( count( $categories ) > 1 ) : ?>
			<nav class="blog-chips-wrap content-shell" aria-label="<?php esc_attr_e( 'Kategori artikel', 'arena-wisata' ); ?>">
				<ul class="blog-chips">
					<li>
						<a href="<?php echo esc_url( add_query_arg( array_filter( array( 'artikel_q' => $search ) ), $page_url ) ); ?>" class="<?php echo $cat_slug ? '' : 'is-active'; ?>" <?php echo $cat_slug ? '' : 'aria-current="true"'; ?>><?php esc_html_e( 'Semua', 'arena-wisata' ); ?></a>
					</li>
					<?php foreach ( $categories as $cat ) : ?>
						<li>
							<a href="<?php echo esc_url( add_query_arg( array_filter( array( 'kategori' => $cat->slug, 'artikel_q' => $search ) ), $page_url ) ); ?>" class="<?php echo $cat_slug === $cat->slug ? 'is-active' : ''; ?>" <?php echo $cat_slug === $cat->slug ? 'aria-current="true"' : ''; ?>>
								<?php echo esc_html( $cat->name ); ?> <span><?php echo esc_html( number_format_i18n( $cat->count ) ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</section>

	<section class="blog-body" aria-label="<?php esc_attr_e( 'Daftar artikel', 'arena-wisata' ); ?>">
		<div class="content-shell">
			<?php
			// ---------- Artikel unggulan ----------
			if ( $featured_query && $featured_id && 1 === $paged ) :
				while ( $featured_query->have_posts() ) :
					$featured_query->the_post();
					?>
					<article <?php post_class( 'blog-featured' ); ?>>
						<a class="blog-featured__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?>
							<?php else : ?>
								<img src="<?php echo esc_url( $fallback_img ); ?>" alt="">
							<?php endif; ?>
						</a>
						<div class="blog-featured__body">
							<span class="blog-badge"><?php esc_html_e( 'Artikel Terbaru', 'arena-wisata' ); ?></span>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p class="blog-featured__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p>
							<p class="blog-meta">
								<span><?php echo esc_html( arena_primary_category_name( get_the_ID() ) ); ?></span>
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<span><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d menit baca', 'arena-wisata' ), arena_reading_minutes( get_the_ID() ) ) ); ?></span>
							</p>
							<span class="button"><?php esc_html_e( 'Baca Artikel', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></span>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
			endif;
			?>

			<?php if ( $articles->have_posts() ) : ?>
				<div class="blog-section-title">
					<h2><?php echo $has_filters ? esc_html__( 'Hasil Pencarian', 'arena-wisata' ) : esc_html__( 'Semua Artikel', 'arena-wisata' ); ?></h2>
					<p aria-live="polite">
						<?php
						echo esc_html( sprintf( /* translators: %s: number of articles */ __( '%s artikel', 'arena-wisata' ), number_format_i18n( $total ) ) );
						if ( $search ) {
							echo ' · ' . esc_html( sprintf( /* translators: %s: keyword */ __( 'untuk “%s”', 'arena-wisata' ), $search ) );
						}
						?>
						<?php if ( $has_filters ) : ?>
							<a class="filter-reset" href="<?php echo esc_url( $page_url ); ?>"><?php esc_html_e( 'Reset', 'arena-wisata' ); ?></a>
						<?php endif; ?>
					</p>
				</div>

				<div class="blog-grid">
					<?php
					while ( $articles->have_posts() ) :
						$articles->the_post();
						?>
						<article <?php post_class( 'blog-card' ); ?>>
							<div class="blog-card__media">
								<span class="blog-card__cat"><?php echo esc_html( arena_primary_category_name( get_the_ID() ) ); ?></span>
								<a class="blog-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
									<?php else : ?>
										<img src="<?php echo esc_url( $fallback_img ); ?>" alt="" loading="lazy">
									<?php endif; ?>
								</a>
							</div>
							<div class="blog-card__body">
								<p class="blog-meta">
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
									<span><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d menit baca', 'arena-wisata' ), arena_reading_minutes( get_the_ID() ) ) ); ?></span>
								</p>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="blog-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
								<span class="blog-card__more"><?php esc_html_e( 'Baca artikel', 'arena-wisata' ); ?> <span aria-hidden="true">→</span></span>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<?php if ( $articles->max_num_pages > 1 ) : ?>
					<nav class="pagination" aria-label="<?php esc_attr_e( 'Navigasi halaman artikel', 'arena-wisata' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'total'     => $articles->max_num_pages,
									'current'   => $paged,
									'type'      => 'list',
									'prev_text' => '‹',
									'next_text' => '›',
									'add_args'  => $add_args,
								)
							)
						);
						?>
					</nav>
				<?php endif; ?>
				<?php wp_reset_postdata(); ?>
			<?php elseif ( ! $featured_id || 1 !== $paged ) : ?>
				<div class="empty-state">
					<div class="empty-state__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.7"></circle><path d="m16 16 4.2 4.2"></path></svg></div>
					<h2><?php echo $has_filters ? esc_html__( 'Artikel tidak ditemukan', 'arena-wisata' ) : esc_html__( 'Belum ada artikel', 'arena-wisata' ); ?></h2>
					<p><?php echo $has_filters ? esc_html__( 'Coba kata kunci lain atau pilih kategori yang berbeda.', 'arena-wisata' ) : esc_html__( 'Artikel terbaru akan ditampilkan di sini.', 'arena-wisata' ); ?></p>
					<?php if ( $has_filters ) : ?>
						<a class="button" href="<?php echo esc_url( $page_url ); ?>"><?php esc_html_e( 'Reset pencarian', 'arena-wisata' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php get_footer(); ?>