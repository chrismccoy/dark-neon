<?php
/**
 * Theme setup: supports, menus, image sizes and editor integration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, navigation locations and image sizes.
 */
function dark_neon_setup() {
	load_theme_textdomain( 'dark-neon', DARK_NEON_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_theme_support(
		'custom-logo',
		[
			'height'      => 32,
			'width'       => 32,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	register_nav_menus(
		[
			'top'             => esc_html__( 'Header - Section Menu', 'dark-neon' ),
			'pills'           => esc_html__( 'Header - Filter Pills', 'dark-neon' ),
			'sidebar_primary' => esc_html__( 'Sidebar - Primary', 'dark-neon' ),
			'friends'         => esc_html__( 'Sidebar - Friends', 'dark-neon' ),
			'bar_desktop'     => esc_html__( 'Sticky Bar - Desktop', 'dark-neon' ),
			'bar_mobile'      => esc_html__( 'Sticky Bar - Mobile', 'dark-neon' ),
			'footer'          => esc_html__( 'Footer', 'dark-neon' ),
		]
	);

	add_image_size( 'dark-neon-card-gallery', 600, 800, true );
	add_image_size( 'dark-neon-card-video', 640, 360, true );
	add_image_size( 'dark-neon-tile', 400, 533, true );
	add_image_size( 'dark-neon-poster', 1280, 720, true );
}
add_action( 'after_setup_theme', 'dark_neon_setup' );

/**
 * Expose the custom image sizes in the media picker size dropdown.
 */
function dark_neon_image_size_names( $sizes ) {
	$sizes['dark-neon-card-gallery'] = esc_html__( 'Gallery Card', 'dark-neon' );
	$sizes['dark-neon-card-video']   = esc_html__( 'Video Card', 'dark-neon' );
	$sizes['dark-neon-tile']         = esc_html__( 'Gallery Tile', 'dark-neon' );
	$sizes['dark-neon-poster']       = esc_html__( 'Video Poster', 'dark-neon' );

	return $sizes;
}
add_filter( 'image_size_names_choose', 'dark_neon_image_size_names' );

/**
 * Remove the block editor global styles that ship with no theme.json.
 */
function dark_neon_dequeue_global_styles() {
	wp_dequeue_style( 'global-styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
}
add_action( 'wp_enqueue_scripts', 'dark_neon_dequeue_global_styles', 20 );

/**
 * Trim the automatic excerpt to a card-friendly length.
 */
function dark_neon_excerpt_length( $length ) {
	return is_singular() ? $length : 24;
}
add_filter( 'excerpt_length', 'dark_neon_excerpt_length' );

/**
 * Replace the excerpt ellipsis with a typographic ellipsis.
 */
function dark_neon_excerpt_more( $more ) {
	unset( $more );

	return '&hellip;';
}
add_filter( 'excerpt_more', 'dark_neon_excerpt_more' );

/**
 * Add the scanline texture class to the body element.
 */
function dark_neon_body_classes( $classes ) {
	$classes[] = 'bg-surface font-mono text-accent antialiased overflow-x-hidden';
	$classes[] = 'selection:bg-pop selection:text-surface';
	$classes[] = 'bg-[repeating-linear-gradient(0deg,transparent,transparent_1px,rgba(255,255,255,0.015)_1px,rgba(255,255,255,0.015)_2px)]';
	$classes[] = 'dn-mode-' . dark_neon_get_mode();

	return $classes;
}
add_filter( 'body_class', 'dark_neon_body_classes' );

/**
 * Keep search to posts.
 */
function dark_neon_search_post_types( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}

	/**
	 * Filters the post types the front end search covers.
	 */
	$types = apply_filters( 'dark_neon_search_post_types', [ 'post' ] );

	$query->set( 'post_type', $types );
}
add_action( 'pre_get_posts', 'dark_neon_search_post_types' );

/**
 * Check whether comments are switched on for the site.
 */
function dark_neon_comments_enabled() {
	return (bool) get_theme_mod( 'dark_neon_comments', true );
}

/**
 * Close comments everywhere on the front end when the setting is off.
 */
function dark_neon_comments_closed( $open, $post_id ) {
	unset( $post_id );

	return dark_neon_comments_enabled() ? $open : false;
}

/**
 * Report zero comments while the setting is off.
 */
function dark_neon_comments_number( $count ) {
	return dark_neon_comments_enabled() ? $count : 0;
}

/**
 * Drop the comment surfaces WordPress adds on its own.
 */
function dark_neon_comments_setup() {
	if ( dark_neon_comments_enabled() ) {
		return;
	}

	if ( is_admin() ) {
		return;
	}

	add_filter( 'comments_open', 'dark_neon_comments_closed', 20, 2 );
	add_filter( 'pings_open', 'dark_neon_comments_closed', 20, 2 );
	add_filter( 'get_comments_number', 'dark_neon_comments_number', 20 );
	add_filter( 'feed_links_show_comments_feed', '__return_false' );
}
add_action( 'init', 'dark_neon_comments_setup' );

/**
 * Disable the core comment REST routes while the setting is off.
 */
function dark_neon_comments_rest_endpoints( $endpoints ) {
	if ( dark_neon_comments_enabled() ) {
		return $endpoints;
	}

	foreach ( array_keys( $endpoints ) as $route ) {
		if ( 0 === strpos( $route, '/wp/v2/comments' ) ) {
			unset( $endpoints[ $route ] );
		}
	}

	return $endpoints;
}
add_filter( 'rest_endpoints', 'dark_neon_comments_rest_endpoints' );
