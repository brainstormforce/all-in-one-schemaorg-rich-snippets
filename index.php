<?php
/**
 * Plugin Name: Schema - All In One Schema Rich Snippets
 * Plugin URI: https://www.brainstormforce.com
 * Author: Brainstorm Force
 * Author URI: https://www.brainstormforce.com
 * Description: Welcome to the Schema - All In One Schema Rich Snippets! You can now easily add schema markup on various * pages and posts of your website. Implement schema types such as Review, Events, Recipes, Article, Products, Services * *etc.
 * Version: 1.7.9
 * Text Domain: all-in-one-schemaorg-rich-snippets
 * Domain Path: /languages
 * License: GPL2
 *
 * @package AIOSRS.
 * */

/*
Copyright 2013 Schema - All In One Schema Rich Snippets (email : info@bsf.io)
	This program is free software; you can redistribute it and/or modify
	it under the terms of the GNU General Public License, version 2, as
	published by the Free Software Foundation.
	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
	GNU General Public License for more details.
	You should have received a copy of the GNU General Public License
	along with this program; if not, write to the Free Software
	Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
if ( ! class_exists( 'RichSnippets' ) ) {
	/**
	 * RichSnippets
	 */
	class RichSnippets {
		/**
		 * Initiator
		 */
		public function __construct() {
			// Constructor.
			register_activation_hook( __FILE__, array( $this, 'register_bsf_settings' ) );
			add_action( 'admin_init', array( $this, 'aiosrs_admin_redirect' ) );
			add_action( 'admin_head', array( $this, 'star_icons' ) );
			$this->define_constants();
			// Add Admin Menu.
			add_action( 'admin_menu', array( $this, 'register_custom_menu_page' ) );
			add_action( 'admin_init', array( $this, 'set_styles' ) );

			add_action( 'admin_init', array( $this, 'bsf_color_scripts' ) );

			add_action( 'admin_init', array( $this, 'aiosrs_maybe_migrate_analytics_tracking' ) );

			add_filter( 'plugins_loaded', array( $this, 'rich_snippet_translation' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'post_enqueue' ) );
			add_action( 'admin_enqueue_scripts', array( $this, 'post_new_enqueue' ) );
			$plugin = plugin_basename( __FILE__ );
			add_filter( "plugin_action_links_$plugin", array( $this, 'bsf_settings_link' ) );
			add_action( 'wp_ajax_bsf_submit_request', array( $this, 'submit_request' ) );

			add_action( 'wp_ajax_bsf_submit_color', array( $this, 'submit_color' ) );
			// Admin bar menu.
			add_action( 'admin_bar_menu', array( $this, 'aiosrs_admin_bar' ), 100 );
		}

		/**
		 * Check if Schema Pro is installed (file exists).
		 *
		 * @return bool True if Schema Pro is installed, false otherwise.
		 */
		public function is_schema_pro_installed() {
			// Check if Schema Pro plugin file exists.
			$plugin_file = 'wp-schema-pro/wp-schema-pro.php';
			return file_exists( WP_PLUGIN_DIR . '/' . $plugin_file );
		}

		/**
		 * Defines all constants
		 */
		public function define_constants() {
			define( 'AIOSRS_PRO_FILE', __FILE__ );
			define( 'AIOSRS_PRO_BASE', plugin_basename( AIOSRS_PRO_FILE ) );
			define( 'AIOSRS_PRO_DIR', plugin_dir_path( AIOSRS_PRO_FILE ) );
			define( 'AIOSRS_PRO_URI', plugins_url( '/', AIOSRS_PRO_FILE ) );
			define( 'AIOSRS_PRO_VER', '1.7.9' );
		}

		/**
		 * Admin bar menu.
		 */
		public function aiosrs_admin_bar() {
			global $wp_admin_bar;
			if ( ! is_super_admin() || ! is_admin_bar_showing() ) {
				return;
			}
			if ( ! is_admin() ) {
				$wp_admin_bar->add_menu(
					array(
						'id'    => 'aiosrs',
						'title' => 'Test Rich Snippets',
						'href'  => 'https://validator.schema.org/',
						'meta'  => array( 'target' => '_blank' ),
					)
				);}
		}
		/**
		 * Register_custom_menu_page.
		 */
		public function register_custom_menu_page() {
			require_once plugin_dir_path( __FILE__ ) . 'admin/index.php';
			$page = add_menu_page( __( 'All in One Rich Snippets Dashboard', 'all-in-one-schemaorg-rich-snippets' ), __( 'Rich Snippets', 'all-in-one-schemaorg-rich-snippets' ), 'manage_options', 'rich_snippet_dashboard', 'rich_snippet_dashboard', 'div' );
			// Process the dashboard forms only when this plugin's own screen is loaded.
			add_action( 'load-' . $page, 'aiosrs_handle_dashboard_requests' );
			// Call the function to print the stylesheets and javascripts in only this plugins admin area.
			add_action( 'admin_print_styles-' . $page, 'bsf_admin_styles' );
			add_action( 'admin_print_scripts-' . $page, array( $this, 'iris_enqueue_scripts' ) );
			add_action( 'admin_print_scripts-' . $page, 'add_the_script' );
		}
		/**
		 * Add settings link on plugin page.
		 *
		 * @param string $links Links.
		 */
		public function bsf_settings_link( $links ) {
			$settings_link = '<a href="admin.php?page=rich_snippet_dashboard">Settings</a>';
			array_unshift( $links, $settings_link );

			if ( ! $this->is_schema_pro_installed() ) {
				$pro_link = '<a href="https://wpschema.com/pricing/?utm_source=Schema&utm_medium=Plugin-list&utm_campaign=upgrade" target="_blank" style="color: #d54e21; font-weight: bold;">Get Schema Pro</a>';
				$links[]  = $pro_link;
			}

			return $links;
		}
		/**
		 *  Print the star rating style on post edit page.
		 *
		 * @param string $hook Hook.
		 */
		public function post_enqueue( $hook ) {
			if ( 'post.php' !== $hook ) {
				return;
			}
			$current_admin_screen = get_current_screen();

			// Default exclusions for WooCommerce and other problematic post types.
			$default_exclusions       = array( 'product', 'shop_order', 'shop_coupon', 'product_variation' );
			$exclude_custom_post_type = apply_filters( 'bsf_exclude_custom_post_type', $default_exclusions );

			if ( in_array( $current_admin_screen->post_type, $exclude_custom_post_type ) ) {
				return;
			}

			// Additional check for WooCommerce products to prevent conflicts.
			if ( 'product' === $current_admin_screen->post_type ) {
				return;
			}
			wp_enqueue_script( 'jquery' );
			wp_enqueue_script( 'bsf_jquery_star' );
			wp_enqueue_script( 'bsf_toggle' );
			wp_enqueue_style( 'star_style' );
			wp_register_script( 'bsf-scripts', BSF_META_BOX_URL . 'js/cmb.js', '', '0.9.1' );
			wp_enqueue_script( 'bsf-scripts' );
			wp_enqueue_media();
			wp_register_script( 'bsf-scripts-media', BSF_META_BOX_URL . 'js/media.js', array( 'jquery' ), '1.0' );
			wp_enqueue_script( 'bsf-scripts-media' );
			wp_enqueue_script( 'jquery-ui-datepicker' );
			if ( ! function_exists( 'vc_map' ) ) {
				wp_enqueue_style( 'jquery-style', '//ajax.googleapis.com/ajax/libs/jqueryui/1.8.2/themes/smoothness/jquery-ui.css', null, '1.0' );
			}
		}
		/**
		 *  Post_new_enqueue.
		 *
		 * @param string $hook Hook.
		 */
		public function post_new_enqueue( $hook ) {
			if ( 'post-new.php' !== $hook ) {
				return;
			}
			$current_admin_screen = get_current_screen();

			// Default exclusions for WooCommerce and other problematic post types.
			$default_exclusions       = array( 'product', 'shop_order', 'shop_coupon', 'product_variation' );
			$exclude_custom_post_type = apply_filters( 'bsf_exclude_custom_post_type', $default_exclusions );

			if ( in_array( $current_admin_screen->post_type, $exclude_custom_post_type ) ) {
				return;
			}

			// Additional check for WooCommerce products to prevent conflicts.
			if ( 'product' === $current_admin_screen->post_type ) {
				return;
			}
			wp_enqueue_script( 'jquery' );
			wp_enqueue_script( 'bsf_jquery_star' );
			wp_enqueue_script( 'bsf_toggle' );
			wp_enqueue_style( 'star_style' );
			wp_register_script( 'bsf-scripts', BSF_META_BOX_URL . 'js/cmb.js', '', '0.9.1' );
			wp_enqueue_script( 'bsf-scripts' );
			wp_enqueue_media();
			wp_register_script( 'bsf-scripts-media', BSF_META_BOX_URL . 'js/media.js', array( 'jquery' ), '1.0' );
			wp_enqueue_script( 'bsf-scripts-media' );
			wp_enqueue_script( 'jquery-ui-datepicker' );
			if ( ! function_exists( 'vc_map' ) ) {
				wp_enqueue_style( 'jquery-style', '//ajax.googleapis.com/ajax/libs/jqueryui/1.8.2/themes/smoothness/jquery-ui.css', null, 1.0 );
			}
		}
		/**
		 * Initialize the metabox class.
		 */
		public function wp_initialize_bsf_meta_boxes() {
			if ( ! class_exists( 'Bsf_Meta_Box' ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'init.php';
			}
		}
		/**
		 * Set_styles.
		 */
		public function set_styles() {
			wp_register_style( 'star_style', plugins_url( '/css/jquery.rating.css', __FILE__ ), null, '1.0' );
			wp_register_style( 'meta_style', plugins_url( 'admin/css/style.css', __FILE__ ), null, '1.0' );

			wp_register_style( 'admin_style', plugins_url( 'admin/css/admin.css', __FILE__ ), null, '1.0' );
			wp_register_script( 'bsf_jquery_star', plugins_url( '/js/jquery.rating.min.js', __FILE__ ), null, '1.0' );
			wp_register_script( 'bsf_toggle', plugins_url( '/js/toggle.js', __FILE__ ), null, '1.0' );
		}
		/**
		 * Define icon styles for the custom post type.
		 */
		public function star_icons() {
			?>
		<style>
			#toplevel_page_rich_snippet_dashboard .wp-menu-image {
				background: url(<?php echo esc_url( plugins_url( '/images/star.png', __FILE__ ) ); ?>) no-repeat !important;
			}
			#toplevel_page_rich_snippet_dashboard:hover .wp-menu-image, #toplevel_page_rich_snippet_dashboard.wp-has-current-submenu .wp-menu-image {
				background: url(<?php echo esc_url( plugins_url( '/images/star.png', __FILE__ ) ); ?>) no-repeat 0 -32px !important;
			}
			#toplevel_page_rich_snippet_dashboard .current .wp-menu-image, #toplevel_page_rich_snippet_dashboard.wp-has-current-submenu .wp-menu-image {
				background: url(<?php echo esc_url( plugins_url( '/images/star.png', __FILE__ ) ); ?>) no-repeat 0 -32px !important;
			}
			#star-icons-32.icon32 {background: url(<?php echo esc_url( plugins_url( '/images/gray-32.png', __FILE__ ) ); ?>) no-repeat;}

			<?php if ( ! $this->is_schema_pro_installed() ) : ?>

			/* Remove blue outline from "Get Schema Pro" link */
			a[href*="https://wpschema.com/pricing"]:focus {
				outline: none !important;
				box-shadow: none !important;
			}
			<?php endif; ?>
		</style>
			<?php
		}
		/**
		 * Translation.
		 *
		 * Loads translations for the all-in-one-schemaorg-rich-snippets text
		 * domain, which matches the plugin slug used by translate.wordpress.org
		 * language packs, with the bundled languages/ folder as a fallback.
		 *
		 * Custom translation files created for the old rich-snippets text domain
		 * (rich-snippets-{locale}.mo in wp-content/languages) are still used, and
		 * take priority, so site owners keep their own translations.
		 */
		public function rich_snippet_translation() {
			$domain   = 'all-in-one-schemaorg-rich-snippets';
			$rel_path = dirname( plugin_basename( __FILE__ ) ) . '/languages/';

			// Register the bundled folder for just-in-time loading.
			load_plugin_textdomain( $domain, false, $rel_path );

			$locale = apply_filters( 'plugin_locale', determine_locale(), $domain ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core filter.

			$legacy_files = array_filter(
				array(
					WP_LANG_DIR . '/plugins/rich-snippets-' . $locale . '.mo',
					WP_LANG_DIR . '/rich-snippets-' . $locale . '.mo',
				),
				'is_readable'
			);
			if ( empty( $legacy_files ) ) {
				return;
			}

			// The first loaded file wins, so load the site's own legacy translations first.
			foreach ( $legacy_files as $legacy_file ) {
				load_textdomain( $domain, $legacy_file, $locale );
			}

			// Loading a file explicitly skips just-in-time loading, so load the regular files too.
			load_textdomain( $domain, WP_LANG_DIR . '/plugins/' . $domain . '-' . $locale . '.mo', $locale );
			load_textdomain( $domain, WP_PLUGIN_DIR . '/' . $rel_path . $domain . '-' . $locale . '.mo', $locale );
		}
		/**
		 * Register_bsf_settings.
		 */
		public function register_bsf_settings() {
			require_once plugin_dir_path( __FILE__ ) . 'settings.php';
			add_woo_commerce_option();
			add_review_option();
			add_event_option();
			add_person_option();
			add_product_option();
			add_recipe_option();
			add_software_option();
			add_video_option();
			add_article_option();
			add_service_option();
			add_color_option();
			add_option( 'aisrs_do_activation_redirect', true );

		}
		/**
		 * Aiosrs_admin_redirect.
		 *
		 * Sends the user to the plugin dashboard once, on the first normal admin
		 * page load after activation.
		 */
		public function aiosrs_admin_redirect() {
			if ( ! get_option( 'aisrs_do_activation_redirect', false ) ) {
				return;
			}

			// AJAX, heartbeat and cron requests also run admin_init: keep the flag for the next page load.
			if ( wp_doing_ajax() || wp_doing_cron() || is_network_admin() || ! current_user_can( 'manage_options' ) ) {
				return;
			}

			delete_option( 'aisrs_do_activation_redirect' );

			// Do not take over a bulk activation of several plugins.
			if ( isset( $_GET['activate-multi'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checks for the core bulk-activation flag.
				return;
			}

			wp_safe_redirect( admin_url( 'admin.php?page=rich_snippet_dashboard#tab-5' ) );
			exit;
		}
		/**
		 * Submit_request.
		 */
		public function submit_request() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( __( 'Unauthorized access.', 'all-in-one-schemaorg-rich-snippets' ) );
			}

			if ( ! isset( $_POST['aiosrs_support_form_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aiosrs_support_form_nonce'] ) ), 'aiosrs_support_form' ) ) {
				wp_send_json_error( __( 'Security check failed.', 'all-in-one-schemaorg-rich-snippets' ) );
			}

			$to       = 'Brainstorm Force <support@bsf.io>';
			$from     = sanitize_email( $_POST['email'] );
			$site     = esc_url( $_POST['site_url'] );
			$sub      = sanitize_text_field( $_POST['subject'] );
			$message  = esc_html( $_POST['message'] );
			$name     = sanitize_text_field( $_POST['name'] );
			$post_url = esc_url( $_POST['post_url'] );
			$subject  = '';

			if ( 'question' === $sub ) {
				$subject = '[AIOSRS] New question received from ' . $name;
			} elseif ( 'bug' === $sub ) {
				$subject = '[AIOSRS] New bug found by ' . $name;
			} elseif ( 'help' === $sub ) {
				$subject = '[AIOSRS] New help request received from ' . $name;
			} elseif ( 'professional' === $sub ) {
				$subject = '[AIOSRS] New service quote request received from ' . $name;
			} elseif ( 'contribute' === $sub ) {
				$subject = '[AIOSRS] New development contribution request by ' . $name;
			} elseif ( 'other' === $sub ) {
				$subject = '[AIOSRS] New contact request received from ' . $name;
			}

			$html      = '
			<html>
				<head>
				  <title>All in One Schema.org Rich Snippets</title>
				</head>
				<body>
					<table width="100%" cellpadding="10" cellspacing="10">
						<tr>
							<th colspan="2"> All in One Schema.org Rich Snippets Support</th>
						</tr>
						<tr>
							<td width="22%"> Name : </td>
							<td width="78%"> <strong>' . $name . ' </strong></td>
						</tr>
						<tr>
							<td> Email : </td>
							<td> <strong>' . $from . ' </strong></td>
						</tr>
						<tr>
							<td> Website : </td>
							<td> <strong>' . $site . ' </strong></td>
						</tr>
						<tr>
							<td> Ref. Post URL : </td>
							<td> <strong>' . $post_url . ' </strong></td>
						</tr>
						<tr>
							<td colspan="2"> Message : </td>
                        </tr>
                        <tr>
							<td colspan="2"> ' . $message . ' </td>
						</tr>
					</table>
				</body>
			</html>
			';
			$safe_name = str_replace( array( "\r", "\n" ), '', $name );
			$safe_from = str_replace( array( "\r", "\n" ), '', $from );
			$headers   = 'MIME-Version: 1.0' . "\r\n";
			$headers  .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
			$headers  .= 'From:' . $safe_name . '<' . $safe_from . '>' . "\r\n";
			$result    = wp_mail( $to, $subject, wp_kses_post( $html ), $headers );
			if ( $result ) {
				wp_send_json_success( __( 'Thank you!', 'all-in-one-schemaorg-rich-snippets' ) );
			} else {
				wp_send_json_error( __( 'Something went wrong!', 'all-in-one-schemaorg-rich-snippets' ) );
			}
		}
		/**
		 * Submit_color.
		 */
		public function submit_color() {
			if ( ! current_user_can( 'manage_options' ) ) {
				// return if current user is not allowed to manage options.
				return;
			} else {
				if ( ! isset( $_POST['snippet_color_nonce_field'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['snippet_color_nonce_field'] ) ), 'snippet_color_form_action' )
				) {
					print esc_attr( 'Sorry, your nonce did not verify.' );
					exit;
				} else {
					$snippet_box_bg   = sanitize_text_field( $_POST['snippet_box_bg'] );
					$snippet_title_bg = sanitize_text_field( $_POST['snippet_title_bg'] );
					$border_color     = sanitize_text_field( $_POST['snippet_border'] );
					$title_color      = sanitize_text_field( $_POST['snippet_title_color'] );
					$box_color        = sanitize_text_field( $_POST['snippet_box_color'] );
					$color_opt        = array(
						'snippet_box_bg'      => $snippet_box_bg,
						'snippet_title_bg'    => $snippet_title_bg,
						'snippet_border'      => $border_color,
						'snippet_title_color' => $title_color,
						'snippet_box_color'   => $box_color,
					);
					$color_saved      = bsf_save_option( 'bsf_custom', $color_opt );

					if ( 'unchanged' === $color_saved ) {
						wp_send_json_success( __( 'No changes to save.', 'all-in-one-schemaorg-rich-snippets' ) );
					} elseif ( $color_saved ) {
						wp_send_json_success( __( 'Settings saved !', 'all-in-one-schemaorg-rich-snippets' ) );
					} else {
						wp_send_json_error( __( 'Error occured. Settings were not saved !', 'all-in-one-schemaorg-rich-snippets' ) );
					}
				}
			}
		}
		/**
		 * Iris_enqueue_scripts.
		 */
		public function iris_enqueue_scripts() {
			wp_enqueue_script( 'wp-color-picker' );
				// load the minified version of custom script.
				wp_enqueue_script( 'cp_custom', plugins_url( 'js/cp-script.min.js', __FILE__ ), array( 'jquery', 'wp-color-picker' ), '1.1', true );
				wp_enqueue_style( 'wp-color-picker' );
		}
		/**
		 * Bsf_color_scripts.
		 */
		public function bsf_color_scripts() {
			global $wp_version;
			$bsf_script_array = array( 'jquery', 'jquery-ui-core', 'jquery-ui-datepicker', 'media-upload', 'thickbox' );

			// styles required for cmb.
			$bsf_style_array = array( 'thickbox' );

			// if we're 3.5 or later, user wp-color-picker.
			if ( 3.5 <= $wp_version ) {

				$bsf_script_array[] = 'wp-color-picker';
				$bsf_style_array[]  = 'wp-color-picker';

			} else {

				// otherwise use the older 'farbtastic'.
				$bsf_script_array[] = 'farbtastic';
				$bsf_style_array[]  = 'farbtastic';

			}
		}

			/**
			 * Migrate analytics tracking option from old bsf key to new one.
			 *
			 * @return void
			 */
		public function aiosrs_maybe_migrate_analytics_tracking() {
			$old_tracking = get_option( 'bsf_analytics_optin', false );
			$new_tracking = get_option( 'aiosrs_usage_optin', false );
			if ( 'yes' === $old_tracking && false === $new_tracking && false === get_option( 'aiosrs_analytics_optin', false ) ) {
				update_option( 'aiosrs_usage_optin', 'yes' );
				$time = get_option( 'bsf_analytics_installed_time' );
				if ( $time ) {
					update_option( 'aiosrs_usage_installed_time', $time );
				}
			}
		}
	}
}
	require_once plugin_dir_path( __FILE__ ) . 'functions.php';
if ( is_admin() ) {
	// Load BSF Admin Notices library.
	require_once plugin_dir_path( __FILE__ ) . '/lib/notices/class-bsf-admin-notices.php';
}

	// Load the NPS Survey library.
if ( ! class_exists( 'AIOSRS_Nps_Survey' ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'lib/class-aiosrs-nps-survey.php';
}

// BSF Analytics library.
if ( ! class_exists( 'BSF_Analytics_Loader' ) ) {
	require_once plugin_dir_path( __FILE__ ) . 'admin/bsf-analytics/class-bsf-analytics-loader.php';
}
$bsf_analytics = BSF_Analytics_Loader::get_instance();

$bsf_analytics->set_entity(
	array(
		'aiosrs' => array(
			'product_name'        => 'All In One Schema Rich Snippets',
			'path'                => plugin_dir_path( __FILE__ ) . 'admin/bsf-analytics',
			'author'              => 'Brainstorm Force',
			'time_to_display'     => '+24 hours',
			'deactivation_survey' => array(
				array(
					'id'                => 'deactivation-survey-all-in-one-schemaorg-rich-snippets', // 'deactivation-survey-<your-plugin-slug>'
					'popup_logo'        => esc_url( plugins_url( 'admin/images/icon_32.png', __FILE__ ) ),
					'plugin_slug'       => 'all-in-one-schemaorg-rich-snippets',
					'plugin_version'    => '1.7.9',
					'popup_title'       => 'Quick Feedback',
					'support_url'       => 'https://wpschema.com/contact/',
					'popup_description' => 'If you have a moment, please share why you are deactivating All In One Schema Rich Snippets:',
					'show_on_screens'   => array( 'plugins' ),
				),
			),
			'hide_optin_checkbox' => true,
		),
	)
);
			add_filter( 'bsf_meta_boxes', 'bsf_metaboxes' );
			// Instantiating the Class.
if ( class_exists( 'RichSnippets' ) ) {
	$richsnippets = new RichSnippets();
}
