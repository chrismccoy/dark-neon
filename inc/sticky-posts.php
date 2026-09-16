<?php
/**
 * Sticky posts that keeps every page the same size
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read or write the state the three hooks share.
 */
function dark_neon_sticky_state( $state = null ) {
	static $stored = null;

	if ( null !== $state ) {
		$stored = $state;
	}

	return $stored;
}

/**
 * Return the sticky posts, newest first.
 */
function dark_neon_sticky_pinned( $limit, $objects = false ) {
	$sticky = get_option( 'sticky_posts' );

	if ( $limit < 1 || ! is_array( $sticky ) || ! $sticky ) {
		return [];
	}

	$args = [
		'post__in'            => $sticky,
		'posts_per_page'      => $limit,
		'orderby'             => 'date',
		'order'               => 'DESC',
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	];

	if ( ! $objects ) {
		$args['fields']                 = 'ids';
		$args['update_post_meta_cache'] = false;
		$args['update_post_term_cache'] = false;
	}

	return get_posts( $args );
}

/**
 * Take the sticky posts out of the main query and shift the pages
 */
function dark_neon_sticky_pin_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() || $query->is_feed() ) {
		return;
	}

	if ( $query->get( 'nopaging' ) ) {
		return;
	}

	$per = (int) $query->get( 'posts_per_page' );

	if ( 0 === $per ) {
		$per = (int) get_option( 'posts_per_page' );
	}

	if ( $per < 2 ) {
		return;
	}

	$paged   = max( 1, (int) $query->get( 'paged' ) );
	$posts   = dark_neon_sticky_pinned( $per - 1, 1 === $paged );
	$pinned  = array_map(
		static function ( $post ) {
			return $post instanceof WP_Post ? (int) $post->ID : absint( $post );
		},
		(array) $posts
	);

	if ( ! $pinned ) {
		return;
	}

	$first   = $per - count( $pinned );
	$exclude = array_filter( array_map( 'absint', (array) $query->get( 'post__not_in' ) ) );

	$query->set( 'ignore_sticky_posts', true );
	$query->set( 'post__not_in', array_merge( $exclude, $pinned ) );
	$query->set( 'posts_per_page', 1 === $paged ? $first : $per );

	if ( $paged > 1 ) {
		$query->set( 'offset', $first + $per * ( $paged - 2 ) );
	}

	dark_neon_sticky_state(
		[
			'pinned' => $pinned,
			'posts'  => 1 === $paged ? (array) $posts : [],
			'per'    => $per,
			'first'  => $first,
			'paged'  => $paged,
			'found'  => 0,
		]
	);
}
add_action( 'pre_get_posts', 'dark_neon_sticky_pin_query' );

/**
 * Report the page count the shifted pages produce.
 */
function dark_neon_sticky_found_posts( $found, $query ) {
	$state = dark_neon_sticky_state();

	if ( null === $state || ! $query->is_main_query() ) {
		return $found;
	}

	$found          = (int) $found;
	$state['found'] = $found;

	dark_neon_sticky_state( $state );

	$pages = $found <= $state['first']
		? 1
		: 1 + (int) ceil( ( $found - $state['first'] ) / $state['per'] );

	return $pages * max( 1, (int) $query->get( 'posts_per_page' ) );
}
add_filter( 'found_posts', 'dark_neon_sticky_found_posts', 10, 2 );

/**
 * Put the sticky posts back at the top of page one.
 */
function dark_neon_sticky_the_posts( $posts, $query ) {
	$state = dark_neon_sticky_state();

	if ( null === $state || ! $query->is_main_query() ) {
		return $posts;
	}

	$query->found_posts = $state['found'] + count( $state['pinned'] );

	if ( 1 !== $state['paged'] ) {
		return $posts;
	}

	$pinned = ! empty( $state['posts'] )
		? (array) $state['posts']
		: get_posts(
			[
				'post__in'            => $state['pinned'],
				'posts_per_page'      => count( $state['pinned'] ),
				'orderby'             => 'post__in',
				'post_status'         => 'publish',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			]
		);

	return array_merge( $pinned, (array) $posts );
}
add_filter( 'the_posts', 'dark_neon_sticky_the_posts', 10, 2 );
