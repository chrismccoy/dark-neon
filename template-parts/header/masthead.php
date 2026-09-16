<?php
/**
 * Fixed masthead: menu toggle, site identity, section menu and search.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_site_name  = get_bloginfo( 'name', 'display' );
$dark_neon_name_parts = preg_split( '/\s+/', trim( $dark_neon_site_name ), 2 );
$dark_neon_name_lead  = isset( $dark_neon_name_parts[0] ) ? $dark_neon_name_parts[0] : $dark_neon_site_name;
$dark_neon_name_rest  = isset( $dark_neon_name_parts[1] ) ? $dark_neon_name_parts[1] : '';

?>
<header class="fixed inset-x-0 top-0 z-50 border-b border-hair bg-surface/80 backdrop-blur-xl">
	<div class="flex h-masthead items-center gap-4 px-5">

		<div class="flex shrink-0 items-center gap-3">
			<button type="button" id="dn-menu-toggle"
				class="rounded-sharp border border-hair bg-panel px-2.5 py-2 text-[11px] text-muted transition-colors hover:border-pop/30 hover:text-pop lg:hidden"
				aria-controls="dn-sidebar" aria-expanded="false"
				aria-label="<?php esc_attr_e( 'Toggle sidebar', 'dark-neon' ); ?>">
				<i id="dn-menu-icon" class="fa-solid fa-bars text-[11px]" aria-hidden="true"></i>
			</button>

			<?php if ( has_custom_logo() ) : ?>
				<span class="inline-flex items-center gap-2"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dn-wordmark inline-flex items-center gap-2.5" rel="home">
					<span class="dn-wordmark-dot h-2 w-2 rounded-full bg-pop motion-safe:animate-pulse"></span>
					<span class="font-display text-wordmark font-bold uppercase text-bright">
						<?php echo esc_html( $dark_neon_name_lead ); ?><?php if ( '' !== $dark_neon_name_rest ) : ?> <span class="text-pop"><?php echo esc_html( $dark_neon_name_rest ); ?></span><?php endif; ?>
					</span>
					<?php $description = get_bloginfo( 'description', 'display' ); ?>
					<?php if ( $description ) : ?>
						<span class="hidden whitespace-nowrap text-[9px] font-bold uppercase tracking-mega text-muted xl:inline">
							<?php echo esc_html( $description ); ?>
						</span>
					<?php endif; ?>
				</a>
			<?php endif; ?>
		</div>

		<?php if ( has_nav_menu( 'top' ) ) : ?>
			<nav aria-label="<?php esc_attr_e( 'Sections', 'dark-neon' ); ?>" class="hidden shrink-0 items-center gap-1.5 md:flex">
				<ul class="flex items-center gap-1.5">
					<?php dark_neon_nav_menu( 'top', [ 'dn_layout' => 'inline', 'items_wrap' => '%3$s' ] ); ?>
				</ul>
			</nav>
		<?php endif; ?>

		<div class="ml-auto hidden w-full max-w-xl items-center gap-2 sm:flex">
			<?php get_search_form( [ 'dn_clear' => true ] ); ?>
		</div>

		<div class="ml-auto flex shrink-0 items-center sm:hidden">
			<a href="<?php echo esc_url( home_url( '/?s=' ) ); ?>"
				class="rounded-sharp border border-hair bg-panel px-2.5 py-2 text-muted transition-colors hover:border-pop/30 hover:text-pop sm:hidden"
				aria-label="<?php esc_attr_e( 'Search', 'dark-neon' ); ?>">
				<i class="fa-solid fa-magnifying-glass text-[11px]" aria-hidden="true"></i>
			</a>
		</div>
	</div>
</header>
