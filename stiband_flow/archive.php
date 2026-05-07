<?php
/**
 * Archive template.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-archive">
	<header class="sf-archive__header">
		<?php the_archive_title( '<h1 class="sf-archive__title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="sf-archive__desc">', '</div>' ); ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="sf-post-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'sf-post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="sf-post-card__media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'stiband-flow-card' ); ?></a>
					<?php endif; ?>
					<div class="sf-post-card__body">
						<?php stiband_flow_posted_on(); ?>
						<h2 class="sf-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="sf-post-card__excerpt"><?php the_excerpt(); ?></div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'stiband-flow' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
