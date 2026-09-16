<?php
/**
 * Navigation walker and menu helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Transient holding every rendered menu, keyed by location and layout.
 */
define( 'DARK_NEON_MENU_STORE_KEY', 'dark_neon_menus' );

/**
 * Renders menu items with a Font Awesome icon and per location markup.
 */
class Dark_Neon_Walker_Nav_Menu extends Walker_Nav_Menu {

	/**
	 * How many pill items have been rendered by this instance.
	 */
	private $pill_index = 0;

	/**
	 * Get the filled pill colour classes, keyed by their stored value.
	 */
	public static function pill_colors() {
		return [
			'pink'   => 'border-warm/35 bg-warm/10 text-warm hover:border-warm/55 hover:bg-warm/20',
			'violet' => 'border-chip-violet/35 bg-chip-violet/10 text-chip-violet hover:border-chip-violet/55 hover:bg-chip-violet/20',
			'amber'  => 'border-chip-amber/35 bg-chip-amber/10 text-chip-amber hover:border-chip-amber/55 hover:bg-chip-amber/20',
			'rose'   => 'border-chip-rose/35 bg-chip-rose/10 text-chip-rose hover:border-chip-rose/55 hover:bg-chip-rose/20',
			'cyan'   => 'border-pop/35 bg-pop/10 text-pop hover:border-pop/55 hover:bg-pop/20',
			'teal'   => 'border-chip-teal/35 bg-chip-teal/10 text-chip-teal hover:border-chip-teal/55 hover:bg-chip-teal/20',
		];
	}

	/**
	 * Get the colour applied to a pill when the editor has not chosen one.
	 */
	private function pill_rotation( $index ) {
		$rotation = [ 'pink', 'violet', 'amber', 'rose' ];

		if ( ! isset( $rotation[ $index ] ) ) {
			return '';
		}

		$colors = self::pill_colors();

		return $colors[ $rotation[ $index ] ];
	}

	/**
	 * Start the element output.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		unset( $depth, $id );

		$layout  = isset( $args->dn_layout ) ? $args->dn_layout : 'inline';
		$classes = empty( $item->classes ) ? [] : (array) $item->classes;
		$active  = in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true );
		$icon    = dark_neon_get_menu_icon( $item->ID );
		$title   = apply_filters( 'the_title', $item->title, $item->ID );
		$url     = ! empty( $item->url ) ? $item->url : '';

		$fill = '';

		if ( 'pill' === $layout ) {
			$colors = self::pill_colors();
			$chosen = dark_neon_get_menu_pill_color( $item->ID );

			if ( isset( $colors[ $chosen ] ) ) {
				$fill = $colors[ $chosen ];
			} elseif ( 'none' !== $chosen ) {
				$fill = $this->pill_rotation( $this->pill_index );
			}

			$this->pill_index++;
		}

		$link_class = $this->link_classes( $layout, $active, $fill );
		$icon_class = $this->icon_classes( $layout );
		$attributes = '';

		if ( ! empty( $item->target ) ) {
			$attributes .= ' target="' . esc_attr( $item->target ) . '"';
		}

		$rel = ! empty( $item->xfn ) ? $item->xfn : '';

		if ( 'friends' === $layout ) {
			$rel = trim( $rel . ' noopener external' );
		}

		if ( '' !== $rel ) {
			$attributes .= ' rel="' . esc_attr( $rel ) . '"';
		}

		if ( $active ) {
			$attributes .= ' aria-current="page"';
		}

		if ( 'stacked' !== $layout ) {
			$output .= '<li class="' . esc_attr( $this->item_classes( $layout ) ) . '">';
		}

		$output .= '<a href="' . esc_url( $url ) . '" class="' . esc_attr( $link_class ) . '"' . $attributes . '>';

		if ( '' !== $icon ) {
			$output .= dark_neon_get_icon( $icon, $icon_class );
		}

		if ( 'friends' === $layout ) {
			$output .= '<span class="truncate">' . esc_html( $title ) . '</span>';
			$output .= '<i class="fa-solid fa-arrow-up-right-from-square ml-auto text-[8px] text-accent" aria-hidden="true"></i>';
		} else {
			$output .= '<span>' . esc_html( $title ) . '</span>';
		}

		$output .= '</a>';
	}

	/**
	 * End the element output.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		unset( $item, $depth );

		$layout = isset( $args->dn_layout ) ? $args->dn_layout : 'inline';

		if ( 'stacked' !== $layout ) {
			$output .= '</li>';
		}
	}

	/**
	 * Get the wrapper classes for a list item.
	 */
	private function item_classes( $layout ) {
		if ( 'pill' === $layout ) {
			return 'shrink-0';
		}

		return '';
	}

	/**
	 * Get the anchor classes for a layout.
	 */
	private function link_classes( $layout, $active, $fill = '' ) {
		switch ( $layout ) {
			case 'stacked':
				return 'relative flex flex-col items-center justify-center gap-1.5 py-3 text-[9px] font-black uppercase tracking-widest transition-colors ' .
					( $active
						? 'text-pop before:absolute before:inset-x-6 before:top-0 before:h-[2px] before:rounded-b before:bg-pop before:shadow-glow'
						: 'text-muted hover:text-accent' );

			case 'pill':
				$pill = 'inline-flex shrink-0 items-center gap-2 rounded-sharp border px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] transition-colors min-h-[44px] md:min-h-0';

				$pill .= '' !== $fill
					? ' ' . $fill
					: ' border-hair bg-panel/60 text-muted hover:border-pop/40 hover:bg-pop/10 hover:text-pop';

				if ( $active ) {
					$pill .= ' ring-1 ring-pop/60 ring-offset-2 ring-offset-surface';
				}

				return $pill;

			case 'sidebar':
				return $active
					? 'relative flex items-center gap-3 rounded-sharp bg-pop/10 px-3 py-2.5 text-[11px] font-black uppercase tracking-[0.12em] text-pop min-h-[44px] md:min-h-0 before:absolute before:left-0 before:top-1/2 before:h-5 before:w-[3px] before:-translate-y-1/2 before:rounded-r before:bg-pop before:shadow-glow'
					: 'flex items-center gap-3 rounded-sharp px-3 py-2.5 text-[11px] font-black uppercase tracking-[0.12em] text-accent transition-colors hover:bg-panel hover:text-bright [&>i]:text-muted [&:hover>i]:text-pop min-h-[44px] md:min-h-0';

			case 'friends':
				return 'flex items-center gap-3 rounded-sharp px-3 py-2 text-[11px] text-accent transition-colors hover:bg-panel hover:text-bright [&>i:first-child]:text-muted [&:hover>i:first-child]:text-pop min-h-[44px] md:min-h-0';

			case 'footer':
				return 'inline-flex items-center min-h-[32px] rounded-sharp border border-hair bg-panel px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:border-pop/40 hover:bg-pop/10 hover:text-pop';

			case 'inline':
			default:
				return $active
					? 'inline-flex items-center gap-2 rounded-sharp border border-pop/40 bg-pop/10 px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-pop'
					: 'inline-flex items-center gap-2 rounded-sharp border border-transparent px-3 py-2 text-[11px] font-black uppercase tracking-[0.12em] text-muted transition-colors hover:border-hair hover:bg-panel hover:text-bright';
		}
	}

	/**
	 * Get the icon classes for a layout.
	 */
	private function icon_classes( $layout ) {
		switch ( $layout ) {
			case 'stacked':
				return 'text-[14px]';

			case 'sidebar':
				return 'w-4 text-[11px]';

			case 'friends':
				return 'w-4 text-[13px]';

			case 'footer':
				return 'mr-1.5 text-[9px]';

			default:
				return 'text-[9px]';
		}
	}
}

/**
 * Render one of the theme's menus.
 */
function dark_neon_nav_menu( $location, $args = [] ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}

	$defaults = [
		'theme_location' => $location,
		'container'      => false,
		'depth'          => 1,
		'echo'           => true,
		'fallback_cb'    => false,
		'walker'         => new Dark_Neon_Walker_Nav_Menu(),
		'dn_layout'      => 'inline',
	];

	$args         = wp_parse_args( $args, $defaults );
	$echo         = ! empty( $args['echo'] );
	$args['echo'] = false;

	$shared  = dark_neon_nav_menu_cache( $location, $args );
	$context = dark_neon_nav_menu_context();

	$shared_answers = is_array( $shared ) && ! dark_neon_nav_menu_is_current( $shared['targets'] );

	if ( $shared_answers ) {
		if ( $echo ) {
			echo $shared['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the walker, which escapes as it goes.
		}

		return $shared['html'];
	}

	if ( '' !== $context ) {
		$view = dark_neon_nav_menu_cache( $location, $args, null, $context );

		if ( is_array( $view ) ) {
			if ( $echo ) {
				echo $view['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the walker, which escapes as it goes.
			}

			return $view['html'];
		}
	}

	$targets = [
		'objects'  => [],
		'urls'     => [],
		'archives' => [],
	];

	$current = false;

	$collect = static function ( $items ) use ( &$targets, &$current ) {
		foreach ( (array) $items as $item ) {
			if ( ! empty( $item->current ) || ! empty( $item->current_item_ancestor ) || ! empty( $item->current_item_parent ) ) {
				$current = true;
			}

			if ( isset( $item->type ) && 'custom' === $item->type ) {
				$targets['urls'][] = dark_neon_nav_menu_url( isset( $item->url ) ? $item->url : '' );

				continue;
			}

			if ( isset( $item->type ) && 'post_type_archive' === $item->type ) {
				$targets['archives'][] = isset( $item->object ) ? (string) $item->object : '';

				continue;
			}

			if ( ! empty( $item->object_id ) ) {
				$targets['objects'][] = (int) $item->object_id;
			}
		}

		return $items;
	};

	add_filter( 'wp_nav_menu_objects', $collect, 99 );

	$html = wp_nav_menu( $args );

	remove_filter( 'wp_nav_menu_objects', $collect, 99 );

	$html = is_string( $html ) ? $html : '';

	$targets['objects']  = array_values( array_unique( $targets['objects'] ) );
	$targets['urls']     = array_values( array_unique( array_filter( $targets['urls'] ) ) );
	$targets['archives'] = array_values( array_unique( array_filter( $targets['archives'] ) ) );

	$store = [
		'html'    => $html,
		'targets' => $targets,
	];

	if ( ! $current ) {
		dark_neon_nav_menu_cache( $location, $args, $store );
	} elseif ( '' !== dark_neon_nav_menu_context() ) {
		dark_neon_nav_menu_cache( $location, $args, $store, dark_neon_nav_menu_context() );
	}

	if ( $echo ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by the walker, which escapes as it goes.
	}

	return $html;
}

/**
 * Normalise a URL for comparison against the address being requested.
 */
function dark_neon_nav_menu_url( $url ) {
	$url = (string) strtok( (string) $url, '#' );

	if ( '' === $url ) {
		return '';
	}

	return untrailingslashit( strtolower( set_url_scheme( $url ) ) );
}

/**
 * Get the address being requested, in the form the menu targets are stored in.
 */
function dark_neon_nav_menu_current_url() {
	static $url = null;

	if ( null !== $url ) {
		return $url;
	}

	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$path = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$url  = dark_neon_nav_menu_url( 'http://' . $host . $path );

	return $url;
}

/**
 * Whether a stored menu links to whatever this request is showing.
 */
function dark_neon_nav_menu_is_current( $targets ) {
	$objects  = isset( $targets['objects'] ) ? (array) $targets['objects'] : [];
	$urls     = isset( $targets['urls'] ) ? (array) $targets['urls'] : [];
	$archives = isset( $targets['archives'] ) ? (array) $targets['archives'] : [];
	$queried  = get_queried_object_id();

	if ( $queried && in_array( (int) $queried, array_map( 'intval', $objects ), true ) ) {
		return true;
	}

	if ( $archives && is_post_type_archive( $archives ) ) {
		return true;
	}

	if ( ! $urls ) {
		return false;
	}

	if ( ( is_front_page() || is_home() ) && in_array( dark_neon_nav_menu_url( home_url( '/' ) ), $urls, true ) ) {
		return true;
	}

	return in_array( dark_neon_nav_menu_current_url(), $urls, true );
}

/**
 * Read or write the stored copy of one rendered menu.
 */
function dark_neon_nav_menu_cache( $location, $args, $store = null, $context = '' ) {
	/**
	 * Filters whether rendered menus are stored between requests.
	 */
	if ( ! apply_filters( 'dark_neon_cache_nav_menus', true, $location ) ) {
		return null;
	}

	if ( is_user_logged_in() || is_customize_preview() ) {
		return null;
	}

	$layout = isset( $args['dn_layout'] ) ? $args['dn_layout'] : 'inline';
	$key    = md5(
		implode(
			'|',
			[
				$location,
				$layout,
				(string) $args['depth'],
				get_locale(),
				(string) $context,
				(string) dark_neon_nav_menu_version(),
			]
		)
	);

	$menus = dark_neon_nav_menu_store( null, $context );

	if ( null === $store ) {
		$stored = isset( $menus[ $key ] ) ? $menus[ $key ] : null;

		return is_array( $stored ) && isset( $stored['html'], $stored['targets'] ) ? $stored : null;
	}

	dark_neon_nav_menu_store( [ $key => $store ], $context );

	return $store;
}

/**
 * Read, and optionally extend, the stored menus for this request.
 */
function dark_neon_nav_menu_store( $add = null, $context = '' ) {
	static $stores = [];
	static $dirty  = [];

	$context = (string) $context;

	if ( null === $add && 'dirty' === $context ) {
		return $dirty;
	}

	if ( ! isset( $stores[ $context ] ) ) {
		$stored = '' === $context
			? get_transient( DARK_NEON_MENU_STORE_KEY )
			: wp_cache_get( dark_neon_nav_menu_store_key( $context ), 'dark_neon' );

		$stores[ $context ] = is_array( $stored ) ? $stored : [];
	}

	if ( is_array( $add ) && $add ) {
		$stores[ $context ] = $add + $stores[ $context ];

		if ( empty( $dirty ) ) {
			add_action( 'shutdown', 'dark_neon_persist_nav_menus', 20 );
		}

		$dirty[ $context ] = true;
	}

	return $stores[ $context ];
}

/**
 * Get the name one store lives under.
 */
function dark_neon_nav_menu_store_key( $context ) {
	$context = (string) $context;

	if ( '' === $context ) {
		return DARK_NEON_MENU_STORE_KEY;
	}

	return DARK_NEON_MENU_STORE_KEY . '_' . md5( $context . '|' . dark_neon_nav_menu_version() );
}

/**
 * Write the stored menus once, after the response has been sent.
 */
function dark_neon_persist_nav_menus() {
	foreach ( array_keys( dark_neon_nav_menu_store( null, 'dirty' ) ) as $context ) {
		$menus = dark_neon_nav_menu_store( null, $context );

		if ( ! $menus ) {
			continue;
		}

		$keep = max(
			14,
			(int) apply_filters( 'dark_neon_menu_store_size', count( (array) get_registered_nav_menus() ) * 2 )
		);

		$menus = array_slice( $menus, -$keep, null, true );

		if ( '' === $context ) {
			set_transient( DARK_NEON_MENU_STORE_KEY, $menus, DAY_IN_SECONDS );

			continue;
		}

		wp_cache_set( dark_neon_nav_menu_store_key( $context ), $menus, 'dark_neon', HOUR_IN_SECONDS );
	}
}

/**
 * Name the view a context-sensitive menu copy belongs to.
 */
function dark_neon_nav_menu_context() {
	static $context = null;

	if ( null !== $context ) {
		return $context;
	}

	if ( is_front_page() || is_home() ) {
		$context = 'home';

		return $context;
	}

	$queried = get_queried_object_id();
	$context = $queried && ( is_category() || is_tag() || is_singular() || is_tax() )
		? 'obj' . absint( $queried )
		: '';

	return $context;
}

/**
 * Get the version the stored menus are keyed by.
 */
function dark_neon_nav_menu_version() {
	return absint( get_option( 'dark_neon_menu_version', 1 ) );
}

/**
 * Delete every stored menu.
 */
function dark_neon_flush_nav_menus() {
	delete_transient( DARK_NEON_MENU_STORE_KEY );

	update_option( 'dark_neon_menu_version', dark_neon_nav_menu_version() + 1, false );
}
add_action( 'wp_update_nav_menu', 'dark_neon_flush_nav_menus' );
add_action( 'wp_delete_nav_menu', 'dark_neon_flush_nav_menus' );
add_action( 'wp_update_nav_menu_item', 'dark_neon_flush_nav_menus' );
add_action( 'customize_save_after', 'dark_neon_flush_nav_menus' );
add_action( 'after_switch_theme', 'dark_neon_flush_nav_menus' );
add_action( 'update_option_theme_mods_' . get_option( 'stylesheet' ), 'dark_neon_flush_nav_menus' );

/**
 * Flush the stored menus when a page a menu might link to is renamed.
 */
function dark_neon_flush_menus_on_title( $post_id, $after, $before ) {
	unset( $post_id );

	if ( $after instanceof WP_Post && $before instanceof WP_Post && $after->post_title !== $before->post_title ) {
		dark_neon_flush_nav_menus();
	}
}
add_action( 'post_updated', 'dark_neon_flush_menus_on_title', 10, 3 );

/**
 * Hold a term's name before it is written, for the comparison after.
 */
function dark_neon_note_term_name( $term_id, $taxonomy ) {
	$term = get_term( absint( $term_id ), $taxonomy );

	dark_neon_stored_term_name( absint( $term_id ), $term instanceof WP_Term ? $term->name : '' );
}
add_action( 'edit_terms', 'dark_neon_note_term_name', 10, 2 );

/**
 * Read or write the noted term names for this request.
 */
function dark_neon_stored_term_name( $term_id, $name = null ) {
	static $names = [];

	if ( null !== $name ) {
		$names[ $term_id ] = $name;
	}

	return isset( $names[ $term_id ] ) ? $names[ $term_id ] : null;
}

/**
 * Flush the stored menus when a term a menu might link to is renamed.
 */
function dark_neon_flush_menus_on_term( $term_id, $tt_id, $taxonomy ) {
	unset( $tt_id );

	$before = dark_neon_stored_term_name( absint( $term_id ) );
	$term   = get_term( absint( $term_id ), $taxonomy );

	if ( null === $before || ! $term instanceof WP_Term || $term->name === $before ) {
		return;
	}

	dark_neon_flush_nav_menus();
}
add_action( 'edited_term', 'dark_neon_flush_menus_on_term', 10, 3 );
