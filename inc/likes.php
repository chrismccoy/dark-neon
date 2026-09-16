<?php
/**
 * Post likes.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding a post's like count.
 */
define( 'DARK_NEON_LIKES_KEY', '_dark_neon_likes' );

/**
 * User meta key holding the posts a signed-in visitor has liked.
 */
define( 'DARK_NEON_USER_LIKES_KEY', '_dark_neon_liked_posts' );

/**
 * Get the stored like count for a post.
 */
function dark_neon_get_likes( $post_id ) {
	return absint( get_post_meta( absint( $post_id ), DARK_NEON_LIKES_KEY, true ) );
}

/**
 * Get the post IDs the current user has liked.
 */
function dark_neon_liked_posts() {
	$user_id = get_current_user_id();

	if ( ! $user_id ) {
		return [];
	}

	$stored = get_user_meta( $user_id, DARK_NEON_USER_LIKES_KEY );
	$ids    = [];

	foreach ( (array) $stored as $value ) {
		if ( is_array( $value ) ) {
			$ids = array_merge( $ids, array_map( 'absint', $value ) );

			continue;
		}

		$ids[] = absint( $value );
	}

	return array_values( array_unique( array_filter( $ids ) ) );
}

/**
 * Whether the current visitor has already liked a post.
 */
function dark_neon_has_liked( $post_id ) {
	return in_array( absint( $post_id ), dark_neon_liked_posts(), true );
}

/**
 * Record a like for a post.
 */
function dark_neon_add_like( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id || 'publish' !== get_post_status( $post_id ) ) {
		return false;
	}

	$user_id = get_current_user_id();

	if ( $user_id ) {
		if ( dark_neon_has_liked( $post_id ) ) {
			return false;
		}

		add_user_meta( $user_id, DARK_NEON_USER_LIKES_KEY, $post_id );
	}

	dark_neon_increment_meta( $post_id, DARK_NEON_LIKES_KEY );

	return dark_neon_get_likes( $post_id );
}

/**
 * Register the like count so it can be read through the REST API.
 */
function dark_neon_register_like_meta() {
	register_post_meta(
		'post',
		DARK_NEON_LIKES_KEY,
		[
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => 'dark_neon_can_edit_posts',
		]
	);
}
add_action( 'init', 'dark_neon_register_like_meta' );
