<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function adraf_child_enqueue_styles() {
	wp_enqueue_style(
		'adraf-child-style',
		get_stylesheet_uri(),
		array( 'adraf-theme' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'adraf_child_enqueue_styles' );

