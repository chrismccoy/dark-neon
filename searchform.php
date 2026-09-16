<?php
/**
 * Search form.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_field_id = 'dn-search-' . wp_unique_id();

$dark_neon_clear = ! empty( $args['dn_clear'] );

?>
<form role="search" method="get" class="flex w-full items-center gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div class="dn-search-shell relative flex-1">
		<i class="dn-search-icon fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[12px] text-muted transition-colors" aria-hidden="true"></i>
		<label class="screen-reader-text" for="<?php echo esc_attr( $dark_neon_field_id ); ?>">
			<?php esc_html_e( 'Search for:', 'dark-neon' ); ?>
		</label>
		<input type="search"
			id="<?php echo esc_attr( $dark_neon_field_id ); ?>"
			class="dn-search-field h-10 w-full rounded-sharp border border-hair bg-panel/70 pl-11 pr-3.5 text-[13px] text-bright transition-colors placeholder:text-muted focus:border-pop/50 focus:bg-panel"
			placeholder="<?php esc_attr_e( 'Search&hellip;', 'dark-neon' ); ?>"
			value="<?php echo $dark_neon_clear ? '' : get_search_query(); ?>"
			name="s">
	</div>
	<button type="submit" class="h-10 shrink-0 rounded-sharp bg-pop px-5 text-[11px] font-black uppercase tracking-wider text-surface transition-shadow hover:shadow-glow">
		<?php echo esc_html_x( 'Search', 'submit button', 'dark-neon' ); ?>
	</button>
</form>
