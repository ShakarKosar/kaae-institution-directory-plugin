<?php
/**
 * Runs when the plugin is deleted from the Plugins screen.
 *
 * Removes the custom capabilities. Institution records and their field values
 * are kept, so deleting the plugin by mistake does not lose content.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once __DIR__ . '/includes/capabilities.php';

kaae_id_remove_capabilities();
delete_transient( 'kaae_id_directory_page_id' );
delete_transient( 'kaae_id_directory_url' ); // Used by version 1.0.0.
