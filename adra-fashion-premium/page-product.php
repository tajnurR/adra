<?php
get_header();

$hero             = array(
	'kicker' => adraf_get_setting( 'product_hero_kicker' ),
	'title'  => adraf_get_setting( 'product_hero_title' ),
	'text'   => adraf_get_setting( 'product_hero_text' ),
	'image'  => adraf_get_setting( 'product_hero_image' ),
);
$products         = adraf_get_products( -1 );
$primary_products = array_slice( adraf_get_primary_product_categories(), 0, 3 );
$support_checks   = adraf_parse_lines( adraf_get_setting( 'product_support_checks' ) );
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'hero' => $hero, 'label' => 'Product' ) ); ?>

	<?php if ( ! empty( $primary_products ) ) : ?>
		<section class="section">
			<div class="container">
				<div class="section-head center reveal">
					<span class="kicker"><?php echo esc_html( adraf_get_setting( 'product_intro_kicker' ) ); ?></span>
					<h2><?php echo esc_html( adraf_get_setting( 'product_intro_title' ) ); ?></h2>
					<p class="lead"><?php echo esc_html( adraf_get_setting( 'product_intro_lead' ) ); ?></p>
				</div>
				<div class="category-box reveal">
					<div class="category-title">
						<h3><?php echo esc_html( adraf_get_setting( 'product_intro_box_title' ) ); ?></h3>
						<span><?php echo esc_html( adraf_get_setting( 'product_intro_box_note' ) ); ?></span>
					</div>
					<div class="products">
						<?php foreach ( $primary_products as $product ) : ?>
							<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) ); ?>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $products ) ) : ?>
		<section class="section soft">
			<div class="container">
				<div class="section-head reveal">
					<div>
						<span class="kicker"><?php echo esc_html( adraf_get_setting( 'product_filter_kicker' ) ); ?></span>
						<h2><?php echo esc_html( adraf_get_setting( 'product_filter_title' ) ); ?></h2>
					</div>
					<p class="lead"><?php echo esc_html( adraf_get_setting( 'product_filter_lead' ) ); ?></p>
				</div>
				<div class="filter reveal">
					<button class="active" data-filter="all"><?php esc_html_e( 'All', 'adra-fashion-premium' ); ?></button>
					<button data-filter="baby"><?php esc_html_e( 'Baby', 'adra-fashion-premium' ); ?></button>
					<button data-filter="man"><?php esc_html_e( 'Man', 'adra-fashion-premium' ); ?></button>
					<button data-filter="woman"><?php esc_html_e( 'Woman', 'adra-fashion-premium' ); ?></button>
				</div>
				<div class="products four">
					<?php foreach ( $products as $product ) : ?>
						<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="section">
		<div class="container grid-2">
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'product_support_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'product_support_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'product_support_lead' ) ); ?></p>
				<?php if ( ! empty( $support_checks ) ) : ?>
					<ul class="checks">
						<?php foreach ( $support_checks as $check ) : ?>
							<li><?php echo esc_html( $check ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="btn" href="<?php echo esc_url( adraf_get_setting( 'product_support_button_url' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'product_support_button_text' ) ); ?></a>
			</div>
			<div class="image-card reveal">
				<img alt="<?php esc_attr_e( 'Apparel workflow', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'product_support_image' ) ); ?>">
			</div>
		</div>
	</section>

	<?php adraf_render_page_content_block(); ?>
</main>
<?php
get_footer();
