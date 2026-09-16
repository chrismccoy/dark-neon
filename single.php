<?php
/**
 * Single post.
 */

defined( 'ABSPATH' ) || exit;

get_header();

?>

<div class="px-4 py-6">
	<?php
	while ( have_posts() ) :
		the_post();

		dark_neon_breadcrumbs();

		get_template_part( 'template-parts/content-single' );

		get_template_part( 'template-parts/related-posts' );

		if ( dark_neon_comments_enabled() && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	endwhile;
	?>
</div>

<?php
get_footer();
