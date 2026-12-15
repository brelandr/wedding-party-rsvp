<?php
/**
 * Invite a partner (bride/groom) as Wedding Site Admin with their own set-password email.
 *
 * @package Wedding_Party_RSVP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WGRSVP_Partner_Invite' ) ) {

	/**
	 * Admin UI + handler for partner invites.
	 */
	class WGRSVP_Partner_Invite {

		const PAGE_SLUG = 'wgrsvp-access';
		const NONCE     = 'wgrsvp_invite_partner';
		const META_KIND = 'wgrsvp_couple_seat';

		/**
		 * @return void
		 */
		public static function init_hooks() {
			add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 60 );
			add_action( 'admin_init', array( __CLASS__, 'handle_invite' ), 5 );
		}

		/**
		 * @return void
		 */
		public static function register_menu() {
			if ( ! function_exists( 'wgrsvp_user_can_manage_wedding' ) || ! wgrsvp_user_can_manage_wedding() ) {
				return;
			}
			add_submenu_page(
				'wedding-rsvp-main',
				__( 'Users & Access', 'wedding-party-rsvp' ),
				__( 'Users & Access', 'wedding-party-rsvp' ),
				'wgrsvp_manage_wedding',
				self::PAGE_SLUG,
				array( __CLASS__, 'render_page' )
			);
		}

		/**
		 * @return void
		 */
		public static function handle_invite() {
			if ( ! isset( $_POST['wgrsvp_invite_partner'] ) ) {
				return;
			}
			if ( ! function_exists( 'wgrsvp_user_can_manage_wedding' ) || ! wgrsvp_user_can_manage_wedding() ) {
				wp_die( esc_html__( 'Permission denied.', 'wedding-party-rsvp' ) );
			}
			if (
				! isset( $_POST['_wpnonce'] )
				|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), self::NONCE )
			) {
				wp_die( esc_html__( 'Security check failed.', 'wedding-party-rsvp' ) );
			}

			$name  = isset( $_POST['partner_name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['partner_name'] ) ) : '';
			$email = isset( $_POST['partner_email'] ) ? sanitize_email( wp_unslash( (string) $_POST['partner_email'] ) ) : '';
			$kind  = isset( $_POST['partner_kind'] ) ? sanitize_key( wp_unslash( (string) $_POST['partner_kind'] ) ) : 'partner';
			if ( ! in_array( $kind, array( 'bride', 'groom', 'partner' ), true ) ) {
				$kind = 'partner';
			}

			$result = self::invite( $email, $name, $kind );
			$arg    = is_wp_error( $result ) ? 'partner_err' : 'partner_ok';
			$url    = add_query_arg(
				array(
					'page'           => self::PAGE_SLUG,
					'wgrsvp_notice'  => $arg,
					'wgrsvp_msg'     => is_wp_error( $result ) ? rawurlencode( $result->get_error_message() ) : '',
				),
				admin_url( 'admin.php' )
			);
			wp_safe_redirect( $url );
			exit;
		}

		/**
		 * Create or update a Wedding Site Admin and email a set-password link.
		 *
		 * @param string $email Email.
		 * @param string $name  Display name.
		 * @param string $kind  bride|groom|partner.
		 * @return true|WP_Error
		 */
		public static function invite( $email, $name = '', $kind = 'partner' ) {
			$email = sanitize_email( (string) $email );
			$name  = sanitize_text_field( (string) $name );
			$kind  = sanitize_key( (string) $kind );
			if ( '' === $email || ! is_email( $email ) ) {
				return new WP_Error( 'wgrsvp_bad_email', __( 'Enter a valid email address.', 'wedding-party-rsvp' ) );
			}
			if ( ! get_role( WGRSVP_Site_Admin_Role::ROLE_SLUG ) ) {
				WGRSVP_Site_Admin_Role::sync_on_activation();
			}

			$user = get_user_by( 'email', $email );
			if ( $user instanceof WP_User ) {
				if ( in_array( 'administrator', (array) $user->roles, true ) ) {
					return new WP_Error(
						'wgrsvp_is_admin',
						__( 'That email already belongs to a full WordPress administrator. Ask them to log in with their own password instead of inviting again.', 'wedding-party-rsvp' )
					);
				}
				$user->set_role( WGRSVP_Site_Admin_Role::ROLE_SLUG );
				if ( '' !== $name ) {
					wp_update_user(
						array(
							'ID'           => (int) $user->ID,
							'display_name' => $name,
							'first_name'   => $name,
						)
					);
				}
			} else {
				$login = sanitize_user( $email, true );
				if ( '' === $login ) {
					$login = 'couple_' . wp_generate_password( 8, false, false );
				}
				if ( username_exists( $login ) ) {
					$login = $login . '_' . wp_generate_password( 4, false, false );
				}
				$uid = wp_create_user( $login, wp_generate_password( 32, true, true ), $email );
				if ( is_wp_error( $uid ) ) {
					return $uid;
				}
				$user = new WP_User( (int) $uid );
				$user->set_role( WGRSVP_Site_Admin_Role::ROLE_SLUG );
				$update = array( 'ID' => (int) $uid );
				if ( '' !== $name ) {
					$update['display_name'] = $name;
					$update['first_name']   = $name;
				}
				wp_update_user( $update );
			}

			update_user_meta( (int) $user->ID, self::META_KIND, $kind );

			$key = get_password_reset_key( $user );
			if ( is_wp_error( $key ) ) {
				return $key;
			}
			$reset_url = network_site_url(
				'wp-login.php?action=rp&key=' . rawurlencode( $key ) . '&login=' . rawurlencode( $user->user_login ),
				'login'
			);

			$site_name = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
			$subject   = sprintf(
				/* translators: %s: site name */
				__( 'Your login for %s', 'wedding-party-rsvp' ),
				$site_name
			);
			$body  = sprintf(
				/* translators: 1: name or email, 2: site name */
				__( "Hi %1\$s,\n\nYou have been invited to manage the wedding website “%2\$s”.\n\nSet your own password (do not share this link):\n%3\$s\n\nAfter that, sign in at:\n%4\$s\n", 'wedding-party-rsvp' ),
				'' !== $name ? $name : $email,
				$site_name,
				$reset_url,
				wp_login_url()
			);
			$sent = wp_mail( $email, $subject, $body );
			if ( ! $sent ) {
				return new WP_Error(
					'wgrsvp_mail',
					__( 'Account was created or updated, but the set-password email could not be sent. Share a password-reset link manually.', 'wedding-party-rsvp' )
				);
			}
			return true;
		}

		/**
		 * @return void
		 */
		public static function render_page() {
			if ( ! function_exists( 'wgrsvp_user_can_manage_wedding' ) || ! wgrsvp_user_can_manage_wedding() ) {
				wp_die( esc_html__( 'Permission denied.', 'wedding-party-rsvp' ) );
			}

			// phpcs:disable WordPress.Security.NonceVerification.Recommended
			$notice = isset( $_GET['wgrsvp_notice'] ) ? sanitize_key( wp_unslash( (string) $_GET['wgrsvp_notice'] ) ) : '';
			$msg    = isset( $_GET['wgrsvp_msg'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['wgrsvp_msg'] ) ) : '';
			$msg    = rawurldecode( $msg );
			// phpcs:enable WordPress.Security.NonceVerification.Recommended

			$admins = get_users(
				array(
					'role__in' => array( WGRSVP_Site_Admin_Role::ROLE_SLUG, 'administrator' ),
					'orderby'  => 'display_name',
					'order'    => 'ASC',
				)
			);
			?>
			<div class="wrap">
				<h1><?php echo esc_html__( 'Users & Access', 'wedding-party-rsvp' ); ?></h1>
				<p class="description">
					<?php echo esc_html__( 'Each partner should have their own login. Invite the other half of the couple — they set their own password. Wedding Site Admins can configure the wedding but cannot install plugins or change WordPress themes (use Wedding Style instead).', 'wedding-party-rsvp' ); ?>
				</p>

				<?php if ( 'partner_ok' === $notice ) : ?>
					<div class="notice notice-success is-dismissible"><p><?php echo esc_html__( 'Invite sent. They will receive an email to set their password.', 'wedding-party-rsvp' ); ?></p></div>
				<?php elseif ( 'partner_err' === $notice ) : ?>
					<div class="notice notice-error is-dismissible"><p><?php echo esc_html( $msg ? $msg : __( 'Invite failed.', 'wedding-party-rsvp' ) ); ?></p></div>
				<?php endif; ?>

				<h2><?php echo esc_html__( 'Invite partner', 'wedding-party-rsvp' ); ?></h2>
				<form method="post" class="wgrsvp-partner-invite" style="max-width:36rem;">
					<?php wp_nonce_field( self::NONCE ); ?>
					<input type="hidden" name="wgrsvp_invite_partner" value="1" />
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="partner_name"><?php echo esc_html__( 'Name', 'wedding-party-rsvp' ); ?></label></th>
							<td><input name="partner_name" id="partner_name" type="text" class="regular-text" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="partner_email"><?php echo esc_html__( 'Email', 'wedding-party-rsvp' ); ?></label></th>
							<td><input name="partner_email" id="partner_email" type="email" class="regular-text" required /></td>
						</tr>
						<tr>
							<th scope="row"><label for="partner_kind"><?php echo esc_html__( 'Role label', 'wedding-party-rsvp' ); ?></label></th>
							<td>
								<select name="partner_kind" id="partner_kind">
									<option value="partner"><?php echo esc_html__( 'Partner', 'wedding-party-rsvp' ); ?></option>
									<option value="bride"><?php echo esc_html__( 'Bride', 'wedding-party-rsvp' ); ?></option>
									<option value="groom"><?php echo esc_html__( 'Groom', 'wedding-party-rsvp' ); ?></option>
								</select>
							</td>
						</tr>
					</table>
					<?php submit_button( __( 'Send invite', 'wedding-party-rsvp' ) ); ?>
				</form>

				<h2><?php echo esc_html__( 'Current site admins', 'wedding-party-rsvp' ); ?></h2>
				<table class="widefat striped" style="max-width:48rem;">
					<thead>
						<tr>
							<th><?php echo esc_html__( 'Name', 'wedding-party-rsvp' ); ?></th>
							<th><?php echo esc_html__( 'Email', 'wedding-party-rsvp' ); ?></th>
							<th><?php echo esc_html__( 'WordPress role', 'wedding-party-rsvp' ); ?></th>
							<th><?php echo esc_html__( 'Seat', 'wedding-party-rsvp' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php if ( empty( $admins ) ) : ?>
							<tr><td colspan="4"><?php echo esc_html__( 'No admin users found.', 'wedding-party-rsvp' ); ?></td></tr>
						<?php else : ?>
							<?php foreach ( $admins as $u ) : ?>
								<?php
								$seat = (string) get_user_meta( (int) $u->ID, self::META_KIND, true );
								$role = ! empty( $u->roles ) ? (string) $u->roles[0] : '';
								?>
								<tr>
									<td><?php echo esc_html( $u->display_name ); ?></td>
									<td><?php echo esc_html( $u->user_email ); ?></td>
									<td><?php echo esc_html( $role ); ?></td>
									<td><?php echo esc_html( $seat ? $seat : '—' ); ?></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
			<?php
		}
	}
}
