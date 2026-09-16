<?php
/**
 * Front end and admin asset loading.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a version string for a theme asset.
 */
function dark_neon_asset_version( $relative_path ) {
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		return dark_neon_read_asset_version( $relative_path );
	}

	$map = dark_neon_asset_version_map();

	if ( isset( $map[ $relative_path ] ) ) {
		return (string) $map[ $relative_path ];
	}

	$version = dark_neon_read_asset_version( $relative_path );

	if ( dark_neon_may_store_asset_versions() ) {
		dark_neon_asset_version_map( [ $relative_path => $version ] );
	}

	return $version;
}

/**
 * Rebuild the version map from cron when it no longer matches the files.
 */
function dark_neon_maybe_prime_asset_versions() {
	$stored = get_option( DARK_NEON_ASSET_VERSIONS_OPTION, [] );
	$stored = is_array( $stored ) ? $stored : [];
	$map    = [];

	foreach ( dark_neon_asset_paths() as $path ) {
		$map[ $path ] = dark_neon_read_asset_version( $path );
	}

	if ( ! array_diff_assoc( $map, $stored ) ) {
		return;
	}

	update_option( DARK_NEON_ASSET_VERSIONS_OPTION, array_merge( $stored, $map ), true );
}

/**
 * Whether this request is one that may write the version map.
 */
function dark_neon_may_store_asset_versions() {
	if ( is_admin() || wp_doing_cron() ) {
		return true;
	}

	return defined( 'WP_CLI' ) && WP_CLI;
}

/**
 * The theme assets that carry a version string.
 */
function dark_neon_asset_paths() {
	/**
	 * Filters the assets the version map covers.
	 */
	return (array) apply_filters(
		'dark_neon_asset_paths',
		[
			'/assets/css/theme.css',
			'/assets/js/navigation.js',
			'/assets/js/scroll-top.js',
			'/assets/js/likes.js',
			'/assets/js/ajax-comments.js',
			'/assets/js/video-player.js',
			'/assets/js/gallery-zip.js',
			'/assets/admin/css/icon-picker.css',
			'/assets/admin/js/icon-picker.js',
			'/assets/admin/js/term-image.js',
			'/assets/admin/js/post-sponsors.js',
		]
	);
}

/**
 * Build the whole version map at once, after the files have changed.
 */
function dark_neon_prime_asset_versions() {
	$map = [];

	foreach ( dark_neon_asset_paths() as $path ) {
		$map[ $path ] = dark_neon_read_asset_version( $path );
	}

	update_option( DARK_NEON_ASSET_VERSIONS_OPTION, $map, true );
}
add_action( 'after_switch_theme', 'dark_neon_prime_asset_versions', 20 );
add_action( 'upgrader_process_complete', 'dark_neon_prime_asset_versions', 20 );

/**
 * Option holding the asset version map.
 */
define( 'DARK_NEON_ASSET_VERSIONS_OPTION', 'dark_neon_asset_versions' );

/**
 * Read, and optionally extend, the per request asset version map.
 */
function dark_neon_asset_version_map( $add = null ) {
	static $map   = null;
	static $dirty = false;

	if ( null === $map ) {
		$stored = get_option( DARK_NEON_ASSET_VERSIONS_OPTION, [] );
		$map    = is_array( $stored ) ? $stored : [];
	}

	if ( is_array( $add ) && $add ) {
		$map = array_merge( $map, $add );

		if ( ! $dirty ) {
			$dirty = true;

			add_action( 'shutdown', 'dark_neon_persist_asset_versions', 99 );
		}
	}

	return $map;
}

/**
 * Write the asset version map once, after the response has been sent.
 */
function dark_neon_persist_asset_versions() {
	update_option( DARK_NEON_ASSET_VERSIONS_OPTION, dark_neon_asset_version_map(), true );
}

/**
 * Read one asset's version
 */
function dark_neon_read_asset_version( $relative_path ) {
	$absolute = DARK_NEON_DIR . $relative_path;

	if ( file_exists( $absolute ) ) {
		return (string) filemtime( $absolute );
	}

	return DARK_NEON_VERSION;
}

/**
 * Drop the cached asset version map.
 */
function dark_neon_flush_asset_versions() {
	delete_option( DARK_NEON_ASSET_VERSIONS_OPTION );
	delete_transient( 'dark_neon_asset_versions' );
}
add_action( 'after_switch_theme', 'dark_neon_flush_asset_versions' );

/**
 * Preconnect to the Google Fonts hosts used by the display face.
 */
function dark_neon_font_preconnect( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	if ( false === strpos( dark_neon_fonts_url(), 'fonts.googleapis.com' ) ) {
		return $urls;
	}

	$urls[] = [ 'href' => 'https://fonts.googleapis.com' ];
	$urls[] = [
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => '',
	];

	return $urls;
}
add_filter( 'wp_resource_hints', 'dark_neon_font_preconnect', 10, 2 );

add_action( 'upgrader_process_complete', 'dark_neon_flush_asset_versions' );

/**
 * Get the stylesheet URL for the display and mono typefaces.
 */
function dark_neon_fonts_url() {
	/**
	 * Filters the webfont stylesheet URL.
	 */
	return (string) apply_filters(
		'dark_neon_fonts_url',
		'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700;800&display=swap'
	);
}

/**
 * Get the stylesheet URL for the icon set.
 */
function dark_neon_icons_url() {
	/**
	 * Filters the Font Awesome stylesheet URL.
	 */
	return (string) apply_filters(
		'dark_neon_icons_url',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/' . DARK_NEON_FA_VERSION . '/css/all.min.css'
	);
}

/**
 * Enqueue front end styles and scripts.
 */
function dark_neon_scripts() {
	$dark_neon_fonts = dark_neon_fonts_url();
	$dark_neon_icons = dark_neon_icons_url();

	if ( '' !== $dark_neon_fonts ) {
		wp_enqueue_style( 'dark-neon-fonts', $dark_neon_fonts, [], null );
	}

	if ( '' !== $dark_neon_icons ) {
		wp_enqueue_style( 'dark-neon-fontawesome', $dark_neon_icons, [], DARK_NEON_FA_VERSION );
	}

	wp_enqueue_style(
		'dark-neon-style',
		DARK_NEON_URI . '/assets/css/theme.css',
		[],
		dark_neon_asset_version( '/assets/css/theme.css' )
	);

	wp_enqueue_script(
		'dark-neon-navigation',
		DARK_NEON_URI . '/assets/js/navigation.js',
		[],
		dark_neon_asset_version( '/assets/js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_enqueue_script(
		'dark-neon-scroll-top',
		DARK_NEON_URI . '/assets/js/scroll-top.js',
		[],
		dark_neon_asset_version( '/assets/js/scroll-top.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_singular( 'post' ) ) {
		wp_enqueue_script(
			'dark-neon-likes',
			DARK_NEON_URI . '/assets/js/likes.js',
			[],
			dark_neon_asset_version( '/assets/js/likes.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'dark-neon-likes',
			'darkNeonLikes',
			[
				'root'   => esc_url_raw( rest_url( DARK_NEON_REST_NS ) ),
				'nonce'  => wp_create_nonce( 'wp_rest' ),
				'postId' => get_queried_object_id(),
				'error'  => esc_html__( 'Could not save your like. Please try again.', 'dark-neon' ),
			]
		);
	}

	if ( dark_neon_comments_enabled() && is_singular() && comments_open() ) {
		wp_enqueue_script(
			'dark-neon-ajax-comments',
			DARK_NEON_URI . '/assets/js/ajax-comments.js',
			[],
			dark_neon_asset_version( '/assets/js/ajax-comments.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'dark-neon-ajax-comments',
			'darkNeonComments',
			[
				'root'     => esc_url_raw( rest_url( DARK_NEON_REST_NS ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'sending'  => esc_html__( 'Posting&hellip;', 'dark-neon' ),
				'sent'     => esc_html__( 'Comment posted.', 'dark-neon' ),
				'error'    => esc_html__( 'Comment could not be posted. Please try again.', 'dark-neon' ),
			]
		);
	}

	$dark_neon_singular = is_singular( 'post' ) ? get_post( get_queried_object_id() ) : null;

	if ( dark_neon_has_video( $dark_neon_singular ) ) {
		wp_enqueue_script(
			'dark-neon-video-player',
			DARK_NEON_URI . '/assets/js/video-player.js',
			[],
			dark_neon_asset_version( '/assets/js/video-player.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'dark-neon-video-player',
			'darkNeonPlayer',
			[
				'play'       => esc_html__( 'Play', 'dark-neon' ),
				'pause'      => esc_html__( 'Pause', 'dark-neon' ),
				'mute'       => esc_html__( 'Mute', 'dark-neon' ),
				'unmute'     => esc_html__( 'Unmute', 'dark-neon' ),
				'fullscreen' => esc_html__( 'Fullscreen', 'dark-neon' ),
				'exit'       => esc_html__( 'Exit fullscreen', 'dark-neon' ),
				'played'     => esc_html__( '%s% played', 'dark-neon' ),
				'progress'   => esc_html__( '%1$s of %2$s - %3$s% watched', 'dark-neon' ),
			]
		);
	}

	if ( $dark_neon_singular instanceof WP_Post && dark_neon_has_gallery( $dark_neon_singular->ID ) ) {
		wp_enqueue_script(
			'dark-neon-gallery-zip',
			DARK_NEON_URI . '/assets/js/gallery-zip.js',
			[],
			dark_neon_asset_version( '/assets/js/gallery-zip.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);

		wp_localize_script(
			'dark-neon-gallery-zip',
			'darkNeonZip',
			[
				'root'     => esc_url_raw( rest_url( DARK_NEON_REST_NS ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'building' => esc_html__( 'Building&hellip;', 'dark-neon' ),
				'ready'    => esc_html__( 'Download ZIP', 'dark-neon' ),
				'error'    => esc_html__( 'The archive could not be built.', 'dark-neon' ),
			]
		);
	}

	if ( dark_neon_comments_enabled() && is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'dark_neon_scripts' );

function dark_neon_defer_icon_style( $html, $handle ) {
	if ( 'dark-neon-fontawesome' !== $handle || is_admin() ) {
		return $html;
	}

	/**
	 * Filters whether the icon stylesheet is taken off the critical path.
	 */
	if ( ! apply_filters( 'dark_neon_defer_icons', true ) ) {
		return $html;
	}

	$deferred = str_replace(
		"media='all'",
		"media='print' onload='this.media=\"all\";this.onload=null;'",
		str_replace( 'media="all"', 'media="print" onload=\'this.media="all";this.onload=null;\'', $html )
	);

	return $deferred . '<noscript>' . $html . '</noscript>';
}
add_filter( 'style_loader_tag', 'dark_neon_defer_icon_style', 10, 2 );

/**
 * Preload the icon stylesheet
 */
function dark_neon_preload_icon_style() {
	$url = dark_neon_icons_url();

	if ( '' === $url || is_admin() || ! apply_filters( 'dark_neon_defer_icons', true ) ) {
		return;
	}

	if ( ! wp_style_is( 'dark-neon-fontawesome', 'enqueued' ) ) {
		return;
	}

	printf( '<link rel="preload" as="style" href="%s">' . "\n", esc_url( $url ) );
}
add_action( 'wp_head', 'dark_neon_preload_icon_style', 1 );

/**
 * Preload the icon host
 */
function dark_neon_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $urls;
	}

	if ( false === strpos( dark_neon_icons_url(), 'cdnjs.cloudflare.com' ) ) {
		return $urls;
	}

	$urls[] = [
		'href'        => 'https://cdnjs.cloudflare.com',
		'crossorigin' => 'anonymous',
	];

	return $urls;
}
add_filter( 'wp_resource_hints', 'dark_neon_resource_hints', 10, 2 );

/**
 * Enqueue the icon picker assets on the screens that use it.
 */
function dark_neon_admin_scripts( $hook_suffix ) {
	$screens = [ 'nav-menus.php', 'edit-tags.php', 'term.php' ];

	if ( ! in_array( $hook_suffix, $screens, true ) ) {
		return;
	}

	$dark_neon_icons = dark_neon_icons_url();
	$dark_neon_deps  = [];

	if ( '' !== $dark_neon_icons ) {
		wp_enqueue_style( 'dark-neon-fontawesome', $dark_neon_icons, [], DARK_NEON_FA_VERSION );

		$dark_neon_deps[] = 'dark-neon-fontawesome';
	}

	wp_enqueue_style(
		'dark-neon-icon-picker',
		DARK_NEON_URI . '/assets/admin/css/icon-picker.css',
		$dark_neon_deps,
		dark_neon_asset_version( '/assets/admin/css/icon-picker.css' )
	);

	wp_enqueue_script(
		'dark-neon-icon-picker',
		DARK_NEON_URI . '/assets/admin/js/icon-picker.js',
		[],
		dark_neon_asset_version( '/assets/admin/js/icon-picker.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'dark-neon-icon-picker',
		'darkNeonIcons',
		[
			'groups'      => dark_neon_get_icon_groups(),
			'title'       => esc_html__( 'Choose an icon', 'dark-neon' ),
			'searchLabel' => esc_html__( 'Search icons', 'dark-neon' ),
			'clear'       => esc_html__( 'Clear', 'dark-neon' ),
			'close'       => esc_html__( 'Close', 'dark-neon' ),
			'empty'       => esc_html__( 'No icons match that search.', 'dark-neon' ),
			'allGroup'    => esc_html__( 'All', 'dark-neon' ),
		]
	);
}
add_action( 'admin_enqueue_scripts', 'dark_neon_admin_scripts' );
