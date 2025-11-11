<?php
/**
 * Assets handler.
 *
 * @package WPDocsEmbed\Support
 */

namespace WPDocsEmbed\Support;

/**
 * Assets class.
 */
class Assets {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );
	}

	/**
	 * Enqueue admin-specific assets.
	 */
	public function enqueue_admin_assets() {
		wp_enqueue_style(
			'wpdocs-embed-admin',
			WPDOCS_EMBED_URL . 'assets/css/admin.css',
			array(),
			WPDOCS_EMBED_VERSION
		);

		wp_enqueue_script(
			'wpdocs-embed-admin',
			WPDOCS_EMBED_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			WPDOCS_EMBED_VERSION,
			true
		);
	}

	/**
	 * Enqueue public-facing assets.
	 */
	public function enqueue_public_assets() {
		wp_enqueue_style(
			'wpdocs-embed-public',
			WPDOCS_EMBED_URL . 'assets/css/public.css',
			array(),
			WPDOCS_EMBED_VERSION
		);

		wp_enqueue_script(
			'wpdocs-embed-public',
			WPDOCS_EMBED_URL . 'assets/js/public.js',
			array( 'jquery' ),
			WPDOCS_EMBED_VERSION,
			true
		);
	}
}
