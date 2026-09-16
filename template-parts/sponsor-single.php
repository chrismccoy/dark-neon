<?php
/**
 * Sponsor block, above a single post, and under the media on single posts.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_context = isset( $args['context'] ) ? (string) $args['context'] : 'single';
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
	<div class="relative flex flex-wrap items-center gap-x-6 gap-y-4 p-5">
		<p class="inline-flex shrink-0 items-center gap-2 rounded-sharp border border-warm/30 bg-warm/10 px-2.5 py-1.5 text-[10px] font-black uppercase tracking-widest text-warm">
			<i class="fa-solid fa-bullhorn text-[9px]" aria-hidden="true"></i>
			<?php echo esc_html( $dark_neon_sponsor['badge'] ); ?>
		</p>

		<p class="min-w-0 basis-full text-[13px] leading-relaxed text-accent sm:basis-0 sm:flex-1">
			<strong class="text-bright"><?php echo esc_html( $dark_neon_sponsor['title'] ); ?></strong>
			<?php if ( '' !== $dark_neon_sponsor['text'] ) : ?>
				&mdash; <?php echo esc_html( $dark_neon_sponsor['text'] ); ?>
			<?php endif; ?>
		</p>

		<?php if ( '' !== $dark_neon_sponsor['url'] ) : ?>
			<a href="<?php echo esc_url( $dark_neon_sponsor['url'] ); ?>" rel="noopener sponsored external"
				class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-sharp bg-warm px-4 py-3 text-[11px] font-black uppercase tracking-wider text-surface transition-opacity min-h-[44px] hover:opacity-90 sm:w-auto sm:justify-start md:min-h-0 md:py-2">
				<?php echo esc_html( $dark_neon_sponsor['label'] ); ?>
				<i class="fa-solid fa-arrow-right text-[9px]" aria-hidden="true"></i>
			</a>
		<?php endif; ?>
	</div>
</aside>
