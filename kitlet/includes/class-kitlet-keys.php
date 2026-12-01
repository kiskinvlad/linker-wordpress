<?php
/**
 * Reads widget keys from what the site owner pastes.
 *
 * @package Kitlet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Widget keys: parsing, storage and the Kitlet origin.
 */
final class Kitlet_Keys {

	/** Option that holds the list of widget keys. */
	const OPTION = 'kitlet_widget_keys';

	/** Most widgets one site can list. */
	const MAX_KEYS = 20;

	/**
	 * A public widget key: 16 URL-safe base64 characters. The pattern allows a little room
	 * so a future, longer key still works.
	 */
	const KEY_PATTERN = '/^[A-Za-z0-9_-]{8,64}$/';

	/** A key pasted on its own, outside a snippet: exactly the 16 characters Kitlet issues. */
	const BARE_KEY_PATTERN = '/^[A-Za-z0-9_-]{16}$/';

	/**
	 * Turns pasted text into widget keys. Accepts the install snippet from the Kitlet editor
	 * (any number of them), bare keys one per line, or a mix of both.
	 *
	 * @param string $text What the site owner pasted.
	 * @return string[] Unique keys, in the order given.
	 */
	public static function parse( $text ) {
		$text = (string) $text;
		$keys = array();

		if ( preg_match_all( '/data-widget\s*=\s*["\']([^"\']+)["\']/i', $text, $matches ) ) {
			$keys = $matches[1];
			$text = preg_replace( '/<script\b[^>]*>.*?<\/script>/is', ' ', $text );
		}

		// Outside a snippet, only a token shaped exactly like today's keys counts, so stray
		// words in the paste are not mistaken for widgets.
		foreach ( preg_split( '/[\s,]+/', $text ) as $token ) {
			if ( preg_match( self::BARE_KEY_PATTERN, $token ) ) {
				$keys[] = $token;
			}
		}

		$valid = array();
		foreach ( $keys as $key ) {
			$key = trim( $key );
			if ( preg_match( self::KEY_PATTERN, $key ) && ! in_array( $key, $valid, true ) ) {
				$valid[] = $key;
			}
		}

		return array_slice( $valid, 0, self::MAX_KEYS );
	}

	/**
	 * The saved keys.
	 *
	 * @return string[]
	 */
	public static function saved() {
		$keys = get_option( self::OPTION, array() );
		if ( ! is_array( $keys ) ) {
			return array();
		}
		return array_values( array_filter( $keys, array( __CLASS__, 'is_key' ) ) );
	}

	/**
	 * Whether a value is a well-formed key.
	 *
	 * @param mixed $key Value to check.
	 * @return bool
	 */
	public static function is_key( $key ) {
		return is_string( $key ) && 1 === preg_match( self::KEY_PATTERN, $key );
	}

	/**
	 * The Kitlet origin the embed and API are served from. Staging or local testing can
	 * change it with the `kitlet_origin` filter.
	 *
	 * @return string Origin with no trailing slash.
	 */
	public static function origin() {
		$origin = apply_filters( 'kitlet_origin', 'https://getkitlet.com' );
		return untrailingslashit( esc_url_raw( $origin ) );
	}

	/**
	 * The embed script's address. Production serves it under the origin; a local stack serves
	 * it elsewhere, so it has its own `kitlet_embed_src` filter.
	 *
	 * @return string
	 */
	public static function embed_src() {
		return esc_url_raw( apply_filters( 'kitlet_embed_src', self::origin() . '/embed/v1/kitlet.js' ) );
	}

	/**
	 * The API base the embed calls (`data-api`). Same story: `kitlet_api_url` for a local stack.
	 *
	 * @return string
	 */
	public static function api_url() {
		return untrailingslashit( esc_url_raw( apply_filters( 'kitlet_api_url', self::origin() . '/api/v1' ) ) );
	}
}
