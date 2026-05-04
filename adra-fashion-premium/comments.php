<?php
if ( post_password_required() ) {
	return;
}
?>
<section class="section">
	<div class="container">
		<?php if ( have_comments() ) : ?>
			<h2><?php esc_html_e( 'Comments', 'adra-fashion-premium' ); ?></h2>
			<ol class="comment-list">
				<?php wp_list_comments(); ?>
			</ol>
			<?php the_comments_pagination(); ?>
		<?php endif; ?>

		<?php comment_form(); ?>
	</div>
</section>

