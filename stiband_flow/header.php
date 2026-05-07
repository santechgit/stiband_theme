<?php
/**
 * The header.
 *
 * @package Stiband_Flow
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'stiband-flow' ); ?></a>

	<header id="masthead" class="site-header" role="banner">
		<div class="sf-bar">
			<div class="sf-container sf-bar__inner">
				<div class="site-branding">
					<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
						<a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
					<?php endif; ?>
				</div>

				<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary', 'stiband-flow' ); ?>">
					<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
						<span class="menu-toggle__bar"></span>
						<span class="menu-toggle__bar"></span>
						<span class="menu-toggle__bar"></span>
						<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'stiband-flow' ); ?></span>
					</button>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'primary',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => 'stiband_flow_default_menu',
					) );
					?>
				</nav>

				<div class="sf-bar__cta">
					<?php $cta = get_theme_mod( 'stiband_flow_hero_cta_url', '#newalbum' ); ?>
					<a class="sf-btn sf-btn--ghost" href="<?php echo esc_url( $cta ); ?>"><?php esc_html_e( 'Listen', 'stiband-flow' ); ?></a>
				</div>
			</div>
		</div>
	</header>

	<div id="content" class="site-content">
<?php
if ( ! function_exists( 'stiband_flow_default_menu' ) ) {
	function stiband_flow_default_menu() {
		echo '<ul id="primary-menu" class="primary-menu"><li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'stiband-flow' ) . '</a></li><li><a href="#tourguide">' . esc_html__( 'Tour', 'stiband-flow' ) . '</a></li><li><a href="#allalbums">' . esc_html__( 'Music', 'stiband-flow' ) . '</a></li><li><a href="#theband">' . esc_html__( 'Band', 'stiband-flow' ) . '</a></li></ul>';
	}
}
