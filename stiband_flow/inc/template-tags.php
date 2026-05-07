<?php
/**
 * Custom template tags for Stiband Flow.
 *
 * @package Stiband_Flow
 */

if ( ! function_exists( 'stiband_flow_posted_on' ) ) :
	function stiband_flow_posted_on() {
		$time = sprintf(
			'<time class="entry-date published" datetime="%1$s">%2$s</time>',
			esc_attr( get_the_date( DATE_W3C ) ),
			esc_html( get_the_date() )
		);
		echo '<span class="posted-on">' . $time . '</span>';
	}
endif;

if ( ! function_exists( 'stiband_flow_posted_by' ) ) :
	function stiband_flow_posted_by() {
		echo '<span class="byline"> — ' . esc_html__( 'by', 'stiband-flow' ) . ' <a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
	}
endif;

if ( ! function_exists( 'stiband_flow_entry_footer' ) ) :
	function stiband_flow_entry_footer() {
		if ( 'post' === get_post_type() ) {
			$cats = get_the_category_list( ', ' );
			if ( $cats ) {
				echo '<span class="cat-links">' . wp_kses_post( $cats ) . '</span>';
			}
			$tags = get_the_tag_list( '', ', ' );
			if ( $tags ) {
				echo '<span class="tags-links">' . wp_kses_post( $tags ) . '</span>';
			}
		}
	}
endif;

/**
 * Render social icons row.
 */
function stiband_flow_social_icons() {
	$socials = array(
		'spotify'   => 'Spotify',
		'apple'     => 'Apple',
		'youtube'   => 'YouTube',
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
		'bandcamp'  => 'Bandcamp',
	);
	echo '<ul class="sf-social">';
	foreach ( $socials as $key => $label ) {
		$url = get_theme_mod( 'stiband_flow_' . $key );
		if ( $url ) {
			printf(
				'<li><a href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%2$s</a></li>',
				esc_url( $url ),
				esc_html( $label )
			);
		}
	}
	echo '</ul>';
}
