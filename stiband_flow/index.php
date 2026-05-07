<?php
/**
 * Main template.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container">
	<?php if ( have_posts() ) : ?>
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="page-header">
				<h1 class="page-title"><?php single_post_title(); ?></h1>
			</header>
		<?php endif; ?>

		<div class="sf-post-grid">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'sf-post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="sf-post-card__media" href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'stiband-flow-card' ); ?>
						</a>
					<?php endif; ?>
					<div class="sf-post-card__body">
						<?php stiband_flow_posted_on(); ?>
						<h2 class="sf-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="sf-post-card__excerpt"><?php the_excerpt(); ?></div>
						<a class="sf-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more →', 'stiband-flow' ); ?></a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		the_posts_pagination( array(
			'mid_size'  => 2,
			'prev_text' => __( '← Newer', 'stiband-flow' ),
			'next_text' => __( 'Older →', 'stiband-flow' ),
		) );
		?>
	<?php else : ?>
		<section class="no-results not-found">
			<h1><?php esc_html_e( 'Nothing here.', 'stiband-flow' ); ?></h1>
			<p><?php esc_html_e( 'Try a different search or check back later.', 'stiband-flow' ); ?></p>
			<?php get_search_form(); ?>
		</section>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
