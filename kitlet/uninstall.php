<?php
/**
 * Removes the plugin's data when it is deleted.
 *
 * @package Kitlet
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'kitlet_widget_keys' );
