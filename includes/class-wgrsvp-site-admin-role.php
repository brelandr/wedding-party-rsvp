<?php
/**
 * Wedding Site Admin — restricted site admin for couples and agency Owner/Manager.
 *
 * Not WordPress administrator: no plugins/themes/core; full wedding config + users.
 *
 * @package Wedding_Party_RSVP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WGRSVP_Site_Admin_Role' ) ) {

	/**
	 * Registers wedding_site_admin and hardens dangerous capabilities.
	 */
	class WGRSVP_Site_Admin_Role {

		const ROLE_SLUG = 'wedding_site_admin';

		/**
		 * Umbrella capability for Wedding RSVP / Pro configuration screens.
		 */
		const CAP_MANAGE_WEDDING = 'wgrsvp_manage_wedding';

		/**
		 * Caps that must never be granted to Wedding Site Admin.
		 *
		 * @return string[]
		 */
		public static function denied_caps() {
			return array(
				'install_plugins',
				'activate_plugins',
				'update_plugins',
				'delete_plugins',
				'edit_plugins',
				'install_themes',
				'switch_themes',
				'edit_themes',
				'delete_themes',
				'update_themes',
				// edit_theme_options is granted (Menus / Widgets) but Themes + Customizer stay blocked in UI.
				'customize',
				'update_core',
				'edit_files',
				'export',
				'import',
				'manage_network',
				'manage_sites',
				'manage_network_users',
				'manage_network_plugins',
				'manage_network_themes',
				'manage_network_options',
			);
		}

		/**
		 * Capability map for the role (allow-list).
		 *
		 * @return array<string,bool>
		 */
		public static function role_caps() {
			$caps = array(
				'read'         => true,
				'upload_files' => true,
				// Content — editor-level so packs/Elementor pages authored by others are editable.
				'edit_pages'               => true,
				'edit_others_pages'        => true,
				'edit_published_pages'     => true,
				'edit_private_pages'       => true,
				'publish_pages'            => true,
				'read_private_pages'       => true,
				'delete_pages'             => true,
				'delete_others_pages'      => true,
				'delete_published_pages'   => true,
				'delete_private_pages'     => true,
				'edit_posts'               => true,
				'edit_others_posts'        => true,
				'edit_published_posts'     => true,
				'edit_private_posts'       => true,
				'publish_posts'            => true,
				'read_private_posts'       => true,
				'delete_posts'             => true,
				'delete_others_posts'      => true,
				'delete_published_posts'   => true,
				'delete_private_posts'     => true,
				// Appearance → Menus (and Widgets). Themes / Customizer remain stripped + blocked.
				'edit_theme_options'       => true,
				// Users (partner invite / staff).
				'list_users'    => true,
				'create_users'  => true,
				'edit_users'    => true,
				'promote_users' => true,
				'remove_users'  => true,
				// Wedding product.
				self::CAP_MANAGE_WEDDING                         => true,
				WGRSVP_Coordinator_Role::CAP_VIEW_GUEST_DASHBOARD => true,
				WGRSVP_Coordinator_Role::CAP_MANAGE_WEDDING_STYLE  => true,
			);
			return $caps;
		}

		/**
		 * Create/update role; grant umbrella cap to administrators.
		 *
		 * @return void
		 */
		public static function sync_on_activation() {
			$caps = self::role_caps();
			$role = get_role( self::ROLE_SLUG );
			if ( ! $role ) {
				add_role(
					self::ROLE_SLUG,
					__( 'Wedding Site Admin', 'wedding-party-rsvp' ),
					$caps
				);
			} else {
				foreach ( $caps as $cap => $grant ) {
					if ( $grant ) {
						$role->add_cap( $cap );
					}
				}
				foreach ( self::denied_caps() as $deny ) {
					$role->remove_cap( $deny );
				}
				// Never hold manage_options — use CAP_MANAGE_WEDDING instead.
				$role->remove_cap( 'manage_options' );
			}

			$admin = get_role( 'administrator' );
			if ( $admin && ! $admin->has_cap( self::CAP_MANAGE_WEDDING ) ) {
				$admin->add_cap( self::CAP_MANAGE_WEDDING );
			}
		}

		/**
		 * @return void
		 */
		public static function remove_on_deactivation() {
			remove_role( self::ROLE_SLUG );
			$admin = get_role( 'administrator' );
			if ( $admin ) {
				$admin->remove_cap( self::CAP_MANAGE_WEDDING );
			}
		}

		/**
		 * @return void
		 */
		public static function maybe_upgrade_role() {
			$role = get_role( self::ROLE_SLUG );
			if (
				! $role
				|| ! $role->has_cap( self::CAP_MANAGE_WEDDING )
				|| ! $role->has_cap( 'edit_others_pages' )
				|| ! $role->has_cap( 'edit_theme_options' )
			) {
				self::sync_on_activation();
			}
		}

		/**
		 * Whether the current user may configure the wedding (settings, guests, etc.).
		 *
		 * @return bool
		 */
		public static function can_manage_wedding() {
			return current_user_can( 'manage_options' )
				|| current_user_can( self::CAP_MANAGE_WEDDING );
		}

		/**
		 * @param int|\WP_User|null $user User id, object, or current.
		 * @return bool
		 */
		public static function user_can_manage_wedding( $user = null ) {
			if ( null === $user ) {
				return self::can_manage_wedding();
			}
			return user_can( $user, 'manage_options' )
				|| user_can( $user, self::CAP_MANAGE_WEDDING );
		}

		/**
		 * Current user is Wedding Site Admin without raw administrator.
		 *
		 * @return bool
		 */
		public static function is_site_admin_only() {
			if ( ! is_user_logged_in() ) {
				return false;
			}
			if ( current_user_can( 'manage_options' ) ) {
				return false;
			}
			$user = wp_get_current_user();
			return $user instanceof WP_User
				&& in_array( self::ROLE_SLUG, (array) $user->roles, true );
		}

		/**
		 * Roles a Wedding Site Admin may assign when creating/editing users.
		 *
		 * Excludes author/editor — those hold unfiltered_html on single-site WP and
		 * would let a site admin escalate past their own posting boundary.
		 *
		 * @return string[]
		 */
		public static function assignable_roles() {
			return array(
				self::ROLE_SLUG,
				WGRSVP_Coordinator_Role::ROLE_SLUG,
				'subscriber',
				'contributor',
			);
		}

		/**
		 * @return void
		 */
		public static function init_hooks() {
			add_action( 'init', array( __CLASS__, 'maybe_upgrade_role' ), 6 );
			add_filter( 'map_meta_cap', array( __CLASS__, 'map_meta_cap' ), 10, 4 );
			add_filter( 'editable_roles', array( __CLASS__, 'filter_editable_roles' ) );
			add_action( 'admin_menu', array( __CLASS__, 'strip_dangerous_menus' ), 999 );
			add_action( 'admin_init', array( __CLASS__, 'block_dangerous_screens' ), 1 );
			add_action( 'admin_bar_menu', array( __CLASS__, 'trim_admin_bar' ), 999 );
		}

		/**
		 * Fail closed on denied caps even if somehow granted.
		 *
		 * @param string[] $caps    Required primitive caps.
		 * @param string   $cap     Requested meta cap.
		 * @param int      $user_id User id.
		 * @param array    $args    Extra args.
		 * @return string[]
		 */
		public static function map_meta_cap( $caps, $cap, $user_id, $args ) {
			$user_id = (int) $user_id;
			if ( $user_id < 1 ) {
				return $caps;
			}
			$user = get_userdata( $user_id );
			if ( ! $user ) {
				return $caps;
			}
			// Full administrators (including dual-role admin + wedding_site_admin) stay unrestricted.
			// Do NOT call user_can(…, 'manage_options') here — that re-enters map_meta_cap and OOMs.
			if ( in_array( 'administrator', (array) $user->roles, true )
				|| ! empty( $user->allcaps['manage_options'] ) ) {
				return $caps;
			}
			if ( ! in_array( self::ROLE_SLUG, (array) $user->roles, true ) ) {
				return $caps;
			}
			if ( in_array( $cap, self::denied_caps(), true ) ) {
				return array( 'do_not_allow' );
			}
			// Block promoting/editing administrators or anyone outside the assignable set.
			if ( in_array( $cap, array( 'edit_user', 'delete_user', 'remove_user', 'promote_user' ), true ) ) {
				$target_id = isset( $args[0] ) ? absint( $args[0] ) : 0;
				if ( $target_id > 0 && $target_id !== $user_id ) {
					$target = get_userdata( $target_id );
					if ( $target && ! self::target_roles_are_assignable( (array) $target->roles ) ) {
						return array( 'do_not_allow' );
					}
				}
			}
			return $caps;
		}

		/**
		 * True when every role on the target is in the site-admin assignable list
		 * (or the target has no roles yet — new users).
		 *
		 * @param string[] $roles Role slugs.
		 */
		public static function target_roles_are_assignable( array $roles ): bool {
			$roles = array_values( array_filter( array_map( 'strval', $roles ) ) );
			if ( empty( $roles ) ) {
				return true;
			}
			if ( in_array( 'administrator', $roles, true ) ) {
				return false;
			}
			$allowed = array_fill_keys( self::assignable_roles(), true );
			foreach ( $roles as $slug ) {
				if ( ! isset( $allowed[ $slug ] ) ) {
					return false;
				}
			}
			return true;
		}

		/**
		 * @param array<string,array> $roles Roles.
		 * @return array<string,array>
		 */
		public static function filter_editable_roles( $roles ) {
			if ( ! self::is_site_admin_only() ) {
				return $roles;
			}
			$allowed = array_fill_keys( self::assignable_roles(), true );
			foreach ( array_keys( $roles ) as $slug ) {
				if ( ! isset( $allowed[ $slug ] ) ) {
					unset( $roles[ $slug ] );
				}
			}
			return $roles;
		}

		/**
		 * @return void
		 */
		public static function strip_dangerous_menus() {
			if ( ! self::is_site_admin_only() ) {
				return;
			}
			remove_menu_page( 'plugins.php' );
			// Keep Appearance for Menus / Widgets; remove theme switching & Customizer.
			remove_submenu_page( 'themes.php', 'themes.php' );
			remove_submenu_page( 'themes.php', 'theme-editor.php' );
			remove_submenu_page( 'themes.php', 'site-editor.php' );
			remove_submenu_page( 'themes.php', 'customize.php' );
			remove_menu_page( 'options-general.php' );
			remove_menu_page( 'tools.php' );
			remove_submenu_page( 'index.php', 'update-core.php' );
		}

		/**
		 * @return void
		 */
		public static function block_dangerous_screens() {
			if ( ! self::is_site_admin_only() ) {
				return;
			}
			if ( wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
				return;
			}
			global $pagenow;
			$blocked = array(
				'plugins.php',
				'plugin-install.php',
				'plugin-editor.php',
				'themes.php',
				'theme-install.php',
				'theme-editor.php',
				'customize.php',
				'site-editor.php',
				'update-core.php',
				'options-general.php',
				'options-writing.php',
				'options-reading.php',
				'options-discussion.php',
				'options-media.php',
				'options-permalink.php',
				'options-privacy.php',
				'export.php',
				'import.php',
				'site-health.php',
			);
			if ( in_array( (string) $pagenow, $blocked, true ) ) {
				// Allow Wedding Style only under themes.php?page=wsb-wedding-style.
				if ( 'themes.php' === $pagenow ) {
					// phpcs:disable WordPress.Security.NonceVerification.Recommended
					$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( (string) $_GET['page'] ) ) : '';
					// phpcs:enable WordPress.Security.NonceVerification.Recommended
					if ( 'wsb-wedding-style' === $page ) {
						return;
					}
				}
				wp_safe_redirect( admin_url( 'admin.php?page=wedding-rsvp-main' ) );
				exit;
			}
		}

		/**
		 * @param WP_Admin_Bar $wp_admin_bar Admin bar.
		 * @return void
		 */
		public static function trim_admin_bar( $wp_admin_bar ) {
			if ( ! self::is_site_admin_only() || ! is_object( $wp_admin_bar ) ) {
				return;
			}
			$wp_admin_bar->remove_node( 'updates' );
			$wp_admin_bar->remove_node( 'customize' );
			$wp_admin_bar->remove_node( 'themes' );
		}
	}
}

if ( ! function_exists( 'wgrsvp_user_can_manage_wedding' ) ) {
	/**
	 * Whether the current user may manage wedding configuration.
	 *
	 * @return bool
	 */
	function wgrsvp_user_can_manage_wedding() {
		if ( class_exists( 'WGRSVP_Site_Admin_Role' ) ) {
			return WGRSVP_Site_Admin_Role::can_manage_wedding();
		}
		return current_user_can( 'manage_options' );
	}
}
