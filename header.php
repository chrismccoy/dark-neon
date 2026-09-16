<?php
/**
 * The document head
 */

defined( 'ABSPATH' ) || exit;

?>
<!DOCTYPE html>
<html class="scroll-smooth" <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:h-auto focus:w-auto focus:rounded-sharp focus:bg-pop focus:px-4 focus:py-2 focus:text-[11px] focus:font-black focus:uppercase focus:tracking-wider focus:text-surface focus:![clip:auto] focus:[clip-path:none] focus:m-0 focus:overflow-visible focus:border-0" href="#primary">
	<?php esc_html_e( 'Skip to main content', 'dark-neon' ); ?>
</a>

<?php get_template_part( 'template-parts/header/masthead' ); ?>

<div class="flex pt-masthead">

	<div id="dn-backdrop" hidden class="fixed inset-0 top-masthead z-40 bg-surface/80 backdrop-blur-sm lg:hidden"></div>

	<aside id="dn-sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'dark-neon' ); ?>"
		class="fixed bottom-16 left-0 top-masthead z-40 w-sidebar shrink-0 -translate-x-full overflow-y-auto border-r border-hair bg-surface px-4 py-6 transition-transform duration-200 lg:translate-x-0">
		<?php
		get_template_part( 'template-parts/sidebar/primary' );
		get_template_part( 'template-parts/sidebar/categories' );
		get_template_part( 'template-parts/sidebar/friends' );
		get_template_part( 'template-parts/sidebar/tagcloud' );
		?>
	</aside>

	<main id="primary" class="w-full pb-16 lg:pl-sidebar">
		<?php get_template_part( 'template-parts/header/pills' ); ?>
