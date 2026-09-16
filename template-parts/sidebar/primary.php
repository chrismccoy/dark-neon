<?php
/**
 * Sidebar primary navigation.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_nav_menu( 'sidebar_primary' ) ) {
	return;
}

?>
<nav aria-label="<?php esc_attr_e( 'Primary', 'dark-neon' ); ?>">
	<ul class="space-y-1">
		<?php dark_neon_nav_menu( 'sidebar_primary', [ 'dn_layout' => 'sidebar', 'items_wrap' => '%3$s' ] ); ?>
	</ul>
</nav>
