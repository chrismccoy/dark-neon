<?php
/**
 * Video mode post card.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_id       = get_the_ID();
$dark_neon_duration = dark_neon_get_video_duration( $dark_neon_id );
$dark_neon_tone     = dark_neon_tone_class( $dark_neon_id );

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'dn-card group' ); ?>>
	<a href="<?php the_permalink(); ?>" class="group/thumb block" tabindex="-1" aria-hidden="true">
		<div class="dn-thumb relative flex items-center justify-center overflow-hidden rounded-sharp border border-hair bg-panel aspect-video <?php echo esc_attr( $dark_neon_tone ); ?>">

			<?php if ( has_post_thumbnail() ) : ?>
				<?php
				the_post_thumbnail(
					'dark-neon-card-video',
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

			<?php if ( is_sticky() ) : ?>
				<span class="absolute right-1.5 top-1.5 z-10 inline-flex items-center gap-1.5 rounded-sharp bg-warm px-1.5 py-0.5 text-[10px] font-black uppercase tracking-widest text-surface">
					<span class="h-1.5 w-1.5 rounded-full bg-surface motion-safe:animate-pulse"></span>
					<?php esc_html_e( 'Featured', 'dark-neon' ); ?>
				</span>
			<?php endif; ?>

			<?php if ( '' !== $dark_neon_duration ) : ?>
				<span class="absolute bottom-1.5 right-1.5 z-10 rounded-sharp bg-surface/90 px-1.5 py-0.5 text-[10px] font-bold tracking-widest text-bright">
					<?php echo esc_html( $dark_neon_duration ); ?>
				</span>
			<?php endif; ?>

			<span class="absolute inset-0 z-[2] flex items-center justify-center bg-surface/55 opacity-0 transition-opacity group-hover/thumb:opacity-100" aria-hidden="true">
				<span class="inline-flex h-12 w-12 items-center justify-center rounded-sharp bg-pop text-surface">
					<i class="fa-solid fa-play text-[13px]"></i>
				</span>
			</span>
		</div>
	</a>

	<div class="mt-4">
		<h2 class="font-display text-[15px] font-semibold leading-[1.35] tracking-[-0.01em] text-bright">
			<a href="<?php the_permalink(); ?>" class="transition-colors"><?php the_title(); ?></a>
		</h2>
		<?php
		dark_neon_card_meta_row( $dark_neon_id );
		dark_neon_card_taxonomy( $dark_neon_id );
		?>
	</div>
</article>
