<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?> data-page="<?php echo esc_attr( adraf_body_data_page() ); ?>">
<?php wp_body_open(); ?>
<a class="skip" href="#main"><?php esc_html_e( 'Skip to content', 'adra-fashion-premium' ); ?></a>
<header class="site-header">
	<div class="wide topline">
		<a class="search-pill" href="<?php echo esc_url( adraf_get_setting( 'header_search_url' ) ); ?>">
			<?php echo esc_html( adraf_get_setting( 'header_search_text' ) ); ?>
		</a>
		<?php get_template_part( 'template-parts/site-brand' ); ?>
		<div class="header-actions">
			<a class="btn" href="<?php echo esc_url( adraf_get_setting( 'header_quote_url' ) ); ?>">
				<?php echo esc_html( adraf_get_setting( 'header_quote_text' ) ); ?>
			</a>
			<button aria-controls="nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'adra-fashion-premium' ); ?>" class="menu" type="button">
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
	<nav aria-label="<?php esc_attr_e( 'Primary navigation', 'adra-fashion-premium' ); ?>" class="nav" id="nav">
		<?php adraf_render_primary_menu(); ?>
	</nav>
</header>
