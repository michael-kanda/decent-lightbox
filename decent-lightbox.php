<?php
/**
 * Plugin Name:       Decent Lightbox
 * Plugin URI:        https://designare.at/decent-lightbox
 * Description:       A lightweight, dependency-free lightbox for images. Enable or disable it per image directly in the Media Library.
 * Version:           1.0.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Michael Kanda
 * Author URI:        https://designare.at
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       decent-lightbox
 * Domain Path:       /languages
 *
 * @package DecentLightbox
 */

declare( strict_types=1 );

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Plugin constants.
define( 'DECENT_LIGHTBOX_VERSION', '1.0.0' );
define( 'DECENT_LIGHTBOX_FILE', __FILE__ );
define( 'DECENT_LIGHTBOX_PATH', plugin_dir_path( __FILE__ ) );
define( 'DECENT_LIGHTBOX_URL', plugin_dir_url( __FILE__ ) );
define( 'DECENT_LIGHTBOX_META_KEY', 'decent_lightbox_enabled' );

// Load core classes.
require_once DECENT_LIGHTBOX_PATH . 'includes/class-decent-lightbox.php';
require_once DECENT_LIGHTBOX_PATH . 'includes/class-decent-lightbox-admin.php';
require_once DECENT_LIGHTBOX_PATH . 'includes/class-decent-lightbox-frontend.php';

/**
 * Returns the main plugin instance.
 *
 * @return Decent_Lightbox
 */
function decent_lightbox(): Decent_Lightbox {
	return Decent_Lightbox::instance();
}

// Boot the plugin.
decent_lightbox();
