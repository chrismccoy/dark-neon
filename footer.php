<?php
/**
 * Site footer
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_footer_text = trim( (string) get_theme_mod( 'dark_neon_footer_text', '' ) );

?>
		<footer class="mt-16 border-t border-hair bg-raise px-5 py-12 pr-20 sm:pr-24">
			<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
				<div>
					<p class="inline-flex items-center gap-2.5 font-display text-[15px] font-bold uppercase tracking-[0.14em] text-bright">
						<span class="dn-wordmark-dot h-2 w-2 rounded-full bg-pop motion-safe:animate-pulse"></span>
						<?php bloginfo( 'name' ); ?>
					</p>
					<p class="mt-3 text-[11px] leading-relaxed text-muted">
						<?php
						if ( '' !== $dark_neon_footer_text ) {
							echo esc_html( $dark_neon_footer_text );
						} else {
							printf(
								esc_html__( '&copy; %1$s %2$s', 'dark-neon' ),
								esc_html( wp_date( 'Y' ) ),
								esc_html( get_bloginfo( 'name' ) )
							);
						}
						?>
					</p>
				</div>

				<nav aria-label="<?php esc_attr_e( 'Footer', 'dark-neon' ); ?>" class="flex flex-wrap items-center gap-1.5">
					<?php if ( has_nav_menu( 'footer' ) ) : ?>
						<ul class="flex flex-wrap items-center gap-1.5">
							<?php dark_neon_nav_menu( 'footer', [ 'dn_layout' => 'footer', 'items_wrap' => '%3$s' ] ); ?>
						</ul>
					<?php endif; ?>

					<a href="<?php echo esc_url( get_feed_link() ); ?>"
						class="inline-flex items-center min-h-[32px] rounded-sharp border border-hair bg-panel px-3 py-2 text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:border-warm/40 hover:bg-warm/10 hover:text-warm">
						<i class="fa-solid fa-rss mr-1.5 text-[9px]" aria-hidden="true"></i><?php esc_html_e( 'RSS', 'dark-neon' ); ?>
					</a>
				</nav>
			</div>
		</footer>
	</main>
</div>

<button type="button" id="dn-to-top"
	class="pointer-events-none fixed bottom-20 right-5 z-50 inline-flex h-12 w-12 translate-y-3 items-center justify-center rounded-sharp bg-pop text-surface opacity-0 transition-all duration-200 hover:opacity-90"
	aria-label="<?php esc_attr_e( 'Scroll back to top', 'dark-neon' ); ?>">
	<i class="fa-solid fa-arrow-up text-[13px]" aria-hidden="true"></i>
</button>

<?php get_template_part( 'template-parts/footer/bars' ); ?>

<?php wp_footer(); ?>
</body>
</html>
