<?php
/**
 * Category term image.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding the attachment ID used as a term's tile image.
 */
define( 'DARK_NEON_TERM_IMAGE_KEY', '_dark_neon_term_image' );

/**
 * Get the attachment ID stored as a term's tile image.
 */
function dark_neon_get_term_image_id( $term_id ) {
	return absint( get_term_meta( absint( $term_id ), DARK_NEON_TERM_IMAGE_KEY, true ) );
}

/**
 * Render the image control shared by the add and edit screens.
 */
function dark_neon_render_term_image_control( $attachment_id ) {
	$attachment_id = absint( $attachment_id );
	$preview       = $attachment_id ? wp_get_attachment_image( $attachment_id, 'thumbnail' ) : '';
	?>
	<span class="dn-term-image">
		<span class="dn-term-image__preview"><?php echo wp_kses_post( $preview ); ?></span>
		<input type="hidden"
			id="dark-neon-term-image"
			name="dark_neon_term_image"
			value="<?php echo esc_attr( (string) $attachment_id ); ?>">
		<button type="button" class="button dn-term-image__select">
			<?php esc_html_e( 'Choose image', 'dark-neon' ); ?>
		</button>
		<button type="button" class="button dn-term-image__remove"<?php echo $attachment_id ? '' : ' hidden'; ?>>
			<?php esc_html_e( 'Remove', 'dark-neon' ); ?>
		</button>
	</span>
	<?php
}

/**
 * Render the image field on the add-category screen.
 */
function dark_neon_term_image_add_field() {
	?>
	<div class="form-field term-dark-neon-image-wrap">
		<label for="dark-neon-term-image"><?php esc_html_e( 'Category image', 'dark-neon' ); ?></label>
		<?php dark_neon_render_term_image_control( 0 ); ?>
		<p><?php esc_html_e( 'Used as the tile artwork on the categories page.', 'dark-neon' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'dark_neon_term_image_add_field' );

/**
 * Render the image field on the edit-category screen.
 */
function dark_neon_term_image_edit_field( $term ) {
	?>
	<tr class="form-field term-dark-neon-image-wrap">
		<th scope="row">
			<label for="dark-neon-term-image"><?php esc_html_e( 'Category image', 'dark-neon' ); ?></label>
		</th>
		<td>
			<?php dark_neon_render_term_image_control( dark_neon_get_term_image_id( $term->term_id ) ); ?>
			<p class="description"><?php esc_html_e( 'Used as the tile artwork on the categories page.', 'dark-neon' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'dark_neon_term_image_edit_field', 10, 1 );

/**
 * Save the chosen term image.
 */
function dark_neon_save_term_image( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( ! isset( $_POST['dark_neon_term_image'] ) ) {
		return;
	}

	check_admin_referer( isset( $_POST['tag_ID'] ) ? 'update-tag_' . (int) $_POST['tag_ID'] : 'add-tag', '_wpnonce' );

	$attachment_id = absint( wp_unslash( $_POST['dark_neon_term_image'] ) );

	if ( ! $attachment_id || 'attachment' !== get_post_type( $attachment_id ) ) {
		delete_term_meta( $term_id, DARK_NEON_TERM_IMAGE_KEY );

		return;
	}

	update_term_meta( $term_id, DARK_NEON_TERM_IMAGE_KEY, $attachment_id );
}
add_action( 'created_category', 'dark_neon_save_term_image', 10, 1 );
add_action( 'edited_category', 'dark_neon_save_term_image', 10, 1 );

/**
 * Load the media frame and picker script on the category screens.
 */
function dark_neon_term_image_assets( $hook_suffix ) {
	if ( ! in_array( $hook_suffix, [ 'edit-tags.php', 'term.php' ], true ) ) {
		return;
	}

	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen || 'category' !== $screen->taxonomy ) {
		return;
	}

	wp_enqueue_media();

	wp_enqueue_script(
		'dark-neon-term-image',
		DARK_NEON_URI . '/assets/admin/js/term-image.js',
		[ 'jquery' ],
		dark_neon_asset_version( '/assets/admin/js/term-image.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'dark-neon-term-image',
		'darkNeonTermImage',
		[
			'title'  => esc_html__( 'Choose a category image', 'dark-neon' ),
			'button' => esc_html__( 'Use this image', 'dark-neon' ),
		]
	);
}
add_action( 'admin_enqueue_scripts', 'dark_neon_term_image_assets' );

/**
 * Meta key holding a term's chosen accent colour.
 */
define( 'DARK_NEON_TERM_COLOR_KEY', '_dark_neon_term_color' );

/**
 * Get the selectable term accent colours.
 */
function dark_neon_term_colors() {
	return [
		'cyan'   => __( 'Cyan', 'dark-neon' ),
		'violet' => __( 'Violet', 'dark-neon' ),
		'amber'  => __( 'Amber', 'dark-neon' ),
		'teal'   => __( 'Teal', 'dark-neon' ),
		'rose'   => __( 'Rose', 'dark-neon' ),
		'pink'   => __( 'Pink', 'dark-neon' ),
	];
}

/**
 * Get the accent colour stored for a term, or '' when it is automatic.
 */
function dark_neon_get_term_color( $term_id ) {
	$stored = (string) get_term_meta( absint( $term_id ), DARK_NEON_TERM_COLOR_KEY, true );

	return isset( dark_neon_term_colors()[ $stored ] ) ? $stored : '';
}

/**
 * Render the colour select shared by the add and edit screens.
 */
function dark_neon_render_term_color_control( $selected ) {
	?>
	<select id="dark-neon-term-color" name="dark_neon_term_color">
		<option value=""<?php selected( $selected, '' ); ?>><?php esc_html_e( 'Automatic (from slug)', 'dark-neon' ); ?></option>
		<?php foreach ( dark_neon_term_colors() as $dark_neon_key => $dark_neon_label ) : ?>
			<option value="<?php echo esc_attr( $dark_neon_key ); ?>"<?php selected( $selected, $dark_neon_key ); ?>>
				<?php echo esc_html( $dark_neon_label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Render the colour field on the add-category screen.
 */
function dark_neon_term_color_add_field() {
	?>
	<div class="form-field term-dark-neon-color-wrap">
		<label for="dark-neon-term-color"><?php esc_html_e( 'Category colour', 'dark-neon' ); ?></label>
		<?php dark_neon_render_term_color_control( '' ); ?>
		<p><?php esc_html_e( 'Tints the category icon, badge and tile. Automatic derives a stable colour from the slug.', 'dark-neon' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'dark_neon_term_color_add_field' );

/**
 * Render the colour field on the edit-category screen.
 */
function dark_neon_term_color_edit_field( $term ) {
	?>
	<tr class="form-field term-dark-neon-color-wrap">
		<th scope="row">
			<label for="dark-neon-term-color"><?php esc_html_e( 'Category colour', 'dark-neon' ); ?></label>
		</th>
		<td>
			<?php dark_neon_render_term_color_control( dark_neon_get_term_color( $term->term_id ) ); ?>
			<p class="description"><?php esc_html_e( 'Tints the category icon, badge and tile. Automatic derives a stable colour from the slug.', 'dark-neon' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'dark_neon_term_color_edit_field', 10, 1 );

/**
 * Save the chosen term colour.
 */
function dark_neon_save_term_color( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( ! isset( $_POST['dark_neon_term_color'] ) ) {
		return;
	}

	check_admin_referer( isset( $_POST['tag_ID'] ) ? 'update-tag_' . (int) $_POST['tag_ID'] : 'add-tag', '_wpnonce' );

	$color = sanitize_key( wp_unslash( $_POST['dark_neon_term_color'] ) );

	if ( ! isset( dark_neon_term_colors()[ $color ] ) ) {
		delete_term_meta( $term_id, DARK_NEON_TERM_COLOR_KEY );

		return;
	}

	update_term_meta( $term_id, DARK_NEON_TERM_COLOR_KEY, $color );
}
add_action( 'created_category', 'dark_neon_save_term_color', 10, 1 );
add_action( 'edited_category', 'dark_neon_save_term_color', 10, 1 );

/**
 * Transient holding the number of categories with posts in them.
 */
define( 'DARK_NEON_CATEGORY_COUNT_KEY', 'dark_neon_category_count' );

/**
 * Get the number of non-empty categories.
 */
function dark_neon_category_count() {
	$count = get_transient( DARK_NEON_CATEGORY_COUNT_KEY );

	if ( false !== $count ) {
		return (int) $count;
	}

	$count = dark_neon_count_categories();

	set_transient( DARK_NEON_CATEGORY_COUNT_KEY, $count, DAY_IN_SECONDS );

	return $count;
}

/**
 * Count the non-empty categories.
 */
function dark_neon_count_categories() {
	return (int) wp_count_terms(
		[
			'taxonomy'   => 'category',
			'hide_empty' => true,
		]
	);
}

/**
 * Store the category count.
 */
function dark_neon_store_category_count() {
	set_transient( DARK_NEON_CATEGORY_COUNT_KEY, dark_neon_count_categories(), DAY_IN_SECONDS );
}

/**
 * Transient holding the sidebar category list.
 */
define( 'DARK_NEON_SIDEBAR_TERMS_KEY', 'dark_neon_sidebar_terms' );

/**
 * Get the categories the sidebar lists, cached alongside the other shared reads.
 */
function dark_neon_sidebar_categories() {
	$terms = get_transient( DARK_NEON_SIDEBAR_TERMS_KEY );

	if ( is_array( $terms ) ) {
		return $terms;
	}

	$terms = dark_neon_build_sidebar_categories();

	set_transient( DARK_NEON_SIDEBAR_TERMS_KEY, $terms, DAY_IN_SECONDS );

	return $terms;
}

/**
 * Read the sidebar categories, reduced to what the template renders.
 */
function dark_neon_build_sidebar_categories() {
	$categories = get_categories(
		[
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'number'     => 12,
		]
	);

	if ( ! $categories || is_wp_error( $categories ) ) {
		return [];
	}

	$terms = [];

	foreach ( $categories as $category ) {
		$terms[] = [
			'id'    => (int) $category->term_id,
			'name'  => $category->name,
			'count' => (int) $category->count,
			'url'   => (string) get_category_link( $category->term_id ),
			'icon'  => dark_neon_get_term_icon( $category->term_id ),
			'tint'  => dark_neon_term_tint( $category->term_id ),
		];
	}

	return $terms;
}

/**
 * Store the sidebar category list.
 */
function dark_neon_store_sidebar_categories() {
	set_transient( DARK_NEON_SIDEBAR_TERMS_KEY, dark_neon_build_sidebar_categories(), DAY_IN_SECONDS );
}

/**
 * Transient holding the rendered tag cloud entries.
 */
define( 'DARK_NEON_TAG_CLOUD_KEY', 'dark_neon_tag_cloud' );

/**
 * Get the tag cloud entries for the sidebar.
 */
function dark_neon_tag_cloud() {
	$tags = get_transient( DARK_NEON_TAG_CLOUD_KEY );

	if ( is_array( $tags ) ) {
		return $tags;
	}

	$tags = dark_neon_build_tag_cloud();

	set_transient( DARK_NEON_TAG_CLOUD_KEY, $tags, DAY_IN_SECONDS );

	return $tags;
}

/**
 * Build the tag cloud entries.
 */
function dark_neon_build_tag_cloud() {
	$terms = get_tags(
		[
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
			'number'     => 18,
		]
	);

	$tags = [];

	if ( ! $terms || is_wp_error( $terms ) ) {
		return $tags;
	}

	foreach ( $terms as $term ) {
		$tags[] = [
			'name' => $term->name,
			'url'  => (string) get_tag_link( $term->term_id ),
		];
	}

	return $tags;
}

/**
 * Store the tag cloud entries.
 */
function dark_neon_store_tag_cloud() {
	set_transient( DARK_NEON_TAG_CLOUD_KEY, dark_neon_build_tag_cloud(), DAY_IN_SECONDS );
}

/**
 * Rebuild the category count when the set of categories changes.
 */
function dark_neon_flush_term_cache() {
	dark_neon_store_category_count();
	dark_neon_store_sidebar_categories();
}
add_action( 'edited_category', 'dark_neon_flush_term_cache', 20 );
add_action( 'created_category', 'dark_neon_flush_term_cache', 20 );
add_action( 'delete_category', 'dark_neon_flush_term_cache', 20 );

/**
 * Rebuild the tag cloud when a tag changes.
 */
function dark_neon_flush_tag_cloud() {
	dark_neon_store_tag_cloud();
}
add_action( 'edited_post_tag', 'dark_neon_flush_tag_cloud', 20 );
add_action( 'created_post_tag', 'dark_neon_flush_tag_cloud', 20 );
add_action( 'delete_post_tag', 'dark_neon_flush_tag_cloud', 20 );
