<?php
/**
 * Sidebar friends list.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_nav_menu( 'friends' ) ) {
	return;
}

?>
<hr class="border-hair">

<h2 class="mb-4 px-3 text-[10px] font-bold uppercase tracking-mega text-muted">
	<?php esc_html_e( 'Friends', 'dark-neon' ); ?>
</h2>

<nav aria-label="<?php esc_attr_e( 'Friends', 'dark-neon' ); ?>">
	<ul class="space-y-1">
		<?php dark_neon_nav_menu( 'friends', [ 'dn_layout' => 'friends', 'items_wrap' => '%3$s' ] ); ?>
	</ul>
</nav>
