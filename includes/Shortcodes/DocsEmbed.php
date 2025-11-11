<?php
/**
 * Shortcode handler for PDF embedding.
 *
 * @package WPDocsEmbed\Shortcodes
 */

namespace WPDocsEmbed\Shortcodes;

use WPDocsEmbed\Viewers\PDFViewer;

/**
 * DocsEmbed class.
 */
class DocsEmbed {

	/**
	 * PDF Viewer instance.
	 *
	 * @var PDFViewer
	 */
	protected $pdf_viewer;

	/**
	 * Constructor.
	 *
	 * @param PDFViewer $pdf_viewer PDF Viewer instance.
	 */
	public function __construct( PDFViewer $pdf_viewer ) {
		$this->pdf_viewer = $pdf_viewer;
		add_action( 'init', array( $this, 'register_shortcode' ) );
	}

	/**
	 * Register the shortcode.
	 */
	public function register_shortcode() {
		add_shortcode( 'wpdocs', array( $this, 'render_pdf_viewer' ) );
	}

	/**
	 * Render the PDF viewer.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string HTML output for the PDF viewer.
	 */
	public function render_pdf_viewer( $atts ) {
		$atts = shortcode_atts(
			array(
				'url'    => '',
				'width'  => '100%',
				'height' => '600px',
			),
			$atts,
			'wpdocs'
		);

		$pdf_url = esc_url( $atts['url'] );

		if ( empty( $pdf_url ) ) {
			return '<!-- WPDocs Embed: PDF URL is missing -->';
		}

		// Enqueue the public style only when the shortcode is used.
		wp_enqueue_style( 'wpdocs-embed-public' );

		// Get the viewer URL from the PDFViewer class.
		$iframe_src = $this->pdf_viewer->get_viewer_url( $pdf_url );

		$width  = esc_attr( $atts['width'] );
		$height = esc_attr( $atts['height'] );

		ob_start();
		?>
		<div class="wpdocs-embed-container" style="width:<?php echo esc_attr( $width ); ?>; height:<?php echo esc_attr( $height ); ?>;">
			<iframe
				src="<?php echo esc_url( $iframe_src ); ?>"
				width="<?php echo esc_attr( $width ); ?>"
				height="<?php echo esc_attr( $height ); ?>"
				allowfullscreen
				webkitallowfullscreen
				frameborder="0"
			></iframe>
		</div>
		<?php
		return ob_get_clean();
	}
}
