<?php
/**
 * Sticky filter pill row under the masthead.
 */

defined( 'ABSPATH' ) || exit;

if ( ! has_nav_menu( 'pills' ) ) {
	return;
}

?>
<div class="sticky top-masthead z-40 border-b border-hair bg-surface/85 backdrop-blur-xl">
	<nav aria-label="<?php esc_attr_e( 'Filters', 'dark-neon' ); ?>">
		<ul class="dn-rail [-ms-overflow-style:none] [scrollbar-width:none] flex items-center gap-2 overflow-x-auto px-5 py-3.5">
			<?php dark_neon_nav_menu( 'pills', [ 'dn_layout' => 'pill', 'items_wrap' => '%3$s' ] ); ?>
		</ul>
	</nav>
</div>
