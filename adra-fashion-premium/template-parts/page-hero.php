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
	<div aria-hidden="true" class="wave">
		<svg preserveAspectRatio="none" viewBox="0 0 1440 120">
			<path d="M0,58 C130,92 230,82 360,48 C520,8 640,14 790,57 C940,100 1060,97 1210,53 C1320,22 1380,28 1440,40 L1440,120 L0,120 Z" fill="currentColor"></path>
		</svg>
	</div>
</section>
