<?php
/**
 * Video player shell.
 */

defined( 'ABSPATH' ) || exit;

$dark_neon_post_id = isset( $args['post_id'] ) ? absint( $args['post_id'] ) : get_the_ID();
$dark_neon_player  = isset( $args['player'] ) ? (string) $args['player'] : '';

if ( '' === $dark_neon_player ) {
	return;
}

$dark_neon_attachment = dark_neon_get_video_attachment( $dark_neon_post_id );
$dark_neon_duration   = dark_neon_get_video_duration( $dark_neon_post_id );
$dark_neon_meta       = $dark_neon_attachment instanceof WP_Post
	? wp_get_attachment_metadata( $dark_neon_attachment->ID )
	: [];

$dark_neon_facts = [];

if ( '' !== $dark_neon_duration ) {
	$dark_neon_facts[] = $dark_neon_duration;
}

if ( is_array( $dark_neon_meta ) && ! empty( $dark_neon_meta['height'] ) ) {
	$dark_neon_facts[] = absint( $dark_neon_meta['height'] ) . 'p';
}

if ( is_array( $dark_neon_meta ) && ! empty( $dark_neon_meta['filesize'] ) ) {
	$dark_neon_facts[] = size_format( (int) $dark_neon_meta['filesize'] );
}

$dark_neon_chip = 'inline-flex min-h-[32px] min-w-[32px] items-center justify-center gap-1.5 rounded-sharp border border-hair bg-surface px-2 py-[5px] text-[10px] font-bold uppercase tracking-[0.1em] text-accent transition-colors hover:border-pop/30 hover:text-pop';

?>
<section aria-label="<?php esc_attr_e( 'Video player', 'dark-neon' ); ?>" class="dn-player-shell my-6 rounded-sharp border border-hair bg-panel">

	<header class="flex flex-wrap items-center justify-between gap-3 border-b border-subtle px-4 py-3">
		<h2 class="m-0 inline-flex items-center gap-2 border-0 p-0 text-[11px] font-black uppercase tracking-wider text-bright">
			<i class="fa-solid fa-circle-play text-[11px] text-pop" aria-hidden="true"></i>
			<?php esc_html_e( 'Now playing', 'dark-neon' ); ?>
			<?php if ( $dark_neon_facts ) : ?>
				<span class="text-[10px] font-bold tracking-widest text-accent">
					<?php echo esc_html( implode( ' &middot; ', $dark_neon_facts ) ); ?>
				</span>
			<?php endif; ?>
		</h2>

		<?php if ( $dark_neon_attachment instanceof WP_Post ) : ?>
			<a href="<?php echo esc_url( (string) wp_get_attachment_url( $dark_neon_attachment->ID ) ); ?>" download class="inline-flex items-center gap-2 rounded-sharp bg-pop px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-surface no-underline transition-opacity hover:opacity-90 hover:text-surface">
				<i class="fa-solid fa-download text-[11px]" aria-hidden="true"></i>
				<?php esc_html_e( 'Download video', 'dark-neon' ); ?>
			</a>
		<?php endif; ?>
	</header>

	<div class="dn-video-stage p-4">
		<div class="dn-player relative" data-dn-player>
			<?php
			echo $dark_neon_player;
			?>

			<button type="button"
				class="dn-player-play absolute left-1/2 top-1/2 z-[3] hidden h-14 w-14 flex -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-sharp bg-pop text-surface shadow-[0_0_0_6px_rgba(34,211,238,0.12)] transition-[transform,box-shadow] duration-150 hover:shadow-[0_0_0_10px_rgba(34,211,238,0.16)] motion-safe:hover:scale-[1.06]"
				aria-label="<?php esc_attr_e( 'Play', 'dark-neon' ); ?>">
				<i class="fa-solid fa-play text-[15px]" aria-hidden="true"></i>
			</button>

			<div class="dn-player-track absolute inset-x-0 bottom-0 z-[2] hidden h-[3px] cursor-pointer bg-subtle"
				role="slider"
				tabindex="0"
				aria-label="<?php esc_attr_e( 'Seek', 'dark-neon' ); ?>"
				aria-valuemin="0"
				aria-valuemax="100"
				aria-valuenow="0"
				aria-valuetext="<?php esc_attr_e( '0% played', 'dark-neon' ); ?>">
				<span class="dn-player-fill block h-full w-0 bg-warm" aria-hidden="true"></span>
			</div>
		</div>
	</div>

	<footer class="dn-player-bar hidden flex flex-wrap items-center justify-between gap-3 border-t border-subtle px-4 py-3">
		<div class="flex flex-wrap items-center gap-1.5">
			<button type="button" class="dn-player-toggle <?php echo esc_attr( $dark_neon_chip ); ?>" aria-label="<?php esc_attr_e( 'Play', 'dark-neon' ); ?>">
				<i class="fa-solid fa-play text-[10px]" aria-hidden="true"></i>
			</button>

			<button type="button" class="dn-player-mute <?php echo esc_attr( $dark_neon_chip ); ?>" aria-label="<?php esc_attr_e( 'Mute', 'dark-neon' ); ?>" aria-pressed="false">
				<i class="fa-solid fa-volume-high text-[10px]" aria-hidden="true"></i>
			</button>

			<button type="button" class="dn-player-rate <?php echo esc_attr( $dark_neon_chip ); ?>" aria-label="<?php esc_attr_e( 'Playback speed', 'dark-neon' ); ?>">
				1.0&times;
			</button>

			<button type="button" class="dn-player-full <?php echo esc_attr( $dark_neon_chip ); ?>" aria-label="<?php esc_attr_e( 'Fullscreen', 'dark-neon' ); ?>" aria-pressed="false">
				<i class="fa-solid fa-expand text-[10px]" aria-hidden="true"></i>
			</button>
		</div>

		<p class="dn-player-time text-[10px] font-bold uppercase tracking-widest text-accent"></p>
	</footer>
</section>
