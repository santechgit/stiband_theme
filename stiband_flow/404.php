<?php
/**
 * 404.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-404">
	<h1 class="sf-404__title">404</h1>
	<p class="sf-404__sub"><?php esc_html_e( 'This track does not exist.', 'stiband-flow' ); ?></p>
	<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'stiband-flow' ); ?></a>
</main>

<?php get_footer(); ?>
