<?php
/**
 * Plugin Name: Elementor Animation Library
 * Description: A governed animation library for Elementor CSS classes.
 * Version: 0.1.0
 * Author: Codex
 * Text Domain: elementor-animation-library
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'EAL_VERSION', '0.1.0' );
define( 'EAL_PLUGIN_FILE', __FILE__ );
define( 'EAL_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'EAL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'EAL_OPTION_ACTIVE_ANIMATIONS', 'eal_active_animations' );

require_once EAL_PLUGIN_DIR . 'includes/class-registry.php';
require_once EAL_PLUGIN_DIR . 'includes/class-assets.php';
require_once EAL_PLUGIN_DIR . 'includes/class-admin-page.php';
require_once EAL_PLUGIN_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'EAL_Plugin', 'activate' ) );

add_action(
	'plugins_loaded',
	static function () {
		EAL_Plugin::instance();
	}
);
