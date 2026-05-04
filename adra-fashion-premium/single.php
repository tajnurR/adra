<?php
get_header();
?>
<main id="main" class="page-content">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="post-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="image-card" style="margin:1.5rem 0;"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php wp_link_pages(); ?>
				<?php the_tags( '<p class="post-tags">', ' ', '</p>' ); ?>
			</article>
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
</main>
<?php
get_footer();
