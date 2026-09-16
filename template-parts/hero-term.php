<?php
/**
 * Hero for category and tag archives.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_term = get_queried_object();

if ( ! $dark_neon_term instanceof WP_Term ) {
	return;
}

$dark_neon_is_category = 'category' === $dark_neon_term->taxonomy;
$dark_neon_icon        = $dark_neon_is_category
	? dark_neon_get_term_icon( $dark_neon_term->term_id )
	: 'fa-hashtag';

?>
<section class="dn-hero isolate relative mb-10 overflow-hidden rounded-sharp border border-hair bg-panel">
	<div class="relative p-5 sm:p-7">
		<?php dark_neon_breadcrumbs(); ?>

		<p class="inline-flex items-center gap-2 rounded-sharp border border-pop/40 bg-surface px-2 py-1 text-[10px] font-black uppercase tracking-widest text-pop">
			<i class="fa-solid <?php echo esc_attr( $dark_neon_is_category ? 'fa-folder-open' : 'fa-tags' ); ?> text-[9px]" aria-hidden="true"></i>
			<?php echo esc_html( $dark_neon_is_category ? __( 'Category', 'dark-neon' ) : __( 'Tag', 'dark-neon' ) ); ?>
		</p>

		<h1 class="mt-3 font-display text-hero font-bold uppercase text-bright">
			<?php if ( $dark_neon_is_category ) : ?>
				<?php echo wp_kses_post( dark_neon_get_icon( $dark_neon_icon, 'mr-6 text-pop' ) ); ?>
				<?php echo esc_html( $dark_neon_term->name ); ?>
			<?php else : ?>
				<span class="text-pop">#</span><?php echo esc_html( $dark_neon_term->name ); ?>
			<?php endif; ?>
		</h1>

		<?php if ( '' !== $dark_neon_term->description ) : ?>
			<div class="dn-copy mt-3 max-w-2xl"><?php echo wp_kses_post( wpautop( $dark_neon_term->description ) ); ?></div>
		<?php endif; ?>
	</div>
</section>
