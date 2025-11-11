<?php
/**
 * PSR-4 Autoloader for the WPDocsEmbed namespace.
 *
 * @package WPDocsEmbed
 */

namespace WPDocsEmbed;

/**
 * Autoloader class.
 */
class Autoloader {

	/**
	 * Namespace prefix.
	 *
	 * @var string
	 */
	protected $namespace = 'WPDocsEmbed\\';

	/**
	 * Base directory for the namespace.
	 *
	 * @var string
	 */
	protected $base_dir;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->base_dir = WPDOCS_EMBED_PATH . 'includes/WPDocsEmbed/';
		spl_autoload_register( array( $this, 'autoload' ) );
	}

	/**
	 * Loads the class file for a given class name.
	 *
	 * @param string $class The fully qualified class name.
	 * @return mixed The name of the file that was included, or false if not found.
	 */
	public function autoload( $class ) {
		// Does the class use the namespace prefix?
		$len = strlen( $this->namespace );
		if ( strncmp( $this->namespace, $class, $len ) !== 0 ) {
			// No, move to the next registered autoloader.
			return false;
		}

		// Get the relative class name.
		$relative_class = substr( $class, $len );

		// Replace the namespace prefix with the base directory, replace namespace
		// separators with directory separators in the relative class name, append
		// with .php.
		$file = $this->base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

		// If the file exists, require it.
		if ( file_exists( $file ) ) {
			require $file;
			return $file;
		}

		return false;
	}
}

new Autoloader();
