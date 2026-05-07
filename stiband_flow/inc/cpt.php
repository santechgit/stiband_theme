<?php
/**
 * Custom Post Types: Tour Dates and Albums.
 *
 * @package Stiband_Flow
 */

function stiband_flow_register_cpts() {

	// Tours
	register_post_type( 'tour', array(
		'labels' => array(
			'name'          => __( 'Tour Dates', 'stiband-flow' ),
			'singular_name' => __( 'Tour Date', 'stiband-flow' ),
			'add_new_item'  => __( 'Add New Tour Date', 'stiband-flow' ),
			'edit_item'     => __( 'Edit Tour Date', 'stiband-flow' ),
			'menu_name'     => __( 'Tours', 'stiband-flow' ),
		),
		'public'       => true,
		'has_archive'  => 'tour',
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'tour' ),
	) );

	// Albums
	register_post_type( 'album', array(
		'labels' => array(
			'name'          => __( 'Albums', 'stiband-flow' ),
			'singular_name' => __( 'Album', 'stiband-flow' ),
			'add_new_item'  => __( 'Add New Album', 'stiband-flow' ),
			'edit_item'     => __( 'Edit Album', 'stiband-flow' ),
			'menu_name'     => __( 'Albums', 'stiband-flow' ),
		),
		'public'       => true,
		'has_archive'  => 'discography',
		'menu_icon'    => 'dashicons-album',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'album' ),
	) );

	register_taxonomy( 'album_genre', 'album', array(
		'labels' => array(
			'name'          => __( 'Genres', 'stiband-flow' ),
			'singular_name' => __( 'Genre', 'stiband-flow' ),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'genre' ),
	) );
}
add_action( 'init', 'stiband_flow_register_cpts' );

/**
 * Register meta-boxes for Tour Dates (date, venue, city, ticket url) and Albums (release year, streaming url, tracklist).
 */
function stiband_flow_meta_boxes() {
	add_meta_box( 'stiband_flow_tour_meta', __( 'Tour Details', 'stiband-flow' ), 'stiband_flow_tour_meta_cb', 'tour', 'normal', 'high' );
	add_meta_box( 'stiband_flow_album_meta', __( 'Album Details', 'stiband-flow' ), 'stiband_flow_album_meta_cb', 'album', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'stiband_flow_meta_boxes' );

function stiband_flow_tour_meta_cb( $post ) {
	wp_nonce_field( 'stiband_flow_tour_meta', 'stiband_flow_tour_meta_nonce' );
	$date    = get_post_meta( $post->ID, '_tour_date', true );
	$venue   = get_post_meta( $post->ID, '_tour_venue', true );
	$city    = get_post_meta( $post->ID, '_tour_city', true );
	$tickets = get_post_meta( $post->ID, '_tour_tickets', true );
	?>
	<p><label><strong><?php esc_html_e( 'Date', 'stiband-flow' ); ?></strong><br><input type="date" name="stiband_flow_tour_date" value="<?php echo esc_attr( $date ); ?>" class="widefat"></label></p>
	<p><label><strong><?php esc_html_e( 'Venue', 'stiband-flow' ); ?></strong><br><input type="text" name="stiband_flow_tour_venue" value="<?php echo esc_attr( $venue ); ?>" class="widefat"></label></p>
	<p><label><strong><?php esc_html_e( 'City / Country', 'stiband-flow' ); ?></strong><br><input type="text" name="stiband_flow_tour_city" value="<?php echo esc_attr( $city ); ?>" class="widefat"></label></p>
	<p><label><strong><?php esc_html_e( 'Ticket URL', 'stiband-flow' ); ?></strong><br><input type="url" name="stiband_flow_tour_tickets" value="<?php echo esc_attr( $tickets ); ?>" class="widefat" placeholder="https://"></label></p>
	<?php
}

function stiband_flow_album_meta_cb( $post ) {
	wp_nonce_field( 'stiband_flow_album_meta', 'stiband_flow_album_meta_nonce' );
	$year      = get_post_meta( $post->ID, '_album_year', true );
	$stream    = get_post_meta( $post->ID, '_album_stream', true );
	$tracklist = get_post_meta( $post->ID, '_album_tracklist', true );
	?>
	<p><label><strong><?php esc_html_e( 'Release Year', 'stiband-flow' ); ?></strong><br><input type="number" name="stiband_flow_album_year" value="<?php echo esc_attr( $year ); ?>" class="widefat" placeholder="2025"></label></p>
	<p><label><strong><?php esc_html_e( 'Streaming URL', 'stiband-flow' ); ?></strong><br><input type="url" name="stiband_flow_album_stream" value="<?php echo esc_attr( $stream ); ?>" class="widefat" placeholder="https://"></label></p>
	<p><label><strong><?php esc_html_e( 'Tracklist (one track per line)', 'stiband-flow' ); ?></strong><br><textarea name="stiband_flow_album_tracklist" rows="8" class="widefat"><?php echo esc_textarea( $tracklist ); ?></textarea></label></p>
	<?php
}

function stiband_flow_save_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['stiband_flow_tour_meta_nonce'] ) && wp_verify_nonce( $_POST['stiband_flow_tour_meta_nonce'], 'stiband_flow_tour_meta' ) ) {
		foreach ( array( 'date', 'venue', 'city', 'tickets' ) as $key ) {
			$field = 'stiband_flow_tour_' . $key;
			if ( isset( $_POST[ $field ] ) ) {
				update_post_meta( $post_id, '_tour_' . $key, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
			}
		}
	}

	if ( isset( $_POST['stiband_flow_album_meta_nonce'] ) && wp_verify_nonce( $_POST['stiband_flow_album_meta_nonce'], 'stiband_flow_album_meta' ) ) {
		if ( isset( $_POST['stiband_flow_album_year'] ) ) {
			update_post_meta( $post_id, '_album_year', absint( $_POST['stiband_flow_album_year'] ) );
		}
		if ( isset( $_POST['stiband_flow_album_stream'] ) ) {
			update_post_meta( $post_id, '_album_stream', esc_url_raw( wp_unslash( $_POST['stiband_flow_album_stream'] ) ) );
		}
		if ( isset( $_POST['stiband_flow_album_tracklist'] ) ) {
			update_post_meta( $post_id, '_album_tracklist', sanitize_textarea_field( wp_unslash( $_POST['stiband_flow_album_tracklist'] ) ) );
		}
	}
}
add_action( 'save_post', 'stiband_flow_save_meta' );
