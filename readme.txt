=== WPDocs Embed ===
Contributors: ikamal
Tags: pdf, embed, shortcode, viewer, documents
Requires at least: 5.0
Tested up to: 6.8
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Embed PDF documents seamlessly into your WordPress posts and pages using a simple shortcode and the powerful Mozilla PDF.js viewer.

== Description ==

**WPDocs Embed** is a lightweight and efficient plugin designed to make embedding PDF documents in your WordPress site a breeze. It utilizes the robust, open-source **Mozilla PDF.js** library to provide a modern, feature-rich, and cross-browser compatible PDF viewing experience directly within your content, without relying on browser-native PDF handlers.

**Key Features:**

*   **Simple Shortcode:** Use the `[wpdocs]` shortcode with a PDF URL to instantly embed your document.
*   **Mozilla PDF.js Viewer:** Provides a consistent, high-quality viewing experience across all modern browsers.
*   **Customizable Dimensions:** Easily control the width and height of the embedded viewer using shortcode attributes.
*   **WordPress Standards:** Built with WPCS and uses modern PSR-4 autoloading for clean, maintainable code.
*   **Extensible Architecture:** Includes hooks for easy integration with a future Pro version.

== Installation ==

1.  Upload the `wpdocs-embed` folder to the `/wp-content/plugins/` directory.
2.  Activate the plugin through the 'Plugins' menu in WordPress.
3.  Use the `[wpdocs]` shortcode in any post or page to embed a PDF document.

**Shortcode Example:**
`[wpdocs url="https://example.com/path/to/your-document.pdf" width="100%" height="800px"]`

== Frequently Asked Questions ==

= How do I use the shortcode? =

The shortcode is `[wpdocs]`. It requires the `url` attribute to point to your PDF file.

Example: `[wpdocs url="https://yourdomain.com/wp-content/uploads/2023/01/my-report.pdf"]`

= What are the Pro features? =

The Pro version of WPDocs Embed is planned to significantly expand the document embedding capabilities beyond just PDF files.

**WPDocs Embed Pro Features (Planned):**

*   **Multi-Document Support:** Embed various document types including **DOCX, DOC, PPTX, XLSX, and more**.
*   **Advanced Viewer Options:** Additional controls for the viewer, such as print, download, and text selection toggles.
*   **Custom Branding:** Options to remove or customize the viewer's toolbar branding.
*   **Access Control:** Integration with membership plugins to restrict document viewing based on user roles.

== Changelog ==

= 1.0.0 =
*   Initial release.
*   Implemented `[wpdocs]` shortcode for PDF embedding.
*   Integrated Mozilla PDF.js viewer.
*   Established PSR-4 autoloading and WPCS compliance.
*   Added top-level admin settings page.
