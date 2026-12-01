<?php
/**
 * Test WordPress only: point the plugin at the local Kitlet stack from linker-root
 * `scripts/dev.sh` (portal :4000, API :3000, embed dev server :4300) instead of getkitlet.com.
 * docker-compose.yml passes the addresses; set KITLET_ORIGIN to '' to use production.
 *
 * @package Kitlet
 */

$kitlet_local = array(
	'kitlet_origin'    => getenv( 'KITLET_ORIGIN' ),
	'kitlet_api_url'   => getenv( 'KITLET_API_URL' ),
	'kitlet_embed_src' => getenv( 'KITLET_EMBED_SRC' ),
);

if ( ! empty( $kitlet_local['kitlet_origin'] ) ) {
	foreach ( $kitlet_local as $kitlet_filter => $kitlet_value ) {
		if ( ! empty( $kitlet_value ) ) {
			add_filter(
				$kitlet_filter,
				static function () use ( $kitlet_value ) {
					return $kitlet_value;
				}
			);
		}
	}
}
