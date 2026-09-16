<?php
/**
 * Sidebar category list.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_categories = dark_neon_sidebar_categories();

if ( ! $dark_neon_categories ) {
	return;
}

?>
<hr class="border-hair">

<h2 class="mb-4 px-3 text-[10px] font-bold uppercase tracking-mega text-muted">
	<?php esc_html_e( 'Categories', 'dark-neon' ); ?>
</h2>

<nav aria-label="<?php esc_attr_e( 'Categories', 'dark-neon' ); ?>">
	<ul class="space-y-1">
		<?php foreach ( $dark_neon_categories as $dark_neon_category ) : ?>
			<?php
			$dark_neon_is_current = is_category( $dark_neon_category['id'] );
			$dark_neon_icon       = dark_neon_get_icon(
				$dark_neon_category['icon'],
				'w-4 text-[11px] ' . $dark_neon_category['tint']
			);
			?>
			<li>
				<a href="<?php echo esc_url( $dark_neon_category['url'] ); ?>"
					class="group/cat flex items-center gap-3 rounded-sharp px-3 py-2 text-[11px] font-medium uppercase tracking-[0.1em] transition-colors min-h-[44px] md:min-h-0 <?php echo $dark_neon_is_current ? 'bg-pop/10 text-pop' : 'text-accent hover:bg-panel hover:text-bright'; ?>"
					<?php echo $dark_neon_is_current ? ' aria-current="page"' : ''; ?>>
					<?php echo wp_kses_post( $dark_neon_icon ); ?>
					<span><?php echo esc_html( $dark_neon_category['name'] ); ?></span>
					<span class="ml-auto rounded-[6px] border border-hair bg-panel px-1.5 py-0.5 text-[10px] font-bold text-muted transition-colors group-hover/cat:border-subtle group-hover/cat:text-accent">
						<?php echo esc_html( number_format_i18n( $dark_neon_category['count'] ) ); ?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
