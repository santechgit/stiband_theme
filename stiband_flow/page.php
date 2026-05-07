<?php
/**
 * Generic page template.
 *
 * Renders the_content() so SiteOrigin Page Builder layouts work natively.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-page">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sf-page__article' ); ?>>
			<?php if ( ! is_page_template( 'page-templates/home-panels.php' ) && ! is_page_template( 'page-templates/full-width.php' ) ) : ?>
				<header class="sf-page__header">
					<h1 class="sf-page__title"><?php the_title(); ?></h1>
				</header>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="sf-page__media"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
			<?php endif; ?>
			<div class="sf-page__content"><?php the_content(); ?></div>
		</article>
		<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
