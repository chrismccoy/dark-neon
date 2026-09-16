<?php
/**
 * Related posts shown at the end of a single post.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_gallery = dark_neon_is_gallery_mode();
$dark_neon_ids     = dark_neon_get_related_ids( get_the_ID(), dark_neon_related_limit() );

if ( ! $dark_neon_ids ) {
	return;
}

$dark_neon_query = new WP_Query(
	[
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'post__in'            => $dark_neon_ids,
		'orderby'             => 'post__in',
		'posts_per_page'      => count( $dark_neon_ids ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	]
);

if ( ! $dark_neon_query->have_posts() ) {
	wp_reset_postdata();

	return;
}

dark_neon_prime_card_terms( $dark_neon_query->posts );

$dark_neon_card = $dark_neon_gallery ? 'template-parts/content-card-gallery' : 'template-parts/content-card-video';
$dark_neon_grid = $dark_neon_gallery
	? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-5'
	: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-4';

?>
<section aria-labelledby="dn-related-heading" class="mt-12">
	<h2 id="dn-related-heading" class="dn-eyebrow mb-8 pl-[10px] text-[12px] font-black uppercase tracking-[0.22em] text-bright">
		<?php echo esc_html( $dark_neon_gallery ? __( 'Related galleries', 'dark-neon' ) : __( 'Related videos', 'dark-neon' ) ); ?>
	</h2>

	<div class="<?php echo esc_attr( $dark_neon_grid ); ?>">
		<?php
		while ( $dark_neon_query->have_posts() ) :
			$dark_neon_query->the_post();

			get_template_part( $dark_neon_card );
		endwhile;

		wp_reset_postdata();
		?>
	</div>
</section>
