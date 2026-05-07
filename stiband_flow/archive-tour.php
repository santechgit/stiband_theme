<?php
/**
 * Tour archive.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<main id="main" class="site-main sf-container sf-archive">
	<header class="sf-archive__header sf-archive__header--center">
		<span class="sf-eyebrow"><?php esc_html_e( 'Live', 'stiband-flow' ); ?></span>
		<h1 class="sf-archive__title"><?php esc_html_e( 'All Tour Dates', 'stiband-flow' ); ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="sf-tours__list">
			<?php while ( have_posts() ) : the_post();
				$date    = get_post_meta( get_the_ID(), '_tour_date', true );
				$venue   = get_post_meta( get_the_ID(), '_tour_venue', true );
				$city    = get_post_meta( get_the_ID(), '_tour_city', true );
				$tickets = get_post_meta( get_the_ID(), '_tour_tickets', true ); ?>
				<div class="sf-tour-row">
					<div class="sf-tour-row__date">
						<?php if ( $date ) : ?>
							<span class="sf-tour-row__day"><?php echo esc_html( gmdate( 'd', strtotime( $date ) ) ); ?></span>
							<span class="sf-tour-row__mon"><?php echo esc_html( gmdate( 'M Y', strtotime( $date ) ) ); ?></span>
						<?php endif; ?>
					</div>
					<div class="sf-tour-row__info">
						<h2 class="sf-tour-row__venue"><?php echo $venue ? esc_html( $venue ) : esc_html( get_the_title() ); ?></h2>
						<p class="sf-tour-row__city"><?php echo esc_html( $city ); ?></p>
					</div>
					<div class="sf-tour-row__cta">
						<?php if ( $tickets ) : ?>
							<a class="sf-btn sf-btn--small" href="<?php echo esc_url( $tickets ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Tickets', 'stiband-flow' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'No tour dates scheduled.', 'stiband-flow' ); ?></p>
	<?php endif; ?>
</main>

<?php get_footer(); ?>
