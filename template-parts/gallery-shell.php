<?php
/**
 * Gallery shell.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$dark_neon_ids     = isset( $args['ids'] ) ? (array) $args['ids'] : dark_neon_get_gallery_ids( $dark_neon_post_id, 0 );

if ( ! $dark_neon_ids ) {
	return;
}

$dark_neon_total = count( $dark_neon_ids );

$dark_neon_limit = max( 1, (int) apply_filters( 'dark_neon_gallery_render_limit', 36 ) );
$dark_neon_shown = array_slice( $dark_neon_ids, 0, $dark_neon_limit );

dark_neon_prime_gallery_ids( $dark_neon_shown );

$dark_neon_bytes = dark_neon_get_gallery_bytes( $dark_neon_post_id );

?>
<section aria-label="<?php esc_attr_e( 'Gallery', 'dark-neon' ); ?>" class="my-6 rounded-sharp border border-hair bg-panel">

	<header class="flex flex-wrap items-center justify-between gap-3 border-b border-subtle px-4 py-3">
		<h2 class="m-0 inline-flex items-center gap-2 border-0 p-0 text-[11px] font-black uppercase tracking-wider text-bright">
			<i class="fa-solid fa-images text-[11px] text-pop" aria-hidden="true"></i>
			<?php esc_html_e( 'Gallery', 'dark-neon' ); ?>
			<span class="text-[10px] font-bold tracking-widest text-accent">
				<?php
				printf(
					esc_html__( '%1$s photos &middot; %2$s', 'dark-neon' ),
					esc_html( number_format_i18n( $dark_neon_total ) ),
					esc_html( size_format( $dark_neon_bytes ) )
				);
				?>
			</span>
		</h2>

		<?php if ( dark_neon_zip_supported() ) : ?>
			<button type="button" class="inline-flex items-center gap-2 rounded-sharp bg-pop px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-surface transition-opacity hover:opacity-90 dn-zip" data-post="<?php echo esc_attr( (string) $dark_neon_post_id ); ?>">
				<i class="fa-solid fa-file-zipper text-[11px]" aria-hidden="true"></i>
				<span class="dn-zip-label"><?php esc_html_e( 'Download ZIP', 'dark-neon' ); ?></span>
			</button>
		<?php endif; ?>
	</header>

	<div class="p-4">
		<div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6">
			<?php foreach ( $dark_neon_shown as $dark_neon_index => $dark_neon_attachment_id ) : ?>
				<?php
				$dark_neon_full = wp_get_attachment_image_url( $dark_neon_attachment_id, 'full' );
				$dark_neon_alt  = get_post_meta( $dark_neon_attachment_id, '_wp_attachment_image_alt', true );
				?>
				<a href="<?php echo esc_url( (string) $dark_neon_full ); ?>"
					class="dn-card group/thumb block"
					aria-label="<?php echo esc_attr( sprintf(  __( 'Open image %1$s of %2$s', 'dark-neon' ), number_format_i18n( $dark_neon_index + 1 ), number_format_i18n( $dark_neon_total ) ) ); ?>">
					<div class="dn-thumb relative flex items-center justify-center overflow-hidden rounded-sharp border border-hair bg-panel aspect-[3/4] <?php echo esc_attr( dark_neon_tone_class( $dark_neon_attachment_id ) ); ?>">
						<?php
						echo wp_get_attachment_image(
							$dark_neon_attachment_id,
							'dark-neon-tile',
							false,
							[
								'class'    => 'absolute inset-0 h-full w-full object-cover',
								'loading'  => $dark_neon_index < 6 ? 'eager' : 'lazy',
								'decoding' => 'async',
								'alt'      => is_string( $dark_neon_alt ) ? $dark_neon_alt : '',
							]
						);
						?>

						<span class="pointer-events-none absolute inset-x-0 bottom-0 z-[1] h-[45%] bg-gradient-to-t from-surface/85" aria-hidden="true"></span>

						<span class="absolute bottom-1.5 left-1.5 z-10 rounded-sharp bg-surface/90 px-1.5 py-0.5 text-[10px] font-bold tracking-widest text-bright">
							<?php echo esc_html( number_format_i18n( $dark_neon_index + 1 ) ); ?>
						</span>

						<span class="pointer-events-none absolute inset-x-1.5 top-1.5 z-[3] flex justify-between opacity-0 transition-opacity group-hover/thumb:opacity-100" aria-hidden="true">
							<span class="h-3.5 w-3.5 border-l border-t border-pop"></span>
							<span class="h-3.5 w-3.5 border-r border-t border-pop"></span>
						</span>
						<span class="pointer-events-none absolute inset-x-1.5 bottom-1.5 z-[3] flex justify-between opacity-0 transition-opacity group-hover/thumb:opacity-100" aria-hidden="true">
							<span class="h-3.5 w-3.5 border-b border-l border-pop"></span>
							<span class="h-3.5 w-3.5 border-b border-r border-pop"></span>
						</span>

						<span class="absolute inset-0 z-[2] flex items-center justify-center bg-surface/55 opacity-0 transition-opacity group-hover/thumb:opacity-100" aria-hidden="true">
							<span class="inline-flex items-center gap-1.5 rounded-sharp bg-pop px-2.5 py-[5px] text-[10px] font-black uppercase tracking-widest text-surface">
								<i class="fa-solid fa-expand text-[9px]"></i> <?php esc_html_e( 'View', 'dark-neon' ); ?>
							</span>
						</span>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</div>

	<footer class="flex flex-wrap items-center justify-between gap-3 border-t border-subtle px-4 py-3">
		<p class="text-[10px] font-bold uppercase tracking-widest text-accent">
			<?php
			if ( count( $dark_neon_shown ) < $dark_neon_total ) {
				printf(
					esc_html__( 'showing %1$s of %2$s photos', 'dark-neon' ),
					esc_html( number_format_i18n( count( $dark_neon_shown ) ) ),
					esc_html( number_format_i18n( $dark_neon_total ) )
				);
			} else {
				printf(
					esc_html( _n( 'showing %s photo', 'showing %s photos', $dark_neon_total, 'dark-neon' ) ),
					esc_html( number_format_i18n( $dark_neon_total ) )
				);
			}
			?>
		</p>
		<p class="dn-zip-status text-[10px] font-bold uppercase tracking-widest text-accent" role="status" aria-live="polite"></p>
	</footer>
</section>
