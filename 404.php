<?php
/**
 * The template for displaying 404 pages.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$dark_neon_recent = dark_neon_recent_query();

if ( $dark_neon_recent ) {
	dark_neon_prime_card_terms( $dark_neon_recent->posts );
}

$dark_neon_gallery = dark_neon_is_gallery_mode();
$dark_neon_card    = $dark_neon_gallery ? 'template-parts/content-card-gallery' : 'template-parts/content-card-video';
$dark_neon_grid    = $dark_neon_gallery
	? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-5'
	: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4';
?>

<div class="px-4 py-6">

	<section class="dn-hero isolate relative mb-10 overflow-hidden rounded-sharp border border-hair bg-panel">
		<div class="relative p-5 sm:p-7">
			<?php dark_neon_breadcrumbs(); ?>

			<p class="inline-flex items-center gap-2 rounded-sharp border border-warm/40 bg-surface px-2 py-1 text-[10px] font-black uppercase tracking-widest text-warm">
				<i class="fa-solid fa-triangle-exclamation text-[9px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Error 404', 'dark-neon' ); ?>
			</p>

			<h1 class="mt-3 font-display text-hero font-bold uppercase text-bright">4<span class="text-pop">0</span>4</h1>

			<p class="mt-3 text-[16px] font-black uppercase tracking-tight text-bright">
				<?php esc_html_e( 'Page not found', 'dark-neon' ); ?>
			</p>

			<p class="mt-3 max-w-2xl text-[13px] leading-relaxed text-accent">
				<?php esc_html_e( 'Nothing lives at this address. Search below, or pick something from the recent posts.', 'dark-neon' ); ?>
			</p>

			<div class="mt-5 max-w-2xl"><?php get_search_form(); ?></div>
		</div>
	</section>

	<?php if ( $dark_neon_recent && $dark_neon_recent->have_posts() ) : ?>
		<h2 class="dn-eyebrow mb-8 pl-[10px] text-[12px] font-black uppercase tracking-[0.22em] text-bright">
			<?php esc_html_e( 'Recently published', 'dark-neon' ); ?>
		</h2>

		<div class="<?php echo esc_attr( $dark_neon_grid ); ?>">
			<?php
			while ( $dark_neon_recent->have_posts() ) :
				$dark_neon_recent->the_post();

				get_template_part( $dark_neon_card );
			endwhile;

			wp_reset_postdata();
			?>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
