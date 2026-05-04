<article <?php post_class( 'post-card reveal' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="product-img"><?php the_post_thumbnail( 'medium_large' ); ?></div>
	<?php endif; ?>
	<div class="post-card__body">
		<div class="post-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php the_excerpt(); ?>
		<?php the_tags( '<p class="post-tags">', ' ', '</p>' ); ?>
	</div>
</article>
