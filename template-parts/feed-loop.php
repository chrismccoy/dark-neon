<?php
/**
 * The card grid shared by every listing view.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_heading  = isset( $args['heading'] ) ? (string) $args['heading'] : '';
$dark_neon_gallery  = dark_neon_is_gallery_mode();
$dark_neon_card     = $dark_neon_gallery ? 'template-parts/content-card-gallery' : 'template-parts/content-card-video';
$dark_neon_grid     = dark_neon_card_grid_class();
$dark_neon_interval = dark_neon_sponsor_interval();
$dark_neon_place    = dark_neon_sponsor_position();
$dark_neon_part     = dark_neon_sponsor_part( dark_neon_sponsor_size() );
$dark_neon_slot     = [
	'context' => 'archive',
	'space'   => 'feed',
];
$dark_neon_index    = 0;

if ( ! have_posts() ) {
	get_template_part( 'template-parts/content-none' );

	return;
}

if ( dark_neon_sponsor_scope_allows( 'dark_neon_sponsor_top_scope' )
	&& dark_neon_sponsor_paged_allows( 'dark_neon_sponsor_top_' ) ) {
	get_template_part(
		dark_neon_sponsor_part( dark_neon_sponsor_top_size() ),
		null,
		[
			'context' => 'top',
			'lead'    => true,
			'space'   => 'feed',
		]
	);
}

if ( '' !== $dark_neon_heading ) :
	?>
	<h2 class="dn-eyebrow mb-8 pl-[10px] text-[12px] font-black uppercase tracking-[0.22em] text-bright">
		<?php echo esc_html( $dark_neon_heading ); ?>
	</h2>
	<?php
endif;
?>

<div class="<?php echo esc_attr( $dark_neon_grid ); ?>">
	<?php
	dark_neon_prime_card_terms( $GLOBALS['wp_query']->posts );

	while ( have_posts() ) :
		the_post();

		get_template_part( $dark_neon_card );

		$dark_neon_index++;

		$dark_neon_break = $dark_neon_interval
			&& 0 === $dark_neon_index % $dark_neon_interval
			&& $dark_neon_index < (int) $GLOBALS['wp_query']->post_count;

		if ( $dark_neon_break ) {
			echo '</div>';

			get_template_part( $dark_neon_part, null, $dark_neon_slot );

			printf( '<div class="%s">', esc_attr( $dark_neon_grid ) );
		}
	endwhile;
	?>
</div>

<?php
if ( 'end' === $dark_neon_place ) {
	get_template_part( $dark_neon_part, null, $dark_neon_slot );
}

get_template_part( 'template-parts/pagination' );

if ( 'after' === $dark_neon_place ) {
	get_template_part( $dark_neon_part, null, $dark_neon_slot );
}
