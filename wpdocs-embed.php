<?php
/**
 * Plugin Name: WPDocs Embed
 * Plugin URI:  https://github.com/ikamal7/WPDocs-Embed
 * Description: Embed PDF documents using a shortcode with a modern PDF.js viewer.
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
require_once WPDOCS_EMBED_PATH . 'autoload.php';

/**
 * The main function responsible for returning the one true WPDocs_Embed instance.
 *
 * @return \WPDocsEmbed\Core\Plugin
 */
function wpdocs_embed() {
	return WPDocsEmbed\Core\Plugin::get_instance();
}

// Initialize the plugin.
wpdocs_embed();
