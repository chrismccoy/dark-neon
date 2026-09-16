<?php
/**
 * Gallery mode post card.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_id    = get_the_ID();
$dark_neon_count = dark_neon_get_gallery_count( $dark_neon_id );
$dark_neon_tone  = dark_neon_tone_class( $dark_neon_id );
$dark_neon_strip = [ '#164e63', '#0e7490', '#18181b' ];

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'dn-card group' ); ?>>
	<a href="<?php the_permalink(); ?>" class="relative z-0 block px-[10px] group/thumb" tabindex="-1" aria-hidden="true">
		<div class="dn-thumb dn-stack relative flex items-center justify-center overflow-hidden rounded-sharp border border-hair bg-panel aspect-[3/4] <?php echo esc_attr( $dark_neon_tone ); ?>">

			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'dark-neon-card-gallery',
					[
						'class'    => 'absolute inset-0 h-full w-full object-cover',
						'loading'  => 'lazy',
						'decoding' => 'async',
						'alt'      => '',
					]
				);
				?>
			<?php else : ?>
				<span class="z-10 text-[11px] font-bold uppercase tracking-[0.2em] opacity-60"><?php echo esc_html( wp_trim_words( get_the_title(), 2, '' ) ); ?></span>
			<?php endif; ?>

			<span class="pointer-events-none absolute inset-x-0 bottom-0 z-[1] h-[45%] bg-gradient-to-t from-surface/85" aria-hidden="true"></span>

			<span class="pointer-events-none absolute left-2 top-2 z-[3] rounded-[6px] border border-warm/20 bg-surface/70 px-2 py-1 text-[9px] font-bold tracking-[0.16em] text-warm backdrop-blur-sm">
				<?php echo esc_html( get_the_date( "'y m d" ) ); ?>
			</span>

			<?php if ( is_sticky() ) : ?>
				<span class="absolute right-1.5 top-1.5 z-10 inline-flex items-center gap-1.5 rounded-sharp bg-warm px-1.5 py-0.5 text-[10px] font-black uppercase tracking-widest text-surface">
					<span class="h-1.5 w-1.5 rounded-full bg-surface motion-safe:animate-pulse"></span>
					<?php esc_html_e( 'Featured', 'dark-neon' ); ?>
				</span>
			<?php endif; ?>

			<span class="absolute bottom-1.5 left-1.5 z-[3] flex gap-[3px]" aria-hidden="true">
				<?php foreach ( $dark_neon_strip as $dark_neon_swatch ) : ?>
					<i class="block h-3.5 w-3.5 rounded-[2px] border border-white/10" style="background:<?php echo esc_attr( $dark_neon_swatch ); ?>"></i>
				<?php endforeach; ?>
			</span>

			<?php if ( $dark_neon_count ) : ?>
				<span class="absolute bottom-1.5 right-1.5 z-10 inline-flex items-center gap-1.5 rounded-sharp bg-surface/90 px-1.5 py-0.5 text-[10px] font-bold tracking-widest text-bright">
					<i class="fa-solid fa-images text-[9px] text-pop" aria-hidden="true"></i>
					<?php echo esc_html( number_format_i18n( $dark_neon_count ) ); ?>
				</span>
			<?php endif; ?>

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

	<div class="mt-3 px-[10px]">
		<h2 class="font-display text-[15px] font-semibold leading-[1.35] tracking-[-0.01em] text-bright">
			<a href="<?php the_permalink(); ?>" class="transition-colors"><?php the_title(); ?></a>
		</h2>
		<?php
		dark_neon_card_meta_row( $dark_neon_id );
		dark_neon_card_taxonomy( $dark_neon_id );
		?>
	</div>
</article>
