<?php
/**
 * Plugin Name:       KAAE Institution Directory
 * Description:       Institution directory and profiles managed through a custom post type and custom fields. Requires Secure Custom Fields (SCF) or Advanced Custom Fields PRO.
 * Version:           1.1.1
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Shakar Kosar
 * Text Domain:       kaae-institution-directory
 * Domain Path:       /languages
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KAAE_ID_VERSION', '1.1.1' );
define( 'KAAE_ID_PATH', plugin_dir_path( __FILE__ ) );
define( 'KAAE_ID_URL', plugin_dir_url( __FILE__ ) );

require_once KAAE_ID_PATH . 'includes/capabilities.php';
require_once KAAE_ID_PATH . 'includes/post-types.php';
require_once KAAE_ID_PATH . 'includes/scf.php';
require_once KAAE_ID_PATH . 'includes/helpers.php';
require_once KAAE_ID_PATH . 'includes/display.php';

function kaae_id_load_textdomain() {
	load_plugin_textdomain( 'kaae-institution-directory', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'kaae_id_load_textdomain' );

function kaae_id_activate() {
	kaae_id_register_post_type();
	kaae_id_register_taxonomy();
	kaae_id_add_capabilities();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'kaae_id_activate' );

function kaae_id_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'kaae_id_deactivate' );
