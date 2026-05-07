<?php
/**
 * Front page – Hero, Tour, New Album, Albums, Band, Music.
 *
 * @package Stiband_Flow
 */

get_header(); ?>

<!-- HERO -->
<section class="sf-hero" id="home" style="<?php $img = get_theme_mod( 'stiband_flow_hero_image' ); if ( $img ) echo 'background-image:linear-gradient(180deg,rgba(13,13,15,.55),rgba(13,13,15,.85)),url(' . esc_url( $img ) . ');'; ?>">
	<div class="sf-hero__noise" aria-hidden="true"></div>
	<div class="sf-container sf-hero__inner">
		<p class="sf-hero__eyebrow"><?php echo esc_html( get_theme_mod( 'stiband_flow_hero_eyebrow', __( 'NEW ALBUM OUT NOW', 'stiband-flow' ) ) ); ?></p>
		<h1 class="sf-hero__title"><?php echo esc_html( get_theme_mod( 'stiband_flow_hero_title', get_bloginfo( 'name' ) ) ); ?></h1>
		<p class="sf-hero__subtitle"><?php echo esc_html( get_theme_mod( 'stiband_flow_hero_subtitle', __( 'Sound that moves with the rhythm of the city.', 'stiband-flow' ) ) ); ?></p>
		<div class="sf-hero__actions">
			<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( get_theme_mod( 'stiband_flow_hero_cta_url', '#newalbum' ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'stiband_flow_hero_cta_text', __( 'Listen Now', 'stiband-flow' ) ) ); ?>
			</a>
			<a class="sf-btn sf-btn--outline" href="#tourguide"><?php esc_html_e( 'See Tour Dates', 'stiband-flow' ); ?></a>
		</div>
	</div>
	<a class="sf-hero__scroll" href="#tourguide" aria-label="<?php esc_attr_e( 'Scroll down', 'stiband-flow' ); ?>"></a>
</section>

<!-- TOUR DATES -->
<section class="sf-section sf-tours" id="tourguide">
	<div class="sf-container">
		<header class="sf-section__head">
			<span class="sf-section__num">01</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'Tour Dates', 'stiband-flow' ); ?></h2>
			<p class="sf-section__sub"><?php esc_html_e( 'Catch us live in a city near you.', 'stiband-flow' ); ?></p>
		</header>
		<div class="sf-tours__list">
			<?php
			$tours = new WP_Query( array(
				'post_type'      => 'tour',
				'posts_per_page' => 6,
				'meta_key'       => '_tour_date',
				'orderby'        => 'meta_value',
				'order'          => 'ASC',
			) );
			if ( $tours->have_posts() ) :
				while ( $tours->have_posts() ) : $tours->the_post();
					$date    = get_post_meta( get_the_ID(), '_tour_date', true );
					$venue   = get_post_meta( get_the_ID(), '_tour_venue', true );
					$city    = get_post_meta( get_the_ID(), '_tour_city', true );
					$tickets = get_post_meta( get_the_ID(), '_tour_tickets', true );
					?>
					<div class="sf-tour-row">
						<div class="sf-tour-row__date">
							<?php if ( $date ) : ?>
								<span class="sf-tour-row__day"><?php echo esc_html( gmdate( 'd', strtotime( $date ) ) ); ?></span>
								<span class="sf-tour-row__mon"><?php echo esc_html( gmdate( 'M Y', strtotime( $date ) ) ); ?></span>
							<?php else : ?>
								<span class="sf-tour-row__day">—</span>
							<?php endif; ?>
						</div>
						<div class="sf-tour-row__info">
							<h3 class="sf-tour-row__venue"><?php echo $venue ? esc_html( $venue ) : esc_html( get_the_title() ); ?></h3>
							<p class="sf-tour-row__city"><?php echo esc_html( $city ); ?></p>
						</div>
						<div class="sf-tour-row__cta">
							<?php if ( $tickets ) : ?>
								<a class="sf-btn sf-btn--small" href="<?php echo esc_url( $tickets ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Tickets', 'stiband-flow' ); ?></a>
							<?php else : ?>
								<span class="sf-tour-row__sold"><?php esc_html_e( 'Soon', 'stiband-flow' ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="sf-empty"><?php esc_html_e( 'No tour dates yet — add some from Tours → Add New.', 'stiband-flow' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- NEW ALBUM -->
<?php
$latest_album = new WP_Query( array( 'post_type' => 'album', 'posts_per_page' => 1 ) );
if ( $latest_album->have_posts() ) : while ( $latest_album->have_posts() ) : $latest_album->the_post();
	$year   = get_post_meta( get_the_ID(), '_album_year', true );
	$stream = get_post_meta( get_the_ID(), '_album_stream', true );
	?>
	<section class="sf-section sf-newalbum" id="newalbum">
		<div class="sf-container sf-newalbum__grid">
			<div class="sf-newalbum__art">
				<?php if ( has_post_thumbnail() ) the_post_thumbnail( 'stiband-flow-album' ); ?>
			</div>
			<div class="sf-newalbum__body">
				<span class="sf-section__num">02</span>
				<p class="sf-eyebrow"><?php esc_html_e( 'New Album', 'stiband-flow' ); ?> <?php echo $year ? '· ' . esc_html( $year ) : ''; ?></p>
				<h2 class="sf-newalbum__title"><?php the_title(); ?></h2>
				<div class="sf-newalbum__excerpt"><?php the_excerpt(); ?></div>
				<div class="sf-newalbum__actions">
					<?php if ( $stream ) : ?>
						<a class="sf-btn sf-btn--primary" href="<?php echo esc_url( $stream ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Stream', 'stiband-flow' ); ?></a>
					<?php endif; ?>
					<a class="sf-btn sf-btn--outline" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View Tracklist', 'stiband-flow' ); ?></a>
				</div>
			</div>
		</div>
	</section>
<?php endwhile; wp_reset_postdata(); endif; ?>

<!-- ALL ALBUMS -->
<section class="sf-section sf-albums" id="allalbums">
	<div class="sf-container">
		<header class="sf-section__head sf-section__head--center">
			<span class="sf-section__num">03</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'Discography', 'stiband-flow' ); ?></h2>
			<p class="sf-section__sub"><?php esc_html_e( 'Every record. Every era.', 'stiband-flow' ); ?></p>
		</header>
		<div class="sf-album-grid">
			<?php
			$albums = new WP_Query( array( 'post_type' => 'album', 'posts_per_page' => 8 ) );
			if ( $albums->have_posts() ) : while ( $albums->have_posts() ) : $albums->the_post();
				$year = get_post_meta( get_the_ID(), '_album_year', true ); ?>
				<a class="sf-album" href="<?php the_permalink(); ?>">
					<div class="sf-album__art"><?php if ( has_post_thumbnail() ) the_post_thumbnail( 'stiband-flow-album' ); ?></div>
					<div class="sf-album__meta">
						<h3 class="sf-album__title"><?php the_title(); ?></h3>
						<span class="sf-album__year"><?php echo esc_html( $year ); ?></span>
					</div>
				</a>
			<?php endwhile; wp_reset_postdata(); else : ?>
				<p class="sf-empty"><?php esc_html_e( 'No albums yet — add some from Albums → Add New.', 'stiband-flow' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- THE BAND -->
<section class="sf-section sf-band" id="theband">
	<div class="sf-container sf-band__grid">
		<div class="sf-band__media">
			<?php
			$band_page = get_page_by_path( 'the-band' );
			if ( $band_page && has_post_thumbnail( $band_page->ID ) ) {
				echo get_the_post_thumbnail( $band_page->ID, 'large' );
			} else {
				echo '<div class="sf-band__placeholder" aria-hidden="true"></div>';
			}
			?>
		</div>
		<div class="sf-band__body">
			<span class="sf-section__num">04</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'The Band', 'stiband-flow' ); ?></h2>
			<?php if ( $band_page ) : ?>
				<div class="sf-band__excerpt"><?php echo wp_kses_post( wp_trim_words( $band_page->post_content, 60 ) ); ?></div>
				<a class="sf-btn sf-btn--outline" href="<?php echo esc_url( get_permalink( $band_page ) ); ?>"><?php esc_html_e( 'Read Full Story', 'stiband-flow' ); ?></a>
			<?php else : ?>
				<p class="sf-band__excerpt"><?php esc_html_e( 'Create a page with the slug "the-band" and add your story, photos, and member bios. It will appear here automatically.', 'stiband-flow' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- THE MUSIC / Latest blog -->
<section class="sf-section sf-music" id="themusic">
	<div class="sf-container">
		<header class="sf-section__head">
			<span class="sf-section__num">05</span>
			<h2 class="sf-section__title"><?php esc_html_e( 'Latest News', 'stiband-flow' ); ?></h2>
			<p class="sf-section__sub"><?php esc_html_e( 'Stories from the studio and the road.', 'stiband-flow' ); ?></p>
		</header>
		<div class="sf-post-grid">
			<?php
			$news = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3 ) );
			if ( $news->have_posts() ) : while ( $news->have_posts() ) : $news->the_post(); ?>
				<article class="sf-post-card">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="sf-post-card__media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'stiband-flow-card' ); ?></a>
					<?php endif; ?>
					<div class="sf-post-card__body">
						<?php stiband_flow_posted_on(); ?>
						<h3 class="sf-post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
						<div class="sf-post-card__excerpt"><?php the_excerpt(); ?></div>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
