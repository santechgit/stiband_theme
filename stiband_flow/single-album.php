<?php
/**
 * Single Album.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-album-single">
	<?php while ( have_posts() ) : the_post();
		$year   = get_post_meta( get_the_ID(), '_album_year', true );
		$stream = get_post_meta( get_the_ID(), '_album_stream', true );
		$tracks = get_post_meta( get_the_ID(), '_album_tracklist', true );
		?>
		<article class="sf-album-single__article">
			<div class="sf-album-single__grid">
				<div class="sf-album-single__art"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'stiband-flow-album' ); ?></div>
				<div class="sf-album-single__body">
					<p class="sf-eyebrow"><?php esc_html_e( 'Album', 'stiband-flow' ); ?> <?php echo $year ? '· ' . esc_html( $year ) : ''; ?></p>
					<h1 class="sf-album-single__title"><?php the_title(); ?></h1>
					<div class="sf-album-single__content"><?php the_content(); ?></div>
					<?php if ( $stream ) : ?>
						<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( $stream ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Stream Album', 'stiband-flow' ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<?php if ( $tracks ) : ?>
				<section class="sf-tracklist">
					<h2 class="sf-tracklist__title"><?php esc_html_e( 'Tracklist', 'stiband-flow' ); ?></h2>
					<ol class="sf-tracklist__list">
						<?php foreach ( preg_split( "/\r\n|\n|\r/", $tracks ) as $track ) :
							$track = trim( $track );
							if ( ! $track ) continue; ?>
							<li><?php echo esc_html( $track ); ?></li>
						<?php endforeach; ?>
					</ol>
				</section>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
