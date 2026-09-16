<?php
/**
 * Media output filters.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether media output should be re-rendered for the current request.
 */
function dark_neon_should_shell_media() {
	return is_singular( 'post' ) && in_the_loop() && is_main_query() && ! is_feed();
}

/**
 * Replace core gallery output with the theme's gallery shell.
 */
function dark_neon_gallery_shell( $output, $attr, $instance ) {
	unset( $attr, $instance );

	if ( ! dark_neon_should_shell_media() ) {
		return $output;
	}

	$post_id = get_the_ID();
	$ids     = dark_neon_get_gallery_ids( $post_id, 0 );

	if ( ! $ids ) {
		return $output;
	}

	ob_start();

	get_template_part(
		'template-parts/gallery-shell',
		null,
		[
			'post_id' => $post_id,
			'ids'     => $ids,
		]
	);

	return (string) ob_get_clean();
}
add_filter( 'post_gallery', 'dark_neon_gallery_shell', 10, 3 );

/**
 * Wrap core video output in the theme's player shell.
 */
function dark_neon_video_shell( $output, $atts ) {
	unset( $atts );

	if ( ! dark_neon_should_shell_media() ) {
		return $output;
	}

	ob_start();

	get_template_part(
		'template-parts/video-player',
		null,
		[
			'post_id' => get_the_ID(),
			'player'  => $output,
		]
	);

	return (string) ob_get_clean();
}
add_filter( 'wp_video_shortcode', 'dark_neon_video_shell', 10, 2 );

/**
 * Render the video shortcode with the browser's own player.
 */
function dark_neon_video_library() {
	return '';
}
add_filter( 'wp_video_shortcode_library', 'dark_neon_video_library' );

/**
 * Give the core video player a poster image when the post has a thumbnail.
 */
function dark_neon_video_poster( $out ) {
	if ( ! empty( $out['poster'] ) || ! is_singular( 'post' ) ) {
		return $out;
	}

	$poster = get_the_post_thumbnail_url( get_the_ID(), 'dark-neon-poster' );

	if ( $poster ) {
		$out['poster'] = $poster;
	}

	return $out;
}
add_filter( 'shortcode_atts_video', 'dark_neon_video_poster', 10, 1 );

/**
 * Lazy-load images inside post content, except the first one.
 */
function dark_neon_attachment_image_attributes( $attr, $attachment, $size ) {
	unset( $attachment );

	if ( 'dark-neon-poster' === $size ) {
		$attr['fetchpriority'] = 'high';
		unset( $attr['loading'] );

		return $attr;
	}

	if ( empty( $attr['loading'] ) ) {
		$attr['loading'] = 'lazy';
	}

	if ( empty( $attr['decoding'] ) ) {
		$attr['decoding'] = 'async';
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'dark_neon_attachment_image_attributes', 10, 3 );
