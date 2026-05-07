<?php
/**
 * Template Name: Full Width (Page Builder)
 * Template Post Type: page
 *
 * Full-width page with no sidebar but normal header/footer margins. Ideal for
 * Page Builder layouts on inner pages (Tour, About, Music, etc.).
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-panels-main sf-panels-main--inner" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sf-panels-article' ); ?>>
			<?php the_content(); ?>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php get_footer(); ?>
