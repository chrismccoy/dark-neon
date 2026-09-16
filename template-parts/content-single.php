<?php
/**
 * Single post body.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_id   = get_the_ID();
$dark_neon_tags = get_the_tags( $dark_neon_id );

?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

	<?php
	get_template_part(
		dark_neon_sponsor_part( dark_neon_sponsor_single_top_size() ),
		null,
		[
			'context' => 'single-top',
			'lead'    => true,
		]
	);
	?>

	<h1 class="text-2xl font-black tracking-tighter text-bright sm:text-3xl lg:text-4xl"><?php the_title(); ?></h1>

	<?php dark_neon_single_meta( $dark_neon_id ); ?>

	<div class="dn-copy mt-5">
		<?php the_content(); ?>
	</div>

	<?php
	get_template_part(
		dark_neon_sponsor_part( dark_neon_sponsor_single_size() ),
		null,
		[ 'context' => 'single' ]
	);
	?>

	<?php
	wp_link_pages(
		[
			'before' => '<nav class="mt-6 flex flex-wrap items-center gap-1.5 text-[11px] text-accent" aria-label="' . esc_attr__( 'Post pages', 'dark-neon' ) . '"><span class="text-[10px] font-bold uppercase tracking-widest">' . esc_html__( 'Pages', 'dark-neon' ) . '</span>',
			'after'  => '</nav>',
		]
	);
	?>

	<div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-subtle pt-5">
		<div class="flex flex-wrap items-center gap-1.5">
			<?php if ( $dark_neon_tags && ! is_wp_error( $dark_neon_tags ) ) : ?>
				<span class="text-[10px] font-bold uppercase tracking-widest text-accent"><?php esc_html_e( 'Tagged', 'dark-neon' ); ?></span>
				<?php foreach ( $dark_neon_tags as $dark_neon_tag ) : ?>
					<a href="<?php echo esc_url( (string) get_tag_link( $dark_neon_tag->term_id ) ); ?>" class="inline-flex items-center gap-1 rounded-sharp border border-hair bg-panel px-[9px] py-1.5 text-[10px] font-bold uppercase tracking-[0.15em] text-accent transition-colors hover:border-warm/40 hover:text-warm md:px-1.5 md:py-0.5">
						<i class="fa-solid fa-hashtag text-[8px]" aria-hidden="true"></i> <?php echo esc_html( $dark_neon_tag->name ); ?>
					</a>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<div class="flex items-center gap-1.5">
			<?php dark_neon_like_button( $dark_neon_id ); ?>
			<button type="button" class="inline-flex items-center gap-2 rounded-sharp border border-hair bg-panel px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-accent transition-colors hover:border-pop/30 hover:text-pop dn-copy-link" data-url="<?php the_permalink(); ?>">
				<i class="fa-solid fa-link text-[9px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Copy link', 'dark-neon' ); ?>
			</button>
			<button type="button" class="inline-flex items-center gap-2 rounded-sharp border border-hair bg-panel px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-accent transition-colors hover:border-pop/30 hover:text-pop dn-share" data-url="<?php the_permalink(); ?>" data-title="<?php the_title_attribute(); ?>">
				<i class="fa-solid fa-share-nodes text-[9px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Share', 'dark-neon' ); ?>
			</button>
		</div>
	</div>

	<?php
	$dark_neon_previous = dark_neon_get_adjacent( $dark_neon_id, 'previous' );
	$dark_neon_next     = dark_neon_get_adjacent( $dark_neon_id, 'next' );

	if ( $dark_neon_previous || $dark_neon_next ) :
		?>
		<nav aria-label="<?php esc_attr_e( 'Post navigation', 'dark-neon' ); ?>" class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
			<?php if ( $dark_neon_previous ) : ?>
				<a href="<?php echo esc_url( (string) get_permalink( $dark_neon_previous ) ); ?>" class="group rounded-sharp border border-hair bg-panel p-4 transition-colors hover:border-pop/30">
					<p class="text-[10px] font-bold uppercase tracking-widest text-accent">
						<i class="fa-solid fa-arrow-left text-[9px] text-pop" aria-hidden="true"></i> <?php esc_html_e( 'Previous', 'dark-neon' ); ?>
					</p>
					<p class="mt-2 text-[13px] font-black tracking-tight text-bright"><?php echo esc_html( get_the_title( $dark_neon_previous ) ); ?></p>
				</a>
			<?php endif; ?>

			<?php if ( $dark_neon_next ) : ?>
				<a href="<?php echo esc_url( (string) get_permalink( $dark_neon_next ) ); ?>" class="group rounded-sharp border border-hair bg-panel p-4 text-right transition-colors hover:border-pop/30 sm:col-start-2">
					<p class="text-[10px] font-bold uppercase tracking-widest text-accent">
						<?php esc_html_e( 'Next', 'dark-neon' ); ?> <i class="fa-solid fa-arrow-right text-[9px] text-pop" aria-hidden="true"></i>
					</p>
					<p class="mt-2 text-[13px] font-black tracking-tight text-bright"><?php echo esc_html( get_the_title( $dark_neon_next ) ); ?></p>
				</a>
			<?php endif; ?>
		</nav>
	<?php endif; ?>
</article>
