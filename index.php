<?php
get_header();
?>
<main id="main-content" class="site-main content-shell">
	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'post-list__item' ); ?>>
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p class="post-list__meta"><?php echo esc_html( get_the_date() ); ?></p>
					<div><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Belum ada konten.', 'arena-wisata' ); ?></h1>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
