<?php
/**
 * Schema.org JSON-LD output.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the site identity node.
 */
function dark_neon_schema_website() {
	return [
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'url'             => home_url( '/' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			],
			'query-input' => 'required name=search_term_string',
		],
	];
}

/**
 * Build the breadcrumb node for the current view.
 */
function dark_neon_schema_breadcrumbs() {
	$crumbs = dark_neon_get_breadcrumbs();

	if ( count( $crumbs ) < 2 ) {
		return null;
	}

	$items = [];

	foreach ( $crumbs as $index => $crumb ) {
		$item = [
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => wp_strip_all_tags( (string) $crumb['label'] ),
		];

		if ( '' !== $crumb['url'] ) {
			$item['item'] = $crumb['url'];
		}

		$items[] = $item;
	}

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => home_url( '/#breadcrumbs' ),
		'itemListElement' => $items,
	];
}

/**
 * Build the primary entity node for a single post.
 */
function dark_neon_schema_single( $post_id ) {
	$post_id   = absint( $post_id );
	$permalink = get_permalink( $post_id );

	$node = [
		'@id'            => $permalink . '#content',
		'name'           => get_the_title( $post_id ),
		'headline'       => get_the_title( $post_id ),
		'url'            => $permalink,
		'datePublished'  => get_the_date( DATE_W3C, $post_id ),
		'dateModified'   => get_the_modified_date( DATE_W3C, $post_id ),
		'author'         => [
			'@type' => 'Person',
			'name'  => get_the_author_meta( 'display_name', (int) get_post_field( 'post_author', $post_id ) ),
			'url'   => get_author_posts_url( (int) get_post_field( 'post_author', $post_id ) ),
		],
		'publisher'      => [
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		],
		'isPartOf'       => [ '@id' => home_url( '/#website' ) ],
		'interactionStatistic' => [
			[
				'@type'                => 'InteractionCounter',
				'interactionType'      => 'https://schema.org/ViewAction',
				'userInteractionCount' => dark_neon_get_views( $post_id ),
			],
			[
				'@type'                => 'InteractionCounter',
				'interactionType'      => 'https://schema.org/LikeAction',
				'userInteractionCount' => dark_neon_get_likes( $post_id ),
			],
		],
	];

	$excerpt = (string) get_post_field( 'post_excerpt', $post_id );

	if ( '' === $excerpt ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ), 40, '' );
	}

	if ( '' !== $excerpt ) {
		$node['description'] = wp_strip_all_tags( $excerpt );
	}

	if ( dark_neon_is_gallery_mode() ) {
		$node['@type'] = 'ImageGallery';
		$images        = [];

		$total = dark_neon_get_gallery_count( $post_id );

		foreach ( array_slice( dark_neon_get_gallery_ids( $post_id, 20 ), 0, 20 ) as $attachment_id ) {
			$src = wp_get_attachment_image_src( $attachment_id, 'full' );

			if ( ! $src ) {
				continue;
			}

			$images[] = [
				'@type'  => 'ImageObject',
				'url'    => $src[0],
				'width'  => (int) $src[1],
				'height' => (int) $src[2],
			];
		}

		if ( $images ) {
			$node['image']         = $images;
			$node['numberOfItems'] = $total;
		}

		return $node;
	}

	$node['@type']    = 'VideoObject';
	$attachment       = dark_neon_get_video_attachment( $post_id );
	$thumbnail        = get_the_post_thumbnail_url( $post_id, 'dark-neon-poster' );
	$node['uploadDate'] = get_the_date( DATE_W3C, $post_id );

	if ( $thumbnail ) {
		$node['thumbnailUrl'] = $thumbnail;
	}

	if ( $attachment instanceof WP_Post ) {
		$node['contentUrl'] = wp_get_attachment_url( $attachment->ID );
		$meta               = wp_get_attachment_metadata( $attachment->ID );

		if ( is_array( $meta ) && ! empty( $meta['length'] ) ) {
			$node['duration'] = 'PT' . absint( $meta['length'] ) . 'S';
		}
	}

	return $node;
}

/**
 * Print the JSON-LD graph.
 */
function dark_neon_print_schema() {
	if ( is_feed() || is_404() ) {
		return;
	}

	$graph = [ dark_neon_schema_website() ];

	if ( is_singular( 'post' ) ) {
		$graph[] = dark_neon_schema_single( get_queried_object_id() );
	}

	$breadcrumbs = dark_neon_schema_breadcrumbs();

	if ( $breadcrumbs ) {
		$graph[] = $breadcrumbs;
	}

	$payload = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_head', 'dark_neon_print_schema', 20 );
