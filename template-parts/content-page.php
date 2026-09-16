<?php
/**
 * Static page body.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_id = get_the_ID();

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'max-w-reading' ); ?>>

	<h1 class="text-2xl font-black tracking-tighter text-bright sm:text-3xl lg:text-4xl"><?php the_title(); ?></h1>

	<div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-3 border-b border-subtle pb-5">
		<span class="inline-flex items-center gap-2 text-[11px] text-accent">
			<i class="fa-solid fa-calendar text-[10px] text-pop" aria-hidden="true"></i>
			<?php
			printf(
				esc_html__( 'Published %s', 'dark-neon' ),
				'<time datetime="' . esc_attr( get_the_date( DATE_W3C, $dark_neon_id ) ) . '">' . esc_html( get_the_date( '', $dark_neon_id ) ) . '</time>'
			);
			?>
		</span>

		<?php if ( get_the_modified_time( 'U', $dark_neon_id ) - get_the_time( 'U', $dark_neon_id ) > DAY_IN_SECONDS ) : ?>
			<span class="inline-flex items-center gap-2 text-[11px] text-accent">
				<i class="fa-solid fa-rotate text-[10px] text-pop" aria-hidden="true"></i>
				<?php
				printf(
					esc_html__( 'Updated %s', 'dark-neon' ),
					'<time datetime="' . esc_attr( get_the_modified_date( DATE_W3C, $dark_neon_id ) ) . '">' . esc_html( get_the_modified_date( '', $dark_neon_id ) ) . '</time>'
				);
				?>
			</span>
		<?php endif; ?>
	</div>

	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="mt-6">
			<?php
			the_post_thumbnail(
				'large',
				[
					'class'         => 'w-full rounded-sharp border border-subtle',
					'fetchpriority' => 'high',
				]
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="dn-copy mt-6">
		<?php the_content(); ?>
	</div>

	<?php
	wp_link_pages(
		[
			'before' => '<nav class="mt-6 flex flex-wrap items-center gap-1.5 text-[11px] text-accent" aria-label="' . esc_attr__( 'Page sections', 'dark-neon' ) . '"><span class="text-[10px] font-bold uppercase tracking-widest">' . esc_html__( 'Pages', 'dark-neon' ) . '</span>',
			'after'  => '</nav>',
		]
	);
	?>

	<div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-subtle pt-5">
		<p class="text-[10px] font-bold uppercase tracking-widest text-accent">
			<?php
			printf(
				esc_html__( 'Last updated %s', 'dark-neon' ),
				esc_html( get_the_modified_date( '', $dark_neon_id ) )
			);
			?>
		</p>

		<div class="flex items-center gap-1.5">
			<button type="button" class="inline-flex items-center gap-2 rounded-sharp border border-hair bg-panel px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-accent transition-colors hover:border-pop/30 hover:text-pop dn-copy-link" data-url="<?php the_permalink(); ?>">
				<i class="fa-solid fa-link text-[9px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Copy link', 'dark-neon' ); ?>
			</button>
			<button type="button" class="inline-flex items-center gap-2 rounded-sharp border border-hair bg-panel px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-accent transition-colors hover:border-pop/30 hover:text-pop dn-print">
				<i class="fa-solid fa-print text-[9px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Print', 'dark-neon' ); ?>
			</button>
		</div>
	</div>
</article>
