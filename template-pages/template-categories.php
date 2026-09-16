<?php
/**
 * Template Name: Categories Directory
 */

defined( 'ABSPATH' ) || exit;

get_header();

$dark_neon_per_page = max( 1, (int) apply_filters( 'dark_neon_categories_per_page', 60 ) );
$dark_neon_page     = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );
$dark_neon_total    = dark_neon_category_count();
$dark_neon_pages    = (int) ceil( $dark_neon_total / $dark_neon_per_page );

$dark_neon_terms = get_categories(
	[
		'orderby'    => 'name',
		'order'      => 'ASC',
		'hide_empty' => true,
		'number'     => $dark_neon_per_page,
		'offset'     => ( $dark_neon_page - 1 ) * $dark_neon_per_page,
	]
);

$dark_neon_image_ids = [];

foreach ( (array) $dark_neon_terms as $dark_neon_term ) {
	$dark_neon_image_id = dark_neon_get_term_image_id( $dark_neon_term->term_id );

	if ( $dark_neon_image_id ) {
		$dark_neon_image_ids[] = $dark_neon_image_id;
	}
}

if ( $dark_neon_image_ids ) {
	_prime_post_caches( $dark_neon_image_ids, false, true );
}

$dark_neon_gallery = dark_neon_is_gallery_mode();
$dark_neon_grid    = $dark_neon_gallery
	? 'grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 xl:grid-cols-4'
	: 'grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 xl:grid-cols-3';
?>

<div class="px-4 py-6">

	<section class="dn-hero isolate relative mb-10 overflow-hidden rounded-sharp border border-hair bg-panel">
		<div class="relative p-5 sm:p-7">
			<nav aria-label="<?php esc_attr_e( 'Breadcrumb', 'dark-neon' ); ?>" class="mb-4 flex flex-wrap items-center gap-1.5">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center min-h-[32px] rounded-sharp border border-hair bg-surface px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:border-pop/30 hover:text-pop">
					<i class="fa-solid fa-house mr-1.5 text-[9px] text-pop" aria-hidden="true"></i><?php esc_html_e( 'Home', 'dark-neon' ); ?>
				</a>
				<span class="inline-flex items-center min-h-[32px] text-[10px] text-muted">/</span>
				<span class="inline-flex items-center min-h-[32px] rounded-sharp border border-hair bg-surface px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-bright" aria-current="page">
					<i class="fa-solid fa-folder-tree mr-1.5 text-[9px] text-pop" aria-hidden="true"></i><?php the_title(); ?>
				</span>
			</nav>

			<h1 class="mt-3 font-display text-hero font-bold uppercase text-bright"><?php the_title(); ?></h1>
		</div>
	</section>

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php if ( '' !== trim( (string) get_the_content() ) ) : ?>
			<div class="dn-copy mb-8 max-w-reading"><?php the_content(); ?></div>
		<?php endif; ?>
	<?php endwhile; ?>

	<?php if ( $dark_neon_terms ) : ?>
		<h2 class="dn-eyebrow mb-8 pl-[10px] text-[12px] font-black uppercase tracking-[0.22em] text-bright">
			<?php esc_html_e( 'Browse categories', 'dark-neon' ); ?>
		</h2>

		<div class="<?php echo esc_attr( $dark_neon_grid ); ?>">
			<?php
			foreach ( $dark_neon_terms as $dark_neon_term ) :
				get_template_part( 'template-parts/category-tile', null, [ 'term' => $dark_neon_term ] );
			endforeach;
			?>
		</div>

		<?php
		dark_neon_term_pagination( $dark_neon_page, $dark_neon_pages );
		?>
	<?php else : ?>
		<?php get_template_part( 'template-parts/content-none' ); ?>
	<?php endif; ?>

	<?php
	if ( dark_neon_sponsor_scope_allows( 'dark_neon_sponsor_scope' ) ) {
		get_template_part(
			dark_neon_sponsor_part( dark_neon_sponsor_size() ),
			null,
			[
				'context' => 'archive',
				'space'   => 'feed',
			]
		);
	}
	?>
</div>

<?php
get_footer();
