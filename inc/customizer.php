<?php
/**
 * Customizer settings.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitise the site mode value.
 */
function dark_neon_sanitize_mode( $value ) {
	return 'video' === $value ? 'video' : 'gallery';
}

/**
 * Sanitise a checkbox value down to a plain boolean.
 */
function dark_neon_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitise a sponsor choice down to the ID of a real sponsor, or zero.
 */
function dark_neon_sanitize_sponsor_id( $value ) {
	$sponsor_id = absint( $value );

	if ( ! $sponsor_id ) {
		return 0;
	}

	$sponsor = get_post( $sponsor_id );

	if ( ! $sponsor instanceof WP_Post || DARK_NEON_SPONSOR_TYPE !== $sponsor->post_type || 'publish' !== $sponsor->post_status ) {
		return 0;
	}

	return $sponsor_id;
}

/**
 * Sanitise the sponsor scope value.
 */
function dark_neon_sanitize_sponsor_scope( $value ) {
	$allowed = [ 'both', 'home', 'archives' ];

	return in_array( $value, $allowed, true ) ? $value : 'both';
}

/**
 * Sanitise the sponsor size value.
 */
function dark_neon_sanitize_sponsor_size( $value ) {
	return 'small' === $value ? 'small' : 'large';
}

/**
 * Sanitise the sponsor placement value.
 */
function dark_neon_sanitize_sponsor_position( $value ) {
	$allowed = [ 'interval', 'end', 'after' ];

	return in_array( $value, $allowed, true ) ? $value : 'end';
}

/**
 * Sanitise a positive integer within a sensible sponsor interval range.
 */
function dark_neon_sanitize_interval( $value ) {
	$value = absint( $value );

	if ( $value < 1 ) {
		return 4;
	}

	return min( $value, 24 );
}

/**
 * Add one setting and its control in a single step.
 */
function dark_neon_add_control( $wp_customize, $setting_id, $setting, $control ) {
	$wp_customize->add_setting(
		$setting_id,
		array_merge( [ 'transport' => 'refresh' ], $setting )
	);

	$wp_customize->add_control( $setting_id, $control );
}

/**
 * Register the controls one sponsor spot needs.
 */
function dark_neon_add_sponsor_controls( $wp_customize, $slot, $priority ) {
	$section  = isset( $slot['section'] ) ? $slot['section'] : 'dark_neon_sponsor_section';
	$prefix   = $slot['prefix'];
	$sponsors = [ 0 => esc_html__( '- None -', 'dark-neon' ) ] + dark_neon_sponsor_options();

	dark_neon_add_control(
		$wp_customize,
		$prefix . 'enable',
		[
			'default'           => $slot['enable'],
			'sanitize_callback' => 'dark_neon_sanitize_checkbox',
		],
		[
			'label'    => sprintf( __( '%1$s - %2$s', 'dark-neon' ), $slot['label'], $slot['enable_label'] ),
			'section'  => $section,
			'type'     => 'checkbox',
			'priority' => $priority,
		]
	);

	dark_neon_add_control(
		$wp_customize,
		$prefix . 'id',
		[
			'default'           => 0,
			'sanitize_callback' => 'dark_neon_sanitize_sponsor_id',
		],
		[
			'label'    => sprintf( __( '%s - sponsor', 'dark-neon' ), $slot['label'] ),
			'section'  => $section,
			'type'     => 'select',
			'choices'  => $sponsors,
			'priority' => $priority + 1,
		]
	);

	dark_neon_add_control(
		$wp_customize,
		$prefix . 'size',
		[
			'default'           => $slot['size'],
			'sanitize_callback' => 'dark_neon_sanitize_sponsor_size',
		],
		[
			'label'    => sprintf( __( '%s - size', 'dark-neon' ), $slot['label'] ),
			'section'  => 'dark_neon_sponsor_size_section',
			'type'     => 'radio',
			'choices'  => [
				'large' => esc_html__( 'Large - badge and copy opposite the button', 'dark-neon' ),
				'small' => esc_html__( 'Small - compact row', 'dark-neon' ),
			],
			'priority' => $priority + 2,
		]
	);

	if ( $slot['scope'] ) {
		dark_neon_add_control(
			$wp_customize,
			$prefix . 'scope',
			[
				'default'           => 'both',
				'sanitize_callback' => 'dark_neon_sanitize_sponsor_scope',
			],
			[
				'label'       => sprintf( __( '%s - show on', 'dark-neon' ), $slot['label'] ),
				'description' => esc_html__( 'Archives covers category, tag, date, author and search views.', 'dark-neon' ),
				'section'     => $section,
				'type'        => 'radio',
				'choices'     => [
					'both'     => esc_html__( 'Home and archives', 'dark-neon' ),
					'home'     => esc_html__( 'Home only', 'dark-neon' ),
					'archives' => esc_html__( 'Archives only', 'dark-neon' ),
				],
				'priority'    => $priority + 3,
			]
		);

		dark_neon_add_control(
			$wp_customize,
			$prefix . 'paged_home',
			[
				'default'           => true,
				'sanitize_callback' => 'dark_neon_sanitize_checkbox',
			],
			[
				'label'       => sprintf( __( '%s - keep on paginated home pages', 'dark-neon' ), $slot['label'] ),
				'description' => esc_html__( 'Unchecked, the block shows on page 1 of the home feed only.', 'dark-neon' ),
				'section'     => $section,
				'type'        => 'checkbox',
				'priority'    => $priority + 6,
			]
		);

		dark_neon_add_control(
			$wp_customize,
			$prefix . 'paged_archive',
			[
				'default'           => true,
				'sanitize_callback' => 'dark_neon_sanitize_checkbox',
			],
			[
				'label'       => sprintf( __( '%s - keep on paginated archive pages', 'dark-neon' ), $slot['label'] ),
				'description' => esc_html__( 'Unchecked, the block shows on page 1 of each archive only.', 'dark-neon' ),
				'section'     => $section,
				'type'        => 'checkbox',
				'priority'    => $priority + 7,
			]
		);
	}

	if ( ! $slot['placement'] ) {
		return;
	}

	dark_neon_add_control(
		$wp_customize,
		$prefix . 'position',
		[
			'default'           => 'end',
			'sanitize_callback' => 'dark_neon_sanitize_sponsor_position',
		],
		[
			'label'       => sprintf( __( '%s - placement', 'dark-neon' ), $slot['label'] ),
			'description' => esc_html__( 'Placing the block between rows splits the grid, which leaves a gap in the last row of each run unless the card count divides evenly at every screen width.', 'dark-neon' ),
			'section'     => $section,
			'type'        => 'radio',
			'choices'     => [
				'end'      => esc_html__( 'End of the feed, above pagination', 'dark-neon' ),
				'after'    => esc_html__( 'End of the feed, below pagination', 'dark-neon' ),
				'interval' => esc_html__( 'Between rows of cards', 'dark-neon' ),
			],
			'priority'    => $priority + 4,
		]
	);

	dark_neon_add_control(
		$wp_customize,
		$prefix . 'interval',
		[
			'default'           => 4,
			'sanitize_callback' => 'dark_neon_sanitize_interval',
		],
		[
			'label'       => sprintf( __( '%s - show after every N cards', 'dark-neon' ), $slot['label'] ),
			'description' => esc_html__( 'Only used by the between-rows placement. Set it to the number of columns in your grid so the block lands at the end of a row.', 'dark-neon' ),
			'section'     => $section,
			'type'        => 'number',
			'input_attrs' => [
				'min'  => 1,
				'max'  => 24,
				'step' => 1,
			],
			'priority'    => $priority + 5,
		]
	);
}

/**
 * Register Customizer panels, sections, settings and controls.
 */
function dark_neon_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'dark_neon_panel',
		[
			'title'       => esc_html__( 'Dark Neon', 'dark-neon' ),
			'priority'    => 30,
			'description' => esc_html__( 'Every setting the theme adds, in one place.', 'dark-neon' ),
		]
	);

	$wp_customize->add_section(
		'dark_neon_mode_section',
		[
			'title'       => esc_html__( 'Site Mode', 'dark-neon' ),
			'panel'       => 'dark_neon_panel',
			'priority'    => 10,
			'description' => esc_html__( 'Switches the whole site between photo galleries and video. Cards, archives, single posts and the categories page all follow this setting.', 'dark-neon' ),
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_mode',
		[
			'default'           => 'gallery',
			'sanitize_callback' => 'dark_neon_sanitize_mode',
		],
		[
			'label'   => esc_html__( 'Mode', 'dark-neon' ),
			'section' => 'dark_neon_mode_section',
			'type'    => 'radio',
			'choices' => [
				'gallery' => esc_html__( 'Gallery - portrait photo sets', 'dark-neon' ),
				'video'   => esc_html__( 'Video - widescreen player', 'dark-neon' ),
			],
		]
	);

	$wp_customize->add_section(
		'dark_neon_hero_section',
		[
			'title'    => esc_html__( 'Home Hero', 'dark-neon' ),
			'panel'    => 'dark_neon_panel',
			'priority' => 15,
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_comments',
		[
			'default'           => true,
			'sanitize_callback' => 'dark_neon_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Enable comments', 'dark-neon' ),
			'description' => esc_html__( 'Off closes comments across the site and stops the comment scripts and REST route from loading. Existing comments stay in the database.', 'dark-neon' ),
			'section'     => 'dark_neon_mode_section',
			'type'        => 'checkbox',
			'priority'    => 20,
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_home_hero',
		[
			'default'           => true,
			'sanitize_callback' => 'dark_neon_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Show home hero', 'dark-neon' ),
			'description' => esc_html__( 'The status line, large title and tagline above the home feed.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'checkbox',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_hero_paged',
		[
			'default'           => true,
			'sanitize_callback' => 'dark_neon_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Show on paginated pages', 'dark-neon' ),
			'description' => esc_html__( 'Uncheck to show the hero on the first page only, so pages 2 and up open straight onto the cards.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'checkbox',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_hero_title_lead',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Title - plain word', 'dark-neon' ),
			'description' => esc_html__( 'First half of the hero title, shown in white. Leave both title fields empty to split the site name on its first space.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'text',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_hero_title_accent',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Title - gradient word', 'dark-neon' ),
			'description' => esc_html__( 'Second half of the hero title, shown in the cyan to pink gradient.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'text',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_hero_blurb',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Hero description', 'dark-neon' ),
			'description' => esc_html__( 'Line under the hero title. Leave it empty to reuse the site tagline, which is also what sits beside the logo.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'text',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_hero_status',
		[
			'default'           => esc_html__( 'Live index', 'dark-neon' ),
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Status line', 'dark-neon' ),
			'description' => esc_html__( 'Small cyan line above the title. Leave it empty to drop the text.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'text',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_hero_pages',
		[
			'default'           => true,
			'sanitize_callback' => 'dark_neon_sanitize_checkbox',
		],
		[
			'label'       => esc_html__( 'Show page counter', 'dark-neon' ),
			'description' => esc_html__( 'Appends "Page 1 of 3" to the status line. Hidden automatically when there is only one page.', 'dark-neon' ),
			'section'     => 'dark_neon_hero_section',
			'type'        => 'checkbox',
		]
	);

	$wp_customize->add_section(
		'dark_neon_headings_section',
		[
			'title'    => esc_html__( 'Headings and Footer', 'dark-neon' ),
			'panel'    => 'dark_neon_panel',
			'priority' => 20,
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_home_heading',
		[
			'default'           => esc_html__( 'Recommended', 'dark-neon' ),
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Home feed heading', 'dark-neon' ),
			'description' => esc_html__( 'Shown above the cards on the home page. Leave it empty to drop the heading.', 'dark-neon' ),
			'section'     => 'dark_neon_headings_section',
			'type'        => 'text',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_archive_heading',
		[
			'default'           => esc_html__( 'Posts', 'dark-neon' ),
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'       => esc_html__( 'Archive feed heading', 'dark-neon' ),
			'description' => esc_html__( 'Shown above the cards on date and author archives. Leave it empty to drop the heading.', 'dark-neon' ),
			'section'     => 'dark_neon_headings_section',
			'type'        => 'text',
		]
	);

	dark_neon_add_control(
		$wp_customize,
		'dark_neon_footer_text',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		],
		[
			'label'   => esc_html__( 'Footer line', 'dark-neon' ),
			'section' => 'dark_neon_headings_section',
			'type'    => 'text',
		]
	);

	$wp_customize->add_section(
		'dark_neon_sponsor_section',
		[
			'title'       => esc_html__( 'Sponsors - Feed', 'dark-neon' ),
			'panel'       => 'dark_neon_panel',
			'priority'    => 30,
			'description' => esc_html__( 'The two blocks that run with the card grid on the home page and on archives. Each slot runs one of the sponsors written under Sponsors in the admin menu.', 'dark-neon' ),
		]
	);

	$wp_customize->add_section(
		'dark_neon_sponsor_single_section',
		[
			'title'       => esc_html__( 'Sponsors - Single Post', 'dark-neon' ),
			'panel'       => 'dark_neon_panel',
			'priority'    => 31,
			'description' => esc_html__( 'The two blocks on a single post. A post can name a different sponsor for either slot from its own editor screen.', 'dark-neon' ),
		]
	);

	$wp_customize->add_section(
		'dark_neon_sponsor_size_section',
		[
			'title'       => esc_html__( 'Sponsors - Sizes', 'dark-neon' ),
			'panel'       => 'dark_neon_panel',
			'priority'    => 32,
			'description' => esc_html__( 'Layout for each of the four sponsor slots. Large puts the badge and copy opposite the button; small keeps it to a single compact row.', 'dark-neon' ),
		]
	);

	$priority = 10;

	foreach ( dark_neon_sponsor_slots() as $slot ) {
		dark_neon_add_sponsor_controls( $wp_customize, $slot, $priority );

		$priority += 10;
	}
}
add_action( 'customize_register', 'dark_neon_customize_register' );
