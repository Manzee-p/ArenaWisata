<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main-content" class="content-page article-reading-page">
		<article <?php post_class( 'article-reading content-shell' ); ?>>
			<a class="article-reading__back" href="<?php echo esc_url( get_permalink( get_page_by_path( 'artikel' ) ) ?: home_url( '/artikel/' ) ); ?>">← <?php esc_html_e( 'Kembali ke Artikel', 'arena-wisata' ); ?></a>
			<p class="article-reading__eyebrow"><?php esc_html_e( 'Wawasan K3', 'arena-wisata' ); ?> <span aria-hidden="true">/</span> <?php echo esc_html( get_the_date() ); ?></p>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?><figure class="article-reading__image"><?php the_post_thumbnail( 'full' ); ?></figure><?php endif; ?>
			<div class="article-reading__content"><?php the_content(); ?></div>
		</article>
	</main>
	<?php
endwhile;
get_footer();
