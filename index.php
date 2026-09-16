<?php
/**
 * The main template file.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$dark_neon_paged  = max( 1, (int) get_query_var( 'paged' ) );
$dark_neon_pages  = max( 1, (int) $GLOBALS['wp_query']->max_num_pages );
$dark_neon_title  = ( is_home() && ! is_front_page() )
	? single_post_title( '', false )
	: get_bloginfo( 'name', 'display' );

$dark_neon_lead   = trim( (string) get_theme_mod( 'dark_neon_hero_title_lead', '' ) );
$dark_neon_accent = trim( (string) get_theme_mod( 'dark_neon_hero_title_accent', '' ) );

if ( '' === $dark_neon_lead && '' === $dark_neon_accent ) {
	$dark_neon_bits   = preg_split( '/\s+/', trim( (string) $dark_neon_title ), 2 );
	$dark_neon_lead   = isset( $dark_neon_bits[0] ) ? $dark_neon_bits[0] : (string) $dark_neon_title;
	$dark_neon_accent = isset( $dark_neon_bits[1] ) ? $dark_neon_bits[1] : '';
}

$dark_neon_status = trim( (string) get_theme_mod( 'dark_neon_hero_status', __( 'Live index', 'dark-neon' ) ) );
$dark_neon_counts = (bool) get_theme_mod( 'dark_neon_hero_pages', true ) && $dark_neon_pages > 1;
$dark_neon_blurb  = trim( (string) get_theme_mod( 'dark_neon_hero_blurb', '' ) );

if ( '' === $dark_neon_blurb ) {
	$dark_neon_blurb = get_bloginfo( 'description', 'display' );
}

$dark_neon_hero   = (bool) get_theme_mod( 'dark_neon_home_hero', true );

if ( $dark_neon_hero && $dark_neon_paged > 1 && ! get_theme_mod( 'dark_neon_hero_paged', true ) ) {
	$dark_neon_hero = false;
}
?>

<div class="px-4 py-6">
	<?php if ( $dark_neon_hero ) : ?>
	<div class="mb-10">
		<?php if ( '' !== $dark_neon_status || $dark_neon_counts ) : ?>
			<?php
			$dark_neon_bits = [];

			if ( '' !== $dark_neon_status ) {
				$dark_neon_bits[] = $dark_neon_status;
			}

			if ( $dark_neon_counts ) {
				$dark_neon_bits[] = sprintf(
					__( 'Page %1$s of %2$s', 'dark-neon' ),
					number_format_i18n( $dark_neon_paged ),
					number_format_i18n( $dark_neon_pages )
				);
			}
			?>
			<p class="mb-4 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.18em] text-pop">
				<i class="fa-solid fa-signal text-[9px]" aria-hidden="true"></i>
				<?php echo esc_html( implode( ' · ', $dark_neon_bits ) ); ?>
			</p>
		<?php endif; ?>

		<h1 class="font-display text-hero font-bold uppercase text-bright">
			<?php echo esc_html( $dark_neon_lead ); ?><?php if ( '' !== $dark_neon_accent ) : ?>
				<span class="bg-gradient-to-r from-pop via-chip-teal to-warm bg-clip-text text-transparent"><?php echo esc_html( $dark_neon_accent ); ?></span>
			<?php endif; ?>
		</h1>

		<?php if ( $dark_neon_blurb ) : ?>
			<p class="mt-5 max-w-xl text-[13px] leading-relaxed text-accent"><?php echo esc_html( $dark_neon_blurb ); ?></p>
		<?php endif; ?>
	</div>
	<?php else : ?>
		<h1 class="screen-reader-text"><?php echo esc_html( $dark_neon_title ); ?></h1>
	<?php endif; ?>

	<?php
	get_template_part(
		'template-parts/feed-loop',
		null,
		[ 'heading' => dark_neon_home_heading() ]
	);
	?>
</div>

<?php
get_footer();
