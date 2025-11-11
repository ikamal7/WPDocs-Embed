<?php
/**
 * Core plugin class.
 *
 * @package WPDocsEmbed
 */

namespace WPDocsEmbed;

use WPDocsEmbed\Admin\Menu;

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
	 * Shortcode handler instance.
	 *
	 * @var Shortcode|null
	 */
	public $shortcode = null;

	/**
	 * Admin menu handler instance.
	 *
	 * @var Menu|null
	 */
	public $admin_menu = null;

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

		$this->shortcode  = new Shortcode();
		$this->admin_menu = new Menu();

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
