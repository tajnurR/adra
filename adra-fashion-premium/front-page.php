<?php
get_header();

$slides             = adraf_get_hero_slides();
$primary_products   = array_slice( adraf_get_primary_product_categories(), 0, 3 );
$concerns           = array_slice( adraf_get_concerns( 3 ), 0, 3 );
$service_items      = adraf_parse_structured_lines( adraf_get_setting( 'home_service_items' ) );
$service_cards      = adraf_parse_structured_lines( adraf_get_setting( 'home_service_cards' ) );
$global_stats       = adraf_parse_structured_lines( adraf_get_setting( 'home_global_stats' ) );
$intro_checks       = adraf_parse_lines( adraf_get_setting( 'home_intro_checks' ) );
?>
<main id="main">
	<section aria-label="Featured slides" class="hero">
		<?php foreach ( $slides as $index => $slide ) : ?>
			<?php get_template_part( 'template-parts/hero-slide', null, array( 'slide' => $slide, 'active' => 0 === $index ) ); ?>
		<?php endforeach; ?>
		<div class="slider-controls">
			<button aria-label="<?php esc_attr_e( 'Previous slide', 'adra-fashion-premium' ); ?>" class="slider-btn" data-prev>&lsaquo;</button>
			<button aria-label="<?php esc_attr_e( 'Next slide', 'adra-fashion-premium' ); ?>" class="slider-btn" data-next>&rsaquo;</button>
		</div>
		<div class="dots">
			<?php foreach ( $slides as $index => $slide ) : ?>
				<button aria-label="<?php echo esc_attr( sprintf( 'Slide %d', $index + 1 ) ); ?>" class="dot<?php echo 0 === $index ? ' active' : ''; ?>"></button>
			<?php endforeach; ?>
		</div>
		<div aria-hidden="true" class="wave">
			<svg preserveAspectRatio="none" viewBox="0 0 1440 120">
				<path d="M0,58 C130,92 230,82 360,48 C520,8 640,14 790,57 C940,100 1060,97 1210,53 C1320,22 1380,28 1440,40 L1440,120 L0,120 Z" fill="currentColor"></path>
			</svg>
		</div>
	</section>

	<section class="logo-section">
		<div class="wide logo-panel reveal">
			<div>
				<?php get_template_part( 'template-parts/site-brand' ); ?>
				<p><?php echo esc_html( adraf_get_setting( 'home_logo_strapline' ) ); ?></p>
			</div>
			<div class="feature"><span class="ico">Q</span><div><h3><?php esc_html_e( 'Quality First', 'adra-fashion-premium' ); ?></h3><p><?php esc_html_e( 'Inline inspection and compliance-minded production.', 'adra-fashion-premium' ); ?></p></div></div>
			<div class="feature"><span class="ico">G</span><div><h3><?php esc_html_e( 'Global Buyers', 'adra-fashion-premium' ); ?></h3><p><?php esc_html_e( 'Serving Asia, Africa, Europe, and beyond.', 'adra-fashion-premium' ); ?></p></div></div>
			<div class="feature"><span class="ico">S</span><div><h3><?php esc_html_e( 'Shipment Ready', 'adra-fashion-premium' ); ?></h3><p><?php esc_html_e( 'Logistics support from start to finish.', 'adra-fashion-premium' ); ?></p></div></div>
		</div>
	</section>

	<section class="section">
		<div class="container grid-2">
			<div class="image-card reveal">
				<img alt="<?php esc_attr_e( 'Business partnership', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'home_intro_image' ) ); ?>">
				<div class="stat-float"><strong>20+</strong><span><?php esc_html_e( 'Years of industry experience', 'adra-fashion-premium' ); ?></span></div>
			</div>
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'home_intro_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'home_intro_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'home_intro_lead' ) ); ?></p>
				<p><?php echo esc_html( adraf_get_setting( 'home_intro_text' ) ); ?></p>
				<?php if ( ! empty( $intro_checks ) ) : ?>
					<ul class="checks">
						<?php foreach ( $intro_checks as $check ) : ?>
							<li><?php echo esc_html( $check ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<a class="btn" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'Learn More →', 'adra-fashion-premium' ); ?></a>
			</div>
		</div>
	</section>

	<section class="section soft" id="services">
		<div class="container">
			<div class="section-head center reveal">
				<span class="kicker"><?php esc_html_e( 'Our Services', 'adra-fashion-premium' ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'home_services_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'home_services_lead' ) ); ?></p>
			</div>
			<div class="services">
				<?php if ( ! empty( $service_items ) ) : ?>
					<ul class="service-list reveal">
						<?php foreach ( $service_items as $service_item ) : ?>
							<li><b><?php echo esc_html( $service_item[0] ); ?></b><span><?php echo esc_html( $service_item[1] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="image-card reveal">
					<img alt="<?php esc_attr_e( 'Production management', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'home_services_image' ) ); ?>">
				</div>
			</div>
			<?php if ( ! empty( $service_cards ) ) : ?>
				<div class="mini-cards">
					<?php foreach ( $service_cards as $card ) : ?>
						<article class="card reveal">
							<span class="ico"><?php echo esc_html( $card[0] ); ?></span>
							<h3><?php echo esc_html( $card[1] ); ?></h3>
							<p><?php echo esc_html( $card[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section" id="global">
		<div class="container">
			<div class="section-head center reveal">
				<span class="kicker"><?php esc_html_e( 'Our Global Reach', 'adra-fashion-premium' ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'home_global_title' ) ); ?></h2>
			</div>
			<?php if ( ! empty( $global_stats ) ) : ?>
				<div class="stats">
					<?php foreach ( $global_stats as $stat ) : ?>
						<article class="stat reveal">
							<span class="tag"><?php echo esc_html( $stat[0] ); ?></span>
							<strong><?php echo esc_html( $stat[1] ); ?></strong>
							<span><?php echo esc_html( $stat[2] ); ?></span>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section soft">
		<div class="container info-grid">
			<article class="card dark-card reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'home_experience_kicker' ) ); ?></span>
				<strong class="metric"><?php echo esc_html( adraf_get_setting( 'home_experience_metric' ) ); ?></strong>
				<p><?php echo esc_html( adraf_get_setting( 'home_experience_text' ) ); ?></p>
			</article>
			<article class="card reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'home_mission_kicker' ) ); ?></span>
				<h3><?php echo esc_html( adraf_get_setting( 'home_mission_title' ) ); ?></h3>
				<p><?php echo esc_html( adraf_get_setting( 'home_mission_text' ) ); ?></p>
			</article>
			<article class="card reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'home_vision_kicker' ) ); ?></span>
				<h3><?php echo esc_html( adraf_get_setting( 'home_vision_title' ) ); ?></h3>
				<p><?php echo esc_html( adraf_get_setting( 'home_vision_text' ) ); ?></p>
			</article>
		</div>
	</section>

	<?php if ( ! empty( $primary_products ) ) : ?>
		<section class="section">
			<div class="container">
				<div class="section-head reveal">
					<div>
						<span class="kicker"><?php esc_html_e( 'Our Product Category', 'adra-fashion-premium' ); ?></span>
						<h2><?php echo esc_html( adraf_get_setting( 'home_category_title' ) ); ?></h2>
					</div>
					<a class="link" href="<?php echo esc_url( home_url( '/product/' ) ); ?>"><?php esc_html_e( 'View all products →', 'adra-fashion-premium' ); ?></a>
				</div>
				<div class="products">
					<?php foreach ( $primary_products as $product ) : ?>
						<?php get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ! empty( $concerns ) ) : ?>
		<section class="section soft">
			<div class="container">
				<div class="section-head reveal">
					<div>
						<span class="kicker"><?php esc_html_e( 'Additional Sections', 'adra-fashion-premium' ); ?></span>
						<h2><?php echo esc_html( adraf_get_setting( 'home_concern_title' ) ); ?></h2>
					</div>
					<a class="link" href="<?php echo esc_url( home_url( '/concern/' ) ); ?>"><?php esc_html_e( 'Explore concern page →', 'adra-fashion-premium' ); ?></a>
				</div>
				<div class="concerns">
					<?php foreach ( $concerns as $concern ) : ?>
						<?php get_template_part( 'template-parts/concern-card', null, array( 'concern' => $concern ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="section-sm">
		<div class="container banner reveal">
			<div>
				<span class="kicker"><?php esc_html_e( 'Let\'s Work Together', 'adra-fashion-premium' ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'home_banner_title' ) ); ?></h2>
				<p><?php echo esc_html( adraf_get_setting( 'home_banner_text' ) ); ?></p>
			</div>
			<a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us →', 'adra-fashion-premium' ); ?></a>
		</div>
	</section>

	<?php adraf_render_page_content_block(); ?>
</main>
<?php
get_footer();
