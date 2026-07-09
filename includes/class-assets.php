<?php
/**
 * Asset loading.
 *
 * @package ElementorAnimationLibrary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class EAL_Assets {
	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Enqueue admin page assets.
	 *
	 * @param string $hook_suffix Current admin hook.
	 * @return void
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		if ( 'toplevel_page_elementor-animation-library' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style(
			'eal-admin',
			EAL_PLUGIN_URL . 'assets/admin.css',
			array(),
			EAL_VERSION
		);

		wp_add_inline_style(
			'eal-admin',
			EAL_Registry::get_css_for_ids( EAL_Registry::get_ids(), true )
		);

		wp_enqueue_script(
			'eal-admin',
			EAL_PLUGIN_URL . 'assets/admin.js',
			array(),
			EAL_VERSION,
			true
		);
	}

	/**
	 * Enqueue generated frontend CSS for active animations only.
	 *
	 * @return void
	 */
	public function enqueue_frontend_assets() {
		$active_ids = EAL_Registry::get_active_ids();
		$css        = EAL_Registry::get_css_for_ids( $active_ids, true );

		wp_register_style(
			'eal-frontend',
			EAL_PLUGIN_URL . 'assets/frontend.css',
			array(),
			EAL_VERSION
		);
		wp_enqueue_style( 'eal-frontend' );
		wp_add_inline_style( 'eal-frontend', $css );
	}
}
