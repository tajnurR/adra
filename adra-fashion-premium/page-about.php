<?php
get_header();

$hero             = array(
	'kicker' => adraf_get_setting( 'about_hero_kicker' ),
	'title'  => adraf_get_setting( 'about_hero_title' ),
	'text'   => adraf_get_setting( 'about_hero_text' ),
	'image'  => adraf_get_setting( 'about_hero_image' ),
);
$commitment_cards = adraf_parse_structured_lines( adraf_get_setting( 'about_commitment_cards' ) );
$timeline_items   = adraf_parse_structured_lines( adraf_get_setting( 'about_timeline_items' ) );
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'hero' => $hero, 'label' => 'About Us' ) ); ?>

	<section class="section">
		<div class="container grid-2">
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'about_story_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'about_story_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'about_story_lead' ) ); ?></p>
				<p><?php echo esc_html( adraf_get_setting( 'about_story_text_one' ) ); ?></p>
				<p><?php echo esc_html( adraf_get_setting( 'about_story_text_two' ) ); ?></p>
			</div>
			<div class="image-card reveal">
				<img alt="<?php esc_attr_e( 'Showroom clothing', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'about_story_image' ) ); ?>">
				<div class="stat-float">
					<strong><?php echo esc_html( adraf_get_setting( 'about_story_stat_number' ) ); ?></strong>
					<span><?php echo esc_html( adraf_get_setting( 'about_story_stat_label' ) ); ?></span>
				</div>
			</div>
		</div>
	</section>

	<section class="section soft">
		<div class="container">
			<div class="section-head center reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'about_commitment_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'about_commitment_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'about_commitment_lead' ) ); ?></p>
			</div>
			<?php if ( ! empty( $commitment_cards ) ) : ?>
				<div class="value-grid">
					<?php foreach ( $commitment_cards as $card ) : ?>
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

	<section class="section">
		<div class="container grid-2 rev">
			<div class="image-card reveal">
				<img alt="<?php esc_attr_e( 'Textile materials', 'adra-fashion-premium' ); ?>" loading="lazy" src="<?php echo esc_url( adraf_get_setting( 'about_heritage_image' ) ); ?>">
			</div>
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'about_heritage_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'about_heritage_title' ) ); ?></h2>
				<p><?php echo esc_html( adraf_get_setting( 'about_heritage_text_one' ) ); ?></p>
				<p><?php echo esc_html( adraf_get_setting( 'about_heritage_text_two' ) ); ?></p>
				<a class="btn" href="<?php echo esc_url( adraf_get_setting( 'about_heritage_button_url' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'about_heritage_button_text' ) ); ?></a>
			</div>
		</div>
	</section>

	<section class="section soft">
		<div class="container">
			<div class="section-head reveal">
				<div>
					<span class="kicker"><?php esc_html_e( 'Milestones', 'adra-fashion-premium' ); ?></span>
					<h2><?php echo esc_html( adraf_get_setting( 'about_timeline_title' ) ); ?></h2>
				</div>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'about_timeline_lead' ) ); ?></p>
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

	<section class="section-sm">
		<div class="container banner reveal">
			<div>
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'about_banner_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'about_banner_title' ) ); ?></h2>
				<p><?php echo esc_html( adraf_get_setting( 'about_banner_text' ) ); ?></p>
			</div>
			<a class="btn" href="<?php echo esc_url( adraf_get_setting( 'about_banner_button_url' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'about_banner_button_text' ) ); ?></a>
		</div>
	</section>

	<?php adraf_render_page_content_block(); ?>
</main>
<?php
get_footer();
