<?php
/**
 * Date and author archives.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="px-4 py-6">
	<?php
	get_template_part( 'template-parts/hero-archive' );

	get_template_part(
		'template-parts/feed-loop',
		null,
		[ 'heading' => dark_neon_archive_heading() ]
	);
	?>
</div>

<?php
get_footer();
