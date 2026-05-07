<?php
/**
 * Stiband Flow Theme Customizer.
 *
 * @package Stiband_Flow
 */

function stiband_flow_customize_register( $wp_customize ) {

	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';

	// Hero Section.
	$wp_customize->add_section( 'stiband_flow_hero', array(
		'title'    => __( 'Hero Section', 'stiband-flow' ),
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'stiband_flow_hero_eyebrow', array(
		'default'           => __( 'NEW ALBUM OUT NOW', 'stiband-flow' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'stiband_flow_hero_eyebrow', array(
		'label'   => __( 'Eyebrow Text', 'stiband-flow' ),
		'section' => 'stiband_flow_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'stiband_flow_hero_title', array(
		'default'           => __( 'Stiband Flow', 'stiband-flow' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'stiband_flow_hero_title', array(
		'label'   => __( 'Hero Title', 'stiband-flow' ),
		'section' => 'stiband_flow_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'stiband_flow_hero_subtitle', array(
		'default'           => __( 'Sound that moves with the rhythm of the city. A new wave begins here.', 'stiband-flow' ),
		'sanitize_callback' => 'sanitize_textarea_field',
	) );
	$wp_customize->add_control( 'stiband_flow_hero_subtitle', array(
		'label'   => __( 'Hero Subtitle', 'stiband-flow' ),
		'section' => 'stiband_flow_hero',
		'type'    => 'textarea',
	) );

	$wp_customize->add_setting( 'stiband_flow_hero_cta_text', array(
		'default'           => __( 'Listen Now', 'stiband-flow' ),
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'stiband_flow_hero_cta_text', array(
		'label'   => __( 'CTA Button Text', 'stiband-flow' ),
		'section' => 'stiband_flow_hero',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'stiband_flow_hero_cta_url', array(
		'default'           => '#newalbum',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( 'stiband_flow_hero_cta_url', array(
		'label'   => __( 'CTA Button URL', 'stiband-flow' ),
		'section' => 'stiband_flow_hero',
		'type'    => 'url',
	) );

	$wp_customize->add_setting( 'stiband_flow_hero_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'stiband_flow_hero_image', array(
		'label'   => __( 'Hero Background Image', 'stiband-flow' ),
		'section' => 'stiband_flow_hero',
	) ) );

	// Colors.
	$wp_customize->add_setting( 'stiband_flow_accent', array(
		'default'           => '#ff3b3b',
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'stiband_flow_accent', array(
		'label'   => __( 'Accent Color', 'stiband-flow' ),
		'section' => 'colors',
	) ) );

	// Social.
	$wp_customize->add_section( 'stiband_flow_social', array(
		'title'    => __( 'Social & Streaming Links', 'stiband-flow' ),
		'priority' => 35,
	) );

	$socials = array(
		'spotify'   => 'Spotify',
		'apple'     => 'Apple Music',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
		'bandcamp'  => 'Bandcamp',
	);
	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting( 'stiband_flow_' . $key, array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'stiband_flow_' . $key, array(
			'label'   => $label . ' URL',
			'section' => 'stiband_flow_social',
			'type'    => 'url',
		) );
	}

	// Footer.
	$wp_customize->add_section( 'stiband_flow_footer', array(
		'title'    => __( 'Footer', 'stiband-flow' ),
		'priority' => 120,
	) );

	$wp_customize->add_setting( 'stiband_flow_copyright', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'stiband_flow_copyright', array(
		'label'   => __( 'Copyright text', 'stiband-flow' ),
		'section' => 'stiband_flow_footer',
		'type'    => 'textarea',
	) );
}
add_action( 'customize_register', 'stiband_flow_customize_register' );

/**
 * Output customizer accent color CSS.
 */
function stiband_flow_customizer_css() {
	$accent = get_theme_mod( 'stiband_flow_accent', '#ff3b3b' );
	?>
	<style id="stiband-flow-customizer-css">
		:root { --sf-accent: <?php echo esc_attr( $accent ); ?>; }
	</style>
	<?php
}
add_action( 'wp_head', 'stiband_flow_customizer_css' );
