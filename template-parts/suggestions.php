<?php
/**
 * A row of recent posts for no search resultss
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_heading = isset( $args['heading'] ) ? (string) $args['heading'] : __( 'Try these instead', 'dark-neon' );

$dark_neon_picks = dark_neon_recent_query();

if ( ! $dark_neon_picks || ! $dark_neon_picks->have_posts() ) {
	wp_reset_postdata();

	return;
}

$dark_neon_card = dark_neon_is_gallery_mode()
	? 'template-parts/content-card-gallery'
	: 'template-parts/content-card-video';

?>
<section class="mt-2" aria-label="<?php echo esc_attr( $dark_neon_heading ); ?>">
	<h2 class="dn-eyebrow mb-8 pl-[10px] text-[12px] font-black uppercase tracking-[0.22em] text-bright">
		<?php echo esc_html( $dark_neon_heading ); ?>
	</h2>

	<div class="<?php echo esc_attr( dark_neon_card_grid_class() ); ?>">
		<?php
		dark_neon_prime_card_terms( $dark_neon_picks->posts );

		while ( $dark_neon_picks->have_posts() ) :
			$dark_neon_picks->the_post();

			get_template_part( $dark_neon_card );
		endwhile;
		?>
	</div>
</section>
<?php

wp_reset_postdata();
