<?php
/**
 * Gallery ZIP archives.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the server can build ZIP archives.
 */
function dark_neon_zip_supported() {
	return class_exists( 'ZipArchive' );
}

/**
 * Get the directory that holds generated archives.
 */
function dark_neon_zip_dir() {
	$uploads = wp_upload_dir();

	return [
		'path' => trailingslashit( $uploads['basedir'] ) . 'dark-neon-zips',
		'url'  => trailingslashit( $uploads['baseurl'] ) . 'dark-neon-zips',
	];
}

/**
 * Get the filename used for a post's archive.
 */
function dark_neon_zip_filename( $post_id ) {
	$post_id  = absint( $post_id );
	$slug     = sanitize_title( get_the_title( $post_id ) );
	$modified = (int) get_post_modified_time( 'U', true, $post_id );

	if ( '' === $slug ) {
		$slug = 'gallery-' . $post_id;
	}

	return $slug . '-' . $post_id . '-' . $modified . '.zip';
}

/**
 * Build the archive for a post, or return the cached one.
 */
function dark_neon_build_zip( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! dark_neon_zip_supported() ) {
		return new WP_Error(
			'dark_neon_no_zip',
			__( 'This server cannot build ZIP archives.', 'dark-neon' )
		);
	}

	$ids = dark_neon_get_gallery_ids( $post_id );

	if ( ! $ids ) {
		return new WP_Error(
			'dark_neon_empty_gallery',
			__( 'This gallery has no images to download.', 'dark-neon' )
		);
	}

	$limit = (int) apply_filters( 'dark_neon_zip_max_bytes', 512 * MB_IN_BYTES );
	$bytes = dark_neon_get_gallery_bytes( $post_id );

	if ( ! $bytes ) {
		foreach ( $ids as $attachment_id ) {
			$bytes += dark_neon_attachment_bytes( $attachment_id );
		}
	}

	if ( $limit > 0 && $bytes > $limit ) {
		return new WP_Error(
			'dark_neon_zip_too_large',
			sprintf(
				__( 'This gallery is larger than the %s download limit.', 'dark-neon' ),
				size_format( $limit )
			)
		);
	}

	$dir      = dark_neon_zip_dir();
	$filename = dark_neon_zip_filename( $post_id );
	$target   = trailingslashit( $dir['path'] ) . $filename;
	$url      = trailingslashit( $dir['url'] ) . $filename;

	if ( file_exists( $target ) ) {
		return $url;
	}

	$lock  = 'dark_neon_zip_lock_' . $post_id;
	$held  = (int) get_transient( $lock );
	$stale = (int) ini_get( 'max_execution_time' );
	$stale = $stale > 0 ? $stale : 60;

	$stale = max( $stale, (int) ceil( $bytes / MB_IN_BYTES ) );
	$stale = min( $stale, 15 * MINUTE_IN_SECONDS );

	if ( $held && ( time() - $held ) < $stale ) {
		return new WP_Error(
			'dark_neon_zip_building',
			__( 'This archive is already being prepared. Try again shortly.', 'dark-neon' )
		);
	}

	set_transient( $lock, time(), 2 * $stale );

	if ( ! wp_mkdir_p( $dir['path'] ) ) {
		delete_transient( $lock );

		return new WP_Error(
			'dark_neon_zip_dir',
			__( 'The archive directory could not be created.', 'dark-neon' )
		);
	}

	$previous = get_post_meta( $post_id, '_dark_neon_zip_file', true );

	if ( is_string( $previous ) && '' !== $previous && $previous !== $filename ) {
		$previous_path = trailingslashit( $dir['path'] ) . basename( $previous );

		if ( file_exists( $previous_path ) ) {
			wp_delete_file( $previous_path );
		}
	}

	$temp = $target . '.tmp';
	$zip  = new ZipArchive();

	if ( true !== $zip->open( $temp, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		delete_transient( $lock );

		return new WP_Error(
			'dark_neon_zip_open',
			__( 'The archive could not be opened for writing.', 'dark-neon' )
		);
	}

	$added = 0;
	$seen  = 0;

	foreach ( $ids as $attachment_id ) {
		$seen++;

		if ( 0 === $seen % 25 ) {
			set_transient( $lock, time(), 2 * $stale );
		}

		$file = get_attached_file( $attachment_id );

		if ( ! $file || ! file_exists( $file ) ) {
			continue;
		}

		$zip->addFile( $file, basename( $file ) );
		$added++;
	}

	set_transient( $lock, time(), 2 * $stale );

	$closed = $zip->close();

	if ( ! $added ) {
		wp_delete_file( $temp );
		delete_post_meta( $post_id, '_dark_neon_zip_file' );
		delete_transient( $lock );

		return new WP_Error(
			'dark_neon_zip_empty',
			__( 'None of the gallery images could be read from disk.', 'dark-neon' )
		);
	}

	if ( true !== $closed ) {
		wp_delete_file( $temp );
		delete_transient( $lock );

		return new WP_Error(
			'dark_neon_zip_write',
			__( 'The archive could not be finished. Please try again.', 'dark-neon' )
		);
	}

	if ( ! @rename( $temp, $target ) ) {
		wp_delete_file( $temp );
		delete_transient( $lock );

		return new WP_Error(
			'dark_neon_zip_move',
			__( 'The finished archive could not be put in place.', 'dark-neon' )
		);
	}

	update_post_meta( $post_id, '_dark_neon_zip_file', $filename );
	delete_transient( $lock );

	return $url;
}

/**
 * Delete archives nothing has asked for in a while.
 */
function dark_neon_sweep_zips() {
	if ( get_transient( 'dark_neon_zip_sweep' ) ) {
		return;
	}

	set_transient( 'dark_neon_zip_sweep', 1, 5 * MINUTE_IN_SECONDS );

	$max_age = (int) apply_filters( 'dark_neon_zip_max_age', 7 * DAY_IN_SECONDS );

	if ( $max_age <= 0 ) {
		set_transient( 'dark_neon_zip_sweep', 1, DAY_IN_SECONDS );

		return;
	}

	$dir = dark_neon_zip_dir();

	if ( ! is_dir( $dir['path'] ) ) {
		set_transient( 'dark_neon_zip_sweep', 1, DAY_IN_SECONDS );

		return;
	}

	$cutoff = time() - $max_age;

	$files = array_merge(
		(array) glob( trailingslashit( $dir['path'] ) . '*.zip' ),
		(array) glob( trailingslashit( $dir['path'] ) . '*.zip.tmp' )
	);

	$removed = 0;

	foreach ( $files as $file ) {
		if ( is_file( $file ) && filemtime( $file ) < $cutoff ) {
			wp_delete_file( $file );

			$removed++;
		}
	}

	set_transient( 'dark_neon_zip_sweep', 1, DAY_IN_SECONDS );

	update_option(
		'dark_neon_zip_last_sweep',
		[
			'time'    => time(),
			'removed' => $removed,
			'kept'    => max( 0, count( $files ) - $removed ),
		],
		false
	);
}

/**
 * Remove every generated archive and the directory holding them.
 */
function dark_neon_delete_all_zips() {
	$dir = dark_neon_zip_dir();

	if ( ! is_dir( $dir['path'] ) ) {
		return;
	}

	$files = array_merge(
		(array) glob( trailingslashit( $dir['path'] ) . '*.zip' ),
		(array) glob( trailingslashit( $dir['path'] ) . '*.zip.tmp' )
	);

	foreach ( $files as $file ) {
		if ( is_file( $file ) ) {
			wp_delete_file( $file );
		}
	}

	@rmdir( $dir['path'] );
}

/**
 * Warn once in the admin when the server cannot build archives.
 */
function dark_neon_zip_admin_notice() {
	if ( dark_neon_zip_supported() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'dashboard' !== $screen->id ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'Dark Neon: the PHP zip extension is not available, so gallery ZIP downloads are hidden. Ask your host to enable it to switch the feature on.', 'dark-neon' )
	);
}
add_action( 'admin_notices', 'dark_neon_zip_admin_notice' );
