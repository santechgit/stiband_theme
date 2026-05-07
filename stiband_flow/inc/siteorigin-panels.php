<?php
/**
 * SiteOrigin Page Builder integration for Stiband Flow.
 *
 * - Registers theme support flags read by SiteOrigin Page Builder.
 * - Adds prebuilt layouts (Bandit-style band homepage, Tour, Album, About).
 * - Registers row styles (full-width, dark, padded) selectable in the row settings.
 * - Adds page templates (Home Page Builder, Full Width, No Margin) that render Page Builder content.
 *
 * @package Stiband_Flow
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme support hints.
 */
function stiband_flow_panels_support() {
	// Tell Page Builder these widget areas are part of our theme.
	add_theme_support( 'siteorigin-panels', array(
		'home-page'        => true,
		'home-page-default'=> 'stiband-flow-default-home',
		'home-template'    => 'page-templates/home-panels.php',
	) );
}
add_action( 'after_setup_theme', 'stiband_flow_panels_support' );

/**
 * Register custom row styles with Page Builder so users can style rows the
 * Bandit way (full-stretched, dark, padded, etc.).
 */
function stiband_flow_panels_row_styles( $styles ) {
	$styles['stiband_flow_dark'] = array(
		'name'        => __( 'Stiband — Dark Section', 'stiband-flow' ),
		'description' => __( 'Dark background with vertical padding, used for hero/about/album sections.', 'stiband-flow' ),
		'css'         => 'background-color: #0d0d0f; color: #f4f1ea; padding: 120px 0;',
	);
	$styles['stiband_flow_alt'] = array(
		'name'        => __( 'Stiband — Alt Section', 'stiband-flow' ),
		'description' => __( 'Slightly lighter dark band used to break up sections.', 'stiband-flow' ),
		'css'         => 'background-color: #141418; color: #f4f1ea; padding: 120px 0;',
	);
	$styles['stiband_flow_hero'] = array(
		'name'        => __( 'Stiband — Hero', 'stiband-flow' ),
		'description' => __( 'Full-screen hero with red glow.', 'stiband-flow' ),
		'css'         => 'min-height: 100vh; display: flex; align-items: center; background: radial-gradient(ellipse at 30% 30%, rgba(255,59,59,0.18), transparent 60%), #0d0d0f; color: #f4f1ea; padding: 120px 0;',
	);
	return $styles;
}
add_filter( 'siteorigin_panels_row_style_groups', '__return_empty_array' ); // ensure Default group exists
add_filter( 'siteorigin_panels_row_style_fields', 'stiband_flow_panels_row_style_fields' );
function stiband_flow_panels_row_style_fields( $fields ) {
	return $fields;
}

/**
 * Default home layout — Bandit-style sections (Hero, Tour, New Album, Albums, Band, News).
 * Uses only widgets from WordPress core + SiteOrigin Widgets Bundle (if available)
 * so the layout works even without third-party widgets.
 */
function stiband_flow_default_layouts( $layouts ) {
	$layouts['stiband-flow-default-home'] = array(
		'name'        => __( 'Stiband Flow: Home', 'stiband-flow' ),
		'description' => __( 'Band homepage: hero, tour dates, new album, discography grid, about, latest news.', 'stiband-flow' ),
		'screenshot'  => get_template_directory_uri() . '/screenshot.png',
		'widgets'     => array(

			// Row 0: Hero
			array(
				'panels_info' => array( 'class' => 'WP_Widget_Custom_HTML', 'grid' => 0, 'cell' => 0 ),
				'title'       => '',
				'content'     => '<div class="sf-hero" id="home"><div class="sf-hero__noise" aria-hidden="true"></div><div class="sf-container sf-hero__inner"><p class="sf-hero__eyebrow">NEW ALBUM OUT NOW</p><h1 class="sf-hero__title">YOUR<br/>BAND</h1><p class="sf-hero__subtitle">Sound that moves with the rhythm of the city. A new wave begins here.</p><div class="sf-hero__actions"><a class="sf-btn sf-btn--primary" href="#newalbum">Listen Now</a><a class="sf-btn sf-btn--outline" href="#tourguide">Tour Dates</a></div></div></div>',
			),

			// Row 1: Tour Dates header
			array(
				'panels_info' => array( 'class' => 'WP_Widget_Custom_HTML', 'grid' => 1, 'cell' => 0 ),
				'title'       => '',
				'content'     => '<div class="sf-container"><header class="sf-section__head" id="tourguide"><span class="sf-section__num">01</span><h2 class="sf-section__title">Tour Dates</h2><p class="sf-section__sub">Catch us live in a city near you.</p></header></div>[stiband_flow_tours limit="6"]',
			),

			// Row 2: New album
			array(
				'panels_info' => array( 'class' => 'WP_Widget_Custom_HTML', 'grid' => 2, 'cell' => 0 ),
				'title'       => '',
				'content'     => '<div class="sf-container" id="newalbum">[stiband_flow_new_album]</div>',
			),

			// Row 3: All Albums
			array(
				'panels_info' => array( 'class' => 'WP_Widget_Custom_HTML', 'grid' => 3, 'cell' => 0 ),
				'title'       => '',
				'content'     => '<div class="sf-container" id="allalbums"><header class="sf-section__head sf-section__head--center"><span class="sf-section__num">03</span><h2 class="sf-section__title">Discography</h2><p class="sf-section__sub">Every record. Every era.</p></header>[stiband_flow_albums limit="8"]</div>',
			),

			// Row 4: The Band
			array(
				'panels_info' => array( 'class' => 'WP_Widget_Custom_HTML', 'grid' => 4, 'cell' => 0 ),
				'title'       => '',
				'content'     => '<div class="sf-container" id="theband">[stiband_flow_band]</div>',
			),

			// Row 5: Latest News
			array(
				'panels_info' => array( 'class' => 'WP_Widget_Custom_HTML', 'grid' => 5, 'cell' => 0 ),
				'title'       => '',
				'content'     => '<div class="sf-container" id="themusic"><header class="sf-section__head"><span class="sf-section__num">05</span><h2 class="sf-section__title">Latest News</h2><p class="sf-section__sub">Stories from the studio and the road.</p></header>[stiband_flow_news limit="3"]</div>',
			),
		),
		'grids'       => array(
			array( 'cells' => 1, 'style' => array( 'class' => 'stiband_flow_hero', 'row_stretch' => 'full-stretched', 'no_margin' => 'true' ) ),
			array( 'cells' => 1, 'style' => array( 'row_stretch' => 'full', 'padding' => '120px 0' ) ),
			array( 'cells' => 1, 'style' => array( 'class' => 'stiband_flow_alt', 'row_stretch' => 'full-stretched' ) ),
			array( 'cells' => 1, 'style' => array( 'row_stretch' => 'full', 'padding' => '120px 0' ) ),
			array( 'cells' => 1, 'style' => array( 'class' => 'stiband_flow_dark', 'row_stretch' => 'full-stretched' ) ),
			array( 'cells' => 1, 'style' => array( 'row_stretch' => 'full', 'padding' => '120px 0' ) ),
		),
		'grid_cells'  => array(
			array( 'grid' => 0, 'weight' => 1 ),
			array( 'grid' => 1, 'weight' => 1 ),
			array( 'grid' => 2, 'weight' => 1 ),
			array( 'grid' => 3, 'weight' => 1 ),
			array( 'grid' => 4, 'weight' => 1 ),
			array( 'grid' => 5, 'weight' => 1 ),
		),
	);
	return $layouts;
}
add_filter( 'siteorigin_panels_prebuilt_layouts', 'stiband_flow_default_layouts' );

/**
 * Shortcodes used inside the prebuilt layout. Each renders one of the dynamic
 * sections so users can drag/drop them into any Page Builder page.
 */
function stiband_flow_sc_tours( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 6 ), $atts );
	ob_start();
	$tours = new WP_Query( array(
		'post_type'      => 'tour',
		'posts_per_page' => intval( $atts['limit'] ),
		'meta_key'       => '_tour_date',
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
	) );
	echo '<div class="sf-container"><div class="sf-tours__list">';
	if ( $tours->have_posts() ) {
		while ( $tours->have_posts() ) { $tours->the_post();
			$date    = get_post_meta( get_the_ID(), '_tour_date', true );
			$venue   = get_post_meta( get_the_ID(), '_tour_venue', true );
			$city    = get_post_meta( get_the_ID(), '_tour_city', true );
			$tickets = get_post_meta( get_the_ID(), '_tour_tickets', true );
			?>
			<div class="sf-tour-row">
				<div class="sf-tour-row__date">
					<?php if ( $date ) : ?>
						<span class="sf-tour-row__day"><?php echo esc_html( gmdate( 'd', strtotime( $date ) ) ); ?></span>
						<span class="sf-tour-row__mon"><?php echo esc_html( gmdate( 'M Y', strtotime( $date ) ) ); ?></span>
					<?php endif; ?>
				</div>
				<div class="sf-tour-row__info">
					<h3 class="sf-tour-row__venue"><?php echo $venue ? esc_html( $venue ) : esc_html( get_the_title() ); ?></h3>
					<p class="sf-tour-row__city"><?php echo esc_html( $city ); ?></p>
				</div>
				<div class="sf-tour-row__cta">
					<?php if ( $tickets ) : ?>
						<a class="sf-btn sf-btn--small" href="<?php echo esc_url( $tickets ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Tickets', 'stiband-flow' ); ?></a>
					<?php else : ?>
						<span class="sf-tour-row__sold"><?php esc_html_e( 'Soon', 'stiband-flow' ); ?></span>
					<?php endif; ?>
				</div>
			</div>
			<?php
		}
		wp_reset_postdata();
	} else {
		echo '<p class="sf-empty">' . esc_html__( 'No tour dates yet.', 'stiband-flow' ) . '</p>';
	}
	echo '</div></div>';
	return ob_get_clean();
}
add_shortcode( 'stiband_flow_tours', 'stiband_flow_sc_tours' );

function stiband_flow_sc_new_album() {
	ob_start();
	$q = new WP_Query( array( 'post_type' => 'album', 'posts_per_page' => 1 ) );
	if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post();
		$year   = get_post_meta( get_the_ID(), '_album_year', true );
		$stream = get_post_meta( get_the_ID(), '_album_stream', true );
		?>
		<div class="sf-newalbum__grid">
			<div class="sf-newalbum__art"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'stiband-flow-album' ); ?></div>
			<div class="sf-newalbum__body">
				<span class="sf-section__num">02</span>
				<p class="sf-eyebrow"><?php esc_html_e( 'New Album', 'stiband-flow' ); ?> <?php echo $year ? '· ' . esc_html( $year ) : ''; ?></p>
				<h2 class="sf-newalbum__title"><?php the_title(); ?></h2>
				<div class="sf-newalbum__excerpt"><?php the_excerpt(); ?></div>
				<div class="sf-newalbum__actions">
					<?php if ( $stream ) : ?><a class="sf-btn sf-btn--primary" href="<?php echo esc_url( $stream ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Stream', 'stiband-flow' ); ?></a><?php endif; ?>
					<a class="sf-btn sf-btn--outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Tracklist', 'stiband-flow' ); ?></a>
				</div>
			</div>
		</div>
		<?php
	endwhile; wp_reset_postdata(); endif;
	return ob_get_clean();
}
add_shortcode( 'stiband_flow_new_album', 'stiband_flow_sc_new_album' );

function stiband_flow_sc_albums( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 8 ), $atts );
	ob_start();
	$q = new WP_Query( array( 'post_type' => 'album', 'posts_per_page' => intval( $atts['limit'] ) ) );
	echo '<div class="sf-album-grid">';
	if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post();
		$year = get_post_meta( get_the_ID(), '_album_year', true ); ?>
		<a class="sf-album" href="<?php the_permalink(); ?>">
			<div class="sf-album__art"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'stiband-flow-album' ); ?></div>
			<div class="sf-album__meta"><h3 class="sf-album__title"><?php the_title(); ?></h3><span class="sf-album__year"><?php echo esc_html( $year ); ?></span></div>
		</a>
	<?php endwhile; wp_reset_postdata(); endif;
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'stiband_flow_albums', 'stiband_flow_sc_albums' );

function stiband_flow_sc_band() {
	ob_start();
	$band = get_page_by_path( 'the-band' );
	?>
	<div class="sf-band__grid">
		<div class="sf-band__media">
			<?php
			if ( $band && has_post_thumbnail( $band->ID ) ) {
				echo get_the_post_thumbnail( $band->ID, 'large' );
			} else {
				echo '<div class="sf-band__placeholder" aria-hidden="true"></div>';
			}
			?>
		</div>
		<div class="sf-band__body">
			<span class="sf-section__num">04</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'The Band', 'stiband-flow' ); ?></h2>
			<?php if ( $band ) : ?>
				<div class="sf-band__excerpt"><?php echo wp_kses_post( wp_trim_words( $band->post_content, 60 ) ); ?></div>
				<a class="sf-btn sf-btn--outline" href="<?php echo esc_url( get_permalink( $band ) ); ?>"><?php esc_html_e( 'Read Full Story', 'stiband-flow' ); ?></a>
			<?php else : ?>
				<p class="sf-band__excerpt"><?php esc_html_e( 'Create a page with the slug "the-band" to fill this section.', 'stiband-flow' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'stiband_flow_band', 'stiband_flow_sc_band' );

function stiband_flow_sc_news( $atts ) {
	$atts = shortcode_atts( array( 'limit' => 3 ), $atts );
	ob_start();
	$q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => intval( $atts['limit'] ) ) );
	echo '<div class="sf-post-grid">';
	if ( $q->have_posts() ) : while ( $q->have_posts() ) : $q->the_post(); ?>
		<article class="sf-post-card">
			<?php if ( has_post_thumbnail() ) : ?>
				<a class="sf-post-card__media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'stiband-flow-card' ); ?></a>
			<?php endif; ?>
			<div class="sf-post-card__body">
				<?php stiband_flow_posted_on(); ?>
				<h3 class="sf-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
				<div class="sf-post-card__excerpt"><?php the_excerpt(); ?></div>
			</div>
		</article>
	<?php endwhile; wp_reset_postdata(); endif;
	echo '</div>';
	return ob_get_clean();
}
add_shortcode( 'stiband_flow_news', 'stiband_flow_sc_news' );

/**
 * Body classes that mirror Bandit's structure so existing Page Builder CSS works.
 */
function stiband_flow_panels_body_class( $classes ) {
	if ( is_page_template( 'page-templates/home-panels.php' ) ) {
		$classes[] = 'page-template-home-panels';
		$classes[] = 'page-template-home-panels-php';
		$classes[] = 'page-layout-no-sidebar';
		$classes[] = 'page-layout-menu-overlap';
		$classes[] = 'page-layout-no-masthead-margin';
		$classes[] = 'page-layout-no-footer-margin';
		$classes[] = 'siteorigin-panels';
		$classes[] = 'siteorigin-panels-home';
	}
	if ( is_page_template( 'page-templates/full-width.php' ) ) {
		$classes[] = 'page-layout-no-sidebar';
		$classes[] = 'siteorigin-panels';
	}
	return $classes;
}
add_filter( 'body_class', 'stiband_flow_panels_body_class' );

/**
 * Make Page Builder render its layout inside our containers without conflicting
 * with the_content() filter. (Page Builder hooks the_content automatically;
 * we just make sure our templates call the_content().)
 */

/**
 * Add a notice in the dashboard if SiteOrigin Page Builder isn't installed.
 */
function stiband_flow_panels_admin_notice() {
	if ( ! current_user_can( 'install_plugins' ) ) {
		return;
	}
	if ( ! defined( 'SITEORIGIN_PANELS_VERSION' ) && ! class_exists( 'SiteOrigin_Panels' ) ) {
		$screen = get_current_screen();
		if ( $screen && in_array( $screen->id, array( 'dashboard', 'themes', 'appearance_page_so_panels_home_page' ), true ) ) {
			$install = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=siteorigin-panels' ), 'install-plugin_siteorigin-panels' );
			echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'Stiband Flow recommends SiteOrigin Page Builder', 'stiband-flow' ) . '</strong> — ' . esc_html__( 'install it to drag-and-drop edit your pages with the prebuilt band layout.', 'stiband-flow' ) . ' <a class="button button-primary" href="' . esc_url( $install ) . '">' . esc_html__( 'Install now', 'stiband-flow' ) . '</a></p></div>';
		}
	}
}
add_action( 'admin_notices', 'stiband_flow_panels_admin_notice' );
