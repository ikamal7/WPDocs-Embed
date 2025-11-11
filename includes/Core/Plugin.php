<?php
/**
 * Core plugin class.
 *
 * @package WPDocsEmbed\Core
 */

namespace WPDocsEmbed\Core;

use WPDocsEmbed\Support\Assets;
use WPDocsEmbed\Shortcodes\DocsEmbed;
use WPDocsEmbed\Admin\SettingsPage;
use WPDocsEmbed\Viewers\PDFViewer;

/**
 * Plugin class.
 */
class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Assets handler instance.
	 *
	 * @var Assets|null
	 */
	public $assets = null;

	/**
	 * Shortcode handler instance.
	 *
	 * @var DocsEmbed|null
	 */
	public $shortcode = null;

	/**
	 * Admin settings page instance.
	 *
	 * @var SettingsPage|null
	 */
	public $settings_page = null;

	/**
	 * PDF Viewer instance.
	 *
	 * @var PDFViewer|null
	 */
	public $pdf_viewer = null;

	/**
	 * Get the singleton instance of the plugin.
	 *
	 * @return Plugin
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->setup_hooks();
	}

	/**
	 * Setup WordPress hooks.
	 */
	private function setup_hooks() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Initialize the plugin components.
	 */
	public function init() {
		/**
		 * Fires before the plugin components are initialized.
		 *
		 * @since 1.0.0
		 */
		do_action( 'wpdocs_embed_before_init' );

		$this->assets        = new Assets();
		$this->pdf_viewer    = new PDFViewer();
		$this->shortcode     = new DocsEmbed( $this->pdf_viewer );
		$this->settings_page = new SettingsPage();

		/**
		 * Fires after the plugin components are initialized.
		 *
		 * @since 1.0.0
		 */
		do_action( 'wpdocs_embed_after_init' );
	}

	/**
	 * Placeholder for future Pro version extension.
	 *
	 * @return bool
	 */
	public function is_pro() {
		/**
		 * Filter to check if the Pro version is active.
		 *
		 * @since 1.0.0
		 *
		 * @param bool $is_pro Whether the Pro version is active. Defaults to false.
		 */
		return apply_filters( 'wpdocs_embed_is_pro', false );
	}
}
