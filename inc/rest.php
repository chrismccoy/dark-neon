<?php
/**
 * REST endpoints for views, likes, gallery archives and comments.
 */

defined( 'ABSPATH' ) || exit;

/**
 * REST namespace used by the theme.
 */
define( 'DARK_NEON_REST_NS', 'dark-neon/v1' );

/**
 * Requests one client may make to a write endpoint per minute.
 */
define( 'DARK_NEON_RATE_LIMIT', 30 );

/**
 * Get the requesting client's address.
 */
function dark_neon_client_address() {
	static $address = null;

	if ( null !== $address ) {
		return $address;
	}

	$address = '';

	/**
	 * Filter whether forwarded client-address headers may be trusted.
	 */
	$trust = apply_filters(
		'dark_neon_trust_proxy',
		defined( 'DARK_NEON_TRUST_PROXY' ) && DARK_NEON_TRUST_PROXY
	);

	if ( $trust ) {
		$headers = [ 'HTTP_CF_CONNECTING_IP', 'HTTP_X_REAL_IP', 'HTTP_X_FORWARDED_FOR' ];

		foreach ( $headers as $header ) {
			if ( empty( $_SERVER[ $header ] ) ) {
				continue;
			}

			$value = sanitize_text_field( wp_unslash( $_SERVER[ $header ] ) );
			$first = trim( (string) strtok( $value, ',' ) );

			if ( filter_var( $first, FILTER_VALIDATE_IP ) ) {
				$address = $first;

				break;
			}
		}
	}

	if ( '' === $address && ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		$candidate = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );

		if ( filter_var( $candidate, FILTER_VALIDATE_IP ) ) {
			$address = $candidate;
		}
	}

	return $address;
}

/**
 * Whether the request came from a page on this site.
 */
function dark_neon_is_same_origin( $request ) {
	$home = wp_parse_url( home_url(), PHP_URL_HOST );

	foreach ( [ 'origin', 'referer' ] as $header ) {
		$value = $request->get_header( $header );

		if ( ! $value ) {
			continue;
		}

		$host = wp_parse_url( $value, PHP_URL_HOST );

		if ( $host && strtolower( $host ) === strtolower( (string) $home ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Get the request for one route.
 */
function dark_neon_rate_allowance( $route ) {
	$limits = [
		'zip'     => 5,
		'comment' => 10,
	];

	$limit = isset( $limits[ $route ] ) ? $limits[ $route ] : DARK_NEON_RATE_LIMIT;

	/**
	 * Filter the per-minute allow for a route.
	 */
	return (int) apply_filters( 'dark_neon_rate_allowance', $limit, $route );
}

/**
 * Whether APCu is available as a counter store for this request.
 */
function dark_neon_apcu_ready() {
	static $ready = null;

	if ( null === $ready ) {
		$ready = function_exists( 'apcu_enabled' )
			&& apcu_enabled()
			&& function_exists( 'apcu_inc' )
			&& function_exists( 'apcu_add' );
	}

	return $ready;
}

/**
 * Count one hit against a per-minute APCu counter.
 */
function dark_neon_apcu_within_limit( $key, $allowance ) {
	$key = 'dark_neon_' . $key;

	apcu_add( $key, 0, MINUTE_IN_SECONDS );

	$count = apcu_inc( $key, 1 );

	if ( false === $count ) {
		return true;
	}

	return (int) $count <= (int) $allowance;
}

/**
 * Whether the current client is within its allow for a route.
 */
function dark_neon_within_rate_limit( $route ) {
	$address   = dark_neon_client_address();
	$allowance = dark_neon_rate_allowance( $route );

	if ( '' === $address ) {
		return 'view' === $route;
	}

	$key = 'rate_' . $route . '_' . wp_hash( $address );

	if ( wp_using_ext_object_cache() ) {
		if ( wp_cache_add( $key, 1, 'dark_neon', MINUTE_IN_SECONDS ) ) {
			return true;
		}

		$count = wp_cache_incr( $key, 1, 'dark_neon' );

		if ( false === $count ) {
			return 'view' === $route;
		}

		return $count <= $allowance;
	}

	if ( 'view' === $route ) {
		if ( dark_neon_apcu_ready() ) {
			return dark_neon_apcu_within_limit( $key, $allowance );
		}

		if ( ! apply_filters( 'dark_neon_limit_views', false ) ) {
			return true;
		}
	}

	$now   = time();
	$state = get_transient( 'dark_neon_' . $key );

	if ( ! is_array( $state ) || ! isset( $state['start'], $state['count'] ) ) {
		$state = [
			'start' => $now,
			'count' => 0,
		];
	}

	if ( ( $now - (int) $state['start'] ) >= MINUTE_IN_SECONDS ) {
		$state = [
			'start' => $now,
			'count' => 0,
		];
	}

	if ( (int) $state['count'] >= $allowance ) {
		return false;
	}

	$state['count'] = (int) $state['count'] + 1;

	set_transient( 'dark_neon_' . $key, $state, 2 * MINUTE_IN_SECONDS );

	return true;
}

/**
 * Permission callback for the theme's public write endpoints.
 */
function dark_neon_rest_permission( $request ) {
	if ( ! dark_neon_is_same_origin( $request ) ) {
		return new WP_Error(
			'dark_neon_bad_origin',
			__( 'This request did not come from this site.', 'dark-neon' ),
			[ 'status' => 403 ]
		);
	}

	$attributes = $request->get_attributes();
	$route      = isset( $attributes['dn_route'] ) ? $attributes['dn_route'] : '';

	if ( dark_neon_within_rate_limit( $route ) ) {
		return true;
	}

	return new WP_Error(
		'dark_neon_rate_limited',
		__( 'Too many requests. Please slow down.', 'dark-neon' ),
		[ 'status' => 429 ]
	);
}

/**
 * Get the post named by a request, resolved once per request.
 */
function dark_neon_request_post( $request ) {
	$post = get_post( absint( $request->get_param( 'post_id' ) ) );

	if ( ! $post instanceof WP_Post || 'post' !== $post->post_type || 'publish' !== $post->post_status ) {
		return null;
	}

	return $post;
}

/**
 * Validate that a submitted ID belongs to a published post.
 */
function dark_neon_validate_post_id( $value ) {
	$post = get_post( absint( $value ) );

	return $post instanceof WP_Post && 'post' === $post->post_type && 'publish' === $post->post_status;
}

/**
 * Register the theme's REST routes.
 */
function dark_neon_register_rest_routes() {
	$args = [
		'post_id' => [
			'type'              => 'integer',
			'required'          => true,
			'sanitize_callback' => 'absint',
			'validate_callback' => 'dark_neon_validate_post_id',
		],
	];

	$routes = [
		'/view' => 'dark_neon_rest_view',
		'/like' => 'dark_neon_rest_like',
		'/zip'  => 'dark_neon_rest_zip',
	];

	foreach ( $routes as $route => $callback ) {
		register_rest_route(
			DARK_NEON_REST_NS,
			$route,
			[
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => $callback,
				'permission_callback' => 'dark_neon_rest_permission',
				'args'                => $args,
				'dn_route'            => trim( $route, '/' ),
			]
		);
	}

	if ( ! dark_neon_comments_enabled() ) {
		return;
	}

	register_rest_route(
		DARK_NEON_REST_NS,
		'/comment',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'dark_neon_rest_comment',
			'permission_callback' => 'dark_neon_rest_permission',
			'dn_route'            => 'comment',
		]
	);
}
add_action( 'rest_api_init', 'dark_neon_register_rest_routes' );

/**
 * Record a view.
 */
function dark_neon_rest_view( $request ) {
	$post = dark_neon_request_post( $request );

	if ( ! $post ) {
		return new WP_Error( 'dark_neon_not_found', __( 'Post not found.', 'dark-neon' ), [ 'status' => 404 ] );
	}

	$counted = dark_neon_record_view( $post->ID );

	return rest_ensure_response(
		[
			'counted' => false !== $counted,
			'count'   => dark_neon_format_count( dark_neon_get_views( $post->ID ) ),
		]
	);
}

/**
 * Record a like.
 */
function dark_neon_rest_like( $request ) {
	$post = dark_neon_request_post( $request );

	if ( ! $post ) {
		return new WP_Error( 'dark_neon_not_found', __( 'Post not found.', 'dark-neon' ), [ 'status' => 404 ] );
	}

	$likes = dark_neon_add_like( $post->ID );

	return rest_ensure_response(
		[
			'liked' => true,
			'fresh' => false !== $likes,
			'count' => dark_neon_format_count( dark_neon_get_likes( $post->ID ) ),
		]
	);
}

/**
 * Build or return a gallery archive.
 */
function dark_neon_rest_zip( $request ) {
	$post = dark_neon_request_post( $request );

	if ( ! $post ) {
		return new WP_Error( 'dark_neon_not_found', __( 'Gallery not found.', 'dark-neon' ), [ 'status' => 404 ] );
	}

	if ( post_password_required( $post ) ) {
		return new WP_Error( 'dark_neon_protected', __( 'This gallery is password protected.', 'dark-neon' ), [ 'status' => 403 ] );
	}

	$url = dark_neon_build_zip( $post->ID );

	if ( is_wp_error( $url ) ) {
		return new WP_Error( 'dark_neon_zip_failed', wp_strip_all_tags( $url->get_error_message() ), [ 'status' => 500 ] );
	}

	return rest_ensure_response(
		[
			'url'      => esc_url_raw( $url ),
			'filename' => dark_neon_zip_filename( $post->ID ),
		]
	);
}

/**
 * Submit a comment.
 */
function dark_neon_rest_comment( $request ) {
	$payload = (array) $request->get_params();
	$post_id = isset( $payload['comment_post_ID'] ) ? absint( $payload['comment_post_ID'] ) : 0;

	if ( ! $post_id || ! comments_open( $post_id ) ) {
		return new WP_Error(
			'dark_neon_comments_closed',
			__( 'Comments are closed for this post.', 'dark-neon' ),
			[ 'status' => 403 ]
		);
	}

	$die_filters = [ 'wp_die_json_handler', 'wp_die_handler', 'wp_die_ajax_handler' ];

	foreach ( $die_filters as $die_filter ) {
		add_filter( $die_filter, 'dark_neon_comment_die_handler' );
	}

	try {
		$comment = wp_handle_comment_submission( wp_unslash( $payload ) );
	} catch ( RuntimeException $stopped ) {
		$comment = new WP_Error( 'dark_neon_comment_failed', $stopped->getMessage() );
	} finally {
		foreach ( $die_filters as $die_filter ) {
			remove_filter( $die_filter, 'dark_neon_comment_die_handler' );
		}
	}

	if ( is_wp_error( $comment ) ) {
		return new WP_Error(
			'dark_neon_comment_failed',
			wp_strip_all_tags( $comment->get_error_message() ),
			[ 'status' => 400 ]
		);
	}

	do_action( 'set_comment_cookies', $comment, wp_get_current_user(), false );

	$approved = '1' === (string) $comment->comment_approved;
	$markup   = '';

	if ( $approved ) {
		ob_start();
		dark_neon_comment( $comment, [ 'avatar_size' => 36 ], 1 );
		echo '</li>';
		$markup = (string) ob_get_clean();
	}

	return rest_ensure_response(
		[
			'approved' => $approved,
			'markup'   => $markup,
			'message'  => $approved
				? __( 'Comment posted.', 'dark-neon' )
				: __( 'Comment received and awaiting moderation.', 'dark-neon' ),
			'count'    => (int) get_comments_number( $post_id ),
		]
	);
}

/**
 * Turn a core wp_die() during comment submission into a catchable error.
 */
function dark_neon_comment_die_handler() {
	return static function ( $message ) {
		if ( is_wp_error( $message ) ) {
			$message = $message->get_error_message();
		}

		throw new RuntimeException( wp_strip_all_tags( (string) $message ) );
	};
}
