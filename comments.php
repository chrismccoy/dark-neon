<?php
/**
 * Comments area.
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}

$dark_neon_count = (int) get_comments_number();
$dark_neon_user  = wp_get_current_user();

?>
<section id="comments" aria-labelledby="dn-comments-heading" class="mt-12">

	<h2 id="dn-comments-heading" class="dn-eyebrow mb-8 text-[12px] font-black uppercase tracking-[0.22em] text-bright">
		<?php esc_html_e( 'Comments', 'dark-neon' ); ?>
		<span class="text-accent">(<?php echo esc_html( number_format_i18n( $dark_neon_count ) ); ?>)</span>
	</h2>

	<?php if ( comments_open() ) : ?>
		<?php
		$dark_neon_consent   = empty( $_COOKIE[ 'comment_author_' . COOKIEHASH ] ) ? '' : ' checked="checked"';
		$dark_neon_commenter = wp_get_current_commenter();

		$dark_neon_fields = [
			'author' => sprintf(
				'<div><label for="author" class="mb-1.5 block text-[10px] font-bold uppercase tracking-[0.15em] text-accent">%1$s</label><input id="author" name="author" type="text" class="w-full rounded-sharp border border-subtle bg-surface px-[10px] py-2 font-[family-name:inherit] text-bright placeholder:text-accent" value="%2$s" required></div>',
				esc_html__( 'Name *', 'dark-neon' ),
				esc_attr( $dark_neon_commenter['comment_author'] )
			),
			'email'  => sprintf(
				'<div><label for="email" class="mb-1.5 block text-[10px] font-bold uppercase tracking-[0.15em] text-accent">%1$s</label><input id="email" name="email" type="email" class="w-full rounded-sharp border border-subtle bg-surface px-[10px] py-2 font-[family-name:inherit] text-bright placeholder:text-accent" value="%2$s" required></div>',
				esc_html__( 'Email *', 'dark-neon' ),
				esc_attr( $dark_neon_commenter['comment_author_email'] )
			),
			'url'    => sprintf(
				'<div><label for="url" class="mb-1.5 block text-[10px] font-bold uppercase tracking-[0.15em] text-accent">%1$s</label><input id="url" name="url" type="url" class="w-full rounded-sharp border border-subtle bg-surface px-[10px] py-2 font-[family-name:inherit] text-bright placeholder:text-accent" value="%2$s" placeholder="https://"></div>',
				esc_html__( 'Website', 'dark-neon' ),
				esc_attr( $dark_neon_commenter['comment_author_url'] )
			),
			'cookies' => sprintf(
				'<label class="mt-4 inline-flex items-center gap-2 text-[11px] text-accent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes" class="rounded-sharp border border-subtle bg-surface accent-pop"%1$s> %2$s</label>',
				$dark_neon_consent,
				esc_html__( 'Save my name, email and site in this browser', 'dark-neon' )
			),
		];

		comment_form(
			[
				'class_form'           => 'dn-comment-form mt-4 rounded-sharp border border-subtle bg-panel p-4',
				'class_submit'         => 'inline-flex items-center gap-2 rounded-sharp bg-pop px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-surface transition-opacity hover:opacity-90',
				'title_reply'          => '',
				'title_reply_before'   => '<h3 class="screen-reader-text">',
				'title_reply_after'    => '</h3>',
				'label_submit'         => esc_html__( 'Post comment', 'dark-neon' ),
				'comment_notes_before' => sprintf(
					'<div class="flex flex-wrap items-center justify-between gap-3 border-b border-subtle pb-3"><p class="text-[11px] text-accent"><i class="fa-solid fa-user-slash mr-1.5 text-[10px]" aria-hidden="true"></i>%1$s</p><a href="%2$s" class="text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:text-pop"><i class="fa-solid fa-right-to-bracket mr-1 text-[9px]" aria-hidden="true"></i>%3$s</a></div>',
					esc_html__( 'Commenting as guest', 'dark-neon' ),
					esc_url( wp_login_url( get_permalink() ) ),
					esc_html__( 'Log in', 'dark-neon' )
				),
				'comment_notes_after'  => sprintf(
					'<p class="mt-3 text-[10px] leading-relaxed text-accent">%s</p>',
					esc_html__( 'Your email is never published.', 'dark-neon' )
				),
				'logged_in_as'         => sprintf(
					'<div class="flex flex-wrap items-center justify-between gap-3 border-b border-subtle pb-3"><p class="inline-flex items-center gap-2 text-[11px] text-accent"><span class="flex h-7 w-7 items-center justify-center rounded-sharp border border-subtle bg-surface text-[10px] font-black text-pop" aria-hidden="true">%1$s</span>%2$s <a href="%3$s" class="font-black text-bright transition-colors hover:text-pop">%4$s</a></p><a href="%5$s" class="text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:text-warm"><i class="fa-solid fa-right-from-bracket mr-1 text-[9px]" aria-hidden="true"></i>%6$s</a></div>',
					esc_html( strtoupper( mb_substr( (string) $dark_neon_user->display_name, 0, 2 ) ) ),
					esc_html__( 'Logged in as', 'dark-neon' ),
					esc_url( get_edit_user_link() ),
					esc_html( (string) $dark_neon_user->display_name ),
					esc_url( wp_logout_url( get_permalink() ) ),
					esc_html__( 'Log out', 'dark-neon' )
				),
				'fields'               => $dark_neon_fields,
				'comment_field'        => sprintf(
					'<div class="mt-4"><label for="comment" class="mb-1.5 block text-[10px] font-bold uppercase tracking-[0.15em] text-accent">%1$s</label><textarea id="comment" name="comment" rows="4" class="w-full rounded-sharp border border-subtle bg-surface px-[10px] py-2 font-[family-name:inherit] text-bright placeholder:text-accent" placeholder="%2$s" required></textarea></div>',
					esc_html__( 'Comment', 'dark-neon' ),
					esc_attr__( 'Say something&hellip;', 'dark-neon' )
				),
				'submit_button'        => '<button type="submit" name="%1$s" id="%2$s" class="%3$s">' . esc_html__( 'Post comment', 'dark-neon' ) . '</button>',
				'submit_field'         => '<div class="mt-4 flex flex-wrap items-center justify-between gap-3"><p class="dn-comment-status text-[11px] text-accent" role="status" aria-live="polite"></p>%1$s %2$s</div>',
			]
		);
		?>
	<?php elseif ( $dark_neon_count ) : ?>
		<p class="rounded-sharp border border-subtle bg-panel p-4 text-[13px] text-accent">
			<?php esc_html_e( 'Comments are closed for this post.', 'dark-neon' ); ?>
		</p>
	<?php endif; ?>

	<?php if ( have_comments() ) : ?>
		<?php
		$dark_neon_authors = [];

		foreach ( (array) $GLOBALS['wp_query']->comments as $dark_neon_thread_comment ) {
			if ( ! empty( $dark_neon_thread_comment->user_id ) ) {
				$dark_neon_authors[] = (int) $dark_neon_thread_comment->user_id;
			}
		}

		if ( $dark_neon_authors ) {
			cache_users( array_values( array_unique( $dark_neon_authors ) ) );
		}
		?>

		<ol class="dn-comment-list mt-6 space-y-4">
			<?php
			wp_list_comments(
				[
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 36,
					'callback'    => 'dark_neon_comment',
				]
			);
			?>
		</ol>

		<?php
		the_comments_pagination(
			[
				'class'              => 'mt-6 flex flex-wrap items-center justify-center gap-1.5',
				'aria_label'         => esc_attr__( 'Comment pagination', 'dark-neon' ),
				'prev_text'          => '<i class="fa-solid fa-chevron-left text-[9px]" aria-hidden="true"></i>',
				'next_text'          => '<i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i>',
				'screen_reader_text' => esc_html__( 'Comment navigation', 'dark-neon' ),
			]
		);
		?>
	<?php endif; ?>
</section>
