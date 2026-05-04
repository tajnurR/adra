<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ADRAF_THEME_VERSION', '1.0.0' );
define( 'ADRAF_THEME_DIR', get_template_directory() );
define( 'ADRAF_THEME_URI', get_template_directory_uri() );

function adraf_asset_url( $path ) {
	return trailingslashit( ADRAF_THEME_URI ) . ltrim( $path, '/' );
}

function adraf_asset_version( $relative_path ) {
	$file = trailingslashit( ADRAF_THEME_DIR ) . ltrim( $relative_path, '/' );

	return file_exists( $file ) ? (string) filemtime( $file ) : ADRAF_THEME_VERSION;
}

function adraf_map_allowed_html() {
	$allowed = wp_kses_allowed_html( 'post' );

	$allowed['iframe'] = array(
		'allowfullscreen' => true,
		'height'          => true,
		'loading'         => true,
		'referrerpolicy'  => true,
		'src'             => true,
		'style'           => true,
		'title'           => true,
		'width'           => true,
	);
	$allowed['svg']    = array(
		'aria-hidden'           => true,
		'fill'                  => true,
		'height'                => true,
		'preserveAspectRatio'   => true,
		'role'                  => true,
		'style'                 => true,
		'viewBox'               => true,
		'width'                 => true,
		'xmlns'                 => true,
	);
	$allowed['path']   = array(
		'd'               => true,
		'fill'            => true,
		'opacity'         => true,
		'stroke'          => true,
		'stroke-linecap'  => true,
		'stroke-width'    => true,
	);
	$allowed['rect']   = array(
		'fill'   => true,
		'height' => true,
		'width'  => true,
		'x'      => true,
		'y'      => true,
	);
	$allowed['circle'] = array(
		'cx'           => true,
		'cy'           => true,
		'fill'         => true,
		'opacity'      => true,
		'r'            => true,
		'stroke'       => true,
		'stroke-width' => true,
	);
	$allowed['text']   = array(
		'fill'          => true,
		'font-family'   => true,
		'font-size'     => true,
		'font-weight'   => true,
		'text-anchor'   => true,
		'x'             => true,
		'y'             => true,
	);

	return $allowed;
}

function adraf_default_map_markup() {
	return '<svg aria-hidden="true" viewBox="0 0 500 260"><rect fill="#edf6f6" width="500" height="260"></rect><path d="M54 56c64-32 103 26 166 2s103-32 163 6 77 26 96 15" fill="none" opacity=".55" stroke="#87aaa8" stroke-linecap="round" stroke-width="5"></path><path d="M26 190c78-50 138 8 208-29s140-47 224 22" fill="none" opacity=".45" stroke="#ef6b4d" stroke-linecap="round" stroke-width="4"></path><circle cx="252" cy="132" r="14" fill="#ef6b4d"></circle><circle cx="252" cy="132" r="36" fill="none" opacity=".35" stroke="#ef6b4d" stroke-width="2"></circle><text x="250" y="220" fill="#697883" font-family="Arial" font-size="18" font-weight="700" text-anchor="middle">Map Placeholder</text></svg>';
}

function adraf_theme_default_settings() {
	return array(
		'design_primary_color'       => '#ef6b4d',
		'design_primary_alt_color'   => '#cf5539',
		'design_text_color'          => '#122433',
		'design_text_alt_color'      => '#233644',
		'design_muted_color'         => '#697883',
		'design_soft_color'          => '#f6f8f7',
		'design_card_color'          => '#f2f4f3',
		'design_line_color'          => '#dfe9e8',
		'design_mint_color'          => '#edf6f6',
		'design_blush_color'         => '#fff0ea',
		'design_dark_color'          => '#171416',
		'design_font_stack'          => '"Inter","Segoe UI",Roboto,Arial,sans-serif',
		'header_search_text'         => 'Search here',
		'header_search_url'          => home_url( '/product/' ),
		'header_quote_text'          => 'Quote',
		'header_quote_url'           => home_url( '/contact/' ),
		'floating_cta_text'          => 'CTA',
		'floating_cta_url'           => home_url( '/contact/' ),
		'footer_tagline'             => 'A Concern Of Master Trade International.',
		'footer_highlight'           => "We don't just supply garments - we build long-term trusted partnerships.",
		'footer_head_office_name'    => 'MASTERONE ENERGY & TECHNOLOGY',
		'footer_head_office_addr'    => "50, Purana Paltan Lane (2nd & 6th floor)\nDhaka-1000, Bangladesh",
		'footer_head_office_tel'     => "+8801758455337\n+8801758448037\n+8801335106742",
		'footer_head_office_mail'    => 'masteroneenergy@gmail.com',
		'footer_malaysia_name'       => 'MASTERONE ENERGY & TECHNOLOGY',
		'footer_malaysia_addr'       => "50, Purana Paltan Lane (2nd & 6th floor)\nDhaka-1000, Bangladesh",
		'footer_newsletter_title'    => 'Newsletter',
		'footer_newsletter_shortcode'=> '',
		'footer_copyright'           => 'Copyright © 2026 Adra Fashion. All rights reserved.',
		'footer_terms_label'         => 'Terms',
		'footer_terms_url'           => '#',
		'footer_privacy_label'       => 'Privacy',
		'footer_privacy_url'         => '#',
		'social_facebook'            => '#',
		'social_instagram'           => '#',
		'social_whatsapp'            => '#',
		'social_pinterest'           => '#',
		'social_linkedin'            => '#',
		'home_logo_strapline'        => 'A Concern Of Master Trade International',
		'home_intro_image'           => adraf_asset_url( 'assets/images/demo/intro.jpg' ),
		'home_intro_kicker'          => 'Who We Are',
		'home_intro_title'           => 'Reliable apparel sourcing with a partnership mindset.',
		'home_intro_lead'            => 'Adra Fashion is a Bangladesh-based apparel buying house and a proud concern of Master Trade International, backed by over 20+ years of industry experience.',
		'home_intro_text'            => "We specialize in complete sourcing solutions to global buyers with a strong focus on quality, reliability, and efficiency. Our core expertise lies in kids, baby, and children's wear where comfort and safety are top priorities.",
		'home_intro_checks'          => "Transparent communication from inquiry to shipment\nStrong channels for fabrics, trims, and accessories\nTrusted factory network and timely delivery",
		'home_services_title'        => 'Complete sourcing support for every production stage.',
		'home_services_lead'         => 'A clean, spacious service section inspired by the previous website design and structured around the provided content reference.',
		'home_service_items'         => "Product Sourcing|01\nFabric & Development|02\nQuality Control & Inspection|03\nProduction Management|04\nShipment & Logistics Support|05",
		'home_services_image'        => adraf_asset_url( 'assets/images/demo/services.jpg' ),
		'home_service_cards'         => "D|Development|Materials, samples, costing, and styling.\nI|Inspection|Quality checkpoints from start to final.\nL|Logistics|Shipment documentation and follow-up.\nC|Compliance|Trusted factory and safety-minded work.\nM|Market Reach|Buyer support across global regions.",
		'home_global_title'          => 'Serving buyers across three regions.',
		'home_global_stats'          => "Europe|5+|Countries\nAfrica|5+|Countries\nAsia|5+|Countries",
		'home_experience_kicker'     => 'Our Experience',
		'home_experience_metric'     => '20 Years+',
		'home_experience_text'       => 'Industry knowledge backed by Master Trade International.',
		'home_mission_kicker'        => 'Our Mission',
		'home_mission_title'         => 'Reliable sourcing, consistent quality.',
		'home_mission_text'          => 'To provide transparent and efficient sourcing solutions that help buyers grow.',
		'home_vision_kicker'         => 'Our Vision',
		'home_vision_title'          => 'Long-term global partnerships.',
		'home_vision_text'           => 'To become a trusted sourcing partner recognized for service excellence.',
		'home_category_title'        => 'Focused categories with flexible capability.',
		'home_concern_title'         => 'Concerns connected to the group.',
		'home_banner_title'          => 'Ready to source your next apparel collection?',
		'home_banner_text'           => 'Share your requirements and replace this section with your final campaign message.',
		'about_hero_image'           => adraf_asset_url( 'assets/images/demo/about-hero.jpg' ),
		'about_hero_kicker'          => 'About Adra Fashion',
		'about_hero_title'           => 'Built on trust, quality, and long-term relationships.',
		'about_hero_text'            => 'A modern corporate page for Adra Fashion profile, commitment, heritage, and sourcing strengths.',
		'about_story_kicker'         => 'Our Story',
		'about_story_title'          => 'Welcome to Adra Fashion.',
		'about_story_lead'           => 'Adra Fashion is a trusted apparel buying house in Bangladesh and a proud concern of Master Trade International. With over 20+ years of industry experience, we deliver complete sourcing solutions for global buyers.',
		'about_story_text_one'       => "We offer apparel products including T-shirts, polo shirts, sweatshirts, sweaters, trousers, jackets, uniforms, and more for men, women, and children. Our core focus is kids, baby, and children's wear, where comfort, safety, and quality come first.",
		'about_story_text_two'       => 'Our team manages sourcing, development, production, final inspection, and shipment with professionalism.',
		'about_story_image'          => adraf_asset_url( 'assets/images/demo/about-story.jpg' ),
		'about_story_stat_number'    => '5+',
		'about_story_stat_label'     => 'Regional buyer network',
		'about_commitment_kicker'    => 'Our Commitment to Clients',
		'about_commitment_title'     => 'Clear communication, reliable production, timely delivery.',
		'about_commitment_lead'      => 'Every order is handled with transparency and attention to detail so clients can place orders with confidence.',
		'about_commitment_cards'     => "I|Integrity|Honest updates and accountable project management.\nQ|Quality|Quality controls, material standards, and consistent workmanship.\nP|Partnership|Long-term relationships, not just one-time orders.",
		'about_heritage_kicker'      => 'Our Heritage',
		'about_heritage_title'       => 'Backed by Master Trade International since 1977.',
		'about_heritage_text_one'    => 'Our foundation is strengthened by Master Trade International, founded by M. A. Quddus. The group began by supplying to the Ministry of Defense and later became a key supplier to Bangladesh Textile Mills Corporation.',
		'about_heritage_text_two'    => 'Over decades, it expanded into international trade and built partnerships in Japan, Indonesia, and China.',
		'about_heritage_button_text' => 'View Group Concerns →',
		'about_heritage_button_url'  => home_url( '/concern/' ),
		'about_heritage_image'       => adraf_asset_url( 'assets/images/demo/heritage.jpg' ),
		'about_timeline_title'       => 'Experience that supports modern sourcing.',
		'about_timeline_lead'        => 'Replace these timeline points with final verified milestones.',
		'about_timeline_items'       => "1977|Group Foundation|Master Trade International begins its journey.\n1986-1990|Import & Indenting|Expansion into textile chemicals and trade channels.\n1991|Global Partnership|International manufacturing relationships developed.\nToday|Adra Fashion|Complete apparel sourcing solutions for global buyers.",
		'about_banner_kicker'        => 'Adra Fashion',
		'about_banner_title'         => "We don't just deliver products, we deliver trust.",
		'about_banner_text'          => 'Use this CTA to guide buyers toward inquiries or appointments.',
		'about_banner_button_text'   => 'Talk to Our Team →',
		'about_banner_button_url'    => home_url( '/contact/' ),
		'product_hero_image'         => adraf_asset_url( 'assets/images/demo/product-hero.jpg' ),
		'product_hero_kicker'        => 'Product Category',
		'product_hero_title'         => 'Flexible apparel categories for global buyers.',
		'product_hero_text'          => 'Organize baby, men, women, uniforms, knitwear, and other lines with reusable product cards.',
		'product_intro_kicker'       => 'Our Product Category',
		'product_intro_title'        => 'Baby, Man, and Woman.',
		'product_intro_lead'         => 'This structure follows the product category and subcategory blocks from the reference PDF with a cleaner modern card system.',
		'product_intro_box_title'    => 'Primary Categories',
		'product_intro_box_note'     => 'Replace with real product photos',
		'product_filter_kicker'      => 'Subcategory',
		'product_filter_title'       => 'Product listing template.',
		'product_filter_lead'        => 'Filter buttons below use vanilla JavaScript.',
		'product_support_kicker'     => 'Development Support',
		'product_support_title'      => 'From sourcing brief to approved shipment.',
		'product_support_lead'       => 'Adra Fashion can source fabrics, trims, accessories, samples, production follow-up, quality inspection, and shipment support.',
		'product_support_checks'     => "Fabric and trim sourcing from trusted markets\nSample development and pre-production approval\nInline and final quality checks\nDocumentation and logistics coordination",
		'product_support_button_text'=> 'Send Product Inquiry →',
		'product_support_button_url' => home_url( '/contact/' ),
		'product_support_image'      => adraf_asset_url( 'assets/images/demo/services.jpg' ),
		'concern_hero_image'         => adraf_asset_url( 'assets/images/demo/heritage.jpg' ),
		'concern_hero_kicker'        => 'Group Concern',
		'concern_hero_title'         => 'A heritage of trade, property, energy, and apparel sourcing.',
		'concern_hero_text'          => 'Present the concern sections from the structure PDF with modern corporate cards and editable content blocks.',
		'concern_intro_kicker'       => 'Master Trade International',
		'concern_intro_title'        => 'Trusted commercial and industrial trading heritage.',
		'concern_intro_lead'         => 'Master Trade International started its journey in 1977 under the leadership of founder and Managing Director M. A. Quddus.',
		'concern_intro_text'         => 'MTI specializes in textile dyes, auxiliary chemicals, printing materials, paper chemicals, and industrial supply.',
		'concern_intro_checks'       => "Dyes, chemicals, and print material products\nImport, indenting, and international partnerships\nLong-standing industry network and sourcing experience",
		'concern_intro_image'        => adraf_asset_url( 'assets/images/demo/heritage.jpg' ),
		'concern_grid_kicker'        => 'Our Concerns',
		'concern_grid_title'         => 'Multiple businesses, one group standard.',
		'concern_grid_lead'          => 'Cards can link to separate pages or external websites later.',
		'concern_timeline_kicker'    => 'Milestones',
		'concern_timeline_title'     => 'Important milestones in our journey.',
		'concern_timeline_lead'      => "A clean timeline inspired by the previous design's modular spacing.",
		'concern_timeline_items'     => "1977|Establishment|Supply to the Ministry of Defense and early industrial supply.\n1986-1990|Import & Indenting|Started import business and textile-based chemicals.\n1991|Partnership|Strengthened position through international relationships.\n2010-2014|Technology Excellence|Brought global standards through China partnerships.",
		'concern_feature_kicker'     => 'MasterOne Energy & Technology',
		'concern_feature_title'      => 'Reliable power and technology solutions.',
		'concern_feature_text'       => 'MasterOne Energy & Technology provides modern energy solutions and technology-based services for industrial, commercial, and personal use.',
		'concern_feature_button_text'=> 'Contact Group Office →',
		'concern_feature_button_url' => home_url( '/contact/' ),
		'concern_feature_image'      => adraf_asset_url( 'assets/images/demo/concern-energy.jpg' ),
		'contact_hero_image'         => adraf_asset_url( 'assets/images/demo/contact-hero.jpg' ),
		'contact_hero_kicker'        => 'Contact Us',
		'contact_hero_title'         => "Let's talk about your next sourcing project.",
		'contact_hero_text'          => 'Use the form and office cards below as a ready-to-edit corporate contact section with a clean map placeholder.',
		'contact_intro_kicker'       => 'Get in Touch',
		'contact_intro_title'        => 'Contact details.',
		'contact_intro_lead'         => 'Replace placeholder fields with final office data, maps, and social links when ready.',
		'contact_form_shortcode'     => '',
		'contact_interest_options'   => "Product sourcing\nQuality inspection\nProduction management\nShipment support\nGroup concern information",
		'contact_map_kicker'         => 'Locations',
		'contact_map_title'          => 'Office map placeholders.',
		'contact_map_lead'           => 'Swap these SVG placeholders with embedded maps or static map images later.',
		'contact_map_one_html'       => adraf_default_map_markup(),
		'contact_map_two_html'       => adraf_default_map_markup(),
		'contact_banner_kicker'      => 'Social Media Link',
		'contact_banner_title'       => 'Stay connected with Adra Fashion.',
		'contact_banner_text'        => 'Replace these placeholders with real social profile URLs.',
	);
}

function adraf_get_setting( $key, $default = '' ) {
	if ( function_exists( 'adraf_core_get_content_setting' ) ) {
		return adraf_core_get_content_setting( $key, $default );
	}

	$defaults = adraf_theme_default_settings();

	if ( isset( $defaults[ $key ] ) ) {
		return $defaults[ $key ];
	}

	return $default;
}

function adraf_parse_lines( $value ) {
	return array_values(
		array_filter(
			array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $value ) )
		)
	);
}

function adraf_parse_structured_lines( $value, $parts = 3 ) {
	$items = array();

	foreach ( adraf_parse_lines( $value ) as $line ) {
		$segments = array_map( 'trim', explode( '|', $line ) );
		$segments = array_pad( $segments, $parts, '' );
		$items[]  = array_slice( $segments, 0, $parts );
	}

	return $items;
}

function adraf_setup() {
	load_theme_textdomain( 'adra-fashion-premium', ADRAF_THEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-color-palette' );
	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 640,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'f6f8f7',
		)
	);
	add_editor_style( 'assets/css/editor-style.css' );

	register_nav_menus(
		array(
			'primary'         => esc_html__( 'Primary Menu', 'adra-fashion-premium' ),
			'footer_quick'    => esc_html__( 'Footer Quick Links', 'adra-fashion-premium' ),
			'footer_products' => esc_html__( 'Footer Product Links', 'adra-fashion-premium' ),
		)
	);

	$GLOBALS['content_width'] = 1180;
}
add_action( 'after_setup_theme', 'adraf_setup' );

function adraf_register_editor_enhancements() {
	if ( function_exists( 'register_block_style' ) ) {
		register_block_style(
			'core/group',
			array(
				'name'  => 'adra-soft-panel',
				'label' => esc_html__( 'Adra Soft Panel', 'adra-fashion-premium' ),
			)
		);
	}

	if ( function_exists( 'register_block_pattern' ) ) {
		register_block_pattern(
			'adra-fashion-premium/contact-banner',
			array(
				'title'      => esc_html__( 'Adra Contact Banner', 'adra-fashion-premium' ),
				'categories' => array( 'featured' ),
				'content'    => '<!-- wp:group {"className":"banner"} --><div class="wp-block-group banner"><!-- wp:heading {"level":2} --><h2>' . esc_html__( 'Ready to source your next apparel collection?', 'adra-fashion-premium' ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . esc_html__( 'Share your requirements and continue from the imported design system.', 'adra-fashion-premium' ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			)
		);
	}
}
add_action( 'init', 'adraf_register_editor_enhancements' );

function adraf_inline_design_css() {
	$hex_keys = array(
		'design_primary_color'     => '--accent',
		'design_primary_alt_color' => '--accent2',
		'design_text_color'        => '--ink',
		'design_text_alt_color'    => '--ink2',
		'design_muted_color'       => '--muted',
		'design_soft_color'        => '--soft',
		'design_card_color'        => '--card',
		'design_line_color'        => '--line',
		'design_mint_color'        => '--mint',
		'design_blush_color'       => '--blush',
		'design_dark_color'        => '--dark',
	);

	$css = ':root{';

	foreach ( $hex_keys as $setting_key => $variable ) {
		$value = sanitize_hex_color( adraf_get_setting( $setting_key ) );
		if ( $value ) {
			$css .= $variable . ':' . $value . ';';
		}
	}

	$font_stack = trim( (string) adraf_get_setting( 'design_font_stack', '"Inter","Segoe UI",Roboto,Arial,sans-serif' ) );
	if ( $font_stack ) {
		$css .= '--font:' . str_replace( array( ';', '{', '}' ), '', $font_stack ) . ';';
	}

	$css .= '}';

	return $css;
}

function adraf_enqueue_assets() {
	wp_enqueue_style( 'adraf-style', get_stylesheet_uri(), array(), adraf_asset_version( 'style.css' ) );
	wp_enqueue_style( 'adraf-template', ADRAF_THEME_URI . '/assets/css/template.css', array( 'adraf-style' ), adraf_asset_version( 'assets/css/template.css' ) );
	wp_enqueue_style( 'adraf-theme', ADRAF_THEME_URI . '/assets/css/theme.css', array( 'adraf-template' ), adraf_asset_version( 'assets/css/theme.css' ) );
	wp_add_inline_style( 'adraf-theme', adraf_inline_design_css() );
	wp_enqueue_script( 'adraf-template', ADRAF_THEME_URI . '/assets/js/template.js', array(), adraf_asset_version( 'assets/js/template.js' ), true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'adraf_enqueue_assets' );

function adraf_enqueue_editor_assets() {
	wp_enqueue_style( 'adraf-editor', ADRAF_THEME_URI . '/assets/css/editor-style.css', array(), adraf_asset_version( 'assets/css/editor-style.css' ) );
}
add_action( 'enqueue_block_editor_assets', 'adraf_enqueue_editor_assets' );

function adraf_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Column One', 'adra-fashion-premium' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Optional footer widget area.', 'adra-fashion-premium' ),
			'before_widget' => '',
			'after_widget'  => '',
			'before_title'  => '<h3>',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'adraf_widgets_init' );

function adraf_body_data_page() {
	if ( is_front_page() ) {
		return 'home';
	}

	if ( is_page() ) {
		global $post;
		if ( $post instanceof WP_Post ) {
			return $post->post_name;
		}
	}

	if ( is_home() || is_singular( 'post' ) ) {
		return 'blog';
	}

	return 'site';
}

function adraf_get_hero_slides() {
	if ( function_exists( 'adraf_core_get_hero_slides' ) ) {
		$slides = adraf_core_get_hero_slides();
		if ( ! empty( $slides ) ) {
			return $slides;
		}
	}

	return array(
		array(
			'image'          => adraf_asset_url( 'assets/images/demo/hero-1.jpg' ),
			'kicker'         => 'Trusted apparel buying house',
			'title'          => 'Excellence in Apparel Sourcing & Supply Chain',
			'text'           => 'We help global buyers source quality garments from Bangladesh with transparent communication, reliable production management, and strong delivery performance.',
			'button_text'    => 'Start a Project →',
			'button_url'     => home_url( '/contact/' ),
			'secondary_text' => 'Discover Adra',
			'secondary_url'  => home_url( '/about/' ),
			'note'           => '20+ years industry experience',
		),
		array(
			'image'          => adraf_asset_url( 'assets/images/demo/hero-2.jpg' ),
			'kicker'         => 'From concept to shipment',
			'title'          => 'Complete sourcing solutions for modern brands',
			'text'           => 'Fabric development, quality inspection, production follow-up, and logistics support structured for long-term buyer confidence.',
			'button_text'    => 'View Products →',
			'button_url'     => home_url( '/product/' ),
			'secondary_text' => 'Request Quote',
			'secondary_url'  => home_url( '/contact/' ),
			'note'           => '',
		),
		array(
			'image'          => adraf_asset_url( 'assets/images/demo/hero-3.jpg' ),
			'kicker'         => 'Baby, kids, men and women',
			'title'          => 'Quality apparel with a global service mindset',
			'text'           => 'Serving buyers across Asia, Africa, and Europe with dependable factory networks and a Malaysia showroom connection.',
			'button_text'    => 'Our Services →',
			'button_url'     => '#services',
			'secondary_text' => 'Global Reach',
			'secondary_url'  => '#global',
			'note'           => '',
		),
	);
}

function adraf_get_products( $limit = -1 ) {
	if ( function_exists( 'adraf_core_get_products' ) ) {
		return adraf_core_get_products( $limit );
	}

	return array();
}

function adraf_get_concerns( $limit = -1 ) {
	if ( function_exists( 'adraf_core_get_concerns' ) ) {
		return adraf_core_get_concerns( $limit );
	}

	return array();
}

function adraf_get_primary_product_categories() {
	$products = adraf_get_products( -1 );
	$grouped  = array();

	foreach ( $products as $product ) {
		if ( empty( $product['parent'] ) || isset( $grouped[ $product['parent'] ] ) ) {
			continue;
		}

		$grouped[ $product['parent'] ] = $product;
	}

	return array_values( $grouped );
}

function adraf_get_offices() {
	return array(
		array(
			'title'   => 'Head Office',
			'name'    => adraf_get_setting( 'footer_head_office_name' ),
			'address' => adraf_get_setting( 'footer_head_office_addr' ),
			'phones'  => adraf_get_setting( 'footer_head_office_tel' ),
			'email'   => adraf_get_setting( 'footer_head_office_mail' ),
		),
		array(
			'title'   => 'Malaysia Office',
			'name'    => adraf_get_setting( 'footer_malaysia_name' ),
			'address' => adraf_get_setting( 'footer_malaysia_addr' ),
			'phones'  => adraf_get_setting( 'footer_head_office_tel' ),
			'email'   => adraf_get_setting( 'footer_head_office_mail' ),
		),
	);
}

function adraf_get_social_links() {
	return array(
		array(
			'label' => 'F',
			'url'   => adraf_get_setting( 'social_facebook', '#' ),
		),
		array(
			'label' => 'IG',
			'url'   => adraf_get_setting( 'social_instagram', '#' ),
		),
		array(
			'label' => 'WA',
			'url'   => adraf_get_setting( 'social_whatsapp', '#' ),
		),
		array(
			'label' => 'P',
			'url'   => adraf_get_setting( 'social_pinterest', '#' ),
		),
		array(
			'label' => 'in',
			'url'   => adraf_get_setting( 'social_linkedin', '#' ),
		),
	);
}

function adraf_primary_menu_items() {
	$defaults = array(
		array( 'label' => 'Home', 'url' => home_url( '/' ), 'slug' => 'home' ),
		array( 'label' => 'About Us', 'url' => home_url( '/about/' ), 'slug' => 'about' ),
		array( 'label' => 'Product', 'url' => home_url( '/product/' ), 'slug' => 'product' ),
		array( 'label' => 'Concern', 'url' => home_url( '/concern/' ), 'slug' => 'concern' ),
		array( 'label' => 'Contact Us', 'url' => home_url( '/contact/' ), 'slug' => 'contact' ),
	);

	$locations = get_nav_menu_locations();
	if ( empty( $locations['primary'] ) ) {
		return $defaults;
	}

	$menu_items = wp_get_nav_menu_items( $locations['primary'] );
	if ( empty( $menu_items ) ) {
		return $defaults;
	}

	$items = array();
	foreach ( $menu_items as $menu_item ) {
		if ( ! empty( $menu_item->menu_item_parent ) ) {
			continue;
		}

		$slug = '';
		if ( 'page' === $menu_item->object ) {
			$post = get_post( (int) $menu_item->object_id );
			$slug = $post instanceof WP_Post ? $post->post_name : '';
		}

		$items[] = array(
			'label' => $menu_item->title,
			'url'   => $menu_item->url,
			'slug'  => $slug,
		);
	}

	return ! empty( $items ) ? $items : $defaults;
}

function adraf_render_primary_menu() {
	echo '<div class="nav-inner">';

	foreach ( adraf_primary_menu_items() as $item ) {
		$is_active = $item['slug'] && adraf_body_data_page() === $item['slug'];

		printf(
			'<a class="nav-link%1$s" data-nav="%2$s" href="%3$s">%4$s</a>',
			$is_active ? ' active' : '',
			esc_attr( $item['slug'] ? $item['slug'] : sanitize_title( $item['label'] ) ),
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}

	echo '</div>';
}

function adraf_render_page_content_block() {
	if ( ! is_page() ) {
		return;
	}

	while ( have_posts() ) {
		the_post();

		if ( '' === trim( (string) get_the_content() ) ) {
			continue;
		}
		?>
		<section class="section">
			<div class="container reveal">
				<?php the_content(); ?>
			</div>
		</section>
		<?php
	}

	rewind_posts();
}

function adraf_theme_setup_redirect() {
	update_option( 'adraf_do_activation_redirect', 1 );
}
add_action( 'after_switch_theme', 'adraf_theme_setup_redirect' );

function adraf_maybe_redirect_to_setup() {
	if ( ! current_user_can( 'switch_themes' ) || ! get_option( 'adraf_do_activation_redirect' ) ) {
		return;
	}

	delete_option( 'adraf_do_activation_redirect' );

	if ( isset( $_GET['activated-multi'] ) ) {
		return;
	}

	wp_safe_redirect( admin_url( 'themes.php?page=adraf-theme-setup' ) );
	exit;
}
add_action( 'admin_init', 'adraf_maybe_redirect_to_setup' );

function adraf_register_theme_setup_page() {
	add_theme_page(
		esc_html__( 'Adra Theme Setup', 'adra-fashion-premium' ),
		esc_html__( 'Adra Theme Setup', 'adra-fashion-premium' ),
		'switch_themes',
		'adraf-theme-setup',
		'adraf_render_theme_setup_page'
	);
}
add_action( 'admin_menu', 'adraf_register_theme_setup_page' );

function adraf_get_demo_definitions() {
	return array(
		array(
			'slug'        => 'corporate-classic',
			'label'       => 'Corporate Classic',
			'description' => 'Imports the demo as shown in the supplied HTML files, with the sourcing-first homepage.',
		),
		array(
			'slug'        => 'group-showcase',
			'label'       => 'Group Showcase',
			'description' => 'Imports an alternate homepage emphasis built from the same design system and concern/business sections.',
		),
	);
}

function adraf_render_theme_setup_page() {
	$plugin_active = function_exists( 'adraf_core_import_demo' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Adra Theme Setup', 'adra-fashion-premium' ); ?></h1>
		<p><?php esc_html_e( 'Choose a demo preset to seed pages, menus, slides, products, concerns, office details, and design settings. The importer only removes previously imported Adra demo content.', 'adra-fashion-premium' ); ?></p>
		<?php if ( ! $plugin_active ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'Activate the companion plugin "Adra Fashion Core" first. The theme works without it, but demo import and business data editing are handled by the plugin.', 'adra-fashion-premium' ); ?></p></div>
		<?php endif; ?>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:24px;max-width:980px;">
			<?php foreach ( adraf_get_demo_definitions() as $demo ) : ?>
				<div style="padding:24px;border:1px solid #dcdcde;border-radius:12px;background:#fff;">
					<h2><?php echo esc_html( $demo['label'] ); ?></h2>
					<p><?php echo esc_html( $demo['description'] ); ?></p>
					<?php if ( $plugin_active ) : ?>
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'adraf_import_demo_' . $demo['slug'] ); ?>
							<input type="hidden" name="action" value="adraf_run_demo_import">
							<input type="hidden" name="demo" value="<?php echo esc_attr( $demo['slug'] ); ?>">
							<?php submit_button( esc_html__( 'Import This Demo', 'adra-fashion-premium' ), 'primary', 'submit', false ); ?>
						</form>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
