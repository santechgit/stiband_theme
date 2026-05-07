<?php
/**
 * Single post.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-single">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sf-single__article' ); ?>>
			<header class="sf-single__header">
				<?php stiband_flow_posted_on(); ?>
				<h1 class="sf-single__title"><?php the_title(); ?></h1>
				<?php stiband_flow_posted_by(); ?>
			</header>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="sf-single__media"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="sf-single__content"><?php the_content(); ?></div>
			<footer class="sf-single__footer"><?php stiband_flow_entry_footer(); ?></footer>
		</article>
		<?php
		the_post_navigation( array(
			'prev_text' => '<span>← %title</span>',
			'next_text' => '<span>%title →</span>',
		) );
		if ( comments_open() || get_comments_number() ) comments_template();
		?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
