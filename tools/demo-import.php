<?php
/**
 * Dark Neon demo content importer.
 *
 * Usage:
 *
 *   php demo-import.php --posts=20 --images=4 --mode=gallery
 *   php demo-import.php --reset --yes
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 403 );
	exit( "This importer runs from the command line only.\n" );
}

define( 'DARK_NEON_DEMO', '1' );
define( 'DARK_NEON_DEMO_FLAG', '_dark_neon_demo' );

/**
 * Print a line to stdout.
 */
function dark_neon_demo_say( $message ) {
	fwrite( STDOUT, $message . "\n" );
}

/**
 * Print a line to stderr and stop.
 */
function dark_neon_demo_fail( $message ) {
	fwrite( STDERR, 'Error: ' . $message . "\n" );
	exit( 1 );
}

/**
 * Parse key=value and flag arguments into an options array.
 */
function dark_neon_demo_parse_args( $arguments ) {
	$options = [];

	foreach ( $arguments as $argument ) {
		$argument = (string) $argument;

		if ( 0 === strpos( $argument, '--' ) ) {
			$argument = substr( $argument, 2 );
		}

		if ( '' === $argument ) {
			continue;
		}

		$position = strpos( $argument, '=' );

		if ( false === $position ) {
			$options[ $argument ] = true;

			continue;
		}

		$options[ substr( $argument, 0, $position ) ] = substr( $argument, $position + 1 );
	}

	return $options;
}

/**
 * Read one option, falling back to a default.
 */
function dark_neon_demo_option( $options, $key, $default = null ) {
	return array_key_exists( $key, $options ) ? $options[ $key ] : $default;
}

/**
 * Read one option as a boolean, accepting --flag, --flag=0 and --flag=no.
 */
function dark_neon_demo_flag( $options, $key, $default = false ) {
	if ( ! array_key_exists( $key, $options ) ) {
		return $default;
	}

	$value = $options[ $key ];

	if ( true === $value ) {
		return true;
	}

	return ! in_array( strtolower( (string) $value ), [ '0', 'no', 'false', 'off', '' ], true );
}

/**
 * Print the usage text.
 */
function dark_neon_demo_usage() {
	dark_neon_demo_say(
		"Dark Neon demo importer\n"
		. "\n"
		. "  Run directly with php, or through wp eval-file. Under wp eval-file drop\n"
		. "  the leading dashes, since WP-CLI claims anything starting with one:\n"
		. "    wp eval-file .../demo-import.php posts=12 images=2 videos=0\n"
		. "\n"
		. "  --wp=PATH          Directory holding wp-load.php, when auto-detection fails.\n"
		. "                     Ignored under wp eval-file, which has already loaded it.\n"
		. "  --posts=N          Number of posts to create. Default 35, maximum 35.\n"
		. "  --images=N         Gallery images attached to each post. Default 6, 0 disables.\n"
		. "  --mode=MODE        video (default) or gallery. Sets the Customizer mode and\n"
		. "                     decides whether the player or the gallery leads each post.\n"
		. "  --videos=0         Skip the video downloads. Posts keep a written duration so\n"
		. "                     the card badges still render.\n"
		. "  --video-url=URL    Source clip copied onto every post. By default a short\n"
		. "                     list of public sample files is tried in turn.\n"
		. "  --video-file=PATH  Use a local clip instead of downloading one.\n"
		. "  --comments=0       Skip the generated comment threads.\n"
		. "  --logo=0           Skip the generated site logo.\n"
		. "  --skip-options     Leave blog name, permalinks and reading options alone.\n"
		. "  --clean-defaults   Delete the stock Hello World post and Sample Page.\n"
		. "  --activate-theme   Switch to Dark Neon before importing.\n"
		. "  --reset            Delete previously imported demo content first.\n"
		. "  --reset-only       Delete previously imported demo content and stop.\n"
		. "  --yes              Do not ask for confirmation before deleting.\n"
		. "  --delay=MS         Pause between media downloads. Default 0.\n"
		. "  --help             Show this text.\n"
	);
}

$dark_neon_demo_argv = isset( $args ) && is_array( $args )
	? $args
	: array_slice( isset( $GLOBALS['argv'] ) ? (array) $GLOBALS['argv'] : [], 1 );

$dark_neon_demo_options = dark_neon_demo_parse_args( $dark_neon_demo_argv );

if ( dark_neon_demo_flag( $dark_neon_demo_options, 'help' ) ) {
	dark_neon_demo_usage();
	exit( 0 );
}

function dark_neon_demo_find_wp_load( $directory ) {
	$directory = rtrim( $directory, '/' );

	for ( $depth = 0; $depth < 12; $depth++ ) {
		if ( file_exists( $directory . '/wp-load.php' ) ) {
			return $directory . '/wp-load.php';
		}

		$parent = dirname( $directory );

		if ( $parent === $directory ) {
			break;
		}

		$directory = $parent;
	}

	return '';
}

if ( ! defined( 'ABSPATH' ) ) {
	$dark_neon_demo_wp = (string) dark_neon_demo_option( $dark_neon_demo_options, 'wp', '' );

	if ( '' !== $dark_neon_demo_wp ) {
		$dark_neon_demo_load = rtrim( $dark_neon_demo_wp, '/' ) . '/wp-load.php';
	} else {
		$dark_neon_demo_load = dark_neon_demo_find_wp_load( __DIR__ );
	}

	if ( '' === $dark_neon_demo_load || ! file_exists( $dark_neon_demo_load ) ) {
		dark_neon_demo_fail( 'Could not find wp-load.php. Pass --wp=/path/to/wordpress.' );
	}

	define( 'WP_USE_THEMES', false );

	require_once $dark_neon_demo_load;
}

require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once __DIR__ . '/demo-content.php';

/**
 * Get the administrator the imported content is attributed to.
 */
function dark_neon_demo_author() {
	$administrators = get_users(
		[
			'role'    => 'administrator',
			'orderby' => 'ID',
			'order'   => 'ASC',
			'number'  => 1,
			'fields'  => 'ID',
		]
	);

	if ( $administrators ) {
		return (int) $administrators[0];
	}

	$any = get_users(
		[
			'orderby' => 'ID',
			'order'   => 'ASC',
			'number'  => 1,
			'fields'  => 'ID',
		]
	);

	return $any ? (int) $any[0] : 0;
}

/**
 * Ask for confirmation on the terminal.
 */
function dark_neon_demo_confirm( $question ) {
	fwrite( STDOUT, $question . ' [y/N] ' );

	$answer = trim( (string) fgets( STDIN ) );

	return in_array( strtolower( $answer ), [ 'y', 'yes' ], true );
}

/**
 * Download a URL to a temporary file, retrying on failure.
 */
function dark_neon_demo_download( $url, $attempts = 3 ) {
	$error = null;

	for ( $attempt = 1; $attempt <= $attempts; $attempt++ ) {
		$path = download_url( $url, 120 );

		if ( ! is_wp_error( $path ) ) {
			return $path;
		}

		$error = new WP_Error(
			$path->get_error_code(),
			sprintf( '%s (%s)', $path->get_error_message(), $url )
		);

		if ( $attempt < $attempts ) {
			sleep( $attempt );
		}
	}

	return $error;
}

/**
 * Sideload one remote file and attach it to a post.
 */
function dark_neon_demo_sideload( $url, $parent_id, $fields = [] ) {
	$temporary = dark_neon_demo_download( $url );

	if ( is_wp_error( $temporary ) ) {
		dark_neon_demo_say( '  ! download failed: ' . $url . ' (' . $temporary->get_error_message() . ')' );

		return 0;
	}

	return dark_neon_demo_attach_file( $temporary, $url, $parent_id, $fields );
}

/**
 * Turn a local file into an attachment, consuming the file.
 */
function dark_neon_demo_attach_file( $path, $source, $parent_id, $fields = [] ) {
	$name = (string) basename( (string) wp_parse_url( $source, PHP_URL_PATH ) );

	if ( ! empty( $fields['filename'] ) ) {
		$extension = pathinfo( $name, PATHINFO_EXTENSION );
		$name      = $fields['filename'] . ( '' !== $extension ? '.' . $extension : '' );
	}

	if ( '' === $name || false === strpos( $name, '.' ) ) {
		$name = 'dark-neon-demo.jpg';
	}

	$file = [
		'name'     => $name,
		'tmp_name' => $path,
	];

	$post_data = [ 'menu_order' => isset( $fields['order'] ) ? (int) $fields['order'] : 0 ];

	if ( ! empty( $fields['title'] ) ) {
		$post_data['post_title'] = $fields['title'];
	}

	if ( ! empty( $fields['caption'] ) ) {
		$post_data['post_excerpt'] = $fields['caption'];
	}

	if ( ! empty( $fields['description'] ) ) {
		$post_data['post_content'] = $fields['description'];
	}

	$attachment_id = media_handle_sideload( $file, absint( $parent_id ), null, $post_data );

	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $path ) ) {
			wp_delete_file( $path );
		}

		dark_neon_demo_say( '  ! attachment failed: ' . $attachment_id->get_error_message() );

		return 0;
	}

	if ( isset( $fields['alt'] ) ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $fields['alt'] );
	}

	update_post_meta( $attachment_id, DARK_NEON_DEMO_FLAG, 1 );

	return (int) $attachment_id;
}

/**
 * Drop the scheme from a URL, keeping the host.
 */
function dark_neon_demo_scheme_free( $url ) {
	$url = (string) $url;

	if ( 0 === strpos( $url, 'https://' ) ) {
		return substr( $url, 6 );
	}

	if ( 0 === strpos( $url, 'http://' ) ) {
		return substr( $url, 5 );
	}

	return $url;
}

/**
 * Build a picsum.photos URL for a deterministic seed.
 */
function dark_neon_demo_photo_url( $seed, $width, $height ) {
	return sprintf(
		'https://picsum.photos/seed/%s/%d/%d.jpg',
		rawurlencode( $seed ),
		absint( $width ),
		absint( $height )
	);
}

/**
 * Delete everything a previous run of this importer created.
 */
function dark_neon_demo_reset() {
	$counts = [
		'posts'       => 0,
		'attachments' => 0,
		'terms'       => 0,
		'menus'       => 0,
	];

	$marker = [
		[
			'key'     => DARK_NEON_DEMO_FLAG,
			'compare' => 'EXISTS',
		],
	];

	$ids  = [];
	$page = 1;

	do {
		$batch = get_posts(
			[
				'post_type'              => [ 'post', 'page', 'attachment' ],
				'post_status'            => 'any',
				'posts_per_page'         => 500,
				'paged'                  => $page,
				'fields'                 => 'ids',
				'meta_query'             => $marker,
				'no_found_rows'          => true,
				'update_post_meta_cache' => false,
				'update_post_term_cache' => false,
			]
		);

		$ids = array_merge( $ids, array_map( 'absint', (array) $batch ) );

		$page++;
	} while ( count( $batch ) === 500 );

	$logo = absint( get_theme_mod( 'custom_logo', 0 ) );

	$types = [];
	$files = [];
	$rest  = [];

	foreach ( array_chunk( $ids, 200 ) as $chunk ) {
		_prime_post_caches( $chunk, false, false );

		foreach ( $chunk as $id ) {
			$type = get_post_type( $id );

			if ( ! $type ) {
				continue;
			}

			$types[ $id ] = $type;

			if ( 'attachment' === $type ) {
				$files[] = $id;

				continue;
			}

			$rest[] = $id;
		}
	}

	$ids = array_merge( $files, $rest );

	foreach ( $ids as $id ) {
		$type = isset( $types[ $id ] ) ? $types[ $id ] : get_post_type( $id );

		if ( ! $type || ! wp_delete_post( $id, true ) ) {
			continue;
		}

		if ( 'attachment' === $type ) {
			$counts['attachments']++;

			continue;
		}

		$counts['posts']++;
	}

	foreach ( [ 'category', 'post_tag', 'nav_menu' ] as $taxonomy ) {
		$terms = get_terms(
			[
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'meta_query' => $marker,
				'fields'     => 'ids',
			]
		);

		if ( is_wp_error( $terms ) ) {
			continue;
		}

		foreach ( $terms as $term_id ) {
			if ( 'nav_menu' === $taxonomy ) {
				wp_delete_nav_menu( $term_id );

				$counts['menus']++;

				continue;
			}

			wp_delete_term( $term_id, $taxonomy );

			$counts['terms']++;
		}
	}

	foreach ( array_keys( dark_neon_demo_theme_mods() ) as $mod ) {
		remove_theme_mod( $mod );
	}

	if ( $logo && ! get_post( $logo ) ) {
		remove_theme_mod( 'custom_logo' );
	}

	$locations = (array) get_theme_mod( 'nav_menu_locations', [] );

	foreach ( array_keys( dark_neon_demo_locations() ) as $location ) {
		unset( $locations[ $location ] );
	}

	set_theme_mod( 'nav_menu_locations', $locations );
	update_option( 'sticky_posts', [] );

	return $counts;
}

/**
 * Create or update one category, with its icon, artwork and description.
 */
function dark_neon_demo_category( $data, $with_art ) {
	$existing = get_term_by( 'slug', $data['slug'], 'category' );

	if ( $existing instanceof WP_Term ) {
		$term_id = (int) $existing->term_id;

		wp_update_term( $term_id, 'category', [ 'description' => $data['description'] ] );
	} else {
		$created = wp_insert_term(
			$data['name'],
			'category',
			[
				'slug'        => $data['slug'],
				'description' => $data['description'],
			]
		);

		if ( is_wp_error( $created ) ) {
			dark_neon_demo_say( '  ! category failed: ' . $data['name'] . ' (' . $created->get_error_message() . ')' );

			return 0;
		}

		$term_id = (int) $created['term_id'];
	}

	update_term_meta( $term_id, DARK_NEON_DEMO_FLAG, 1 );
	update_term_meta( $term_id, DARK_NEON_TERM_ICON_KEY, $data['icon'] );

	if ( ! $with_art || dark_neon_get_term_image_id( $term_id ) ) {
		return $term_id;
	}

	$attachment_id = dark_neon_demo_sideload(
		dark_neon_demo_photo_url( $data['seed'], 800, 1066 ),
		0,
		[
			'title'    => $data['name'] . ' category artwork',
			'alt'      => $data['name'],
			'filename' => 'category-' . $data['slug'],
		]
	);

	if ( $attachment_id ) {
		update_term_meta( $term_id, DARK_NEON_TERM_IMAGE_KEY, $attachment_id );
	}

	return $term_id;
}

/**
 * Create or update one tag with its description.
 */
function dark_neon_demo_tag( $slug, $description ) {
	$name     = ucwords( str_replace( '-', ' ', $slug ) );
	$existing = get_term_by( 'slug', $slug, 'post_tag' );

	if ( $existing instanceof WP_Term ) {
		$term_id = (int) $existing->term_id;

		wp_update_term( $term_id, 'post_tag', [ 'description' => $description ] );
	} else {
		$created = wp_insert_term(
			$name,
			'post_tag',
			[
				'slug'        => $slug,
				'description' => $description,
			]
		);

		if ( is_wp_error( $created ) ) {
			return 0;
		}

		$term_id = (int) $created['term_id'];
	}

	update_term_meta( $term_id, DARK_NEON_DEMO_FLAG, 1 );

	return $term_id;
}

/**
 * Create one of the supporting pages.
 */
function dark_neon_demo_page( $data, $author ) {
	$page_id = wp_insert_post(
		[
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $data['title'],
			'post_name'    => $data['slug'],
			'post_content' => $data['content'],
			'post_author'  => $author,
		],
		true
	);

	if ( is_wp_error( $page_id ) ) {
		dark_neon_demo_say( '  ! page failed: ' . $data['title'] . ' (' . $page_id->get_error_message() . ')' );

		return 0;
	}

	update_post_meta( $page_id, DARK_NEON_DEMO_FLAG, 1 );

	if ( ! empty( $data['template'] ) ) {
		update_post_meta( $page_id, '_wp_page_template', $data['template'] );
	}

	return (int) $page_id;
}

/**
 * Assemble the body copy for one post.
 */
function dark_neon_demo_body( $index, $media ) {
	$paragraphs = dark_neon_demo_paragraphs();
	$headings   = dark_neon_demo_headings();
	$quotes     = dark_neon_demo_quotes();
	$lists      = dark_neon_demo_lists();
	$steps      = dark_neon_demo_steps();
	$table      = dark_neon_demo_table();

	$pick = static function ( $set, $offset ) use ( $index ) {
		return $set[ ( $index + $offset ) % count( $set ) ];
	};

	$parts = [];

	$parts[] = '<p>' . $pick( $paragraphs, 0 ) . '</p>';

	if ( '' !== $media ) {
		$parts[] = $media;
	}

	$parts[] = '<p>' . $pick( $paragraphs, 1 ) . '</p>';
	$parts[] = '<h2>' . $pick( $headings, 0 ) . '</h2>';
	$parts[] = '<p>' . $pick( $paragraphs, 2 ) . '</p>';

	$bullets = '';

	foreach ( $pick( $lists, 0 ) as $item ) {
		$bullets .= '<li>' . $item . '</li>';
	}

	$parts[] = '<ul>' . $bullets . '</ul>';

	$parts[] = '<blockquote><p>' . $pick( $quotes, 0 ) . '</p></blockquote>';

	$parts[] = '<h3>' . $pick( $headings, 2 ) . '</h3>';
	$parts[] = '<p>' . $pick( $paragraphs, 3 ) . ' The full rundown lives on the <a href="' . esc_url( wp_make_link_relative( home_url( '/about/' ) ) ) . '">about page</a>, including the gear we no longer recommend.</p>';

	$ordered = '';

	foreach ( $pick( $steps, 0 ) as $item ) {
		$ordered .= '<li>' . $item . '</li>';
	}

	$parts[] = '<ol>' . $ordered . '</ol>';

	if ( 0 === $index % 3 ) {
		$rows = '';

		foreach ( $table['rows'] as $row ) {
			$rows .= '<tr><td>' . implode( '</td><td>', $row ) . '</td></tr>';
		}

		$parts[] = '<figure><table><thead><tr><th>'
			. implode( '</th><th>', $table['head'] )
			. '</th></tr></thead><tbody>' . $rows . '</tbody></table>'
			. '<figcaption>Setup sheet as it was written on the day, before anything moved.</figcaption></figure>';
	}

	if ( 0 === $index % 4 ) {
		$parts[] = '<p>The transcode command, for anyone who wants it verbatim: <code>ffmpeg -i master.mov -c:v dnxhd -b:v 36M proxy.mov</code>. It is not clever, it is just consistent.</p>';
		$parts[] = '<pre>card_01/  ingest  verify  proxy  backup
card_02/  ingest  verify  proxy  backup
card_03/  ingest  verify  --     --</pre>';
	}

	$parts[] = '<p><strong>One last thing.</strong> ' . $pick( $paragraphs, 5 ) . '</p>';
	$parts[] = '<p>' . $pick( $paragraphs, 7 ) . '</p>';

	return implode( "\n\n", $parts );
}

/**
 * Add a generated comment thread to one post.
 */
function dark_neon_demo_comments( $post_id, $index, $date ) {
	$authors = dark_neon_demo_comment_authors();
	$bodies  = dark_neon_demo_comment_bodies();
	$total   = $index % 4;

	if ( 0 === $total ) {
		return 0;
	}

	$created = 0;
	$parent  = 0;

	for ( $number = 0; $number < $total; $number++ ) {
		$author = $authors[ ( $index + $number ) % count( $authors ) ];
		$body   = $bodies[ ( $index * 2 + $number ) % count( $bodies ) ];
		$offset = ( $number + 1 ) * 7 * HOUR_IN_SECONDS;

		$comment_id = wp_insert_comment(
			[
				'comment_post_ID'      => $post_id,
				'comment_author'       => $author['name'],
				'comment_author_email' => $author['email'],
				'comment_author_url'   => $author['url'],
				'comment_content'      => $body,
				'comment_parent'       => 1 === $number ? $parent : 0,
				'comment_approved'     => 1,
				'comment_date'         => gmdate( 'Y-m-d H:i:s', strtotime( $date ) + $offset ),
				'comment_date_gmt'     => gmdate( 'Y-m-d H:i:s', strtotime( $date ) + $offset ),
			]
		);

		if ( ! $comment_id ) {
			continue;
		}

		if ( 0 === $number ) {
			$parent = (int) $comment_id;
		}

		add_comment_meta( $comment_id, DARK_NEON_DEMO_FLAG, 1 );

		$created++;
	}

	return $created;
}

/**
 * Create one navigation menu and assign it to a theme location.
 */
function dark_neon_demo_menu( $location, $name, $items, $pages, $terms ) {
	$existing = wp_get_nav_menu_object( $name );

	if ( $existing ) {
		wp_delete_nav_menu( $existing->term_id );
	}

	$menu_id = wp_create_nav_menu( $name );

	if ( is_wp_error( $menu_id ) ) {
		dark_neon_demo_say( '  ! menu failed: ' . $name . ' (' . $menu_id->get_error_message() . ')' );

		return 0;
	}

	update_term_meta( $menu_id, DARK_NEON_DEMO_FLAG, 1 );

	$created = 0;

	foreach ( $items as $position => $item ) {
		$args = [
			'menu-item-title'    => $item['title'],
			'menu-item-status'   => 'publish',
			'menu-item-type'     => 'custom',
			'menu-item-url'      => '',
			'menu-item-position' => $position + 1,
		];

		if ( ! empty( $item['home'] ) ) {
			$args['menu-item-url'] = home_url( '/' );
		} elseif ( ! empty( $item['search'] ) ) {
			$args['menu-item-url'] = home_url( '/?s=' );
		} elseif ( ! empty( $item['url'] ) ) {
			$args['menu-item-url']    = $item['url'];
			$args['menu-item-target'] = '_blank';
		} elseif ( ! empty( $item['page'] ) && ! empty( $pages[ $item['page'] ] ) ) {
			$args['menu-item-type']      = 'post_type';
			$args['menu-item-object']    = 'page';
			$args['menu-item-object-id'] = $pages[ $item['page'] ];
		} elseif ( ! empty( $item['category'] ) && ! empty( $terms[ $item['category'] ] ) ) {
			$args['menu-item-type']      = 'taxonomy';
			$args['menu-item-object']    = 'category';
			$args['menu-item-object-id'] = $terms[ $item['category'] ];
		} else {
			$args['menu-item-url'] = home_url( '/' );
		}

		$item_id = wp_update_nav_menu_item( $menu_id, 0, $args );

		if ( is_wp_error( $item_id ) || ! $item_id ) {
			continue;
		}

		if ( ! empty( $item['icon'] ) ) {
			update_post_meta( $item_id, DARK_NEON_MENU_ICON_KEY, dark_neon_sanitize_icon( $item['icon'] ) );
		}

		if ( ! empty( $item['pill'] ) ) {
			update_post_meta( $item_id, DARK_NEON_MENU_PILL_KEY, sanitize_key( $item['pill'] ) );
		}

		$created++;
	}

	$locations              = (array) get_theme_mod( 'nav_menu_locations', [] );
	$locations[ $location ] = (int) $menu_id;

	set_theme_mod( 'nav_menu_locations', $locations );

	return $created;
}

/**
 * Generate a square logo with GD and attach it to the site.
 */
function dark_neon_demo_logo() {
	if ( ! function_exists( 'imagecreatetruecolor' ) || ! function_exists( 'imagepng' ) ) {
		return 0;
	}

	$size  = 128;
	$image = imagecreatetruecolor( $size, $size );

	$surface = imagecolorallocate( $image, 10, 10, 12 );
	$pop     = imagecolorallocate( $image, 34, 211, 238 );
	$warm    = imagecolorallocate( $image, 255, 110, 199 );

	imagefilledrectangle( $image, 0, 0, $size, $size, $surface );
	imagefilledrectangle( $image, 12, 12, $size - 13, $size - 13, $pop );
	imagefilledrectangle( $image, 22, 22, $size - 23, $size - 23, $surface );
	imagefilledrectangle( $image, 38, 38, $size - 39, $size - 39, $warm );
	imagefilledrectangle( $image, 52, 52, $size - 53, $size - 53, $surface );

	$path = wp_tempnam( 'dark-neon-logo.png' );

	imagepng( $image, $path );
	imagedestroy( $image );

	return dark_neon_demo_attach_file(
		$path,
		'dark-neon-logo.png',
		0,
		[
			'title' => 'Dark Neon logo',
			'alt'   => 'Dark Neon',
		]
	);
}

/**
 * Delete the stock post, page and comment a fresh install ships with.
 */
function dark_neon_demo_clean_defaults() {
	$deleted = 0;

	$hello = get_page_by_path( 'hello-world', OBJECT, 'post' );

	if ( $hello instanceof WP_Post && 'Hello world!' === $hello->post_title ) {
		wp_delete_post( $hello->ID, true );

		$deleted++;
	}

	$sample = get_page_by_path( 'sample-page', OBJECT, 'page' );

	if ( $sample instanceof WP_Post && 'Sample Page' === $sample->post_title ) {
		wp_delete_post( $sample->ID, true );

		$deleted++;
	}

	$draft = get_page_by_path( 'privacy-policy-2', OBJECT, 'page' );

	if ( $draft instanceof WP_Post && 'draft' === $draft->post_status ) {
		wp_delete_post( $draft->ID, true );

		$deleted++;
	}

	return $deleted;
}

/**
 * Apply the site options the demo depends on.
 */
function dark_neon_demo_options_apply() {
	update_option( 'blogname', 'DARK NEON' );
	update_option( 'blogdescription', 'Video archive' );
	update_option( 'posts_per_page', 12 );
	update_option( 'show_on_front', 'posts' );
	update_option( 'default_ping_status', 'closed' );
	update_option( 'default_comment_status', 'open' );
	update_option( 'comment_registration', 0 );
	update_option( 'thread_comments', 1 );
	update_option( 'thread_comments_depth', 3 );
	update_option( 'page_comments', 1 );
	update_option( 'comments_per_page', 20 );

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
}

$dark_neon_demo_author = dark_neon_demo_author();

if ( ! $dark_neon_demo_author ) {
	dark_neon_demo_fail( 'No user found to attribute the imported content to.' );
}

wp_set_current_user( $dark_neon_demo_author );

kses_remove_filters();

if ( dark_neon_demo_flag( $dark_neon_demo_options, 'activate-theme' ) ) {
	switch_theme( 'dark-neon' );

	dark_neon_demo_say( 'Activated the Dark Neon theme.' );
}

if ( ! function_exists( 'dark_neon_rebuild_post' ) ) {
	dark_neon_demo_fail( 'Dark Neon is not the active theme. Re-run with --activate-theme.' );
}

remove_action( 'wp_update_nav_menu_item', 'dark_neon_save_menu_item_icon', 10 );
remove_action( 'wp_update_nav_menu_item', 'dark_neon_save_menu_item_pill_color', 10 );

$dark_neon_demo_reset_only = dark_neon_demo_flag( $dark_neon_demo_options, 'reset-only' );
$dark_neon_demo_do_reset   = $dark_neon_demo_reset_only || dark_neon_demo_flag( $dark_neon_demo_options, 'reset' );

if ( $dark_neon_demo_do_reset ) {
	$dark_neon_demo_confirmed = dark_neon_demo_flag( $dark_neon_demo_options, 'yes' )
		|| dark_neon_demo_confirm( 'Permanently delete every post, page, attachment, term and menu created by a previous run of this importer?' );

	if ( ! $dark_neon_demo_confirmed ) {
		dark_neon_demo_fail( 'Cancelled.' );
	}

	$dark_neon_demo_removed = dark_neon_demo_reset();

	dark_neon_demo_say(
		sprintf(
			'Removed %d posts and pages, %d attachments, %d terms and %d menus.',
			$dark_neon_demo_removed['posts'],
			$dark_neon_demo_removed['attachments'],
			$dark_neon_demo_removed['terms'],
			$dark_neon_demo_removed['menus']
		)
	);

	if ( $dark_neon_demo_reset_only ) {
		exit( 0 );
	}
}

$dark_neon_demo_mode   = 'gallery' === dark_neon_demo_option( $dark_neon_demo_options, 'mode', 'video' ) ? 'gallery' : 'video';
$dark_neon_demo_images = max( 0, (int) dark_neon_demo_option( $dark_neon_demo_options, 'images', 6 ) );
$dark_neon_demo_delay  = max( 0, (int) dark_neon_demo_option( $dark_neon_demo_options, 'delay', 0 ) );
$dark_neon_demo_wants  = dark_neon_demo_flag( $dark_neon_demo_options, 'videos', true );
$dark_neon_demo_source = (string) dark_neon_demo_option( $dark_neon_demo_options, 'video-url', '' );
$dark_neon_demo_local  = (string) dark_neon_demo_option( $dark_neon_demo_options, 'video-file', '' );

$dark_neon_demo_all    = dark_neon_demo_posts();
$dark_neon_demo_wanted = (int) dark_neon_demo_option( $dark_neon_demo_options, 'posts', count( $dark_neon_demo_all ) );
$dark_neon_demo_wanted = max( 1, min( $dark_neon_demo_wanted, count( $dark_neon_demo_all ) ) );
$dark_neon_demo_all    = array_slice( $dark_neon_demo_all, 0, $dark_neon_demo_wanted );

if ( ! dark_neon_demo_flag( $dark_neon_demo_options, 'skip-options' ) ) {
	dark_neon_demo_options_apply();

	dark_neon_demo_say( 'Applied the site options.' );
}

if ( dark_neon_demo_flag( $dark_neon_demo_options, 'clean-defaults' ) ) {
	dark_neon_demo_say( sprintf( 'Removed %d stock WordPress objects.', dark_neon_demo_clean_defaults() ) );
}

foreach ( dark_neon_demo_theme_mods() as $dark_neon_demo_mod => $dark_neon_demo_value ) {
	set_theme_mod( $dark_neon_demo_mod, $dark_neon_demo_value );
}

set_theme_mod( 'dark_neon_mode', $dark_neon_demo_mode );

set_theme_mod( 'dark_neon_sponsor_interval', 'gallery' === $dark_neon_demo_mode ? 5 : 4 );
set_theme_mod( 'dark_neon_archive_heading', 'gallery' === $dark_neon_demo_mode ? 'Galleries' : 'Videos' );

dark_neon_demo_say( 'Applied the Customizer settings in ' . $dark_neon_demo_mode . ' mode.' );

if ( dark_neon_demo_flag( $dark_neon_demo_options, 'logo', true ) ) {
	$dark_neon_demo_logo_id = dark_neon_demo_logo();

	if ( $dark_neon_demo_logo_id ) {
		set_theme_mod( 'custom_logo', $dark_neon_demo_logo_id );

		dark_neon_demo_say( 'Generated the site logo.' );
	}
}

dark_neon_demo_say( 'Creating categories.' );

$dark_neon_demo_terms = [];

foreach ( dark_neon_demo_categories() as $dark_neon_demo_category ) {
	$dark_neon_demo_term_id = dark_neon_demo_category( $dark_neon_demo_category, true );

	if ( $dark_neon_demo_term_id ) {
		$dark_neon_demo_terms[ $dark_neon_demo_category['slug'] ] = $dark_neon_demo_term_id;
	}

	if ( $dark_neon_demo_delay ) {
		usleep( $dark_neon_demo_delay * 1000 );
	}
}

dark_neon_demo_say( sprintf( '  %d categories with artwork, icons and descriptions.', count( $dark_neon_demo_terms ) ) );

dark_neon_demo_say( 'Creating tags.' );

$dark_neon_demo_tags = [];

foreach ( dark_neon_demo_tags() as $dark_neon_demo_slug => $dark_neon_demo_description ) {
	$dark_neon_demo_tag_id = dark_neon_demo_tag( $dark_neon_demo_slug, $dark_neon_demo_description );

	if ( $dark_neon_demo_tag_id ) {
		$dark_neon_demo_tags[ $dark_neon_demo_slug ] = $dark_neon_demo_tag_id;
	}
}

dark_neon_demo_say( sprintf( '  %d tags with descriptions.', count( $dark_neon_demo_tags ) ) );

dark_neon_demo_say( 'Creating pages.' );

$dark_neon_demo_pages = [];

foreach ( dark_neon_demo_pages() as $dark_neon_demo_key => $dark_neon_demo_page ) {
	$dark_neon_demo_page_id = dark_neon_demo_page( $dark_neon_demo_page, $dark_neon_demo_author );

	if ( $dark_neon_demo_page_id ) {
		$dark_neon_demo_pages[ $dark_neon_demo_key ] = $dark_neon_demo_page_id;
	}
}

if ( ! empty( $dark_neon_demo_pages['privacy'] ) ) {
	update_option( 'wp_page_for_privacy_policy', $dark_neon_demo_pages['privacy'] );
}

dark_neon_demo_say( sprintf( '  %d pages, including the categories directory template.', count( $dark_neon_demo_pages ) ) );

$dark_neon_demo_clip = '';

if ( $dark_neon_demo_wants ) {
	if ( '' !== $dark_neon_demo_local && file_exists( $dark_neon_demo_local ) ) {
		$dark_neon_demo_clip = $dark_neon_demo_local;

		dark_neon_demo_say( 'Using the local clip at ' . $dark_neon_demo_local . '.' );
	} else {
		$dark_neon_demo_sources = '' !== $dark_neon_demo_source
			? [ $dark_neon_demo_source ]
			: dark_neon_demo_clip_sources();

		foreach ( $dark_neon_demo_sources as $dark_neon_demo_candidate ) {
			dark_neon_demo_say( 'Fetching the sample clip from ' . wp_parse_url( $dark_neon_demo_candidate, PHP_URL_HOST ) . '.' );

			$dark_neon_demo_fetched = dark_neon_demo_download( $dark_neon_demo_candidate );

			if ( ! is_wp_error( $dark_neon_demo_fetched ) ) {
				$dark_neon_demo_clip = $dark_neon_demo_fetched;

				break;
			}

			dark_neon_demo_say( '  ! ' . $dark_neon_demo_fetched->get_error_message() );
		}

		if ( '' === $dark_neon_demo_clip ) {
			dark_neon_demo_say( '  ! no clip could be fetched, continuing without video files.' );
			dark_neon_demo_say( '    Pass --video-url=URL or --video-file=PATH to supply your own.' );
		}
	}
}

dark_neon_demo_say( sprintf( 'Creating %d posts.', count( $dark_neon_demo_all ) ) );

$dark_neon_demo_sticky   = [];
$dark_neon_demo_created  = [];
$dark_neon_demo_days     = 1;
$dark_neon_demo_total    = count( $dark_neon_demo_all );
$dark_neon_demo_comments = dark_neon_demo_flag( $dark_neon_demo_options, 'comments', true );

foreach ( $dark_neon_demo_all as $dark_neon_demo_index => $dark_neon_demo_post ) {
	$dark_neon_demo_age  = ( $dark_neon_demo_total - $dark_neon_demo_index ) * 3 + $dark_neon_demo_days;
	$dark_neon_demo_when = gmdate( 'Y-m-d H:i:s', strtotime( '-' . $dark_neon_demo_age . ' days +' . ( 7 + $dark_neon_demo_index % 9 ) . ' hours' ) );

	$dark_neon_demo_id = wp_insert_post(
		[
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'post_title'     => $dark_neon_demo_post['title'],
			'post_excerpt'   => $dark_neon_demo_post['excerpt'],
			'post_content'   => '',
			'post_author'    => $dark_neon_demo_author,
			'post_date'      => $dark_neon_demo_when,
			'post_date_gmt'  => $dark_neon_demo_when,
			'comment_status' => 'open',
			'ping_status'    => 'closed',
		],
		true
	);

	if ( is_wp_error( $dark_neon_demo_id ) ) {
		dark_neon_demo_say( '  ! post failed: ' . $dark_neon_demo_post['title'] );

		continue;
	}

	$dark_neon_demo_id = (int) $dark_neon_demo_id;

	update_post_meta( $dark_neon_demo_id, DARK_NEON_DEMO_FLAG, 1 );

	$dark_neon_demo_category_ids = [];

	foreach ( $dark_neon_demo_post['categories'] as $dark_neon_demo_term_slug ) {
		if ( ! empty( $dark_neon_demo_terms[ $dark_neon_demo_term_slug ] ) ) {
			$dark_neon_demo_category_ids[] = $dark_neon_demo_terms[ $dark_neon_demo_term_slug ];
		}
	}

	if ( $dark_neon_demo_category_ids ) {
		wp_set_post_categories( $dark_neon_demo_id, $dark_neon_demo_category_ids );
	}

	$dark_neon_demo_tag_ids = [];

	foreach ( $dark_neon_demo_post['tags'] as $dark_neon_demo_term_slug ) {
		if ( ! empty( $dark_neon_demo_tags[ $dark_neon_demo_term_slug ] ) ) {
			$dark_neon_demo_tag_ids[] = $dark_neon_demo_tags[ $dark_neon_demo_term_slug ];
		}
	}

	if ( $dark_neon_demo_tag_ids ) {
		wp_set_post_terms( $dark_neon_demo_id, $dark_neon_demo_tag_ids, 'post_tag' );
	}

	$dark_neon_demo_seed = 'dn-post-' . ( $dark_neon_demo_index + 1 );
	$dark_neon_demo_slug = sanitize_title( $dark_neon_demo_post['title'] );

	$dark_neon_demo_featured = dark_neon_demo_sideload(
		'gallery' === $dark_neon_demo_mode
			? dark_neon_demo_photo_url( $dark_neon_demo_seed . '-cover', 900, 1200 )
			: dark_neon_demo_photo_url( $dark_neon_demo_seed . '-cover', 1600, 900 ),
		$dark_neon_demo_id,
		[
			'title'    => $dark_neon_demo_post['title'],
			'alt'      => $dark_neon_demo_post['title'],
			'caption'  => 'Frame from ' . $dark_neon_demo_post['title'] . '.',
			'order'    => 0,
			'filename' => $dark_neon_demo_slug . '-cover',
		]
	);

	if ( $dark_neon_demo_featured ) {
		set_post_thumbnail( $dark_neon_demo_id, $dark_neon_demo_featured );
	}

	$dark_neon_demo_gallery_ids = [];

	for ( $dark_neon_demo_shot = 1; $dark_neon_demo_shot <= $dark_neon_demo_images; $dark_neon_demo_shot++ ) {
		$dark_neon_demo_shot_id = dark_neon_demo_sideload(
			dark_neon_demo_photo_url( $dark_neon_demo_seed . '-' . $dark_neon_demo_shot, 900, 1200 ),
			$dark_neon_demo_id,
			[
				'title'    => $dark_neon_demo_post['title'] . ' — still ' . $dark_neon_demo_shot,
				'alt'      => $dark_neon_demo_post['title'] . ', still ' . $dark_neon_demo_shot,
				'caption'  => 'Setup ' . $dark_neon_demo_shot . ', shot on the second day.',
				'order'    => $dark_neon_demo_shot,
				'filename' => $dark_neon_demo_slug . '-still-' . $dark_neon_demo_shot,
			]
		);

		if ( $dark_neon_demo_shot_id ) {
			$dark_neon_demo_gallery_ids[] = $dark_neon_demo_shot_id;
		}

		if ( $dark_neon_demo_delay ) {
			usleep( $dark_neon_demo_delay * 1000 );
		}
	}

	$dark_neon_demo_video_id = 0;

	if ( '' !== $dark_neon_demo_clip ) {
		$dark_neon_demo_copy = wp_tempnam( 'dark-neon-clip.mp4' );

		if ( copy( $dark_neon_demo_clip, $dark_neon_demo_copy ) ) {
			$dark_neon_demo_video_id = dark_neon_demo_attach_file(
				$dark_neon_demo_copy,
				$dark_neon_demo_slug . '.mp4',
				$dark_neon_demo_id,
				[
					'title' => $dark_neon_demo_post['title'] . ' — full cut',
					'order' => 100,
				]
			);
		}
	}

	$dark_neon_demo_media = [];

	if ( $dark_neon_demo_video_id ) {
		$dark_neon_demo_media[] = '[video src="'
			. esc_url( dark_neon_demo_scheme_free( wp_get_attachment_url( $dark_neon_demo_video_id ) ) )
			. '"]';
	}

	if ( $dark_neon_demo_gallery_ids ) {
		$dark_neon_demo_media[] = '[gallery ids="'
			. implode( ',', $dark_neon_demo_gallery_ids )
			. '" columns="3" size="dark-neon-tile" link="file"]';
	}

	if ( 'gallery' === $dark_neon_demo_mode ) {
		$dark_neon_demo_media = array_reverse( $dark_neon_demo_media );
	}

	wp_update_post(
		[
			'ID'           => $dark_neon_demo_id,
			'post_content' => dark_neon_demo_body( $dark_neon_demo_index, implode( "\n\n", $dark_neon_demo_media ) ),
		]
	);

	update_post_meta( $dark_neon_demo_id, DARK_NEON_VIEWS_KEY, 400 + ( $dark_neon_demo_index * 2137 ) % 88000 );
	update_post_meta( $dark_neon_demo_id, DARK_NEON_LIKES_KEY, 12 + ( $dark_neon_demo_index * 331 ) % 2400 );

	update_post_meta(
		$dark_neon_demo_id,
		'_dark_neon_duration',
		sprintf( '%d:%02d', 2 + $dark_neon_demo_index % 47, ( $dark_neon_demo_index * 17 ) % 60 )
	);

	if ( $dark_neon_demo_comments ) {
		dark_neon_demo_comments( $dark_neon_demo_id, $dark_neon_demo_index, $dark_neon_demo_when );
	}

	if ( in_array( $dark_neon_demo_index, [ 0, 4, 9 ], true ) ) {
		$dark_neon_demo_sticky[] = $dark_neon_demo_id;
	}

	$dark_neon_demo_created[] = $dark_neon_demo_id;

	dark_neon_demo_say(
		sprintf(
			'  [%2d/%2d] %s',
			$dark_neon_demo_index + 1,
			$dark_neon_demo_total,
			$dark_neon_demo_post['title']
		)
	);
}

if ( '' !== $dark_neon_demo_clip && '' === $dark_neon_demo_local && file_exists( $dark_neon_demo_clip ) ) {
	wp_delete_file( $dark_neon_demo_clip );
}

if ( $dark_neon_demo_sticky ) {
	update_option( 'sticky_posts', $dark_neon_demo_sticky );
}

dark_neon_demo_say( 'Creating navigation menus.' );

foreach ( dark_neon_demo_locations() as $dark_neon_demo_location => $dark_neon_demo_menu ) {
	$dark_neon_demo_count = dark_neon_demo_menu(
		$dark_neon_demo_location,
		$dark_neon_demo_menu[0],
		$dark_neon_demo_menu[1],
		$dark_neon_demo_pages,
		$dark_neon_demo_terms
	);

	dark_neon_demo_say( sprintf( '  %s: %d items.', $dark_neon_demo_menu[0], $dark_neon_demo_count ) );
}

dark_neon_demo_say( 'Rebuilding the saved post values.' );

foreach ( $dark_neon_demo_created as $dark_neon_demo_id ) {
	dark_neon_release_caches( dark_neon_rebuild_post( $dark_neon_demo_id ) );
}

delete_transient( DARK_NEON_CATEGORY_COUNT_KEY );
delete_transient( DARK_NEON_TAG_CLOUD_KEY );
delete_transient( DARK_NEON_SIDEBAR_TERMS_KEY );

dark_neon_store_category_count();
dark_neon_store_tag_cloud();

flush_rewrite_rules( false );

dark_neon_demo_say( '' );
dark_neon_demo_say(
	sprintf(
		'Done: %d posts, %d categories, %d tags, %d pages and %d menus.',
		count( $dark_neon_demo_created ),
		count( $dark_neon_demo_terms ),
		count( $dark_neon_demo_tags ),
		count( $dark_neon_demo_pages ),
		count( dark_neon_demo_locations() )
	)
);
dark_neon_demo_say( 'Site: ' . home_url( '/' ) );
dark_neon_demo_say( 'Categories directory: ' . ( empty( $dark_neon_demo_pages['categories'] ) ? 'not created' : get_permalink( $dark_neon_demo_pages['categories'] ) ) );
dark_neon_demo_say( 'Switch between gallery and video under Appearance -> Customize -> Site Mode.' );
