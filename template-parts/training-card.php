<?php
$mode     = get_post_meta( get_the_ID(), '_arena_mode', true );
$location = get_post_meta( get_the_ID(), '_arena_location', true );
$date     = get_post_meta( get_the_ID(), '_arena_dates', true );
?>
<article <?php post_class( 'training-card' ); ?>>
	<a class="training-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); else : ?><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/training-workers.png' ); ?>" alt="" loading="lazy"><?php endif; ?>
	</a>
	<div class="training-card__body">
		<?php if ( $mode ) : ?><span class="training-card__badge"><?php echo esc_html( $mode ); ?></span><?php endif; ?>
		<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<p class="training-card__meta"><?php echo esc_html( implode( '  |  ', array_filter( array( wp_strip_all_tags( get_the_term_list( get_the_ID(), 'training_category', '', ', ' ) ), $location ) ) ) ); ?></p>
		<?php if ( $date ) : ?><p class="training-card__date"><span aria-hidden="true">▦</span> <?php echo esc_html( $date ); ?></p><?php endif; ?>
	</div>
</article>
