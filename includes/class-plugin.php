<?php
/**
 * Main plugin coordinator.
 *
 * @package ElementorAnimationLibrary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EAL_Plugin {
	/**
	 * Singleton instance.
	 *
	 * @var EAL_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return EAL_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Set sensible first-run defaults.
	 *
	 * @return void
	 */
	public static function activate() {
		if ( false !== get_option( EAL_OPTION_ACTIVE_ANIMATIONS, false ) ) {
			return;
		}

		add_option(
			EAL_OPTION_ACTIVE_ANIMATIONS,
			array(
				'fade-up-soft',
				'reveal-blur',
				'image-zoom-settle',
				'button-hover-lift',
				'container-soft-entrance',
			)
		);
	}

	/**
	 * Wire plugin services.
	 */
	private function __construct() {
		new EAL_Admin_Page();
		new EAL_Assets();
	}
}
