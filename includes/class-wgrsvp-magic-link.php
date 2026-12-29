<?php
/**
 * Stateless HMAC tokens for personalized ("magic") RSVP links.
 *
 * Reuses the caterer-portal signing approach: hash_hmac with wp_salt( 'auth' ),
 * so tokens need no DB storage and survive guest edits.
 *
 * As of 8.5.8, a valid token is required before the public form is prefilled
 * with household PII and before companion guest/session issues a Bearer token.
 * Bare ?party_id= alone only shows the empty sign-in prompt.
 *
 * As of 8.5.24, newly issued tokens embed an expiry (`{unix}.{hmac}`). Tokens
 * already sent (20-character party-only HMAC) stay valid for 60 days after
 * this version first runs, then stop working.
 *
 * @package Wedding_Party_RSVP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WGRSVP_Magic_Link' ) ) {

	/**
	 * Per-party signed RSVP link helpers.
	 */
	class WGRSVP_Magic_Link {

		const QUERY_ARG = 'wgrsvp_t';

		const TOKEN_LENGTH = 20;

		const LEGACY_GRACE_OPTION = 'wgrsvp_magic_link_legacy_grace_until';

		/**
		 * Seconds a newly issued token stays valid when no event date is set.
		 *
		 * @return int
		 */
		public static function token_ttl() {
			/**
			 * Lifetime of a newly minted RSVP invite token when the wedding date is empty.
			 *
			 * @since 8.5.24
			 * @param int $ttl Seconds; minimum 60 days.
			 */
			$ttl = (int) apply_filters( 'wgrsvp_magic_link_ttl', 180 * DAY_IN_SECONDS );
			return max( 60 * DAY_IN_SECONDS, $ttl );
		}

		/**
		 * Unix timestamp after which pre-8.5.24 tokens (no expiry) are rejected.
		 *
		 * Set once on first 8.5.24+ request so already-sent invitations keep
		 * working for 60 days.
		 *
		 * @return int
		 */
		public static function legacy_grace_until() {
			$until = (int) get_option( self::LEGACY_GRACE_OPTION, 0 );
			if ( $until <= 0 ) {
				$until = time() + ( 60 * DAY_IN_SECONDS );
				add_option( self::LEGACY_GRACE_OPTION, $until, '', 'no' );
			}

			/**
			 * Filter the cut-off for accepting pre-8.5.24 invite tokens.
			 *
			 * @since 8.5.24
			 * @param int $until Unix timestamp.
			 */
			return (int) apply_filters( 'wgrsvp_magic_link_legacy_grace_until', $until );
		}

		/**
		 * Expiry unix timestamp for a newly minted token.
		 *
		 * Uses the wedding end (or start) plus 14 days when that date is set,
		 * never sooner than 60 days from now, and never later than 400 days.
		 *
		 * @return int
		 */
		public static function mint_expiry() {
			$now     = time();
			$floor   = $now + ( 60 * DAY_IN_SECONDS );
			$ceiling = $now + ( 400 * DAY_IN_SECONDS );
			$exp     = 0;

			$settings = get_option( 'wgrsvp_general_settings', array() );
			if ( is_array( $settings ) ) {
				$raw = '';
				if ( ! empty( $settings['event_end'] ) ) {
					$raw = trim( (string) $settings['event_end'] );
				} elseif ( ! empty( $settings['event_start'] ) ) {
					$raw = trim( (string) $settings['event_start'] );
				}
				if ( '' !== $raw ) {
					$event_ts = strtotime( $raw );
					if ( false !== $event_ts && $event_ts > 0 ) {
						$exp = $event_ts + ( 14 * DAY_IN_SECONDS );
					}
				}
			}

			if ( $exp <= 0 ) {
				$exp = (int) strtotime( gmdate( 'Y-m-d', $now + self::token_ttl() ) . ' 23:59:59 UTC' );
			}

			if ( $exp < $floor ) {
				$exp = $floor;
			}
			if ( $exp > $ceiling ) {
				$exp = $ceiling;
			}

			/**
			 * Filter the expiry unix timestamp baked into a newly minted invite token.
			 *
			 * @since 8.5.24
			 * @param int $exp Unix timestamp.
			 */
			return (int) apply_filters( 'wgrsvp_magic_link_expiry', $exp );
		}

		/**
		 * Pre-8.5.24 HMAC (party ID only) — accepted only during the legacy grace window.
		 *
		 * @param string $party_id Party ID.
		 * @return string
		 */
		public static function legacy_token_for_party( $party_id ) {
			$party_id = trim( (string) $party_id );
			if ( '' === $party_id ) {
				return '';
			}
			return substr( hash_hmac( 'sha256', 'rsvp-link|' . $party_id, wp_salt( 'auth' ) ), 0, self::TOKEN_LENGTH );
		}

		/**
		 * Deterministic-enough token for a party (empty string when party ID is blank).
		 *
		 * New tokens embed expiry so a leaked link cannot be reused forever.
		 *
		 * @param string   $party_id Party ID.
		 * @param int|null $exp      Unix expiry; null mints from the wedding date / TTL.
		 * @return string
		 */
		public static function token_for_party( $party_id, $exp = null ) {
			$party_id = trim( (string) $party_id );
			if ( '' === $party_id ) {
				return '';
			}
			$exp = ( null === $exp ) ? self::mint_expiry() : absint( $exp );
			if ( $exp <= 0 ) {
				return '';
			}
			$hmac = substr( hash_hmac( 'sha256', 'rsvp-link|v2|' . $party_id . '|' . $exp, wp_salt( 'auth' ) ), 0, self::TOKEN_LENGTH );
			return (string) $exp . '.' . $hmac;
		}

		/**
		 * Constant-time token check.
		 *
		 * Accepts unexpired v2 tokens and, during the 60-day grace window,
		 * already-sent party-only tokens.
		 *
		 * @param string $party_id Party ID.
		 * @param string $token    Candidate token.
		 * @return bool
		 */
		public static function verify( $party_id, $token ) {
			$party_id = trim( (string) $party_id );
			$token    = is_string( $token ) ? trim( $token ) : '';
			if ( '' === $party_id || '' === $token ) {
				return false;
			}

			if ( preg_match( '/^(\d{9,11})\.([a-f0-9]{20})$/', $token, $matches ) ) {
				$exp = absint( $matches[1] );
				if ( $exp < time() ) {
					return false;
				}
				$expected = self::token_for_party( $party_id, $exp );
				return ( '' !== $expected && hash_equals( $expected, $token ) );
			}

			if ( time() > self::legacy_grace_until() ) {
				return false;
			}
			if ( strlen( $token ) !== self::TOKEN_LENGTH ) {
				return false;
			}
			$legacy = self::legacy_token_for_party( $party_id );
			return ( '' !== $legacy && hash_equals( $legacy, $token ) );
		}

		/**
		 * Read invite token from GET or POST (public RSVP / companion).
		 *
		 * @return string
		 */
		public static function token_from_request() {
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public magic link; HMAC is the credential.
			if ( isset( $_GET[ self::QUERY_ARG ] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- See above.
				return sanitize_text_field( wp_unslash( (string) $_GET[ self::QUERY_ARG ] ) );
			}
			// phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.NonceVerification.Recommended -- Token is verified via HMAC, not a WP nonce.
			if ( isset( $_POST[ self::QUERY_ARG ] ) ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- See above.
				return sanitize_text_field( wp_unslash( (string) $_POST[ self::QUERY_ARG ] ) );
			}

			return '';
		}

		/**
		 * Append the signed token to a party RSVP URL.
		 *
		 * @param string $url      RSVP URL (already carries party_id).
		 * @param string $party_id Party ID.
		 * @return string
		 */
		public static function sign_url( $url, $party_id ) {
			$party_id = (string) $party_id;
			$token    = self::token_for_party( $party_id );
			if ( '' === $token ) {
				return (string) $url;
			}
			$url = add_query_arg( self::QUERY_ARG, $token, (string) $url );

			/**
			 * Signed (magic-link) RSVP URL for a party.
			 *
			 * @since 8.2.0
			 * @param string $url      Full signed URL.
			 * @param string $party_id Party ID.
			 */
			return (string) apply_filters( 'wgrsvp_magic_link_url', $url, $party_id );
		}

		/**
		 * Whether the current request carries a valid token for this party (GET or POST).
		 *
		 * @param string $party_id Party ID.
		 * @return bool
		 */
		public static function request_has_valid_token( $party_id ) {
			return self::verify( (string) $party_id, self::token_from_request() );
		}

		/**
		 * Whether this request is allowed to load / mutate household RSVP data.
		 *
		 * @param string $party_id Party ID.
		 * @return bool
		 */
		public static function request_authorizes_party( $party_id ) {
			$party_id = trim( (string) $party_id );
			if ( '' === $party_id ) {
				return false;
			}

			/**
			 * Gate household PII and guest-session minting behind a valid invite token.
			 * Return true only for trusted automation tests — never for public traffic.
			 *
			 * @since 8.5.8
			 * @param bool   $authorized Default false unless HMAC verifies.
			 * @param string $party_id   Party ID under consideration.
			 */
			$authorized = self::request_has_valid_token( $party_id );

			return (bool) apply_filters( 'wgrsvp_magic_link_authorizes_party', $authorized, $party_id );
		}
	}
}
