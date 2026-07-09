<?php
/**
 * Cleanup on uninstall.
 *
 * @package ElementorAnimationLibrary
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'eal_active_animations' );
