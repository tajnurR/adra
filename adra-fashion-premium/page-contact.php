<?php
get_header();

$hero             = array(
	'kicker' => adraf_get_setting( 'contact_hero_kicker' ),
	'title'  => adraf_get_setting( 'contact_hero_title' ),
	'text'   => adraf_get_setting( 'contact_hero_text' ),
	'image'  => adraf_get_setting( 'contact_hero_image' ),
);
$offices          = adraf_get_offices();
$interest_options = adraf_parse_lines( adraf_get_setting( 'contact_interest_options' ) );
$contact_form     = adraf_get_setting( 'contact_form_shortcode' );
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-hero', null, array( 'hero' => $hero, 'label' => 'Contact Us' ) ); ?>

	<section class="section">
		<div class="container contact-grid">
			<div class="reveal">
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'contact_intro_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'contact_intro_title' ) ); ?></h2>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'contact_intro_lead' ) ); ?></p>
				<div class="offices">
					<?php foreach ( $offices as $office ) : ?>
						<article class="office">
							<h3><?php echo esc_html( $office['title'] ); ?></h3>
							<p><?php echo nl2br( esc_html( $office['name'] . "\n" . $office['address'] ) ); ?></p>
							<p>
								<?php foreach ( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $office['phones'] ) ) ) as $phone ) : ?>
									<a href="<?php echo esc_url( 'tel:' . preg_replace( '/\s+/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a><br>
								<?php endforeach; ?>
							</p>
							<p><a href="<?php echo esc_url( 'mailto:' . $office['email'] ); ?>"><?php echo esc_html( $office['email'] ); ?></a></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
			<?php if ( $contact_form ) : ?>
				<div class="form reveal">
					<?php echo do_shortcode( wp_kses_post( $contact_form ) ); ?>
				</div>
			<?php else : ?>
				<form action="#" class="form reveal" method="post">
					<span class="kicker"><?php esc_html_e( 'Send Inquiry', 'adra-fashion-premium' ); ?></span>
					<h2 style="font-size:clamp(1.7rem,3vw,2.55rem)"><?php esc_html_e( 'Request information', 'adra-fashion-premium' ); ?></h2>
					<div class="form-grid">
						<div class="group">
							<label for="name"><?php esc_html_e( 'Name', 'adra-fashion-premium' ); ?></label>
							<input id="name" name="name" placeholder="<?php esc_attr_e( 'Your name', 'adra-fashion-premium' ); ?>" type="text">
						</div>
						<div class="group">
							<label for="company"><?php esc_html_e( 'Company', 'adra-fashion-premium' ); ?></label>
							<input id="company" name="company" placeholder="<?php esc_attr_e( 'Company name', 'adra-fashion-premium' ); ?>" type="text">
						</div>
						<div class="group">
							<label for="email"><?php esc_html_e( 'Email', 'adra-fashion-premium' ); ?></label>
							<input id="email" name="email" placeholder="you@example.com" type="email">
						</div>
						<div class="group">
							<label for="phone"><?php esc_html_e( 'Phone', 'adra-fashion-premium' ); ?></label>
							<input id="phone" name="phone" placeholder="<?php esc_attr_e( 'Phone number', 'adra-fashion-premium' ); ?>" type="tel">
						</div>
						<div class="group full">
							<label for="interest"><?php esc_html_e( 'Interest', 'adra-fashion-premium' ); ?></label>
							<select id="interest" name="interest">
								<?php foreach ( $interest_options as $option ) : ?>
									<option><?php echo esc_html( $option ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="group full">
							<label for="message"><?php esc_html_e( 'Message', 'adra-fashion-premium' ); ?></label>
							<textarea id="message" name="message" placeholder="<?php esc_attr_e( 'Tell us about your requirement', 'adra-fashion-premium' ); ?>"></textarea>
						</div>
					</div>
					<button class="btn" style="margin-top:1rem" type="submit"><?php esc_html_e( 'Submit Inquiry →', 'adra-fashion-premium' ); ?></button>
				</form>
			<?php endif; ?>
		</div>
	</section>

	<section class="section soft">
		<div class="container">
			<div class="section-head reveal">
				<div>
					<span class="kicker"><?php echo esc_html( adraf_get_setting( 'contact_map_kicker' ) ); ?></span>
					<h2><?php echo esc_html( adraf_get_setting( 'contact_map_title' ) ); ?></h2>
				</div>
				<p class="lead"><?php echo esc_html( adraf_get_setting( 'contact_map_lead' ) ); ?></p>
			</div>
			<div class="offices">
				<div class="map reveal"><?php echo wp_kses( adraf_get_setting( 'contact_map_one_html' ), adraf_map_allowed_html() ); ?></div>
				<div class="map reveal"><?php echo wp_kses( adraf_get_setting( 'contact_map_two_html' ), adraf_map_allowed_html() ); ?></div>
			</div>
		</div>
	</section>

	<section class="section-sm">
		<div class="container banner reveal">
			<div>
				<span class="kicker"><?php echo esc_html( adraf_get_setting( 'contact_banner_kicker' ) ); ?></span>
				<h2><?php echo esc_html( adraf_get_setting( 'contact_banner_title' ) ); ?></h2>
				<p><?php echo esc_html( adraf_get_setting( 'contact_banner_text' ) ); ?></p>
			</div>
			<div class="social">
				<?php foreach ( adraf_get_social_links() as $social ) : ?>
					<a href="<?php echo esc_url( $social['url'] ); ?>"><?php echo esc_html( $social['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php adraf_render_page_content_block(); ?>
</main>
<?php
get_footer();
