<?php
/**
 * The footer.
 *
 * @package Stiband_Flow
 */
?>
	</div><!-- #content -->

	<footer id="colophon" class="site-footer" role="contentinfo">
		<div class="sf-container">
			<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) || is_active_sidebar( 'footer-4' ) ) : ?>
				<div class="sf-footer-widgets">
					<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
						<div class="sf-footer-col">
							<?php dynamic_sidebar( 'footer-' . $i ); ?>
						</div>
					<?php endfor; ?>
				</div>
			<?php endif; ?>

			<div class="sf-footer-bottom">
				<div class="sf-footer-brand">
					<span class="sf-footer-mark"><?php bloginfo( 'name' ); ?></span>
					<span class="sf-footer-tag"><?php bloginfo( 'description' ); ?></span>
				</div>

				<?php stiband_flow_social_icons(); ?>

				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'menu_id'        => 'footer-menu',
						'depth'          => 1,
						'container'      => 'nav',
						'container_class'=> 'sf-footer-nav',
					) );
				}
				?>

				<p class="sf-copy">
					<?php
					$copy = get_theme_mod( 'stiband_flow_copyright' );
					if ( $copy ) {
						echo wp_kses_post( $copy );
					} else {
						printf( '&copy; %1$s %2$s. %3$s', esc_html( gmdate( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ), esc_html__( 'All rights reserved.', 'stiband-flow' ) );
					}
					?>
				</p>
			</div>
		</div>
	</footer>
</div><!-- #page -->

<button id="sf-to-top" aria-label="<?php esc_attr_e( 'Scroll to top', 'stiband-flow' ); ?>">↑</button>

<?php wp_footer(); ?>
</body>
</html>
