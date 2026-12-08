<?php
get_header();

$training_archive = get_post_type_archive_link( 'training' );
$search_term      = sanitize_text_field( wp_unslash( $_GET['training_search'] ?? '' ) );
$category         = absint( $_GET['training_category'] ?? 0 );
$location         = sanitize_text_field( wp_unslash( $_GET['training_location'] ?? '' ) );
$mode             = sanitize_text_field( wp_unslash( $_GET['training_mode'] ?? '' ) );
$certificate      = sanitize_text_field( wp_unslash( $_GET['training_certificate'] ?? '' ) );
$sort             = sanitize_key( $_GET['training_sort'] ?? 'date' );
$paged            = max( 1, absint( get_query_var( 'paged' ) ) );
$meta_query       = array();

if ( $location ) {
	$meta_query[] = array( 'key' => '_arena_location', 'value' => $location, 'compare' => 'LIKE' );
}
if ( $mode ) {
	$meta_query[] = array( 'key' => '_arena_mode', 'value' => $mode, 'compare' => 'LIKE' );
}
if ( 'yes' === $certificate ) {
	$meta_query[] = array( 'key' => '_arena_certificate', 'compare' => 'EXISTS' );
} elseif ( 'no' === $certificate ) {
	$meta_query[] = array(
		'relation' => 'OR',
		array( 'key' => '_arena_certificate', 'compare' => 'NOT EXISTS' ),
		array( 'key' => '_arena_certificate', 'value' => '', 'compare' => '=' ),
	);
}

$query_args = array(
	'post_type'      => 'training',
	'post_status'    => 'publish',
	'posts_per_page' => 12,
	'paged'          => $paged,
	's'              => $search_term,
	'orderby'        => 'title' === $sort ? 'title' : 'date',
	'order'          => 'oldest' === $sort ? 'ASC' : 'DESC',
);
if ( $category ) {
	$query_args['tax_query'] = array( array( 'taxonomy' => 'training_category', 'field' => 'term_id', 'terms' => $category ) );
}
if ( $meta_query ) {
	$query_args['meta_query'] = array_merge( array( 'relation' => 'AND' ), $meta_query );
}

$training_query  = new WP_Query( $query_args );
$categories      = get_terms( array( 'taxonomy' => 'training_category', 'hide_empty' => false ) );
$locations       = get_posts( array( 'post_type' => 'training', 'post_status' => 'publish', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_arena_location' ) );
$location_values = array_unique( array_filter( array_map( static function ( $post_id ) { return get_post_meta( $post_id, '_arena_location', true ); }, $locations ) ) );
$current_url     = $training_archive ? $training_archive : home_url( '/' );

$found       = (int) $training_query->found_posts;
$has_filters = $search_term || $category || $location || $mode || $certificate || 'date' !== $sort;

// Pertahankan filter saat pindah halaman (pagination).
$add_args = array_filter(
	array(
		'training_search'      => $search_term,
		'training_category'    => $category ? $category : '',
		'training_location'    => $location,
		'training_mode'        => $mode,
		'training_certificate' => $certificate,
		'training_sort'        => 'date' !== $sort ? $sort : '',
	),
	static function ( $value ) { return '' !== $value; }
);
?>
<main id="main-content" class="catalog-page training-archive-page">
	<section class="catalog-hero" aria-labelledby="catalog-title">
		<div class="catalog-hero__shade"></div>
		<div class="catalog-hero__content content-shell">
			<p class="eyebrow"><?php esc_html_e( 'Katalog Program', 'arena-wisata' ); ?></p>
			<h1 id="catalog-title"><span><?php esc_html_e( 'Temukan Pelatihan', 'arena-wisata' ); ?></span> <span><?php esc_html_e( 'yang Sesuai Kebutuhan Anda', 'arena-wisata' ); ?></span></h1>
			<p class="training-archive__intro"><?php esc_html_e( 'Bandingkan program berdasarkan kategori, metode, sertifikasi, dan lokasi. Buka detail setiap pelatihan untuk melihat kurikulum serta jadwalnya.', 'arena-wisata' ); ?></p>
		</div>
	</section>

	<section class="catalog-results" aria-label="<?php esc_attr_e( 'Cari dan pilih pelatihan', 'arena-wisata' ); ?>">
		<div class="content-shell">
			<form id="hasil" class="training-filter" method="get" action="<?php echo esc_url( $current_url ); ?>#hasil" data-training-filter>
				<input type="hidden" name="post_type" value="training">
				<div class="training-filter__search">
					<label class="screen-reader-text" for="training-search"><?php esc_html_e( 'Cari pelatihan atau kompetensi', 'arena-wisata' ); ?></label>
					<input id="training-search" type="search" name="training_search" value="<?php echo esc_attr( $search_term ); ?>" autocomplete="off" enterkeyhint="search" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'arena-wisata' ); ?>">
					<button class="button" type="submit"><?php esc_html_e( 'Cari Pelatihan', 'arena-wisata' ); ?></button>
				</div>

				<div class="training-filter__options">
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Kategori', 'arena-wisata' ); ?></span>
						<select name="training_category">
							<option value="0"><?php esc_html_e( 'Semua Kategori', 'arena-wisata' ); ?></option>
							<?php if ( ! is_wp_error( $categories ) ) : foreach ( $categories as $term ) : ?>
								<option value="<?php echo esc_attr( $term->term_id ); ?>" <?php selected( $category, $term->term_id ); ?>><?php echo esc_html( $term->name ); ?></option>
							<?php endforeach; endif; ?>
						</select>
					</label>
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Metode', 'arena-wisata' ); ?></span>
						<select name="training_mode">
							<option value=""><?php esc_html_e( 'Semua Metode', 'arena-wisata' ); ?></option>
							<option value="Online" <?php selected( $mode, 'Online' ); ?>>Online</option>
							<option value="Tatap Muka" <?php selected( $mode, 'Tatap Muka' ); ?>>Tatap Muka</option>
						</select>
					</label>
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Sertifikasi', 'arena-wisata' ); ?></span>
						<select name="training_certificate">
							<option value=""><?php esc_html_e( 'Semua Sertifikasi', 'arena-wisata' ); ?></option>
							<option value="yes" <?php selected( $certificate, 'yes' ); ?>><?php esc_html_e( 'Bersertifikat', 'arena-wisata' ); ?></option>
							<option value="no" <?php selected( $certificate, 'no' ); ?>><?php esc_html_e( 'Non Sertifikasi', 'arena-wisata' ); ?></option>
						</select>
					</label>
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Lokasi', 'arena-wisata' ); ?></span>
						<select name="training_location">
							<option value=""><?php esc_html_e( 'Semua Lokasi', 'arena-wisata' ); ?></option>
							<?php foreach ( $location_values as $item ) : ?>
								<option value="<?php echo esc_attr( $item ); ?>" <?php selected( $location, $item ); ?>><?php echo esc_html( $item ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Urutkan', 'arena-wisata' ); ?></span>
						<select name="training_sort">
							<option value="date" <?php selected( $sort, 'date' ); ?>><?php esc_html_e( 'Terbaru', 'arena-wisata' ); ?></option>
							<option value="oldest" <?php selected( $sort, 'oldest' ); ?>><?php esc_html_e( 'Terlama', 'arena-wisata' ); ?></option>
							<option value="title" <?php selected( $sort, 'title' ); ?>><?php esc_html_e( 'Nama A–Z', 'arena-wisata' ); ?></option>
						</select>
					</label>
				</div>

				<p class="training-filter__summary" aria-live="polite">
					<span>
						<?php
						printf(
							wp_kses( __( 'Menampilkan <strong>%s</strong> pelatihan', 'arena-wisata' ), array( 'strong' => array() ) ),
							esc_html( number_format_i18n( $found ) )
						);
						if ( $search_term ) {
							echo ' ' . esc_html( sprintf( /* translators: %s: search keyword */ __( 'untuk “%s”', 'arena-wisata' ), $search_term ) );
						}
						?>
					</span>
					<?php if ( $has_filters ) : ?>
						<a class="filter-reset" href="<?php echo esc_url( $current_url . '#hasil' ); ?>"><?php esc_html_e( 'Reset filter', 'arena-wisata' ); ?></a>
					<?php endif; ?>
				</p>
			</form>

			<?php
			$groups = array(
				array(
					'title'      => __( 'Sertifikasi', 'arena-wisata' ),
					'meta_query' => array( array( 'key' => '_arena_certificate', 'value' => '', 'compare' => '!=' ) ),
				),
				array(
					'title'      => __( 'Non Sertifikasi', 'arena-wisata' ),
					'meta_query' => array(
						'relation' => 'OR',
						array( 'key' => '_arena_certificate', 'compare' => 'NOT EXISTS' ),
						array( 'key' => '_arena_certificate', 'value' => '', 'compare' => '=' ),
					),
				),
			);

			if ( $training_query->have_posts() ) :
				foreach ( $groups as $group ) :
					$group_args               = $query_args;
					$group_args['meta_query'] = isset( $query_args['meta_query'] )
						? array_merge( array( 'relation' => 'AND' ), $query_args['meta_query'], array( $group['meta_query'] ) )
						: $group['meta_query'];
					$group_query              = new WP_Query( $group_args );

					if ( $group_query->have_posts() ) :
						$group_id = sanitize_title( $group['title'] );
						?>
						<section class="training-group" aria-labelledby="<?php echo esc_attr( $group_id ); ?>">
							<h2 id="<?php echo esc_attr( $group_id ); ?>"><?php echo esc_html( $group['title'] ); ?></h2>
							<div class="training-grid">
								<?php
								while ( $group_query->have_posts() ) :
									$group_query->the_post();
									get_template_part( 'template-parts/training-card' );
								endwhile;
								?>
							</div>
						</section>
						<?php
					endif;
					wp_reset_postdata();
				endforeach;

				if ( $training_query->max_num_pages > 1 ) :
					?>
					<nav class="pagination" aria-label="<?php esc_attr_e( 'Halaman pelatihan', 'arena-wisata' ); ?>">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'total'     => $training_query->max_num_pages,
									'current'   => $paged,
									'prev_text' => '‹',
									'next_text' => '›',
									'type'      => 'list',
									'add_args'  => $add_args,
								)
							)
						);
						?>
					</nav>
					<?php
				endif;
			else :
				?>
				<div class="empty-state">
					<div class="empty-state__icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.7"></circle><path d="m16 16 4.2 4.2"></path></svg></div>
					<h2><?php esc_html_e( 'Pelatihan belum tersedia', 'arena-wisata' ); ?></h2>
					<p><?php esc_html_e( 'Coba ubah kata kunci atau longgarkan filter yang dipilih. Anda juga bisa menambahkan pelatihan dari dashboard WordPress.', 'arena-wisata' ); ?></p>
					<?php if ( $has_filters ) : ?>
						<a class="button" href="<?php echo esc_url( $current_url . '#hasil' ); ?>"><?php esc_html_e( 'Reset filter', 'arena-wisata' ); ?></a>
					<?php endif; ?>
				</div>
				<?php
			endif;
			wp_reset_postdata();
			?>
		</div>
	</section>
</main>
<?php get_footer(); ?>
