<?php
/**
 * Shortcode handler for PDF embedding.
 *
 * @package WPDocsEmbed
 */

namespace WPDocsEmbed;

/**
 * Shortcode class.
 */
class Shortcode {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'init', array( $this, 'register_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register the shortcode.
	 */
	public function register_shortcode() {
		add_shortcode( 'wpdocs_embed_pdf', array( $this, 'render_pdf_viewer' ) );
	}

	/**
	 * Enqueue necessary assets.
	 */
	public function enqueue_assets() {
		// Enqueue a basic stylesheet for the viewer container.
		wp_register_style(
			'wpdocs-embed-viewer',
			WPDOCS_EMBED_URL . 'assets/css/viewer.css',
			array(),
			WPDOCS_EMBED_VERSION
		);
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
			'wpdocs_embed_pdf'
		);

		$pdf_url = esc_url( $atts['url'] );

		if ( empty( $pdf_url ) ) {
			return '<!-- WPDocs Embed: PDF URL is missing -->';
		}

		// Enqueue the style only when the shortcode is used.
		wp_enqueue_style( 'wpdocs-embed-viewer' );

		// The viewer URL will point to a local file that uses PDF.js.
		$viewer_url = WPDOCS_EMBED_URL . 'views/pdf-viewer.html';

		// Construct the iframe source.
		$iframe_src = add_query_arg(
			array(
				'file' => rawurlencode( $pdf_url ),
			),
			$viewer_url
		);

		$width  = esc_attr( $atts['width'] );
		$height = esc_attr( $atts['height'] );

		ob_start();
		?>
		<div class="wpdocs-embed-container" style="width:<?php echo esc_attr( $width ); ?>; height:<?php echo esc_attr( $height ); ?>;">
			<iframe
				src="<?php echo esc_url( $iframe_src ); ?>"
				width="<?php echo esc_attr( $width ); ?>"
				height="<?php echo esc_attr( $height ); ?>"
				style="border: none;"
				allowfullscreen
				webkitallowfullscreen
				frameborder="0"
			></iframe>
		</div>
		<?php
		return ob_get_clean();
	}
}
