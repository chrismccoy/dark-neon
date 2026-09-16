<?php
/**
 * Hero for search results.
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$dark_neon_found = (int) $wp_query->found_posts;

?>
<section class="dn-hero isolate relative mb-10 overflow-hidden rounded-sharp border border-hair bg-panel">
	<div class="relative p-5 sm:p-7">
		<?php dark_neon_breadcrumbs(); ?>

		<p class="inline-flex items-center gap-2 rounded-sharp border border-pop/40 bg-surface px-2 py-1 text-[10px] font-black uppercase tracking-widest text-pop">
			<i class="fa-solid fa-magnifying-glass text-[9px]" aria-hidden="true"></i>
			<?php esc_html_e( 'Search', 'dark-neon' ); ?>
		</p>

		<h1 class="mt-3 font-display text-hero font-bold uppercase text-bright">
			<?php esc_html_e( 'Search', 'dark-neon' ); ?> <span class="text-pop"><?php esc_html_e( 'results', 'dark-neon' ); ?></span>
		</h1>

		<div class="mt-5 max-w-2xl"><?php get_search_form(); ?></div>

		<p class="mt-4 text-[11px] text-accent">
			<?php
			printf(
				esc_html( _n( '%1$s result for &ldquo;%2$s&rdquo;', '%1$s results for &ldquo;%2$s&rdquo;', $dark_neon_found, 'dark-neon' ) ),
				'<strong class="text-bright">' . esc_html( number_format_i18n( $dark_neon_found ) ) . '</strong>',
				esc_html( get_search_query() )
			);
			?>
		</p>
	</div>
</section>
