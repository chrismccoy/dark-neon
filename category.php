<?php
/**
 * Category archive.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$dark_neon_term = get_queried_object();
?>

<div class="px-4 py-6">
	<?php
	get_template_part( 'template-parts/hero-term' );

	get_template_part(
		'template-parts/feed-loop',
		null,
		[
			'heading' => $dark_neon_term instanceof WP_Term
				? sprintf(
					__( 'In %s', 'dark-neon' ),
					$dark_neon_term->name
				)
				: __( 'Posts', 'dark-neon' ),
		]
	);
	?>
</div>

<?php
get_footer();
