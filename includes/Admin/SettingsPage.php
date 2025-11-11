<?php
/**
 * Admin Settings Page handler.
 *
 * @package WPDocsEmbed\Admin
 */

namespace WPDocsEmbed\Admin;

use WPDocsEmbed\Core\Plugin;

/**
 * SettingsPage class.
 */
class SettingsPage {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
	}

	/**
	 * Add the top-level menu page.
	 */
	public function add_menu_page() {
		add_menu_page(
			esc_html__( 'WPDocs Embed Settings', 'wpdocs-embed' ), // Page title.
			esc_html__( 'WPDocs Embed', 'wpdocs-embed' ),         // Menu title.
			'manage_options',                                     // Capability.
			'wpdocs-embed',                                       // Menu slug.
			array( $this, 'render_menu_page' ),                   // Callback function.
			'dashicons-media-document',                           // Icon URL.
			25                                                    // Position.
		);
	}

	/**
	 * Render the content of the admin menu page.
	 */
	public function render_menu_page() {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'WPDocs Embed Settings', 'wpdocs-embed' ); ?></h1>

			<div class="card">
				<h2><?php esc_html_e( 'Shortcode Usage', 'wpdocs-embed' ); ?></h2>
				<p><?php esc_html_e( 'Use the following shortcode to embed a PDF document:', 'wpdocs-embed' ); ?></p>
				<pre><code>[wpdocs url="YOUR_PDF_URL" width="100%" height="600px"]</code></pre>
				<ul>
					<li><strong><code>url</code></strong>: <?php esc_html_e( 'The full URL to your PDF file (required).', 'wpdocs-embed' ); ?></li>
					<li><strong><code>width</code></strong>: <?php esc_html_e( 'The width of the viewer (e.g., 500px, 100%). Defaults to 100%.', 'wpdocs-embed' ); ?></li>
					<li><strong><code>height</code></strong>: <?php esc_html_e( 'The height of the viewer (e.g., 800px). Defaults to 600px.', 'wpdocs-embed' ); ?></li>
				</ul>
			</div>

			<div class="card">
				<h2><?php esc_html_e( 'Pro Features (Extensibility Hook)', 'wpdocs-embed' ); ?></h2>
				<p><?php esc_html_e( 'This is where future Pro features would be advertised or configured.', 'wpdocs-embed' ); ?></p>
				<?php
				/**
				 * Action hook for adding content to the WPDocs Embed admin page.
				 *
				 * @since 1.0.0
				 */
				do_action( 'wpdocs_embed_admin_page_content' );
				?>
			</div>
		</div>
		<?php
	}
}
