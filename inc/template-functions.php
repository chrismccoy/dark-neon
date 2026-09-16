<?php
/**
 * Helper functions.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the active site mode.
 */
function dark_neon_get_mode() {
	$mode = get_theme_mod( 'dark_neon_mode', 'gallery' );

	return 'video' === $mode ? 'video' : 'gallery';
}

/**
 * Whether the site is running in gallery mode.
 */
function dark_neon_is_gallery_mode() {
	return 'gallery' === dark_neon_get_mode();
}

/**
 * Get the registered image size used by cards in the active mode.
 */
function dark_neon_card_image_size() {
	return dark_neon_is_gallery_mode() ? 'dark-neon-card-gallery' : 'dark-neon-card-video';
}

/**
 * Get the aspect-ratio utility class used by cards in the active mode.
 */
function dark_neon_card_aspect_class() {
	return dark_neon_is_gallery_mode() ? 'aspect-[3/4]' : 'aspect-video';
}

/**
 * Get the grid classes the card listings share.
 */
function dark_neon_card_grid_class() {
	return dark_neon_is_gallery_mode()
		? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-5'
		: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4';
}

/**
 * Get how many cards fill one row of the grid at the widest breakpoint.
 */
function dark_neon_card_row_count() {
	return dark_neon_is_gallery_mode() ? 5 : 4;
}

/**
 * Transient holding the IDs of the newest posts.
 */
define( 'DARK_NEON_RECENT_KEY', 'dark_neon_404_recent' );

/**
 * Get the newest post IDs, for the rows shown when a view has nothing to show.
 */
function dark_neon_recent_post_ids() {
	$ids = get_transient( DARK_NEON_RECENT_KEY );

	if ( ! is_array( $ids ) ) {
		$ids = get_posts(
			[
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => 5,
				'ignore_sticky_posts'    => true,
				'no_found_rows'          => true,
				'fields'                 => 'ids',
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		$ids = array_values( array_filter( array_map( 'absint', (array) $ids ) ) );

		set_transient( DARK_NEON_RECENT_KEY, $ids, HOUR_IN_SECONDS );
	}

	return array_slice( array_map( 'absint', $ids ), 0, dark_neon_card_row_count() );
}

/**
 * Build the query behind a row of recent posts, or null when there are none.
 */
function dark_neon_recent_query() {
	$ids = dark_neon_recent_post_ids();

	if ( ! $ids ) {
		return null;
	}

	return new WP_Query(
		[
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__in'            => $ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => count( $ids ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		]
	);
}

/**
 * Get a fallback tone class for a post.
 */
function dark_neon_tone_class( $post_id ) {
	$tones = [ 'bg-tone-cyan', 'bg-tone-pink', 'bg-tone-zinc', 'bg-tone-deep' ];

	return $tones[ absint( $post_id ) % 4 ];
}

/**
 * Get the accent classes for a term.
 */
function dark_neon_term_tint( $term_id, $context = 'icon' ) {
	static $memo = [];

	$memo_key = $term_id . '|' . $context;

	if ( isset( $memo[ $memo_key ] ) ) {
		return $memo[ $memo_key ];
	}

	$term = get_term( absint( $term_id ) );

	if ( ! $term instanceof WP_Term ) {
		$slug = (string) $term_id;
	} else {
		$slug = $term->slug;
	}

	$icons = [
		'text-pop',
		'text-chip-violet',
		'text-chip-amber',
		'text-chip-teal',
		'text-chip-rose',
		'text-warm',
	];

	$chips = [
		'border-pop/30 bg-pop/10 text-pop hover:border-pop/50 hover:bg-pop/20',
		'border-chip-violet/30 bg-chip-violet/10 text-chip-violet hover:border-chip-violet/50 hover:bg-chip-violet/20',
		'border-chip-amber/30 bg-chip-amber/10 text-chip-amber hover:border-chip-amber/50 hover:bg-chip-amber/20',
		'border-chip-teal/30 bg-chip-teal/10 text-chip-teal hover:border-chip-teal/50 hover:bg-chip-teal/20',
		'border-chip-rose/30 bg-chip-rose/10 text-chip-rose hover:border-chip-rose/50 hover:bg-chip-rose/20',
		'border-warm/30 bg-warm/10 text-warm hover:border-warm/50 hover:bg-warm/20',
	];

	$chosen = function_exists( 'dark_neon_get_term_color' ) ? dark_neon_get_term_color( $term_id ) : '';
	$keys   = function_exists( 'dark_neon_term_colors' ) ? array_keys( dark_neon_term_colors() ) : [];
	$picked = array_search( $chosen, $keys, true );

	$index = false !== $picked ? (int) $picked : absint( crc32( $slug ) ) % 6;

	$index = (int) apply_filters( 'dark_neon_term_tint_index', $index, $term_id, $context );
	$index = max( 0, min( 5, $index ) );

	$memo[ $memo_key ] = 'chip' === $context ? $chips[ $index ] : $icons[ $index ];

	return $memo[ $memo_key ];
}

/**
 * Meta key holding the number of images in a post's gallery.
 */
define( 'DARK_NEON_GALLERY_COUNT_KEY', '_dark_neon_gallery_count' );

/**
 * Meta key holding the combined byte size of a post's gallery.
 */
define( 'DARK_NEON_GALLERY_BYTES_KEY', '_dark_neon_gallery_bytes' );

/**
 * Get the attachment IDs that make up a post's gallery.
 */
function dark_neon_get_gallery_ids( $post_id, $prime = null ) {
	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return [];
	}

	$ids = dark_neon_compute_gallery_ids( $post_id );

	if ( $ids && 0 !== $prime ) {
		dark_neon_prime_gallery_ids( null === $prime ? $ids : array_slice( $ids, 0, max( 0, (int) $prime ) ) );
	}

	return $ids;
}

/**
 * Pull a set of attachments into the post and meta caches once per request.
 */
function dark_neon_prime_gallery_ids( $ids ) {
	static $primed = [];

	$ids = array_values( array_diff( array_filter( array_map( 'absint', (array) $ids ) ), $primed ) );

	if ( ! $ids ) {
		return;
	}

	_prime_post_caches( $ids, false, true );

	$primed = array_merge( $primed, $ids );
}

/**
 * Work out which attachments make up a post's gallery.
 */
function dark_neon_compute_gallery_ids( $post_id, $reset = false, $ignore_stored = false ) {
	static $memo = [];

	if ( $reset ) {
		$memo = [];

		return [];
	}

	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return [];
	}

	if ( isset( $memo[ $post_id ] ) ) {
		return $memo[ $post_id ];
	}

	if ( ! $ignore_stored && '0' === (string) get_post_meta( $post_id, DARK_NEON_GALLERY_COUNT_KEY, true ) ) {
		$memo[ $post_id ] = [];

		return $memo[ $post_id ];
	}

	$limit   = max( 1, (int) apply_filters( 'dark_neon_max_gallery_images', 500 ) );
	$ids     = [];
	$content = (string) get_post_field( 'post_content', $post_id );

	if ( has_block( 'gallery', $content ) ) {
		$ids = dark_neon_collect_gallery_ids( parse_blocks( $content ) );
	}

	if ( ! $ids && has_shortcode( $content, 'gallery' ) ) {
		if ( preg_match_all( '/' . get_shortcode_regex( [ 'gallery' ] ) . '/', $content, $matches, PREG_SET_ORDER ) ) {
			foreach ( $matches as $shortcode ) {
				$atts = shortcode_parse_atts( $shortcode[3] );

				if ( ! is_array( $atts ) || empty( $atts['ids'] ) ) {
					continue;
				}

				foreach ( explode( ',', (string) $atts['ids'] ) as $id ) {
					$id = absint( $id );

					if ( $id ) {
						$ids[] = $id;
					}
				}
			}
		}
	}

	if ( ! $ids ) {
		$attached = new WP_Query(
			[
				'post_type'              => 'attachment',
				'post_status'            => 'inherit',
				'post_parent'            => $post_id,
				'post_mime_type'         => 'image',
				'posts_per_page'         => $limit,
				'orderby'                => 'menu_order',
				'order'                  => 'ASC',
				'fields'                 => 'ids',
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		$ids = array_map( 'absint', (array) $attached->posts );
	}

	$ids = array_values( array_unique( $ids ) );

	$ids = array_slice( $ids, 0, $limit );

	$ids = (array) apply_filters( 'dark_neon_gallery_ids', $ids, $post_id );

	$memo[ $post_id ] = array_values( array_filter( array_map( 'absint', $ids ) ) );

	return $memo[ $post_id ];
}

/**
 * Collect the attachment IDs a parsed block tree names in its galleries.
 */
function dark_neon_collect_gallery_ids( $blocks, $in_gallery = false ) {
	$ids = [];

	foreach ( (array) $blocks as $block ) {
		if ( ! is_array( $block ) ) {
			continue;
		}

		$name       = isset( $block['blockName'] ) ? $block['blockName'] : '';
		$is_gallery = 'core/gallery' === $name;

		if ( $is_gallery && ! empty( $block['attrs']['ids'] ) ) {
			foreach ( (array) $block['attrs']['ids'] as $legacy_id ) {
				$legacy_id = absint( $legacy_id );

				if ( $legacy_id ) {
					$ids[] = $legacy_id;
				}
			}
		}

		if ( $in_gallery && 'core/image' === $name && ! empty( $block['attrs']['id'] ) ) {
			$image_id = absint( $block['attrs']['id'] );

			if ( $image_id ) {
				$ids[] = $image_id;
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$ids = array_merge(
				$ids,
				dark_neon_collect_gallery_ids( $block['innerBlocks'], $in_gallery || $is_gallery )
			);
		}
	}

	return $ids;
}

/**
 * Count the images in a post's gallery.
 */
function dark_neon_get_gallery_count( $post_id ) {
	return absint( get_post_meta( absint( $post_id ), DARK_NEON_GALLERY_COUNT_KEY, true ) );
}

/**
 * Whether a post has a gallery, without building the list to find out.
 */
function dark_neon_has_gallery( $post_id ) {
	$stored = get_post_meta( absint( $post_id ), DARK_NEON_GALLERY_COUNT_KEY, true );

	if ( '' !== $stored ) {
		return absint( $stored ) > 0;
	}

	return (bool) dark_neon_compute_gallery_ids( $post_id );
}

/**
 * Get the combined byte size of a post's gallery images.
 */
function dark_neon_get_gallery_bytes( $post_id ) {
	return absint( get_post_meta( absint( $post_id ), DARK_NEON_GALLERY_BYTES_KEY, true ) );
}

/**
 * Meta key holding the ID of the video attached to a post.
 */
define( 'DARK_NEON_VIDEO_ID_KEY', '_dark_neon_video_id' );

/**
 * Meta key holding a post's previous and next neighbours.
 */
define( 'DARK_NEON_ADJACENT_KEY', '_dark_neon_adjacent' );

/**
 * Meta key recording whether a post renders a video player.
 */
define( 'DARK_NEON_HAS_VIDEO_KEY', '_dark_neon_has_video' );

/**
 * Get the first video attached to a post.
 */
function dark_neon_get_video_attachment( $post_id, $reset = false ) {
	static $cache = [];

	if ( $reset ) {
		$cache = [];

		return null;
	}

	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return null;
	}

	if ( array_key_exists( $post_id, $cache ) ) {
		return $cache[ $post_id ];
	}

	$stored = get_post_meta( $post_id, DARK_NEON_VIDEO_ID_KEY, true );

	if ( '' !== $stored ) {
		$attachment          = absint( $stored ) ? get_post( absint( $stored ) ) : null;
		$cache[ $post_id ] = $attachment instanceof WP_Post ? $attachment : null;

		return $cache[ $post_id ];
	}

	$cache[ $post_id ] = dark_neon_find_video_attachment( $post_id );

	return $cache[ $post_id ];
}

/**
 * Work out which attachment holds a post's video.
 */
function dark_neon_find_video_attachment( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return null;
	}

	$videos = new WP_Query(
		[
			'post_type'              => 'attachment',
			'post_status'            => 'inherit',
			'post_parent'            => $post_id,
			'post_mime_type'         => 'video',
			'posts_per_page'         => 1,
			'orderby'                => 'menu_order',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		]
	);

	return $videos->posts ? $videos->posts[0] : null;
}

/**
 * Get a post's previous or next posts
 */
function dark_neon_get_adjacent( $post_id, $which ) {
	static $cache = [];

	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return null;
	}

	if ( ! isset( $cache[ $post_id ] ) ) {
		$stored = get_post_meta( $post_id, DARK_NEON_ADJACENT_KEY, true );

		if ( is_array( $stored ) && isset( $stored['previous'], $stored['next'] ) ) {
			$cache[ $post_id ] = $stored;
		} else {
			$cache[ $post_id ] = dark_neon_cached_adjacent( $post_id );
		}
	}

	$neighbour = isset( $cache[ $post_id ][ $which ] ) ? absint( $cache[ $post_id ][ $which ] ) : 0;

	if ( ! $neighbour ) {
		return null;
	}

	$post = get_post( $neighbour );

	return $post instanceof WP_Post && 'publish' === $post->post_status ? $post : null;
}

/**
 * Work out a post's adjecent links
 */
function dark_neon_cached_adjacent( $post_id ) {
	$key    = 'adjacent_' . absint( $post_id );
	$cached = wp_cache_get( $key, 'dark_neon' );

	if ( is_array( $cached ) && isset( $cached['previous'], $cached['next'] ) ) {
		return $cached;
	}

	$pair = dark_neon_build_adjacent( $post_id );

	wp_cache_set( $key, $pair, 'dark_neon', HOUR_IN_SECONDS );

	return $pair;
}

/**
 * Drop the cached neighbour pair for one post.
 */
function dark_neon_forget_adjacent( $post_id ) {
	wp_cache_delete( 'adjacent_' . absint( $post_id ), 'dark_neon' );
}

/**
 * Look up the posts either side of one post.
 */
function dark_neon_build_adjacent( $post_id ) {
	global $post;

	$post_id = absint( $post_id );
	$pair    = [
		'previous' => 0,
		'next'     => 0,
	];

	if ( ! $post_id ) {
		return $pair;
	}

	$queried = get_post( $post_id );

	if ( ! $queried instanceof WP_Post ) {
		return $pair;
	}

	// get_adjacent_post() reads the global post, so it is pointed at this one.
	$restore = $post;
	$post    = $queried;

	$previous = get_adjacent_post( false, '', true );
	$next     = get_adjacent_post( false, '', false );

	$post = $restore;

	$pair['previous'] = $previous instanceof WP_Post ? (int) $previous->ID : 0;
	$pair['next']     = $next instanceof WP_Post ? (int) $next->ID : 0;

	return $pair;
}

/**
 * Whether a post carries a video, without scanning its body.
 */
function dark_neon_has_video( $post ) {
	if ( ! $post instanceof WP_Post ) {
		return false;
	}

	$stored = get_post_meta( $post->ID, DARK_NEON_HAS_VIDEO_KEY, true );

	if ( '' !== $stored ) {
		return absint( $stored ) > 0;
	}

	return has_shortcode( $post->post_content, 'video' );
}

/**
 * Get a post's video duration as a display string.
 */
function dark_neon_get_video_duration( $post_id ) {
	$post_id = absint( $post_id );
	$stored  = get_post_meta( $post_id, '_dark_neon_duration_auto', true );

	if ( is_string( $stored ) && '' !== $stored ) {
		return $stored;
	}

	$manual = get_post_meta( $post_id, '_dark_neon_duration', true );

	return is_string( $manual ) ? trim( $manual ) : '';
}

/**
 * Format a large number the way the card badges do.
 */
function dark_neon_format_count( $number ) {
	$number = absint( $number );

	if ( $number >= 1000000 ) {
		return number_format_i18n( $number / 1000000, 1 ) . 'M';
	}

	if ( $number >= 10000 ) {
		return number_format_i18n( $number / 1000 ) . 'K';
	}

	if ( $number >= 1000 ) {
		return number_format_i18n( $number / 1000, 1 ) . 'K';
	}

	return number_format_i18n( $number );
}

/**
 * Get a human-readable relative published date.
 */
function dark_neon_get_time_ago( $post_id ) {
	$published = get_post_time( 'U', true, $post_id );

	if ( ! $published ) {
		return '';
	}

	return sprintf(
		__( '%s ago', 'dark-neon' ),
		human_time_diff( (int) $published, time() )
	);
}

/**
 * Get the first category assigned to a post.
 */
function dark_neon_get_primary_category( $post_id ) {
	$terms = get_the_category( absint( $post_id ) );

	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}

	return $terms[0];
}

/**
 * Get a limited list of a post's tags.
 */
function dark_neon_get_limited_tags( $post_id, $limit = 2 ) {
	$tags = get_the_tags( absint( $post_id ) );

	if ( ! $tags || is_wp_error( $tags ) ) {
		return [];
	}

	return array_slice( $tags, 0, absint( $limit ) );
}

/**
 * Prime the term meta every card in a loop is about to read.
 */
function dark_neon_prime_card_terms( $posts ) {
	$post_ids = [];

	foreach ( (array) $posts as $post ) {
		$post_id = $post instanceof WP_Post ? (int) $post->ID : absint( $post );

		if ( $post_id ) {
			$post_ids[] = $post_id;
		}
	}

	if ( ! $post_ids ) {
		return;
	}

	update_object_term_cache( $post_ids, 'post' );

	$term_ids = [];

	foreach ( $post_ids as $post_id ) {
		foreach ( [ 'category', 'post_tag' ] as $taxonomy ) {
			$terms = get_object_term_cache( $post_id, $taxonomy );

			if ( ! is_array( $terms ) ) {
				continue;
			}

			foreach ( $terms as $term ) {
				$term_ids[] = (int) $term->term_id;
			}
		}
	}

	if ( $term_ids ) {
		update_termmeta_cache( array_values( array_unique( $term_ids ) ) );
	}

	dark_neon_prime_pending_views( $post_ids );
}

/**
 * Build the page list for the numbered pagination control.
 */
function dark_neon_get_pagination_items( $current, $total, $window = 1 ) {
	$current = max( 1, absint( $current ) );
	$total   = max( 1, absint( $total ) );
	$window  = max( 1, absint( $window ) );

	if ( $total < 2 ) {
		return [];
	}

	$pages = [ 1, $total ];

	for ( $page = $current - $window; $page <= $current + $window; $page++ ) {
		if ( $page > 1 && $page < $total ) {
			$pages[] = $page;
		}
	}

	$pages = array_values( array_unique( $pages ) );
	sort( $pages, SORT_NUMERIC );

	$items    = [];
	$previous = 0;

	foreach ( $pages as $page ) {
		if ( $previous && $page - $previous > 1 ) {
			$items[] = [
				'type' => 'gap',
			];
		}

		$items[] = [
			'type'    => 'page',
			'page'    => $page,
			'url'     => get_pagenum_link( $page ),
			'current' => $page === $current,
		];

		$previous = $page;
	}

	return $items;
}

/**
 * Get where the sponsor block sits in a listing view.
 */
function dark_neon_sponsor_position() {
	if ( null === dark_neon_get_sponsor( 'archive' ) ) {
		return '';
	}

	if ( ! dark_neon_sponsor_scope_allows( 'dark_neon_sponsor_scope' ) ) {
		return '';
	}

	if ( ! dark_neon_sponsor_paged_allows( 'dark_neon_sponsor_' ) ) {
		return '';
	}

	return dark_neon_sanitize_sponsor_position( get_theme_mod( 'dark_neon_sponsor_position', 'end' ) );
}

/**
 * Get the heading shown above the cards on the home page.
 */
function dark_neon_home_heading() {
	return trim( (string) get_theme_mod( 'dark_neon_home_heading', __( 'Recommended', 'dark-neon' ) ) );
}

/**
 * Get the heading shown above the cards on date and author archives.
 */
function dark_neon_archive_heading() {
	return trim( (string) get_theme_mod( 'dark_neon_archive_heading', __( 'Posts', 'dark-neon' ) ) );
}

/**
 * Check whether a sponsor stays past the first page of a listing.
 */
function dark_neon_sponsor_paged_allows( $prefix ) {
	$paged = max( 1, (int) get_query_var( 'paged' ) );

	if ( $paged < 2 ) {
		return true;
	}

	$home    = is_home() || is_front_page();
	$setting = $prefix . ( $home ? 'paged_home' : 'paged_archive' );

	return (bool) get_theme_mod( $setting, true );
}

/**
 * Check whether a sponsor slot is allowed in the view being rendered.
 */
function dark_neon_sponsor_scope_allows( $setting ) {
	$scope = dark_neon_sanitize_sponsor_scope( get_theme_mod( $setting, 'both' ) );

	if ( 'both' === $scope ) {
		return true;
	}

	$home = is_home() || is_front_page();

	return 'home' === $scope ? $home : ! $home;
}

/**
 * Get which of the two sponsor layouts a listing block uses.
 */
function dark_neon_sponsor_size() {
	return dark_neon_sanitize_sponsor_size( get_theme_mod( 'dark_neon_sponsor_size', 'large' ) );
}

/**
 * Get the template part that draws a listing sponsor at the given size.
 */
function dark_neon_sponsor_part( $size ) {
	return 'small' === $size ? 'template-parts/sponsor-single' : 'template-parts/sponsor-feed';
}

/**
 * Get which of the two sponsor layouts the block above the cards uses.
 */
function dark_neon_sponsor_top_size() {
	return dark_neon_sanitize_sponsor_size( get_theme_mod( 'dark_neon_sponsor_top_size', 'large' ) );
}

/**
 * Get which of the two sponsor layouts the block above a post uses.
 */
function dark_neon_sponsor_single_top_size() {
	$override = dark_neon_get_post_sponsor_size( 'single-top' );

	if ( '' !== $override ) {
		return $override;
	}

	return dark_neon_sanitize_sponsor_size( get_theme_mod( 'dark_neon_sponsor_single_top_size', 'small' ) );
}

/**
 * Get which of the two sponsor layouts the block under the media uses.
 */
function dark_neon_sponsor_single_size() {
	$override = dark_neon_get_post_sponsor_size( 'single' );

	if ( '' !== $override ) {
		return $override;
	}

	return dark_neon_sanitize_sponsor_size( get_theme_mod( 'dark_neon_sponsor_single_size', 'small' ) );
}

/**
 * Get the number of cards rendered between sponsor placements.
 */
function dark_neon_sponsor_interval() {
	if ( 'interval' !== dark_neon_sponsor_position() ) {
		return 0;
	}

	return max( 1, absint( get_theme_mod( 'dark_neon_sponsor_interval', 4 ) ) );
}

/**
 * Get the breadcrumb trail for the current view.
 */
function dark_neon_get_breadcrumbs() {
	$crumbs = [
		[
			'label' => __( 'Home', 'dark-neon' ),
			'url'   => home_url( '/' ),
			'icon'  => 'fa-house',
		],
	];

	if ( is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$crumbs[] = [
				'label' => is_category() ? __( 'Categories', 'dark-neon' ) : __( 'Tags', 'dark-neon' ),
				'url'   => '',
				'icon'  => is_category() ? 'fa-folder-tree' : 'fa-tags',
			];

			$crumbs[] = [
				'label' => $term->name,
				'url'   => '',
				'icon'  => is_category() ? dark_neon_get_term_icon( $term->term_id ) : 'fa-hashtag',
			];
		}
	} elseif ( is_search() ) {
		$crumbs[] = [
			'label' => __( 'Search', 'dark-neon' ),
			'url'   => '',
			'icon'  => 'fa-magnifying-glass',
		];
	} elseif ( is_date() ) {
		$crumbs[] = [
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
			'icon'  => 'fa-calendar',
		];
	} elseif ( is_singular() ) {
		$term = dark_neon_get_primary_category( get_the_ID() );

		if ( $term instanceof WP_Term ) {
			$crumbs[] = [
				'label' => $term->name,
				'url'   => (string) get_category_link( $term->term_id ),
				'icon'  => dark_neon_get_term_icon( $term->term_id ),
			];
		}

		$crumbs[] = [
			'label' => get_the_title(),
			'url'   => '',
			'icon'  => '',
		];
	} elseif ( is_404() ) {
		$crumbs[] = [
			'label' => __( '404', 'dark-neon' ),
			'url'   => '',
			'icon'  => 'fa-triangle-exclamation',
		];
	}

	return $crumbs;
}
