<?php
/**
 * Plugin Name:       Kitlet – Banners, Countdowns and Forms
 * Plugin URI:        https://getkitlet.com/
 * Description:       Shows the banners, countdowns, FAQ accordions and forms you build in Kitlet on your WordPress site, with no code.
 * Version:           0.1.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Kitlet
 * Author URI:        https://getkitlet.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kitlet
 *
 * @package Kitlet
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KITLET_VERSION', '0.1.0' );
define( 'KITLET_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-kitlet-keys.php';
require_once __DIR__ . '/includes/class-kitlet-embed.php';
require_once __DIR__ . '/includes/class-kitlet-settings.php';

Kitlet_Embed::register();

if ( is_admin() ) {
	Kitlet_Settings::register();
}
