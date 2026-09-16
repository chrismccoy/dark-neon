<?php
/**
 * Shown when a query returns no posts.
 */

defined( 'ABSPATH' ) || exit;

?>
<?php if ( ! is_search() ) : ?>
	<section class="rounded-sharp border border-hair bg-panel px-6 py-10 text-center sm:px-8">
		<p class="inline-flex items-center gap-2 rounded-sharp border border-warm/40 bg-surface px-2 py-1 text-[10px] font-black uppercase tracking-widest text-warm">
			<i class="fa-solid fa-circle-info text-[9px]" aria-hidden="true"></i>
			<?php esc_html_e( 'Nothing here', 'dark-neon' ); ?>
		</p>

		<h2 class="mt-4 font-display text-lg font-bold tracking-[-0.02em] text-bright sm:text-2xl">
			<?php esc_html_e( 'No posts found', 'dark-neon' ); ?>
		</h2>

		<p class="mx-auto mt-3 max-w-xl text-[13px] leading-relaxed text-accent">
			<?php esc_html_e( 'There is nothing to show in this view yet.', 'dark-neon' ); ?>
		</p>

		<p class="mt-6">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-2 rounded-sharp bg-pop px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-surface transition-opacity hover:opacity-90">
				<i class="fa-solid fa-house text-[10px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Back home', 'dark-neon' ); ?>
			</a>
		</p>
	</section>
<?php endif; ?>

<?php
get_template_part(
	'template-parts/suggestions',
	null,
	[
		'heading' => is_search()
			? __( 'Try these instead', 'dark-neon' )
			: __( 'Latest posts', 'dark-neon' ),
	]
);
