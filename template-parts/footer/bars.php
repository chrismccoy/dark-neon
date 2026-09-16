<?php
/**
 * Fixed bottom navigation bars.
 */

defined( 'ABSPATH' ) || exit;

?>
<?php if ( has_nav_menu( 'bar_desktop' ) ) : ?>
	<nav aria-label="<?php esc_attr_e( 'Quick links', 'dark-neon' ); ?>"
		class="fixed inset-x-0 bottom-0 z-50 hidden grid-cols-7 border-t border-hair bg-surface/90 backdrop-blur-xl md:grid">
		<?php dark_neon_nav_menu( 'bar_desktop', [ 'dn_layout' => 'stacked', 'items_wrap' => '%3$s' ] ); ?>
	</nav>
<?php endif; ?>

<?php if ( has_nav_menu( 'bar_mobile' ) ) : ?>
	<nav aria-label="<?php esc_attr_e( 'Mobile', 'dark-neon' ); ?>"
		class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-4 border-t border-hair bg-surface/90 backdrop-blur-xl md:hidden">
		<?php dark_neon_nav_menu( 'bar_mobile', [ 'dn_layout' => 'stacked', 'items_wrap' => '%3$s' ] ); ?>
	</nav>
<?php endif; ?>
