<?php
/**
 * Stiband Flow — Admin menu, demo importer, demo cleaner.
 *
 * Adds a top-level "STIBANDFLOW" menu with submenus:
 *   - Dashboard
 *   - Install Demo Content
 *   - Delete Demo Content
 *   - Tours, Albums, Customizer, Theme File (links)
 *
 * Demo content created (and cleaned up) is tagged with post_meta
 * `_stiband_flow_demo = 1` so the delete handler is precise and idempotent.
 *
 * @package Stiband_Flow
 */

defined( 'ABSPATH' ) || exit;

class Stiband_Flow_Demo {

	const FLAG_OPTION = 'stiband_flow_demo_imported';
	const DEMO_META   = '_stiband_flow_demo';
	const SLUG        = 'stibandflow';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 9 );
		add_action( 'admin_post_stiband_flow_import_demo', array( __CLASS__, 'handle_import' ) );
		add_action( 'admin_post_stiband_flow_delete_demo', array( __CLASS__, 'handle_delete' ) );
		add_action( 'admin_notices', array( __CLASS__, 'admin_notice' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_styles' ) );
	}

	public static function admin_styles( $hook ) {
		if ( strpos( (string) $hook, self::SLUG ) === false ) {
			return;
		}
		$css = '
			.sf-admin-wrap { max-width: 940px; margin: 24px 0; }
			.sf-admin-wrap h1 { font-size: 28px; font-weight: 300; letter-spacing: 0.04em; text-transform: uppercase; margin: 0 0 8px; }
			.sf-admin-wrap h1 strong { font-weight: 700; }
			.sf-admin-wrap .sf-admin-tag { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: 0.25em; text-transform: uppercase; color: #777; margin-bottom: 24px; }
			.sf-admin-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px; }
			.sf-admin-card { background: #fff; border: 1px solid #dcdcdc; padding: 28px; }
			.sf-admin-card h2 { margin-top: 0; font-size: 14px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; }
			.sf-admin-card p { color: #555; }
			.sf-admin-card ul { margin: 0 0 18px 18px; color: #555; }
			.sf-admin-card .button-hero { margin-top: 12px; }
			.sf-admin-card.sf-admin-card--danger { border-color: #d63638; }
			.sf-admin-card.sf-admin-card--danger h2 { color: #d63638; }
			.sf-admin-section { margin-top: 28px; padding-top: 28px; border-top: 1px solid #dcdcdc; }
			.sf-admin-status { display: inline-block; padding: 4px 10px; font-size: 11px; font-weight: 700; letter-spacing: 0.2em; text-transform: uppercase; background: #f0f0f0; }
			.sf-admin-status.is-imported { background: #00a32a; color: #fff; }
			.sf-admin-shortcuts { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 16px; }
			.sf-admin-shortcuts a { display: block; padding: 16px; background: #fff; border: 1px solid #dcdcdc; text-align: center; text-decoration: none; color: #1a1a1a; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; }
			.sf-admin-shortcuts a:hover { background: #1a1a1a; color: #fff; border-color: #1a1a1a; }
		';
		wp_register_style( 'stiband-flow-admin', false );
		wp_enqueue_style( 'stiband-flow-admin' );
		wp_add_inline_style( 'stiband-flow-admin', $css );
	}

	/**
	 * Register top-level STIBANDFLOW menu and submenus.
	 */
	public static function register_menu() {
		$cap  = 'manage_options';
		$icon = 'data:image/svg+xml;base64,' . base64_encode(
			'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="#a7aaad"><rect x="2" y="3" width="3" height="14"/><rect x="7" y="3" width="2" height="14"/><rect x="11" y="3" width="3" height="14"/><rect x="16" y="3" width="2" height="14"/></svg>'
		);

		add_menu_page(
			__( 'Stibandflow', 'stiband-flow' ),
			__( 'STIBANDFLOW', 'stiband-flow' ),
			$cap,
			self::SLUG,
			array( __CLASS__, 'render_dashboard' ),
			$icon,
			3
		);

		add_submenu_page( self::SLUG, __( 'Dashboard', 'stiband-flow' ),            __( 'Dashboard', 'stiband-flow' ),            $cap, self::SLUG,                       array( __CLASS__, 'render_dashboard' ) );
		add_submenu_page( self::SLUG, __( 'Install Demo Content', 'stiband-flow' ), __( 'Install Demo Content', 'stiband-flow' ), $cap, self::SLUG . '-install',         array( __CLASS__, 'render_install' ) );
		add_submenu_page( self::SLUG, __( 'Delete Demo Content', 'stiband-flow' ),  __( 'Delete Demo Content', 'stiband-flow' ),  $cap, self::SLUG . '-delete',          array( __CLASS__, 'render_delete' ) );

		// Helpful shortcuts that take the user to other admin screens.
		add_submenu_page( self::SLUG, __( 'Tours', 'stiband-flow' ),       __( 'Tours', 'stiband-flow' ),       $cap, 'edit.php?post_type=tour',  '' );
		add_submenu_page( self::SLUG, __( 'Albums', 'stiband-flow' ),      __( 'Albums', 'stiband-flow' ),      $cap, 'edit.php?post_type=album', '' );
		add_submenu_page( self::SLUG, __( 'Customizer', 'stiband-flow' ),  __( 'Customizer', 'stiband-flow' ),  $cap, 'customize.php',            '' );
		add_submenu_page( self::SLUG, __( 'Menus', 'stiband-flow' ),       __( 'Menus', 'stiband-flow' ),       $cap, 'nav-menus.php',            '' );
	}

	public static function admin_notice() {
		if ( get_option( self::FLAG_OPTION ) ) {
			return;
		}
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true ) ) {
			return;
		}
		$url = admin_url( 'admin.php?page=' . self::SLUG );
		echo '<div class="notice notice-success"><p><strong>STIBAND FLOW</strong> — ' . esc_html__( 'theme is active. Open the STIBANDFLOW menu in your sidebar to install the demo content (six pages, six tour dates, four albums, three news posts).', 'stiband-flow' ) . ' <a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Open STIBANDFLOW', 'stiband-flow' ) . '</a></p></div>';
	}

	/* ====================================================================== */
	/*  Page renderers                                                        */
	/* ====================================================================== */

	public static function render_dashboard() {
		$imported = (bool) get_option( self::FLAG_OPTION );
		?>
		<div class="wrap sf-admin-wrap">
			<span class="sf-admin-tag">WordPress Theme · v1.0.0</span>
			<h1><strong>STIBAND</strong>FLOW</h1>
			<p>
				<?php if ( $imported ) : ?>
					<span class="sf-admin-status is-imported"><?php esc_html_e( 'Demo installed', 'stiband-flow' ); ?></span>
					&nbsp;<?php echo esc_html( sprintf( __( 'on %s', 'stiband-flow' ), get_option( self::FLAG_OPTION ) ) ); ?>
				<?php else : ?>
					<span class="sf-admin-status"><?php esc_html_e( 'Demo not installed', 'stiband-flow' ); ?></span>
				<?php endif; ?>
			</p>

			<div class="sf-admin-grid">
				<div class="sf-admin-card">
					<h2><?php esc_html_e( 'Install demo content', 'stiband-flow' ); ?></h2>
					<p><?php esc_html_e( 'Creates six pages, six tour dates, four albums with tracklists, three news posts, the primary navigation menu, and sets the static front page. All built with SiteOrigin Page Builder.', 'stiband-flow' ); ?></p>
					<a class="button button-primary button-hero" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::SLUG . '-install' ) ); ?>">
						<?php echo $imported ? esc_html__( 'Re-install demo', 'stiband-flow' ) : esc_html__( 'Install demo content', 'stiband-flow' ); ?>
					</a>
				</div>

				<div class="sf-admin-card sf-admin-card--danger">
					<h2><?php esc_html_e( 'Delete demo content', 'stiband-flow' ); ?></h2>
					<p><?php esc_html_e( 'Removes everything created by the demo importer (pages, tours, albums, news, menu, attached images). Your own content is never touched.', 'stiband-flow' ); ?></p>
					<a class="button button-secondary button-hero" href="<?php echo esc_url( admin_url( 'admin.php?page=' . self::SLUG . '-delete' ) ); ?>">
						<?php esc_html_e( 'Delete demo content', 'stiband-flow' ); ?>
					</a>
				</div>
			</div>

			<div class="sf-admin-section">
				<h2 style="font-size:14px;font-weight:700;letter-spacing:0.18em;text-transform:uppercase;margin:0 0 8px;"><?php esc_html_e( 'Shortcuts', 'stiband-flow' ); ?></h2>
				<div class="sf-admin-shortcuts">
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>"><?php esc_html_e( 'Pages', 'stiband-flow' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=tour' ) ); ?>"><?php esc_html_e( 'Tours', 'stiband-flow' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=album' ) ); ?>"><?php esc_html_e( 'Albums', 'stiband-flow' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>"><?php esc_html_e( 'News / Posts', 'stiband-flow' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Customize', 'stiband-flow' ); ?></a>
					<a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Menus', 'stiband-flow' ); ?></a>
				</div>
			</div>

			<?php if ( ! defined( 'SITEORIGIN_PANELS_VERSION' ) && ! class_exists( 'SiteOrigin_Panels' ) ) : ?>
				<div class="sf-admin-section">
					<div class="notice notice-warning inline" style="margin:0;"><p><?php
						$install = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=siteorigin-panels' ), 'install-plugin_siteorigin-panels' );
						echo wp_kses_post( sprintf(
							/* translators: %s: install button */
							__( 'For drag-and-drop editing, install %s — a free plugin from WordPress.org.', 'stiband-flow' ),
							'<a class="button" href="' . esc_url( $install ) . '">' . esc_html__( 'SiteOrigin Page Builder', 'stiband-flow' ) . '</a>'
						) );
					?></p></div>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function render_install() {
		$imported = (bool) get_option( self::FLAG_OPTION );
		?>
		<div class="wrap sf-admin-wrap">
			<span class="sf-admin-tag">STIBANDFLOW · INSTALL</span>
			<h1><strong>INSTALL</strong> DEMO CONTENT</h1>
			<p><?php esc_html_e( 'One click creates everything you need to see the theme look like the live demo.', 'stiband-flow' ); ?></p>

			<div class="sf-admin-card" style="margin-top: 24px;">
				<h2><?php esc_html_e( 'What gets created', 'stiband-flow' ); ?></h2>
				<ul>
					<li><?php esc_html_e( '6 Pages — Home, Tour Guide, New Release, The Band, The Music, The Gallery (each built with SiteOrigin Page Builder).', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( '6 Tour dates with venue, city and ticket URL.', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( '4 Albums with release year, streaming URL, tracklists and cover art.', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( '3 News posts with featured images.', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( 'Primary navigation menu wired to the 6 pages.', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( 'Sets Home as the static front page in Settings → Reading.', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( 'Sideloads bundled placeholder images (B&W, royalty-free) into your media library.', 'stiband-flow' ); ?></li>
				</ul>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="stiband_flow_import_demo">
					<?php wp_nonce_field( 'stiband_flow_import_demo' ); ?>
					<button type="submit" class="button button-primary button-hero">
						<?php echo $imported ? esc_html__( 'Re-install demo content', 'stiband-flow' ) : esc_html__( 'Install demo content', 'stiband-flow' ); ?>
					</button>
				</form>
				<?php if ( $imported ) : ?>
					<p style="margin-top:16px;color:#777;"><strong><?php esc_html_e( 'Heads up:', 'stiband-flow' ); ?></strong> <?php esc_html_e( 'Re-running refreshes pages, tours, albums and posts to their default content. Your own non-demo content stays untouched.', 'stiband-flow' ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( isset( $_GET['imported'] ) ) : ?>
				<div class="notice notice-success" style="margin-top:24px;"><p><strong><?php esc_html_e( 'Demo content installed.', 'stiband-flow' ); ?></strong>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank"><?php esc_html_e( 'View site →', 'stiband-flow' ); ?></a></p></div>
			<?php endif; ?>
		</div>
		<?php
	}

	public static function render_delete() {
		?>
		<div class="wrap sf-admin-wrap">
			<span class="sf-admin-tag">STIBANDFLOW · DELETE</span>
			<h1><strong>DELETE</strong> DEMO CONTENT</h1>
			<p><?php esc_html_e( 'Removes every page, tour, album, post, image and menu created by the importer. Your custom content is never touched — only items tagged as demo are deleted.', 'stiband-flow' ); ?></p>

			<div class="sf-admin-card sf-admin-card--danger" style="margin-top: 24px;">
				<h2><?php esc_html_e( 'This will permanently delete', 'stiband-flow' ); ?></h2>
				<ul>
					<li><?php esc_html_e( '6 demo pages (Home, Tour Guide, New Release, The Band, The Music, The Gallery)', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( '6 demo tour dates', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( '4 demo albums and their tracklists', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( '3 demo news posts', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( 'Demo media attachments uploaded by the importer', 'stiband-flow' ); ?></li>
					<li><?php esc_html_e( 'The "Stiband Flow Primary" navigation menu', 'stiband-flow' ); ?></li>
				</ul>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Permanently delete all Stiband Flow demo content? This cannot be undone.', 'stiband-flow' ) ); ?>');">
					<input type="hidden" name="action" value="stiband_flow_delete_demo">
					<?php wp_nonce_field( 'stiband_flow_delete_demo' ); ?>
					<button type="submit" class="button button-secondary button-hero" style="background:#d63638;border-color:#d63638;color:#fff;">
						<?php esc_html_e( 'Yes, delete all demo content', 'stiband-flow' ); ?>
					</button>
				</form>
			</div>

			<?php if ( isset( $_GET['deleted'] ) ) : ?>
				<div class="notice notice-success" style="margin-top:24px;"><p><strong><?php esc_html_e( 'Demo content deleted.', 'stiband-flow' ); ?></strong> <?php esc_html_e( 'Your site is now back to a clean Stiband Flow install.', 'stiband-flow' ); ?></p></div>
			<?php endif; ?>
		</div>
		<?php
	}

	/* ====================================================================== */
	/*  Import handler                                                        */
	/* ====================================================================== */

	public static function handle_import() {
		check_admin_referer( 'stiband_flow_import_demo' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission.', 'stiband-flow' ) );
		}
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		// 1) Sideload demo images.
		$images = self::sideload_demo_images();

		// 2) Create tours.
		self::create_tours( $images );

		// 3) Create albums (with featured images).
		$albums = self::create_albums( $images );

		// 4) Create news posts.
		self::create_news_posts( $images );

		// 5) Create / update pages with panels_data.
		$pages = self::pages_definition( $albums, $images );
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
			update_post_meta( $id, self::DEMO_META, 1 );
			if ( $slug === 'the-band' && ! empty( $images['band'] ) ) {
				set_post_thumbnail( $id, $images['band'] );
			}
			$ids[ $slug ] = $id;
		}

		// 6) Static front.
		if ( ! empty( $ids['home'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', (int) $ids['home'] );
		}

		// 7) Build / refresh primary menu.
		self::build_menu( $ids );

		update_option( self::FLAG_OPTION, current_time( 'mysql' ) );

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG . '-install&imported=1' ) );
		exit;
	}

	/* ====================================================================== */
	/*  Delete handler                                                        */
	/* ====================================================================== */

	public static function handle_delete() {
		check_admin_referer( 'stiband_flow_delete_demo' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'No permission.', 'stiband-flow' ) );
		}

		// Delete every post tagged with our demo meta across all CPTs.
		foreach ( array( 'page', 'tour', 'album', 'post', 'attachment' ) as $type ) {
			$q = new WP_Query( array(
				'post_type'      => $type,
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_query'     => array(
					array( 'key' => self::DEMO_META, 'value' => 1, 'compare' => '=' ),
				),
			) );
			foreach ( $q->posts as $pid ) {
				if ( $type === 'attachment' ) {
					wp_delete_attachment( $pid, true );
				} else {
					wp_delete_post( $pid, true );
				}
			}
			wp_reset_postdata();
		}

		// Delete the demo menu.
		$menu_obj = wp_get_nav_menu_object( __( 'Stiband Flow Primary', 'stiband-flow' ) );
		if ( $menu_obj && ! is_wp_error( $menu_obj ) ) {
			wp_delete_nav_menu( (int) $menu_obj->term_id );
		}

		// Reset front-page setting if it points to a deleted page.
		$front = (int) get_option( 'page_on_front' );
		if ( $front && ! get_post( $front ) ) {
			update_option( 'show_on_front', 'posts' );
			update_option( 'page_on_front', 0 );
		}

		delete_option( self::FLAG_OPTION );

		wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG . '-delete&deleted=1' ) );
		exit;
	}

	/* ====================================================================== */
	/*  Helpers                                                               */
	/* ====================================================================== */

	private static function sideload_demo_images() {
		$dir   = get_template_directory() . '/assets/images/demo';
		$names = array(
			'hero'      => 'hero.jpg',
			'band'      => 'band.jpg',
			'album_1'   => 'album-01.jpg',
			'album_2'   => 'album-02.jpg',
			'album_3'   => 'album-03.jpg',
			'album_4'   => 'album-04.jpg',
			'news_1'    => 'news-01.jpg',
			'news_2'    => 'news-02.jpg',
			'news_3'    => 'news-03.jpg',
			'gallery_1' => 'gallery-01.jpg',
			'gallery_2' => 'gallery-02.jpg',
			'gallery_3' => 'gallery-03.jpg',
			'gallery_4' => 'gallery-04.jpg',
			'gallery_5' => 'gallery-05.jpg',
			'gallery_6' => 'gallery-06.jpg',
		);
		$ids = array();
		foreach ( $names as $key => $file ) {
			$path = $dir . '/' . $file;
			if ( ! file_exists( $path ) ) {
				continue;
			}
			$id = self::sideload_local( $path, 'stibandflow-' . $key );
			if ( $id && ! is_wp_error( $id ) ) {
				update_post_meta( $id, self::DEMO_META, 1 );
				$ids[ $key ] = $id;
			}
		}
		return $ids;
	}

	private static function sideload_local( $path, $title ) {
		$existing = get_posts( array(
			'post_type'   => 'attachment',
			'meta_key'    => '_stiband_flow_demo_key',
			'meta_value'  => $title,
			'numberposts' => 1,
			'fields'      => 'ids',
		) );
		if ( $existing ) {
			return (int) $existing[0];
		}

		$upload = wp_upload_dir();
		$dest   = trailingslashit( $upload['path'] ) . basename( $path );
		copy( $path, $dest );
		$type = wp_check_filetype( $dest );

		$attach_id = wp_insert_attachment( array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_content'   => '',
			'post_status'    => 'inherit',
		), $dest );
		if ( ! is_wp_error( $attach_id ) ) {
			$attach_data = wp_generate_attachment_metadata( $attach_id, $dest );
			wp_update_attachment_metadata( $attach_id, $attach_data );
			update_post_meta( $attach_id, '_stiband_flow_demo_key', $title );
		}
		return $attach_id;
	}

	private static function create_or_update( $type, $slug, $data, $images = array() ) {
		$existing = get_page_by_path( $slug, OBJECT, $type );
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
				'post_type'    => $type,
				'post_status'  => 'publish',
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_content' => $data['content'],
			) );
		}
		if ( ! $id || is_wp_error( $id ) ) {
			return 0;
		}
		update_post_meta( $id, self::DEMO_META, 1 );
		if ( ! empty( $data['meta'] ) ) {
			foreach ( $data['meta'] as $k => $v ) {
				update_post_meta( $id, $k, $v );
			}
		}
		if ( ! empty( $data['thumb'] ) && ! empty( $images[ $data['thumb'] ] ) ) {
			set_post_thumbnail( $id, $images[ $data['thumb'] ] );
		}
		return $id;
	}

	private static function create_tours( $images ) {
		$today  = strtotime( 'first day of next month' );
		$tours  = array(
			array( 'Aurora Hall',     'Reykjavík, Iceland',         '+15 days', 'https://example.com/tickets/1' ),
			array( 'Volt Theatre',    'Berlin, Germany',            '+28 days', 'https://example.com/tickets/2' ),
			array( 'Riverside Stage', 'Porto, Portugal',            '+45 days', 'https://example.com/tickets/3' ),
			array( 'Old Foundry',     'Manchester, United Kingdom', '+60 days', 'https://example.com/tickets/4' ),
			array( 'Pier 12',         'Brooklyn, New York',         '+78 days', '' ),
			array( 'The Greenhouse',  'Tokyo, Japan',               '+95 days', 'https://example.com/tickets/6' ),
		);
		foreach ( $tours as $i => $t ) {
			list( $venue, $city, $offset, $tickets ) = $t;
			$date = gmdate( 'Y-m-d', strtotime( $offset, $today ) );
			self::create_or_update( 'tour', 'demo-tour-' . ( $i + 1 ), array(
				'title'   => $venue . ' — ' . $city,
				'content' => '',
				'meta'    => array(
					'_tour_date'    => $date,
					'_tour_venue'   => $venue,
					'_tour_city'    => $city,
					'_tour_tickets' => $tickets,
				),
			) );
		}
	}

	private static function create_albums( $images ) {
		$albums = array(
			array(
				'slug'  => 'demo-album-northbound',
				'title' => 'Northbound',
				'year'  => 2026,
				'art'   => 'album_1',
				'desc'  => 'A first record cut over a single weekend in a borrowed room above a record store.',
				'tracks'=> array( 'Northbound', 'Old Map', 'Stranger', 'Driveway Lights', 'Ghost Frequency', 'Better Now', 'The Long Way' ),
				'thumb' => 'album_1',
			),
			array(
				'slug'  => 'demo-album-long-nights',
				'title' => 'Long Nights',
				'year'  => 2024,
				'art'   => 'album_2',
				'desc'  => 'Eleven tracks on patience, sleeplessness and the stubborn joy of waking up anyway.',
				'tracks'=> array( 'Late Bloom', 'Cassette', 'Heat Wave', 'Quiet Year', 'Pilot Light', 'Long Nights' ),
				'thumb' => 'album_2',
			),
			array(
				'slug'  => 'demo-album-static',
				'title' => 'Static',
				'year'  => 2022,
				'art'   => 'album_3',
				'desc'  => 'A noisier, faster turn — recorded live to two-inch tape in a single afternoon.',
				'tracks'=> array( 'Static', 'Headlight', 'Field Recording', 'Black Glass', 'Sirens', 'Wire' ),
				'thumb' => 'album_3',
			),
			array(
				'slug'  => 'demo-album-slow-burn',
				'title' => 'Slow Burn',
				'year'  => 2020,
				'art'   => 'album_4',
				'desc'  => 'The debut. Rough edges, plain language, all of it played in one room.',
				'tracks'=> array( 'Slow Burn', 'Coastal', 'Window Seat', 'Borrowed Time', 'Daylight' ),
				'thumb' => 'album_4',
			),
		);
		$ids = array();
		foreach ( $albums as $a ) {
			$id = self::create_or_update( 'album', $a['slug'], array(
				'title'   => $a['title'],
				'content' => $a['desc'],
				'meta'    => array(
					'_album_year'      => $a['year'],
					'_album_stream'    => 'https://example.com/listen/' . $a['slug'],
					'_album_tracklist' => implode( "\n", $a['tracks'] ),
				),
				'thumb'   => $a['thumb'],
			), $images );
			$ids[ $a['slug'] ] = $id;
		}
		return $ids;
	}

	private static function create_news_posts( $images ) {
		$posts = array(
			array(
				'slug'  => 'demo-news-1',
				'title' => 'Behind the new record: a week in the studio',
				'thumb' => 'news_1',
				'body'  => 'A short photo essay from the studio: gear notes, takes that almost made it, and the reason the album is called what it is. Replace this placeholder with your own update from the WordPress editor.',
			),
			array(
				'slug'  => 'demo-news-2',
				'title' => 'Tour notes: cities, vans, late dinners',
				'thumb' => 'news_2',
				'body'  => 'A loose travel diary from the road. Where we played, what we ate at three in the morning, and which song the crowd sang back the loudest. Edit this placeholder.',
			),
			array(
				'slug'  => 'demo-news-3',
				'title' => 'Late-night session: an unreleased B-side',
				'thumb' => 'news_3',
				'body'  => 'A track that did not make the album, finally seeing daylight. Stream it for the next thirty days, then it goes back in the drawer. Update this post with your own news.',
			),
		);
		foreach ( $posts as $p ) {
			self::create_or_update( 'post', $p['slug'], array(
				'title'   => $p['title'],
				'content' => $p['body'],
				'thumb'   => $p['thumb'],
			), $images );
		}
	}

	private static function build_menu( $ids ) {
		$menu_name = __( 'Stiband Flow Primary', 'stiband-flow' );
		$menu_obj  = wp_get_nav_menu_object( $menu_name );
		$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );
		if ( ! $menu_id || is_wp_error( $menu_id ) ) {
			return;
		}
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

	/* ====================================================================== */
	/*  Page definitions (panels_data)                                        */
	/* ====================================================================== */

	private static function pages_definition( $albums = array(), $images = array() ) {
		return array(
			'home'        => self::page_home( $images ),
			'tour-guide'  => self::page_tour(),
			'new-release' => self::page_new_release(),
			'the-band'    => self::page_band(),
			'the-music'   => self::page_music(),
			'the-gallery' => self::page_gallery( $images ),
		);
	}

	private static function widget( $grid, $cell, $class, $title, $content ) {
		return array(
			'panels_info' => array( 'class' => $class, 'grid' => $grid, 'cell' => $cell, 'id' => 0, 'style' => array() ),
			'title'       => $title,
			'content'     => $content,
			'text'        => $content,
			'filter'      => 0,
			'visual'      => 0,
		);
	}

	private static function row( $stretch = 'full-stretched', $class = '', $padding = '0' ) {
		return array(
			'cells' => 1,
			'style' => array( 'class' => $class, 'row_stretch' => $stretch, 'padding' => $padding ),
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
		return array( 'widgets' => $widgets, 'grids' => $grids, 'grid_cells' => $grid_cells );
	}

	private static function flatten( $widgets ) {
		$out = '';
		foreach ( $widgets as $w ) { $out .= $w[2] . "\n\n"; }
		return $out;
	}

	private static function hero_inline_style( $images ) {
		if ( ! empty( $images['hero'] ) ) {
			$src = wp_get_attachment_image_url( $images['hero'], 'full' );
			if ( $src ) {
				return ' style="background-image:linear-gradient(180deg,rgba(0,0,0,0.55),rgba(0,0,0,0.7)),url(' . esc_url( $src ) . ');background-size:cover;background-position:center;"';
			}
		}
		return '';
	}

	/* ----- Pages ----- */

	private static function page_home( $images ) {
		$hero_style = self::hero_inline_style( $images );
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero" id="home"' . $hero_style . '><div class="sf-container sf-hero__inner">'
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
			self::row( 'full-stretched', 'stiband_flow_hero' ),
			self::row( 'full-stretched', 'stiband_flow_alt' ),
			self::row( 'full-stretched', 'stiband_flow_dark' ),
			self::row( 'full-stretched', 'stiband_flow_alt' ),
			self::row( 'full-stretched', 'stiband_flow_dark' ),
			self::row( 'full-stretched', 'stiband_flow_alt' ),
		);
		return array( 'title' => __( 'Home', 'stiband-flow' ), 'content' => self::flatten( $widgets ), 'panels_data' => self::build_panels( $rows, $widgets ), 'template' => 'page-templates/home-panels.php' );
	}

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
		$rows = array( self::row( 'full-stretched', 'stiband_flow_hero' ), self::row( 'full-stretched', 'stiband_flow_alt' ) );
		return array( 'title' => __( 'Tour Guide', 'stiband-flow' ), 'content' => self::flatten( $widgets ), 'panels_data' => self::build_panels( $rows, $widgets ), 'template' => 'page-templates/home-panels.php' );
	}

	private static function page_new_release() {
		$widgets = array(
			array( 0, 'WP_Widget_Custom_HTML',
				'<div class="sf-hero"><div class="sf-container sf-hero__inner">'
				.'<p class="sf-hero__eyebrow">' . esc_html__( 'OUT NOW', 'stiband-flow' ) . '</p>'
				.'<h1 class="sf-hero__title">' . esc_html__( 'NEW', 'stiband-flow' ) . ' <strong>' . esc_html__( 'RELEASE', 'stiband-flow' ) . '</strong></h1>'
				.'<p class="sf-hero__subtitle">' . esc_html__( 'TWELVE TRACKS · ONE LATE NIGHT IN THE STUDIO', 'stiband-flow' ) . '</p>'
				.'</div></div>'
			),
			array( 1, 'WP_Widget_Custom_HTML', '<div class="sf-section sf-newalbum"><div class="sf-container">[stiband_flow_new_album]</div></div>' ),
			array( 2, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-music"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'ALSO', 'stiband-flow' ) . '</strong> ' . esc_html__( 'AVAILABLE', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_albums limit="4"]'
				.'</div></div>'
			),
		);
		$rows = array( self::row( 'full-stretched', 'stiband_flow_hero' ), self::row( 'full-stretched', 'stiband_flow_dark' ), self::row( 'full-stretched', 'stiband_flow_alt' ) );
		return array( 'title' => __( 'New Release', 'stiband-flow' ), 'content' => self::flatten( $widgets ), 'panels_data' => self::build_panels( $rows, $widgets ), 'template' => 'page-templates/home-panels.php' );
	}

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
				'<div class="sf-section sf-band"><div class="sf-container">[stiband_flow_band]</div></div>'
			),
			array( 2, 'WP_Widget_Custom_HTML',
				'<div class="sf-section sf-tours"><div class="sf-container">'
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'NEXT', 'stiband-flow' ) . '</strong> ' . esc_html__( 'SHOWS', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_tours limit="4"]'
				.'</div></div>'
			),
		);
		$rows = array( self::row( 'full-stretched', 'stiband_flow_hero' ), self::row( 'full-stretched', 'stiband_flow_dark' ), self::row( 'full-stretched', 'stiband_flow_alt' ) );
		return array( 'title' => __( 'The Band', 'stiband-flow' ), 'content' => self::flatten( $widgets ), 'panels_data' => self::build_panels( $rows, $widgets ), 'template' => 'page-templates/home-panels.php' );
	}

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
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'FULL', 'stiband-flow' ) . '</strong> ' . esc_html__( 'DISCOGRAPHY', 'stiband-flow' ) . '</h2></header>'
				.'[stiband_flow_albums limit="20"]'
				.'</div></div>'
			),
		);
		$rows = array( self::row( 'full-stretched', 'stiband_flow_hero' ), self::row( 'full-stretched', 'stiband_flow_alt' ) );
		return array( 'title' => __( 'The Music', 'stiband-flow' ), 'content' => self::flatten( $widgets ), 'panels_data' => self::build_panels( $rows, $widgets ), 'template' => 'page-templates/home-panels.php' );
	}

	private static function page_gallery( $images ) {
		$grid = '';
		for ( $i = 1; $i <= 6; $i++ ) {
			$src = '';
			$key = 'gallery_' . $i;
			if ( ! empty( $images[ $key ] ) ) {
				$src = wp_get_attachment_image_url( $images[ $key ], 'large' );
			}
			if ( $src ) {
				$grid .= '<div class="sf-gallery-grid__item"><img src="' . esc_url( $src ) . '" alt="" loading="lazy"></div>';
			} else {
				$grid .= '<div class="sf-gallery-grid__item"></div>';
			}
		}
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
				.'<header class="sf-section__head"><h2 class="sf-section__title"><strong>' . esc_html__( 'PHOTO', 'stiband-flow' ) . '</strong> ' . esc_html__( 'GALLERY', 'stiband-flow' ) . '</h2></header>'
				.'<div class="sf-gallery-grid">' . $grid . '</div>'
				.'</div></div>'
			),
		);
		$rows = array( self::row( 'full-stretched', 'stiband_flow_hero' ), self::row( 'full-stretched', 'stiband_flow_alt' ) );
		return array( 'title' => __( 'The Gallery', 'stiband-flow' ), 'content' => self::flatten( $widgets ), 'panels_data' => self::build_panels( $rows, $widgets ), 'template' => 'page-templates/home-panels.php' );
	}
}
Stiband_Flow_Demo::init();
