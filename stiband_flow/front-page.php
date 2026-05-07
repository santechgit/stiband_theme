<?php
/**
 * Front page.
 *
 * Two modes:
 *  1. If the user has set a static front page (Settings → Reading), we render
 *     that page's content via the_content() so SiteOrigin Page Builder layouts
 *     work on the homepage.
 *  2. Otherwise (no static front), we auto-build the band homepage from the
 *     Tour, Album, blog post types — same sections Bandit ships with.
 *
 * @package Stiband_Flow
 */

$static_front_id = (int) get_option( 'page_on_front' );

if ( $static_front_id && 'page' === get_option( 'show_on_front' ) ) {
	get_header();
	?>
	<main id="main" class="site-main sf-panels-main" role="main">
		<?php
		$front = get_post( $static_front_id );
		if ( $front ) {
			$GLOBALS['post'] = $front;
			setup_postdata( $front );
			the_content();
			wp_reset_postdata();
		}
		?>
	</main>
	<?php
	get_footer();
	return;
}

get_header(); ?>

<!-- HERO -->
<section class="sf-hero" id="home" style="<?php $img = get_theme_mod( 'stiband_flow_hero_image' ); if ( $img ) echo 'background-image:linear-gradient(180deg,rgba(13,13,15,.55),rgba(13,13,15,.85)),url(' . esc_url( $img ) . ');'; ?>">
	<div class="sf-hero__noise" aria-hidden="true"></div>
	<div class="sf-container sf-hero__inner">
		<p class="sf-hero__eyebrow"><?php echo esc_html( get_theme_mod( 'stiband_flow_hero_eyebrow', __( 'NEW ALBUM OUT NOW', 'stiband-flow' ) ) ); ?></p>
		<h1 class="sf-hero__title"><?php echo esc_html( get_theme_mod( 'stiband_flow_hero_title', get_bloginfo( 'name' ) ) ); ?></h1>
		<p class="sf-hero__subtitle"><?php echo esc_html( get_theme_mod( 'stiband_flow_hero_subtitle', __( 'Sound that moves with the rhythm of the city.', 'stiband-flow' ) ) ); ?></p>
		<div class="sf-hero__actions">
			<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( get_theme_mod( 'stiband_flow_hero_cta_url', '#newalbum' ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'stiband_flow_hero_cta_text', __( 'Listen Now', 'stiband-flow' ) ) ); ?>
			</a>
			<a class="sf-btn sf-btn--outline" href="#tourguide"><?php esc_html_e( 'See Tour Dates', 'stiband-flow' ); ?></a>
		</div>
	</div>
	<a class="sf-hero__scroll" href="#tourguide" aria-label="<?php esc_attr_e( 'Scroll down', 'stiband-flow' ); ?>"></a>
</section>

<section class="sf-section sf-tours" id="tourguide">
	<div class="sf-container">
		<header class="sf-section__head">
			<span class="sf-section__num">01</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'Tour Dates', 'stiband-flow' ); ?></h2>
			<p class="sf-section__sub"><?php esc_html_e( 'Catch us live in a city near you.', 'stiband-flow' ); ?></p>
		</header>
		<?php echo do_shortcode( '[stiband_flow_tours limit="6"]' ); ?>
	</div>
</section>

<section class="sf-section sf-newalbum" id="newalbum">
	<div class="sf-container">
		<?php echo do_shortcode( '[stiband_flow_new_album]' ); ?>
	</div>
</section>

<section class="sf-section sf-albums" id="allalbums">
	<div class="sf-container">
		<header class="sf-section__head sf-section__head--center">
			<span class="sf-section__num">03</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'Discography', 'stiband-flow' ); ?></h2>
			<p class="sf-section__sub"><?php esc_html_e( 'Every record. Every era.', 'stiband-flow' ); ?></p>
		</header>
		<?php echo do_shortcode( '[stiband_flow_albums limit="8"]' ); ?>
	</div>
</section>

<section class="sf-section sf-band" id="theband">
	<div class="sf-container">
		<?php echo do_shortcode( '[stiband_flow_band]' ); ?>
	</div>
</section>

<section class="sf-section sf-music" id="themusic">
	<div class="sf-container">
		<header class="sf-section__head">
			<span class="sf-section__num">05</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'Latest News', 'stiband-flow' ); ?></h2>
			<p class="sf-section__sub"><?php esc_html_e( 'Stories from the studio and the road.', 'stiband-flow' ); ?></p>
		</header>
		<?php echo do_shortcode( '[stiband_flow_news limit="3"]' ); ?>
	</div>
</section>

<?php get_footer(); ?>
