<?php
/**
 * PDF Viewer logic.
 *
 * @package WPDocsEmbed\Viewers
 */

namespace WPDocsEmbed\Viewers;

/**
 * PDFViewer class.
 */
class PDFViewer {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'add_rewrite_rules' ) );
		add_action( 'template_redirect', array( $this, 'serve_viewer_page' ) );
	}

	/**
	 * Add rewrite rules for the viewer page.
	 */
	public function add_rewrite_rules() {
		add_rewrite_rule(
			'^wpdocs-embed-viewer/?$',
			'index.php?wpdocs_embed_viewer=1',
			'top'
		);
	}

	/**
	 * Serve the PDF viewer page if the query var is set.
	 */
	public function serve_viewer_page() {
		if ( get_query_var( 'wpdocs_embed_viewer' ) ) {
			$this->render_viewer_page();
			exit;
		}
	}

	/**
	 * Render the PDF viewer page.
	 */
	public function render_viewer_page() {
		// Set headers to prevent caching.
		header( 'Content-Type: text/html; charset=utf-8' );
		header( 'X-Frame-Options: SAMEORIGIN' ); // Important for security and embedding.

		// The PDF.js viewer requires the file URL to be passed as a query parameter.
		$pdf_url = isset( $_GET['file'] ) ? esc_url_raw( wp_unslash( $_GET['file'] ) ) : '';

		// Get the path to the viewer HTML file.
		$viewer_path = WPDOCS_EMBED_PATH . 'assets/viewer/pdfjs/web/viewer.html';

		if ( ! file_exists( $viewer_path ) ) {
			wp_die( esc_html__( 'PDF.js viewer file not found.', 'wpdocs-embed' ) );
		}

		// Read the viewer HTML content.
		$viewer_content = file_get_contents( $viewer_path );

		// Modify the base tag to ensure all relative paths (CSS, JS, images) resolve correctly.
		$base_tag = '<base href="' . esc_url( WPDOCS_EMBED_URL . 'assets/viewer/pdfjs/web/' ) . '">';
		$viewer_content = str_replace( '<head>', '<head>' . $base_tag, $viewer_content );

		// Replace the default PDF.js file parameter with the one passed to our viewer.
		// The viewer.html expects the PDF URL in the 'file' query parameter.
		$viewer_content = str_replace(
			'var DEFAULT_URL = { defaultUrl: \'compressed.tracemonkey-pldi-09.pdf\' };',
			'var DEFAULT_URL = { defaultUrl: \'' . $pdf_url . '\' };',
			$viewer_content
		);

		// Output the modified content.
		echo $viewer_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Content is a full HTML page, escaping would break it.
	}

	/**
	 * Get the URL for the PDF viewer.
	 *
	 * @param string $pdf_url The URL of the PDF file to display.
	 * @return string The full URL to the viewer page.
	 */
	public function get_viewer_url( $pdf_url ) {
		$viewer_base_url = home_url( 'wpdocs-embed-viewer' );

		return add_query_arg(
			array(
				'file' => rawurlencode( $pdf_url ),
			),
			$viewer_base_url
		);
	}
}
