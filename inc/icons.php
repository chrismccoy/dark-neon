<?php
/**
 * Icon dataset and class normalisation helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the icon groups offered by the picker.
 */
function dark_neon_get_icon_groups() {
	$groups = [
		'Navigation' => [
			'fa-house',
			'fa-compass',
			'fa-bars',
			'fa-magnifying-glass',
			'fa-arrow-right',
			'fa-arrow-left',
			'fa-arrow-up',
			'fa-arrow-down',
			'fa-chevron-right',
			'fa-chevron-left',
			'fa-chevron-up',
			'fa-chevron-down',
			'fa-link',
			'fa-arrow-up-right-from-square',
			'fa-circle-info',
			'fa-ellipsis',
		],
		'Media' => [
			'fa-images',
			'fa-image',
			'fa-camera',
			'fa-camera-retro',
			'fa-video',
			'fa-film',
			'fa-circle-play',
			'fa-play',
			'fa-pause',
			'fa-forward',
			'fa-backward',
			'fa-volume-high',
			'fa-volume-xmark',
			'fa-expand',
			'fa-compress',
			'fa-music',
			'fa-microphone',
			'fa-headphones',
		],
		'Content' => [
			'fa-newspaper',
			'fa-file-lines',
			'fa-book',
			'fa-bookmark',
			'fa-list',
			'fa-list-ol',
			'fa-quote-left',
			'fa-pen',
			'fa-pen-to-square',
			'fa-comments',
			'fa-comment',
			'fa-envelope',
			'fa-paper-plane',
			'fa-rss',
		],
		'Taxonomy' => [
			'fa-folder-open',
			'fa-folder-tree',
			'fa-tags',
			'fa-tag',
			'fa-hashtag',
			'fa-layer-group',
			'fa-calendar',
			'fa-calendar-days',
			'fa-clock',
			'fa-clock-rotate-left',
			'fa-star',
			'fa-heart',
			'fa-eye',
			'fa-fire',
		],
		'Subjects' => [
			'fa-mountain-sun',
			'fa-user',
			'fa-users',
			'fa-road',
			'fa-bug',
			'fa-moon',
			'fa-sun',
			'fa-plane',
			'fa-car',
			'fa-lightbulb',
			'fa-paw',
			'fa-leaf',
			'fa-tree',
			'fa-water',
			'fa-anchor',
			'fa-rocket',
			'fa-gem',
			'fa-hammer',
			'fa-flask',
			'fa-atom',
			'fa-feather',
			'fa-dice',
			'fa-cube',
			'fa-compass-drafting',
			'fa-palette',
			'fa-utensils',
			'fa-cart-shopping',
			'fa-briefcase',
			'fa-graduation-cap',
			'fa-building',
			'fa-city',
		],
		'Technical' => [
			'fa-database',
			'fa-server',
			'fa-network-wired',
			'fa-microchip',
			'fa-code',
			'fa-terminal',
			'fa-cloud',
			'fa-gauge-high',
			'fa-chart-line',
			'fa-chart-simple',
			'fa-shield-halved',
			'fa-lock',
			'fa-key',
			'fa-bolt',
			'fa-wrench',
			'fa-gear',
			'fa-sliders',
			'fa-plug',
			'fa-wifi',
			'fa-triangle-exclamation',
			'fa-circle-check',
			'fa-circle-xmark',
			'fa-tower-broadcast',
			'fa-satellite-dish',
			'fa-file-zipper',
			'fa-download',
			'fa-upload',
			'fa-share-nodes',
			'fa-bullhorn',
			'fa-bell',
			'fa-plus',
			'fa-minus',
			'fa-check',
			'fa-xmark',
			'fa-trash',
			'fa-print',
			'fa-flag',
			'fa-right-to-bracket',
			'fa-right-from-bracket',
			'fa-user-slash',
			'fa-reply',
		],
		'Brands' => [
			'fa-brands fa-github',
			'fa-brands fa-gitlab',
			'fa-brands fa-hacker-news',
			'fa-brands fa-stack-overflow',
			'fa-brands fa-mastodon',
			'fa-brands fa-reddit',
			'fa-brands fa-discord',
			'fa-brands fa-dev',
			'fa-brands fa-youtube',
			'fa-brands fa-vimeo',
			'fa-brands fa-twitch',
			'fa-brands fa-instagram',
			'fa-brands fa-facebook',
			'fa-brands fa-linkedin',
			'fa-brands fa-bluesky',
			'fa-brands fa-wordpress',
			'fa-brands fa-npm',
			'fa-brands fa-js',
			'fa-brands fa-php',
			'fa-brands fa-python',
			'fa-brands fa-rust',
			'fa-brands fa-docker',
			'fa-brands fa-linux',
			'fa-brands fa-apple',
			'fa-brands fa-windows',
		],
	];

	/**
	 * Filter the icon groups offered by the picker.
	 */
	return apply_filters( 'dark_neon_icon_groups', $groups );
}

/**
 * Get every selectable icon identifier as a flat list.
 */
function dark_neon_get_icon_list() {
	$flat = [];

	foreach ( dark_neon_get_icon_groups() as $icons ) {
		foreach ( $icons as $icon ) {
			$flat[] = $icon;
		}
	}

	return array_values( array_unique( $flat ) );
}

/**
 * Sanitise a submitted icon value into a safe class list.
 */
function dark_neon_sanitize_icon( $value ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	$tokens = preg_split( '/\s+/', $value );
	$clean  = [];

	foreach ( (array) $tokens as $token ) {
		$token = sanitize_html_class( $token );

		if ( '' === $token || ! str_starts_with( $token, 'fa' ) ) {
			continue;
		}

		$clean[] = $token;
	}

	$clean = array_slice( array_unique( $clean ), 0, 3 );

	return implode( ' ', $clean );
}

/**
 * Turn a stored icon value into a renderable Font Awesome class string.
 */
function dark_neon_icon_class( $icon ) {
	static $resolved = [];

	$raw = (string) $icon;

	if ( isset( $resolved[ $raw ] ) ) {
		return $resolved[ $raw ];
	}

	$icon = dark_neon_sanitize_icon( $raw );

	if ( '' === $icon ) {
		$resolved[ $raw ] = '';

		return '';
	}

	$styles = [ 'fa-solid', 'fa-regular', 'fa-brands', 'fa-light', 'fa-thin', 'fa-duotone', 'fas', 'far', 'fab' ];
	$tokens = explode( ' ', $icon );

	if ( ! array_intersect( $styles, $tokens ) ) {
		$icon = 'fa-solid ' . $icon;
	}

	$resolved[ $raw ] = $icon;

	return $icon;
}

/**
 * Render an icon element for a stored icon value.
 */
function dark_neon_get_icon( $icon, $classes = '' ) {
	$class = dark_neon_icon_class( $icon );

	if ( '' === $class ) {
		return '';
	}

	if ( '' !== $classes ) {
		$class .= ' ' . $classes;
	}

	return sprintf( '<i class="%s" aria-hidden="true"></i>', esc_attr( $class ) );
}
