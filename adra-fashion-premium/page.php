<?php
get_header();
?>
<main id="main" class="page-content">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
			wp_link_pages();
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
