<?php
/**
 * Sidebar tag cloud.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_tags = dark_neon_tag_cloud();

if ( ! $dark_neon_tags ) {
	return;
}

?>
<hr class="border-hair">

<h2 class="mb-4 px-3 text-[10px] font-bold uppercase tracking-mega text-muted">
	<?php esc_html_e( 'Tag cloud', 'dark-neon' ); ?>
</h2>

<nav aria-label="<?php esc_attr_e( 'Tags', 'dark-neon' ); ?>" class="flex flex-wrap items-center gap-1.5 px-3 pb-2">
	<?php foreach ( $dark_neon_tags as $dark_neon_tag ) : ?>
		<a href="<?php echo esc_url( $dark_neon_tag['url'] ); ?>"
			class="inline-flex items-center gap-1 rounded-sharp border border-hair bg-panel/60 px-[9px] py-1.5 text-[10px] font-bold uppercase leading-[1.4] tracking-[0.1em] text-muted transition-colors min-h-[44px] md:min-h-0 hover:border-pop/40 hover:bg-pop/10 hover:text-pop [&:hover>i]:text-pop md:px-[7px] md:py-[3px]">
			<i class="fa-solid fa-hashtag text-[8px] text-pop/50" aria-hidden="true"></i><?php echo esc_html( $dark_neon_tag['name'] ); ?>
		</a>
	<?php endforeach; ?>
</nav>
