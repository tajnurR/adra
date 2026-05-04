<?php
get_header();
?>
<main id="main" class="page-shell">
	<div class="container">
		<div class="section-head reveal">
			<div>
				<span class="kicker"><?php esc_html_e( 'Archive', 'adra-fashion-premium' ); ?></span>
				<h1><?php the_archive_title(); ?></h1>
			</div>
			<?php the_archive_description( '<p class="lead">', '</p>' ); ?>
		</div>
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				?>
			</div>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
