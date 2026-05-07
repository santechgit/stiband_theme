<?php
/**
 * Demo content importer for Stiband Flow.
 *
 * Creates 6 Page Builder pages (Home, Tour Guide, New Release, The Band,
 * The Music, The Gallery), populates each with a real `panels_data` structure
 * that SiteOrigin Page Builder reads natively, builds a primary nav menu,
 * and sets the home page as the static front. All copy is original placeholder
 * text — replace it from your WordPress admin.
 *
 * Trigger: Appearance → Stiband Flow Demo, or auto-prompt after activation.
 *
 * @package Stiband_Flow
 */

defined( 'ABSPATH' ) || exit;

class Stiband_Flow_Demo {

	const FLAG_OPTION = 'stiband_flow_demo_imported';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_page' ) );
		add_action( 'admin_post_stiband_flow_import_demo', array( __CLASS__, 'handle_import' ) );
		add_action( 'admin_notices', array( __CLASS__, 'admin_notice' ) );
	}

	public static function register_page() {
		add_theme_page(
			__( 'Stiband Flow Demo', 'stiband-flow' ),
			__( 'Stiband Demo', 'stiband-flow' ),
			'manage_options',
			'stiband-flow-demo',
			array( __CLASS__, 'render_page' )
		);
	}

	public static function admin_notice() {
		if ( get_option( self::FLAG_OPTION ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes', 'appearance_page_stiband-flow-demo' ), true ) ) {
			return;
		}
		$url = admin_url( 'themes.php?page=stiband-flow-demo' );
		echo '<div class="notice notice-success"><p><strong>' . esc_html__( 'Stiband Flow is active.', 'stiband-flow' ) . '</strong> ' . esc_html__( 'Install the demo content to get the 6 Bandit-style pages (Home, Tour Guide, New Release, The Band, The Music, The Gallery) prebuilt with SiteOrigin Page Builder.', 'stiband-flow' ) . ' <a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Set up demo', 'stiband-flow' ) . '</a></p></div>';
	}

	public static function render_page() {
		$imported = (bool) get_option( self::FLAG_OPTION );
		$action   = admin_url( 'admin-post.php' );
		?>
		<div class="wrap" style="max-width:780px;">
			<h1><?php esc_html_e( 'Stiband Flow — Demo Content', 'stiband-flow' ); ?></h1>
			<p><?php esc_html_e( 'One click creates all six pages with SiteOrigin Page Builder layouts already populated, builds a primary navigation menu (Home, Tour Guide, New Release, The Band, The Music, The Gallery), and sets the Home page as your static front page.', 'stiband-flow' ); ?></p>
			<ul style="list-style:disc;margin-left:24px;">
				<li><?php esc_html_e( 'Pages are real Page Builder pages — you can drag, drop, edit, and remove rows from Page Builder.', 'stiband-flow' ); ?></li>
				<li><?php esc_html_e( 'Recommended plugins: SiteOrigin Page Builder + SiteOrigin Widgets Bundle (free).', 'stiband-flow' ); ?></li>
				<li><?php esc_html_e( 'Idempotent — pages with the same slug are not duplicated.', 'stiband-flow' ); ?></li>
			</ul>

			<?php if ( ! defined( 'SITEORIGIN_PANELS_VERSION' ) && ! class_exists( 'SiteOrigin_Panels' ) ) : ?>
				<div class="notice notice-warning inline"><p><?php
					$install = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=siteorigin-panels' ), 'install-plugin_siteorigin-panels' );
					printf(
						/* translators: %s: install URL */
						esc_html__( 'SiteOrigin Page Builder is not installed yet. The pages will be created and remain editable, but you should %s before continuing for the best experience.', 'stiband-flow' ),
						'<a class="button" href="' . esc_url( $install ) . '">' . esc_html__( 'Install Page Builder', 'stiband-flow' ) . '</a>'
					);
				?></p></div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( $action ); ?>" style="margin-top:24px;">
				<input type="hidden" name="action" value="stiband_flow_import_demo">
				<?php wp_nonce_field( 'stiband_flow_import_demo' ); ?>
				<button type="submit" class="button button-primary button-hero">
					<?php echo $imported ? esc_html__( 'Re-run demo setup', 'stiband-flow' ) : esc_html__( 'Install demo content', 'stiband-flow' ); ?>
				</button>
			</form>

			<?php if ( $imported ) : ?>
				<p style="margin-top:24px;"><strong><?php esc_html_e( 'Demo already imported.', 'stiband-flow' ); ?></strong> <?php esc_html_e( 'Re-running will refresh the page layouts but keep your existing pages.', 'stiband-flow' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function handle_import() {
		check_admin_referer( 'stiband_flow_import_demo' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission.', 'stiband-flow' ) );
		}

		$pages = self::pages_definition();
		$ids   = array();
		foreach ( $pages as $slug => $data ) {
			$existing = get_page_by_path( $slug );
			if ( $existing ) {
				$id = $existing->ID;
				wp_update_post( array(
					'ID'           => $id,
					'post_title'   => $data['title'],
					'post_content' => $data['content'],
					'post_status'  => 'publish',
				) );
			} else {
				$id = wp_insert_post( array(
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_content' => $data['content'],
					'post_status'  => 'publish',
					'post_type'    => 'page',
				) );
			}
			if ( ! $id || is_wp_error( $id ) ) {
				continue;
			}
			update_post_meta( $id, 'panels_data', $data['panels_data'] );
			update_post_meta( $id, '_panels_widgets', $data['panels_data']['widgets'] );
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $id, '_wp_page_template', $data['template'] );
			}
			$ids[ $slug ] = $id;
		}

		// Set Home as static front page.
		if ( ! empty( $ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $ids['home'] );
		}

		// Build primary menu.
		$menu_name = __( 'Stiband Flow Primary', 'stiband-flow' );
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );
		if ( $menu_id && ! is_wp_error( $menu_id ) ) {
			// Clear existing items.
			$items = wp_get_nav_menu_items( $menu_id );
			if ( $items ) {
				foreach ( $items as $item ) {
					wp_delete_post( $item->ID, true );
				}
			}
			$order = array( 'home', 'tour-guide', 'new-release', 'the-band', 'the-music', 'the-gallery' );
			foreach ( $order as $slug ) {
				if ( empty( $ids[ $slug ] ) ) continue;
				wp_update_nav_menu_item( $menu_id, 0, array(
					'menu-item-title'     => get_the_title( $ids[ $slug ] ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				) );
			}
			$locations            = (array) get_theme_mod( 'nav_menu_locations', array() );
			$locations['primary'] = $menu_id;
			set_theme_mod( 'nav_menu_locations', $locations );
		}

		update_option( self::FLAG_OPTION, current_time( 'mysql' ) );

		wp_safe_redirect( admin_url( 'themes.php?page=stiband-flow-demo&imported=1' ) );
		exit;
	}

	/**
	 * Returns the 6 page definitions. Each entry has:
	 *  - title
	 *  - content (fallback HTML if Page Builder is inactive)
	 *  - panels_data (real Page Builder layout)
	 *  - template (theme page template)
	 */
	public static function pages_definition() {
		return array(
			'home'        => self::page_home(),
			'tour-guide'  => self::page_tour(),
			'new-release' => self::page_new_release(),
			'the-band'    => self::page_band(),
			'the-music'   => self::page_music(),
			'the-gallery' => self::page_gallery(),
		);
	}

	private static function widget( $grid, $cell, $class, $title, $content ) {
		return array(
			'panels_info' => array(
				'class' => $class,
				'grid'  => $grid,
				'cell'  => $cell,
				'id'    => 0,
				'style' => array(),
			),
			'title'   => $title,
			'content' => $content,
			'text'    => $content, // for WP_Widget_Text fallback
			'filter'  => 0,
			'visual'  => 0,
		);
	}

	private static function row( $stretch = 'full-stretched', $class = '', $padding = '110px 0' ) {
		return array(
			'cells' => 1,
			'style' => array(
				'class'        => $class,
				'row_stretch'  => $stretch,
				'padding'      => $padding,
				'row_css'      => '',
				'cell_class'   => '',
				'no_margin'    => '',
			),
		);
	}

	private static function build_panels( array $rows, array $cells_widgets ) {
		$widgets    = array();
		$grids      = array();
		$grid_cells = array();
		foreach ( $rows as $i => $row ) {
			$grids[]      = $row;
			$grid_cells[] = array( 'grid' => $i, 'weight' => 1 );
		}
		foreach ( $cells_widgets as $cw ) {
			$widgets[] = self::widget( $cw[0], 0, $cw[1], '', $cw[2] );
		}
		return array(
			'widgets'    => $widgets,
			'grids'      => $grids,
			'grid_cells' => $grid_cells,
		);
	}

	/* ----------------------------------------------------------------- HOME */
	private static function page_home() {
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero" id="home"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'OUT NOW · NEW RELEASE', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'THIS IS', 'stiband-flow' ) . ' <strong>' . esc_html__( 'STIBAND FLOW', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'A SOUND TRACK FOR THE NIGHTS YOU CANNOT REMEMBER · A BAND BUILT ON THE ROAD', 'stiband-flow' ) . '</p>'
				.'<div class="sf-hero__actions"><a class="sf-btn" href="#tour">' . esc_html__( 'See Tour Dates', 'stiband-flow' ) . '</a></div>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-tours" id="tour"><div class="sf-container">'
				.'<header class="sf-section__head"><span class="sf-section__num">' . esc_html__( 'LIVE', 'stiband-flow' ) . '</span><h2 class="sf-section__title"><strong>' . esc_html__( 'UPCOMING', 'stiband-flow' ) . '</strong> ' . esc_html__( 'SHOWS', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_tours limit="6"]'
				.'</div></div>'
			),
			array( 2, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-newalbum" id="album"><div class="sf-container">[stiband_flow_new_album]</div></div>'
			),
			array( 3, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-music" id="music"><div class="sf-container">'
				.'<header class="sf-section__head"><span class="sf-section__num">' . esc_html__( 'DISCOGRAPHY', 'stiband-flow' ) . '</span><h2 class="sf-section__title"><strong>' . esc_html__( 'THE', 'stiband-flow' ) . '</strong> ' . esc_html__( 'MUSIC', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_albums limit="8"]'
				.'</div></div>'
			),
			array( 4, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-band" id="band"><div class="sf-container">[stiband_flow_band]</div></div>'
			),
			array( 5, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-tours" id="news"><div class="sf-container">'
				.'<header class="sf-section__head"><span class="sf-section__num">' . esc_html__( 'NEWS', 'stiband-flow' ) . '</span><h2 class="sf-section__title"><strong>' . esc_html__( 'LATEST', 'stiband-flow' ) . '</strong> ' . esc_html__( 'STORIES', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_news limit="3"]'
				.'</div></div>'
			),
		);
		$rows = array(
			self::row( 'full-stretched', 'stiband_flow_hero', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
			self::row( 'full-stretched', 'stiband_flow_dark', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
			self::row( 'full-stretched', 'stiband_flow_dark', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
		);
		$panels = self::build_panels( $rows, $widgets );
		return array(
			'title'       => __( 'Home', 'stiband-flow' ),
			'content'     => self::flatten( $widgets ),
			'panels_data' => $panels,
			'template'    => 'page-templates/home-panels.php',
		);
	}

	/* ------------------------------------------------------------- TOUR GUIDE */
	private static function page_tour() {
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'ON THE ROAD', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'TOUR', 'stiband-flow' ) . ' <strong>' . esc_html__( 'GUIDE', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'EVERY CITY · EVERY VENUE · EVERY NIGHT', 'stiband-flow' ) . '</p>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-tours"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'ALL', 'stiband-flow' ) . '</strong> ' . esc_html__( 'DATES', 'stiband-flow' ) . '</h2><p class="sf-section__sub">' . esc_html__( 'Pick a city. Grab a ticket. We will see you there.', 'stiband-flow' ) . '</p></header>'
				.'[stiband_flow_tours limit="20"]'
				.'</div></div>'
			),
		);
		$rows = array(
			self::row( 'full-stretched', 'stiband_flow_hero', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
		);
		return array(
			'title'       => __( 'Tour Guide', 'stiband-flow' ),
			'content'     => self::flatten( $widgets ),
			'panels_data' => self::build_panels( $rows, $widgets ),
			'template'    => 'page-templates/home-panels.php',
		);
	}

	/* ----------------------------------------------------------- NEW RELEASE */
	private static function page_new_release() {
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'OUT NOW', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'NEW', 'stiband-flow' ) . ' <strong>' . esc_html__( 'RELEASE', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'TWELVE TRACKS · ONE LATE NIGHT IN THE STUDIO', 'stiband-flow' ) . '</p>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-newalbum"><div class="sf-container">[stiband_flow_new_album]</div></div>'
			),
			array( 2, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-music"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'ALSO', 'stiband-flow' ) . '</strong> ' . esc_html__( 'AVAILABLE', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_albums limit="4"]'
				.'</div></div>'
			),
		);
		$rows = array(
			self::row( 'full-stretched', 'stiband_flow_hero', '0' ),
			self::row( 'full-stretched', 'stiband_flow_dark', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
		);
		return array(
			'title'       => __( 'New Release', 'stiband-flow' ),
			'content'     => self::flatten( $widgets ),
			'panels_data' => self::build_panels( $rows, $widgets ),
			'template'    => 'page-templates/home-panels.php',
		);
	}

	/* --------------------------------------------------------------- THE BAND */
	private static function page_band() {
		$bio = esc_html__( 'Stiband Flow is a four-piece born in a basement, raised on long drives, and built on cassette tapes that should not have survived. Half folk, half feedback, fully unbothered. Replace this paragraph with your own story from the WordPress editor.', 'stiband-flow' );
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'WHO WE ARE', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'THE', 'stiband-flow' ) . ' <strong>' . esc_html__( 'BAND', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'FOUR PEOPLE · ONE SOUND · TEN YEARS IN', 'stiband-flow' ) . '</p>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-band"><div class="sf-container">'
				.'<div class="sf-band__grid">'
				.'<div class="sf-band__media"><div class="sf-band__placeholder" aria-hidden="true"></div></div>'
				.'<div class="sf-band__body">'
				.'<span class="sf-section__num">' . esc_html__( 'STORY', 'stiband-flow' ) . '</span>'
				.'<h2 class="sf-section__title"><strong>' . esc_html__( 'OUR', 'stiband-flow' ) . '</strong> ' . esc_html__( 'STORY', 'stiband-flow' ) . '</h2>'
				.'<p class="sf-band__excerpt">' . $bio . '</p>'
				.'</div></div></div></div>'
			),
			array( 2, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-tours"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'NEXT', 'stiband-flow' ) . '</strong> ' . esc_html__( 'SHOWS', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_tours limit="4"]'
				.'</div></div>'
			),
		);
		$rows = array(
			self::row( 'full-stretched', 'stiband_flow_hero', '0' ),
			self::row( 'full-stretched', 'stiband_flow_dark', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
		);
		return array(
			'title'       => __( 'The Band', 'stiband-flow' ),
			'content'     => self::flatten( $widgets ),
			'panels_data' => self::build_panels( $rows, $widgets ),
			'template'    => 'page-templates/home-panels.php',
		);
	}

	/* -------------------------------------------------------------- THE MUSIC */
	private static function page_music() {
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'EVERY RECORD', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'THE', 'stiband-flow' ) . ' <strong>' . esc_html__( 'MUSIC', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'ALBUMS · EPS · B-SIDES', 'stiband-flow' ) . '</p>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-music"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'FULL', 'stiband-flow' ) . '</strong> ' . esc_html__( 'DISCOGRAPHY', 'stiband-flow' ) . '</h2><p class="sf-section__sub">' . esc_html__( 'Every album, in order. Click any cover to read the tracklist.', 'stiband-flow' ) . '</p></header>'
				.'[stiband_flow_albums limit="20"]'
				.'</div></div>'
			),
		);
		$rows = array(
			self::row( 'full-stretched', 'stiband_flow_hero', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
		);
		return array(
			'title'       => __( 'The Music', 'stiband-flow' ),
			'content'     => self::flatten( $widgets ),
			'panels_data' => self::build_panels( $rows, $widgets ),
			'template'    => 'page-templates/home-panels.php',
		);
	}

	/* ------------------------------------------------------------ THE GALLERY */
	private static function page_gallery() {
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'PHOTOGRAPHY', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'THE', 'stiband-flow' ) . ' <strong>' . esc_html__( 'GALLERY', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'BACKSTAGE · ONSTAGE · IN BETWEEN', 'stiband-flow' ) . '</p>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-music"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'PHOTO', 'stiband-flow' ) . '</strong> ' . esc_html__( 'GALLERY', 'stiband-flow' ) . '</h2><p class="sf-section__sub">' . esc_html__( 'Replace the placeholders with your own photos using the Page Builder gallery widget.', 'stiband-flow' ) . '</p></header>'
				.'<div class="sf-gallery-grid">'
				. str_repeat('<div class="sf-gallery-grid__item"></div>', 9)
				.'</div></div></div>'
			),
		);
		$rows = array(
			self::row( 'full-stretched', 'stiband_flow_hero', '0' ),
			self::row( 'full-stretched', 'stiband_flow_alt', '0' ),
		);
		return array(
			'title'       => __( 'The Gallery', 'stiband-flow' ),
			'content'     => self::flatten( $widgets ),
			'panels_data' => self::build_panels( $rows, $widgets ),
			'template'    => 'page-templates/home-panels.php',
		);
	}

	/**
	 * Flatten widgets into a plain HTML fallback so the page still renders
	 * without SiteOrigin Page Builder installed.
	 */
	private static function flatten( $widgets ) {
		$out = '';
		foreach ( $widgets as $w ) {
			$out .= $w[2] . "\n\n";
		}
		return $out;
	}
}
Stiband_Flow_Demo::init();
