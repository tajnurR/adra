<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a aria-label="<?php esc_attr_e( 'Contact us', 'adra-fashion-premium' ); ?>" class="cta" href="<?php echo esc_url( adraf_get_setting( 'floating_cta_url' ) ); ?>">
	<?php echo esc_html( adraf_get_setting( 'floating_cta_text' ) ); ?>
</a>
<footer class="footer">
	<div aria-hidden="true" class="wave">
		<svg preserveAspectRatio="none" viewBox="0 0 1440 120">
			<path d="M0,58 C130,92 230,82 360,48 C520,8 640,14 790,57 C940,100 1060,97 1210,53 C1320,22 1380,28 1440,40 L1440,120 L0,120 Z" fill="currentColor"></path>
		</svg>
	</div>
	<div class="wide footer-grid">
		<div>
			<?php get_template_part( 'template-parts/site-brand' ); ?>
			<p><?php echo esc_html( adraf_get_setting( 'footer_tagline' ) ); ?></p>
			<p><b style="color:#fff"><?php echo esc_html( adraf_get_setting( 'footer_highlight' ) ); ?></b></p>
			<div class="social">
				<?php foreach ( adraf_get_social_links() as $social ) : ?>
					<a href="<?php echo esc_url( $social['url'] ); ?>"><?php echo esc_html( $social['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div>
			<h3><?php esc_html_e( 'Quick Links', 'adra-fashion-premium' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_quick',
					'container'      => false,
					'fallback_cb'    => '__return_empty_string',
				)
			);
			?>
		</div>
		<div>
			<h3><?php esc_html_e( 'Product Category', 'adra-fashion-premium' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer_products',
					'container'      => false,
					'fallback_cb'    => '__return_empty_string',
				)
			);
			?>
		</div>
		<div>
			<h3><?php esc_html_e( 'Head Office', 'adra-fashion-premium' ); ?></h3>
			<p><?php echo nl2br( esc_html( adraf_get_setting( 'footer_head_office_name' ) . "\n" . adraf_get_setting( 'footer_head_office_addr' ) ) ); ?></p>
			<p><?php echo nl2br( esc_html( 'Tel: ' . adraf_get_setting( 'footer_head_office_tel' ) ) ); ?></p>
			<p><a href="<?php echo esc_url( 'mailto:' . adraf_get_setting( 'footer_head_office_mail' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'footer_head_office_mail' ) ); ?></a></p>
		</div>
		<div>
			<h3><?php esc_html_e( 'Malaysia Office', 'adra-fashion-premium' ); ?></h3>
			<p><?php echo nl2br( esc_html( adraf_get_setting( 'footer_malaysia_name' ) . "\n" . adraf_get_setting( 'footer_malaysia_addr' ) ) ); ?></p>
			<p><?php echo esc_html( adraf_get_setting( 'footer_newsletter_title' ) ); ?></p>
			<?php if ( adraf_get_setting( 'footer_newsletter_shortcode' ) ) : ?>
				<?php echo do_shortcode( wp_kses_post( adraf_get_setting( 'footer_newsletter_shortcode' ) ) ); ?>
			<?php else : ?>
				<form action="#" class="news">
					<input aria-label="<?php esc_attr_e( 'Email address', 'adra-fashion-premium' ); ?>" placeholder="<?php esc_attr_e( 'Your email', 'adra-fashion-premium' ); ?>" type="email">
					<button aria-label="<?php esc_attr_e( 'Subscribe', 'adra-fashion-premium' ); ?>">&rarr;</button>
				</form>
			<?php endif; ?>
		</div>
		<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
			<div>
				<?php dynamic_sidebar( 'footer-1' ); ?>
			</div>
		<?php endif; ?>
	</div>
	<div class="wide bottom">
		<span><?php echo esc_html( adraf_get_setting( 'footer_copyright' ) ); ?></span>
		<span>
			<a href="<?php echo esc_url( adraf_get_setting( 'footer_terms_url' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'footer_terms_label' ) ); ?></a>
			&middot;
			<a href="<?php echo esc_url( adraf_get_setting( 'footer_privacy_url' ) ); ?>"><?php echo esc_html( adraf_get_setting( 'footer_privacy_label' ) ); ?></a>
		</span>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
