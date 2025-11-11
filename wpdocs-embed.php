<?php
/**
 * Plugin Name: WPDocs Embed
 * Plugin URI:  https://github.com/
 * Description: Embed PDF documents using a shortcode with a modern viewer.
 * Version:     1.0.0
 * Author:      Manus
 * Author URI:  https://manus.im
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wpdocs-embed
 * Domain Path: /languages
 *
 * @package WPDocsEmbed
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPDOCS_EMBED_VERSION', '1.0.0' );
define( 'WPDOCS_EMBED_PATH', plugin_dir_path( __FILE__ ) );
define( 'WPDOCS_EMBED_URL', plugin_dir_url( __FILE__ ) );

// Autoload classes.
require_once WPDOCS_EMBED_PATH . 'includes/Autoloader.php';

/**
 * The main function responsible for returning the one true WPDocs_Embed instance.
 *
 * @return \WPDocsEmbed\Plugin
 */
function wpdocs_embed() {
	return WPDocsEmbed\Plugin::get_instance();
}

// Initialize the plugin.
wpdocs_embed();
