<?php
/**
 * Hero for date archives.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_is_gallery = dark_neon_is_gallery_mode();

?>
<section class="dn-hero isolate relative mb-10 overflow-hidden rounded-sharp border border-hair bg-panel">
	<div class="relative p-5 sm:p-7">
		<?php dark_neon_breadcrumbs(); ?>

		<p class="inline-flex items-center gap-2 rounded-sharp border border-pop/40 bg-surface px-2 py-1 text-[10px] font-black uppercase tracking-widest text-pop">
			<i class="fa-solid <?php echo esc_attr( $dark_neon_is_gallery ? 'fa-images' : 'fa-video' ); ?> text-[9px]" aria-hidden="true"></i>
			<?php echo esc_html( $dark_neon_is_gallery ? __( 'Gallery archive', 'dark-neon' ) : __( 'Video archive', 'dark-neon' ) ); ?>
		</p>

		<h1 class="mt-3 font-display text-hero font-bold uppercase text-bright"><?php the_archive_title(); ?></h1>

		<?php the_archive_description( '<div class="dn-copy mt-3 max-w-2xl">', '</div>' ); ?>
	</div>
</section>
