<?php
/**
 * Albums archive.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-archive">
	<header class="sf-archive__header sf-archive__header--center">
		<span class="sf-eyebrow"><?php esc_html_e( 'Discography', 'stiband-flow' ); ?></span>
		<h1 class="sf-archive__title"><?php esc_html_e( 'All Albums', 'stiband-flow' ); ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="sf-album-grid">
			<?php while ( have_posts() ) : the_post();
				$year = get_post_meta( get_the_ID(), '_album_year', true ); ?>
				<a class="sf-album" href="<?php the_permalink(); ?>">
					<div class="sf-album__art"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'stiband-flow-album' ); ?></div>
					<div class="sf-album__meta">
						<h2 class="sf-album__title"><?php the_title(); ?></h2>
						<span class="sf-album__year"><?php echo esc_html( $year ); ?></span>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No albums yet.', 'stiband-flow' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
