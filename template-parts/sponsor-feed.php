<?php
/**
 * Roomy sponsor block, used in listing views and on single posts.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_context = isset( $args['context'] ) ? (string) $args['context'] : 'archive';
$dark_neon_sponsor = dark_neon_get_sponsor( $dark_neon_context );

if ( null === $dark_neon_sponsor ) {
	return;
}

$dark_neon_lead = ! empty( $args['lead'] );
$dark_neon_feed = isset( $args['space'] ) && 'feed' === $args['space'];

if ( $dark_neon_lead ) {
	$dark_neon_gap = $dark_neon_feed ? 'mb-10' : 'mb-6';
} else {
	$dark_neon_gap = $dark_neon_feed ? 'my-10' : 'mt-6';
}

$dark_neon_outer = 'dn-sponsor isolate relative ' . $dark_neon_gap . ' overflow-hidden rounded-sharp border border-warm/20 bg-panel';

?>
<aside aria-label="<?php esc_attr_e( 'Sponsor', 'dark-neon' ); ?>"
	class="<?php echo esc_attr( $dark_neon_outer ); ?>">
	<div class="relative flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:gap-8 sm:p-8">
		<div class="min-w-0">
			<p class="inline-flex items-center gap-2 rounded-sharp border border-warm/30 bg-warm/10 px-2.5 py-1.5 text-[10px] font-black uppercase tracking-widest text-warm">
				<i class="fa-solid fa-bullhorn text-[9px]" aria-hidden="true"></i>
				<?php echo esc_html( $dark_neon_sponsor['badge'] ); ?>
			</p>

			<h2 class="mt-3 font-display text-lg font-bold tracking-[-0.02em] text-bright sm:text-2xl">
				<?php echo esc_html( $dark_neon_sponsor['title'] ); ?>
			</h2>

			<?php if ( '' !== $dark_neon_sponsor['text'] ) : ?>
				<p class="mt-2 max-w-2xl text-[13px] leading-relaxed text-accent">
					<?php echo esc_html( $dark_neon_sponsor['text'] ); ?>
				</p>
			<?php endif; ?>
		</div>

		<?php if ( '' !== $dark_neon_sponsor['url'] ) : ?>
			<a href="<?php echo esc_url( $dark_neon_sponsor['url'] ); ?>" rel="noopener sponsored external"
				class="inline-flex w-full shrink-0 items-center justify-center gap-2 self-start rounded-sharp bg-warm px-5 py-3 text-[11px] font-black uppercase tracking-wider text-surface transition-shadow min-h-[44px] hover:shadow-pinkglow sm:w-auto sm:self-auto md:min-h-0">
				<i class="fa-solid fa-arrow-up-right-from-square text-[10px]" aria-hidden="true"></i>
				<?php echo esc_html( $dark_neon_sponsor['label'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</aside>
