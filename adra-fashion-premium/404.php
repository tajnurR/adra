<?php
get_header();
?>
<main id="main" class="page-shell">
	<div class="container">
		<div class="banner reveal">
			<div>
				<span class="kicker"><?php esc_html_e( '404', 'adra-fashion-premium' ); ?></span>
				<h1><?php esc_html_e( 'The page you requested could not be found.', 'adra-fashion-premium' ); ?></h1>
				<p><?php esc_html_e( 'Use the primary menu or search to continue browsing.', 'adra-fashion-premium' ); ?></p>
			</div>
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go Home', 'adra-fashion-premium' ); ?></a>
		</div>
	</div>
</main>
<?php
get_footer();
