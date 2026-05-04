<?php
get_header();

$hero           = array(
	'kicker' => adraf_get_setting( 'concern_hero_kicker' ),
	'title'  => adraf_get_setting( 'concern_hero_title' ),
	'text'   => adraf_get_setting( 'concern_hero_text' ),
	'image'  => adraf_get_setting( 'concern_hero_image' ),
);
$concerns       = adraf_get_concerns( -1 );
$intro_checks   = adraf_parse_lines( adraf_get_setting( 'concern_intro_checks' ) );
$timeline_items = adraf_parse_structured_lines( adraf_get_setting( 'concern_timeline_items' ) );
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'hero' => $hero, 'label' => 'Concern' ) ); ?>

	<section class="section">
		<div class="container grid-2">
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'concern_intro_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'concern_intro_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'concern_intro_lead' ) ); ?></p>
				<p><?php echo esc_html( adraf_get_setting( 'concern_intro_text' ) ); ?></p>
				<?php if ( ! empty( $intro_checks ) ) : ?>
					<ul class="checks">
						<?php foreach ( $intro_checks as $check ) : ?>
							<li><?php echo esc_html( $check ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="image-card reveal">
				<img alt="<?php esc_attr_e( 'Textile chemicals', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'concern_intro_image' ) ); ?>">
			</div>
		</div>
	</section>

	<?php if ( ! empty( $concerns ) ) : ?>
		<section class="section soft">
			<div class="container">
				<div class="section-head center reveal">
					<span class="kicker"><?php echo esc_html( adraf_get_setting( 'concern_grid_kicker' ) ); ?></span>
					<h2><?php echo esc_html( adraf_get_setting( 'concern_grid_title' ) ); ?></h2>
					<p class="lead"><?php echo esc_html( adraf_get_setting( 'concern_grid_lead' ) ); ?></p>
				</div>
				<div class="concerns">
					<?php foreach ( $concerns as $concern ) : ?>
						<?php get_template_part( 'template-parts/concern-card', null, array( 'concern' => $concern ) ); ?>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="section">
		<div class="container">
			<div class="section-head reveal">
				<div>
					<span class="kicker"><?php echo esc_html( adraf_get_setting( 'concern_timeline_kicker' ) ); ?></span>
					<h2><?php echo esc_html( adraf_get_setting( 'concern_timeline_title' ) ); ?></h2>
				</div>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'concern_timeline_lead' ) ); ?></p>
			</div>
			<?php if ( ! empty( $timeline_items ) ) : ?>
				<div class="timeline-grid">
					<?php foreach ( $timeline_items as $item ) : ?>
						<article class="timeline reveal">
							<strong><?php echo esc_html( $item[0] ); ?></strong>
							<h3><?php echo esc_html( $item[1] ); ?></h3>
							<p><?php echo esc_html( $item[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<section class="section soft">
		<div class="container grid-2 rev">
			<div class="image-card reveal">
				<img alt="<?php esc_attr_e( 'Energy technology', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'concern_feature_image' ) ); ?>">
			</div>
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'concern_feature_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'concern_feature_title' ) ); ?></h2>
				<p><?php echo esc_html( adraf_get_setting( 'concern_feature_text' ) ); ?></p>
				<a class="btn" href="<?php echo esc_url( adraf_get_setting( 'concern_feature_button_url' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'concern_feature_button_text' ) ); ?></a>
			</div>
		</div>
	</section>

	<?php adraf_render_page_content_block(); ?>
</main>
<?php
get_footer();
