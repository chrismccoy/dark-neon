<?php
/**
 * Search results.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="px-4 py-6">
	<?php
	get_template_part( 'template-parts/hero-search' );

	get_template_part(
		'template-parts/feed-loop',
		null,
		[ 'heading' => __( 'Results', 'dark-neon' ) ]
	);
	?>
</div>

<?php
get_footer();
