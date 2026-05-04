<?php
$hero = isset( $args['hero'] ) ? $args['hero'] : array();
$label = isset( $args['label'] ) ? $args['label'] : '';
?>
<section class="page-hero" style="--img:url(<?php echo esc_url( $hero['image'] ); ?>)">
	<div class="container content reveal">
		<div class="crumbs">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'adra-fashion-premium' ); ?></a>
			<span>/</span>
			<span><?php echo esc_html( $label ); ?></span>
		</div>
		<span class="kicker"><?php echo esc_html( $hero['kicker'] ); ?></span>
		<h1><?php echo esc_html( $hero['title'] ); ?></h1>
		<p class="lead"><?php echo esc_html( $hero['text'] ); ?></p>
	</div>
</section>
