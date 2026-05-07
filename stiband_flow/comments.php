<?php
/**
 * Comments template.
 *
 * @package Stiband_Flow
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title">
			<?php
			$count = get_comments_number();
			printf( esc_html( _n( '%s comment', '%s comments', $count, 'stiband-flow' ) ), number_format_i18n( $count ) );
			?>
		</h2>
		<ol class="comment-list">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'stiband-flow' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
