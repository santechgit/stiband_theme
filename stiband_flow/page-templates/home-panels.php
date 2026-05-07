<?php
/**
 * Template Name: Home (Page Builder)
 * Template Post Type: page
 *
 * Bandit-style home: full-width, no sidebar, header overlap, no margins.
 * Use this template when editing your homepage with SiteOrigin Page Builder.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-panels-main" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		// the_content() is filtered by SiteOrigin Page Builder, so the entire
		// drag-and-drop layout is rendered here at full width with no wrapper.
		the_content();
	endwhile;
	?>
</main>

<?php get_footer(); ?>
