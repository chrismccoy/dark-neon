<?php
/**
 * Font Awesome icon picker for navigation menu items and category terms.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta key holding the icon class for a navigation menu item.
 */
define( 'DARK_NEON_MENU_ICON_KEY', '_dark_neon_icon' );

/**
 * Meta key holding the icon class for a taxonomy term.
 */
define( 'DARK_NEON_TERM_ICON_KEY', '_dark_neon_term_icon' );

/**
 * Get the icon stored with a navigation menu item.
 */
function dark_neon_get_menu_icon( $item_id ) {
	$icon = get_post_meta( (int) $item_id, DARK_NEON_MENU_ICON_KEY, true );

	return is_string( $icon ) ? $icon : '';
}

/**
 * Get the icon stored against a taxonomy term.
 */
function dark_neon_get_term_icon( $term_id ) {
	$icon = get_term_meta( (int) $term_id, DARK_NEON_TERM_ICON_KEY, true );

	return is_string( $icon ) ? $icon : '';
}

/**
 * Render the picker control markup.
 */
function dark_neon_render_icon_control( $field_id, $field_name, $icon ) {
	$class = dark_neon_icon_class( $icon );
	?>
	<span class="dn-icon-control">
		<span class="dn-icon-preview<?php echo $icon ? ' is-set' : ''; ?>">
			<i class="dn-icon-preview__glyph <?php echo esc_attr( $class ); ?>" aria-hidden="true"></i>
		</span>
		<input type="text"
			id="<?php echo esc_attr( $field_id ); ?>"
			name="<?php echo esc_attr( $field_name ); ?>"
			value="<?php echo esc_attr( $icon ); ?>"
			class="dn-icon-input"
			placeholder="<?php esc_attr_e( 'No icon selected', 'dark-neon' ); ?>"
			readonly>
		<button type="button" class="button dn-icon-open" data-target="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Pick', 'dark-neon' ); ?>
		</button>
		<button type="button" class="button dn-icon-clear" data-target="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Clear', 'dark-neon' ); ?>
		</button>
	</span>
	<?php
}

/**
 * Add the icon field to the menu item editor.
 */
function dark_neon_menu_item_icon_field( $item_id ) {
	$field_id = 'dark-neon-icon-' . (int) $item_id;
	?>
	<p class="field-dark-neon-icon description description-wide">
		<label for="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Font Awesome icon', 'dark-neon' ); ?>
		</label>
		<?php
		dark_neon_render_icon_control(
			$field_id,
			'dark_neon_icon[' . (int) $item_id . ']',
			dark_neon_get_menu_icon( $item_id )
		);
		?>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'dark_neon_menu_item_icon_field', 10, 1 );

/**
 * Save the icon chosen for a menu item.
 */
function dark_neon_save_menu_item_icon( $menu_id, $menu_item_dbid ) {
	unset( $menu_id );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	check_admin_referer( 'update-nav_menu', 'update-nav-menu-nonce' );

	if ( ! isset( $_POST['dark_neon_icon'] ) || ! is_array( $_POST['dark_neon_icon'] ) ) {
		return;
	}

	$submitted = wp_unslash( $_POST['dark_neon_icon'] );

	if ( ! isset( $submitted[ $menu_item_dbid ] ) ) {
		delete_post_meta( $menu_item_dbid, DARK_NEON_MENU_ICON_KEY );

		return;
	}

	$icon = dark_neon_sanitize_icon( $submitted[ $menu_item_dbid ] );

	if ( '' === $icon ) {
		delete_post_meta( $menu_item_dbid, DARK_NEON_MENU_ICON_KEY );

		return;
	}

	update_post_meta( $menu_item_dbid, DARK_NEON_MENU_ICON_KEY, $icon );
}
add_action( 'wp_update_nav_menu_item', 'dark_neon_save_menu_item_icon', 10, 2 );

/**
 * Render the icon field on the add category screen.
 */
function dark_neon_term_icon_add_field() {
	?>
	<div class="form-field term-dark-neon-icon-wrap">
		<label for="dark-neon-term-icon"><?php esc_html_e( 'Font Awesome icon', 'dark-neon' ); ?></label>
		<?php dark_neon_render_icon_control( 'dark-neon-term-icon', 'dark_neon_term_icon', '' ); ?>
		<p><?php esc_html_e( 'Shown beside this category in the sidebar, on card badges and in breadcrumbs.', 'dark-neon' ); ?></p>
	</div>
	<?php
}
add_action( 'category_add_form_fields', 'dark_neon_term_icon_add_field' );

/**
 * Render the icon field on the edit category screen.
 */
function dark_neon_term_icon_edit_field( $term ) {
	?>
	<tr class="form-field term-dark-neon-icon-wrap">
		<th scope="row">
			<label for="dark-neon-term-icon"><?php esc_html_e( 'Font Awesome icon', 'dark-neon' ); ?></label>
		</th>
		<td>
			<?php
			dark_neon_render_icon_control(
				'dark-neon-term-icon',
				'dark_neon_term_icon',
				dark_neon_get_term_icon( $term->term_id )
			);
			?>
			<p class="description">
				<?php esc_html_e( 'Shown beside this category in the sidebar, on card badges and in breadcrumbs.', 'dark-neon' ); ?>
			</p>
		</td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'dark_neon_term_icon_edit_field', 10, 1 );

/**
 * Save the icon chosen for a category term.
 */
function dark_neon_save_term_icon( $term_id ) {
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}

	if ( ! isset( $_POST['dark_neon_term_icon'] ) ) {
		return;
	}

	check_admin_referer( isset( $_POST['tag_ID'] ) ? 'update-tag_' . (int) $_POST['tag_ID'] : 'add-tag', '_wpnonce' );

	$icon = dark_neon_sanitize_icon( sanitize_text_field( wp_unslash( $_POST['dark_neon_term_icon'] ) ) );

	if ( '' === $icon ) {
		delete_term_meta( $term_id, DARK_NEON_TERM_ICON_KEY );

		return;
	}

	update_term_meta( $term_id, DARK_NEON_TERM_ICON_KEY, $icon );
}
add_action( 'created_category', 'dark_neon_save_term_icon', 10, 1 );
add_action( 'edited_category', 'dark_neon_save_term_icon', 10, 1 );

/**
 * Print the shared picker modal in the admin footer.
 */
function dark_neon_icon_picker_modal() {
	$screen = get_current_screen();

	if ( ! $screen instanceof WP_Screen ) {
		return;
	}

	$allowed = [ 'nav-menus', 'edit-category', 'category' ];

	if ( ! in_array( $screen->id, $allowed, true ) ) {
		return;
	}
	?>
	<div class="dn-icon-modal" id="dn-icon-modal" role="dialog" aria-modal="true" aria-labelledby="dn-icon-modal-title" hidden>
		<div class="dn-icon-modal__backdrop" data-dn-close></div>
		<div class="dn-icon-modal__panel">
			<div class="dn-icon-modal__head">
				<h2 id="dn-icon-modal-title"><?php esc_html_e( 'Choose an icon', 'dark-neon' ); ?></h2>
				<button type="button" class="button-link dn-icon-modal__close" data-dn-close>
					<span class="screen-reader-text"><?php esc_html_e( 'Close', 'dark-neon' ); ?></span>
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="dn-icon-modal__controls">
				<label class="screen-reader-text" for="dn-icon-search"><?php esc_html_e( 'Search icons', 'dark-neon' ); ?></label>
				<input type="search" id="dn-icon-search" class="dn-icon-search" placeholder="<?php esc_attr_e( 'Search icons&hellip;', 'dark-neon' ); ?>" autocomplete="off">
				<div class="dn-icon-groups" role="tablist"></div>
			</div>
			<div class="dn-icon-grid" role="listbox" aria-labelledby="dn-icon-modal-title" tabindex="0"></div>
			<p class="dn-icon-empty" hidden><?php esc_html_e( 'No icons match that search.', 'dark-neon' ); ?></p>
		</div>
	</div>
	<?php
}
add_action( 'admin_footer', 'dark_neon_icon_picker_modal' );

/**
 * Meta key holding the pill colour chosen for a navigation menu item.
 */
define( 'DARK_NEON_MENU_PILL_KEY', '_dark_neon_pill_color' );

/**
 * Get the pill colour stored with a navigation menu item.
 */
function dark_neon_get_menu_pill_color( $item_id ) {
	$color = get_post_meta( (int) $item_id, DARK_NEON_MENU_PILL_KEY, true );

	return is_string( $color ) ? $color : '';
}

/**
 * Get the colour choices offered for a pill, including the two defaults.
 */
function dark_neon_pill_color_choices() {
	return [
		''       => esc_html__( 'Automatic (follows position)', 'dark-neon' ),
		'pink'   => esc_html__( 'Pink', 'dark-neon' ),
		'violet' => esc_html__( 'Violet', 'dark-neon' ),
		'amber'  => esc_html__( 'Amber', 'dark-neon' ),
		'rose'   => esc_html__( 'Bright pink', 'dark-neon' ),
		'cyan'   => esc_html__( 'Cyan', 'dark-neon' ),
		'teal'   => esc_html__( 'Teal', 'dark-neon' ),
		'none'   => esc_html__( 'Outline only', 'dark-neon' ),
	];
}

/**
 * Get the swatch colour used to preview a choice in the menu editor.
 */
function dark_neon_pill_swatch( $key ) {
	$swatches = [
		'pink'   => '#f472b6',
		'violet' => '#a78bfa',
		'amber'  => '#fbbf24',
		'rose'   => '#ff6ec7',
		'cyan'   => '#22d3ee',
		'teal'   => '#5eead4',
	];

	return isset( $swatches[ $key ] ) ? $swatches[ $key ] : '';
}

/**
 * Add the pill colour field to the menu item editor.
 */
function dark_neon_menu_item_pill_field( $item_id ) {
	$item_id  = (int) $item_id;
	$field_id = 'dark-neon-pill-' . $item_id;
	$current  = dark_neon_get_menu_pill_color( $item_id );
	?>
	<p class="field-dark-neon-pill description description-wide">
		<label for="<?php echo esc_attr( $field_id ); ?>">
			<?php esc_html_e( 'Pill colour', 'dark-neon' ); ?>
		</label>
		<span class="dn-pill-control">
			<span class="dn-pill-swatch" style="background:<?php echo esc_attr( dark_neon_pill_swatch( $current ) ); ?>"></span>
			<select id="<?php echo esc_attr( $field_id ); ?>"
				name="dark_neon_pill_color[<?php echo esc_attr( (string) $item_id ); ?>]"
				class="dn-pill-select widefat">
				<?php foreach ( dark_neon_pill_color_choices() as $dark_neon_value => $dark_neon_label ) : ?>
					<option value="<?php echo esc_attr( $dark_neon_value ); ?>"
						data-swatch="<?php echo esc_attr( dark_neon_pill_swatch( $dark_neon_value ) ); ?>"
						<?php selected( $current, $dark_neon_value ); ?>>
						<?php echo esc_html( $dark_neon_label ); ?>
					</option>
				<?php endforeach; ?>
			</select>
		</span>
		<span class="description dn-pill-note">
			<?php esc_html_e( 'Applies to the Header - Filter Pills location only.', 'dark-neon' ); ?>
		</span>
	</p>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'dark_neon_menu_item_pill_field', 11, 1 );

/**
 * Save the pill colour chosen for a menu item.
 */
function dark_neon_save_menu_item_pill_color( $menu_id, $menu_item_dbid ) {
	unset( $menu_id );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	check_admin_referer( 'update-nav_menu', 'update-nav-menu-nonce' );

	if ( ! isset( $_POST['dark_neon_pill_color'] ) || ! is_array( $_POST['dark_neon_pill_color'] ) ) {
		return;
	}

	$submitted = wp_unslash( $_POST['dark_neon_pill_color'] );

	if ( ! isset( $submitted[ $menu_item_dbid ] ) ) {
		return;
	}

	$value = sanitize_key( $submitted[ $menu_item_dbid ] );

	if ( '' === $value || ! array_key_exists( $value, dark_neon_pill_color_choices() ) ) {
		delete_post_meta( $menu_item_dbid, DARK_NEON_MENU_PILL_KEY );

		return;
	}

	update_post_meta( $menu_item_dbid, DARK_NEON_MENU_PILL_KEY, $value );
}
add_action( 'wp_update_nav_menu_item', 'dark_neon_save_menu_item_pill_color', 10, 2 );
