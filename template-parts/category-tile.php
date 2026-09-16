<?php
/**
 * One tile on the categories directory page.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_term = isset( $args['term'] ) ? $args['term'] : null;

if ( ! $dark_neon_term instanceof WP_Term ) {
	return;
}

$dark_neon_is_gallery = dark_neon_is_gallery_mode();
$dark_neon_image_id   = dark_neon_get_term_image_id( $dark_neon_term->term_id );
$dark_neon_icon       = dark_neon_get_term_icon( $dark_neon_term->term_id );
$dark_neon_tone       = dark_neon_tone_class( $dark_neon_term->term_id );
$dark_neon_aspect     = $dark_neon_is_gallery ? 'aspect-[3/4]' : 'aspect-video';
$dark_neon_wrapper    = $dark_neon_is_gallery ? 'relative z-0 block px-[10px] group/thumb' : 'group/thumb block';
$dark_neon_stack      = $dark_neon_is_gallery ? ' dn-stack' : '';
$dark_neon_tint       = dark_neon_term_tint( $dark_neon_term->term_id, 'chip' );
$dark_neon_icon_tint  = dark_neon_term_tint( $dark_neon_term->term_id );

?>
<article class="dn-card group">
	<a href="<?php echo esc_url( (string) get_category_link( $dark_neon_term->term_id ) ); ?>"
		class="<?php echo esc_attr( $dark_neon_wrapper ); ?>"
		aria-label="<?php echo esc_attr( sprintf( __( '%s category', 'dark-neon' ), $dark_neon_term->name ) ); ?>">
		<div class="dn-thumb<?php echo esc_attr( $dark_neon_stack ); ?> relative flex items-center justify-center overflow-hidden rounded-sharp border border-hair bg-panel <?php echo esc_attr( $dark_neon_aspect . ' ' . $dark_neon_tone ); ?>">

			<?php if ( $dark_neon_image_id ) : ?>
				<?php
				echo wp_get_attachment_image(
					$dark_neon_image_id,
					$dark_neon_is_gallery ? 'dark-neon-card-gallery' : 'dark-neon-card-video',
					false,
					[
						'class'    => 'absolute inset-0 h-full w-full object-cover',
						'loading'  => 'lazy',
						'decoding' => 'async',
						'alt'      => '',
					]
				);
				?>
			<?php elseif ( '' !== $dark_neon_icon ) : ?>
				<?php echo wp_kses_post( dark_neon_get_icon( $dark_neon_icon, 'absolute left-1/2 top-1/2 z-[1] -translate-x-1/2 -translate-y-[62%] text-[40px] opacity-45 ' . $dark_neon_icon_tint ) ); ?>
			<?php endif; ?>

			<span class="pointer-events-none absolute inset-x-0 bottom-0 z-[1] h-[45%] bg-gradient-to-t from-surface/85" aria-hidden="true"></span>

			<span class="absolute left-1.5 top-1.5 z-[3] rounded-sharp border border-hair bg-surface/90 px-1.5 py-0.5 text-[10px] font-bold tracking-widest text-bright">
				<i class="fa-solid <?php echo esc_attr( $dark_neon_is_gallery ? 'fa-images' : 'fa-video' ); ?> mr-1 text-[9px] text-pop" aria-hidden="true"></i>
				<?php
				printf(
					esc_html(
						$dark_neon_is_gallery
							? _n( '%s set', '%s sets', (int) $dark_neon_term->count, 'dark-neon' )
							: _n( '%s video', '%s videos', (int) $dark_neon_term->count, 'dark-neon' )
					),
					esc_html( number_format_i18n( $dark_neon_term->count ) )
				);
				?>
			</span>

			<span class="absolute right-1.5 top-1.5 z-[3] inline-flex items-center gap-1 rounded-sharp border bg-surface/90 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-widest <?php echo esc_attr( $dark_neon_tint ); ?>">
				<?php echo wp_kses_post( dark_neon_get_icon( $dark_neon_icon, 'mr-1 text-[9px]' ) ); ?>
				<?php echo esc_html( $dark_neon_term->name ); ?>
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
</article>
