<?php
/**
 * Uninstall handler.
 *
 * Removes all plugin data when the user deletes the plugin via the WP admin.
 *
 * @package DecentLightbox
 */

declare( strict_types=1 );

// Bail out if not called by WordPress during uninstall.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Delete every attachment-meta entry the plugin created.
delete_metadata( 'post', 0, 'decent_lightbox_enabled', '', true );
