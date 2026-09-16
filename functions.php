<?php
/**
 * Dark Neon theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'DARK_NEON_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
define( 'DARK_NEON_DIR', get_template_directory() );
define( 'DARK_NEON_URI', get_template_directory_uri() );
define( 'DARK_NEON_FA_VERSION', '6.5.1' );

if ( ! isset( $content_width ) ) {
	$content_width = 1280;
}

// Foundation
require DARK_NEON_DIR . '/inc/setup.php';
require DARK_NEON_DIR . '/inc/enqueue.php';
require DARK_NEON_DIR . '/inc/icons.php';
require DARK_NEON_DIR . '/inc/icon-picker.php';

// Helpers and markup
require DARK_NEON_DIR . '/inc/template-functions.php';
require DARK_NEON_DIR . '/inc/template-tags.php';
require DARK_NEON_DIR . '/inc/sponsors.php';
require DARK_NEON_DIR . '/inc/customizer.php';
require DARK_NEON_DIR . '/inc/navigation.php';
require DARK_NEON_DIR . '/inc/term-meta.php';

// Data layer
require DARK_NEON_DIR . '/inc/sticky-posts.php';
require DARK_NEON_DIR . '/inc/views.php';
require DARK_NEON_DIR . '/inc/likes.php';
require DARK_NEON_DIR . '/inc/related.php';
require DARK_NEON_DIR . '/inc/maintenance.php';
require DARK_NEON_DIR . '/inc/schema.php';

// Request handling and media output.
require DARK_NEON_DIR . '/inc/rest.php';
require DARK_NEON_DIR . '/inc/gallery-zip.php';
require DARK_NEON_DIR . '/inc/media-filters.php';
