<?php
/**
 * Adds the Kitlet embed to the public site.
 *
 * @package Kitlet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueues one `kitlet.js` tag per widget, exactly like the editor's install snippet:
 * `<script src=".../embed/v1/kitlet.js" data-widget="KEY" data-api=".../api/v1" async>`.
 * The embed reads its key from its own tag, so every widget needs its own tag.
 */
final class Kitlet_Embed {

	/** Prefix of each widget's script handle. */
	const HANDLE = 'kitlet-widget-';

	/**
	 * Hooks into WordPress.
	 */
	public static function register() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'add_attributes' ), 10, 2 );
	}

	/**
	 * Enqueues the embed once per saved widget, on public pages only.
	 */
	public static function enqueue() {
		$src = Kitlet_Keys::embed_src();
		foreach ( Kitlet_Keys::saved() as $index => $key ) {
			// The ?ver= only changes with the plugin; Kitlet updates the embed itself at this URL.
			wp_enqueue_script(
				self::HANDLE . $index,
				$src,
				array(),
				KITLET_VERSION,
				array(
					'strategy'  => 'async',
					'in_footer' => false,
				)
			);
		}
	}

	/**
	 * Adds `data-widget` and `data-api` to a Kitlet tag.
	 *
	 * @param string $tag    The script tag WordPress built.
	 * @param string $handle Its handle.
	 * @return string
	 */
	public static function add_attributes( $tag, $handle ) {
		if ( 0 !== strpos( $handle, self::HANDLE ) ) {
			return $tag;
		}

		$keys  = Kitlet_Keys::saved();
		$index = (int) substr( $handle, strlen( self::HANDLE ) );
		if ( ! isset( $keys[ $index ] ) ) {
			return $tag;
		}

		$attributes = sprintf(
			' data-widget="%s" data-api="%s"',
			esc_attr( $keys[ $index ] ),
			esc_url( Kitlet_Keys::api_url() )
		);

		return preg_replace( '/<script\b/', '<script' . $attributes, $tag, 1 );
	}
}
