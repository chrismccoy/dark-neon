<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'dark_neon_breadcrumbs' ) ) :
	/**
	 * Print the breadcrumb trail.
	 */
	function dark_neon_breadcrumbs() {
		$crumbs = dark_neon_get_breadcrumbs();

		if ( count( $crumbs ) < 2 ) {
			return;
		}

		$chip    = 'inline-flex items-center min-h-[32px] rounded-sharp border border-subtle bg-panel px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:border-pop/30 hover:text-pop';
		$current = 'inline-flex items-center min-h-[32px] rounded-sharp border border-subtle bg-panel px-2 py-1 text-[10px] font-bold uppercase tracking-widest text-bright';
		$last    = count( $crumbs ) - 1;

		echo '<nav aria-label="' . esc_attr__( 'Breadcrumb', 'dark-neon' ) . '" class="mb-5 flex flex-wrap items-center gap-1.5">';

		foreach ( $crumbs as $index => $crumb ) {
			$icon = '' !== $crumb['icon'] ? dark_neon_get_icon( $crumb['icon'], 'mr-1.5 text-[9px] text-pop' ) : '';

			if ( '' !== $crumb['url'] && $index !== $last ) {
				printf(
					'<a href="%1$s" class="%2$s">%3$s%4$s</a>',
					esc_url( $crumb['url'] ),
					esc_attr( $chip ),
					wp_kses_post( $icon ),
					esc_html( $crumb['label'] )
				);
			} else {
				printf(
					'<span class="%1$s"%2$s>%3$s%4$s</span>',
					esc_attr( $index === $last ? $current : $chip ),
					$index === $last ? ' aria-current="page"' : '',
					wp_kses_post( $icon ),
					esc_html( $crumb['label'] )
				);
			}

			if ( $index !== $last ) {
				echo '<span class="inline-flex items-center min-h-[32px] text-[10px] text-muted">/</span>';
			}
		}

		echo '</nav>';
	}
endif;

if ( ! function_exists( 'dark_neon_pagination' ) ) :
	/**
	 * Print the numbered pagination control.
	 */
	function dark_neon_pagination( $query = null ) {
		global $wp_query;

		$query = $query instanceof WP_Query ? $query : $wp_query;
		$total = (int) $query->max_num_pages;

		if ( $total < 2 ) {
			return;
		}

		$current = max( 1, (int) get_query_var( 'paged' ) );
		$items   = dark_neon_get_pagination_items( $current, $total );

		$number  = 'inline-flex h-11 w-11 items-center justify-center rounded-sharp border border-hair bg-panel text-[11px] font-black text-accent transition-colors hover:border-pop/40 hover:bg-pop/10 hover:text-pop min-h-[44px] min-w-[40px] md:h-10 md:w-10 md:min-h-[40px] md:min-w-[40px]';
		$active  = 'inline-flex h-11 w-11 items-center justify-center rounded-sharp bg-pop text-[11px] font-black text-surface shadow-glow min-h-[44px] min-w-[40px] md:h-10 md:w-10 md:min-h-[40px] md:min-w-[40px]';
		$step    = 'inline-flex items-center gap-2 rounded-sharp border border-hair bg-panel px-4 py-2.5 text-[11px] font-black uppercase tracking-wider text-accent transition-colors hover:border-pop/40 hover:bg-pop/10 hover:text-pop min-h-[44px] min-w-[40px] md:min-h-[40px] md:min-w-[40px]';
		$dimmed  = 'inline-flex items-center gap-2 rounded-sharp border border-hair px-4 py-2.5 text-[11px] font-black uppercase tracking-wider text-muted/60';

		echo '<nav aria-label="' . esc_attr__( 'Pagination', 'dark-neon' ) . '" class="mt-14 flex flex-wrap items-center justify-center gap-2">';

		if ( $current > 1 ) {
			printf(
				'<a href="%1$s" class="%2$s" aria-label="%3$s"><i class="fa-solid fa-chevron-left text-[9px]" aria-hidden="true"></i> %4$s</a>',
				esc_url( (string) get_pagenum_link( $current - 1 ) ),
				esc_attr( $step ),
				esc_attr__( 'Previous page', 'dark-neon' ),
				esc_html__( 'Prev', 'dark-neon' )
			);
		} else {
			printf(
				'<span class="%1$s" aria-disabled="true"><i class="fa-solid fa-chevron-left text-[9px]" aria-hidden="true"></i> %2$s</span>',
				esc_attr( $dimmed ),
				esc_html__( 'Prev', 'dark-neon' )
			);
		}

		foreach ( $items as $item ) {
			if ( 'gap' === $item['type'] ) {
				echo '<span class="px-1 text-[11px] font-black text-muted">&hellip;</span>';

				continue;
			}

			if ( $item['current'] ) {
				printf(
					'<a href="%1$s" class="%2$s" aria-current="page">%3$s</a>',
					esc_url( (string) $item['url'] ),
					esc_attr( $active ),
					esc_html( number_format_i18n( $item['page'] ) )
				);

				continue;
			}

			printf(
				'<a href="%1$s" class="%2$s">%3$s</a>',
				esc_url( (string) $item['url'] ),
				esc_attr( $number ),
				esc_html( number_format_i18n( $item['page'] ) )
			);
		}

		if ( $current < $total ) {
			printf(
				'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s <i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i></a>',
				esc_url( (string) get_pagenum_link( $current + 1 ) ),
				esc_attr( $step ),
				esc_attr__( 'Next page', 'dark-neon' ),
				esc_html__( 'Next', 'dark-neon' )
			);
		} else {
			printf(
				'<span class="%1$s" aria-disabled="true">%2$s <i class="fa-solid fa-chevron-right text-[9px]" aria-hidden="true"></i></span>',
				esc_attr( $dimmed ),
				esc_html__( 'Next', 'dark-neon' )
			);
		}

		echo '</nav>';

		printf(
			'<p class="mt-4 text-center text-[10px] font-bold uppercase tracking-widest text-accent">%s</p>',
			esc_html(
				sprintf(
					__( 'page %1$s of %2$s &middot; %3$s items', 'dark-neon' ),
					number_format_i18n( $current ),
					number_format_i18n( $total ),
					number_format_i18n( (int) $query->found_posts )
				)
			)
		);
	}
endif;

if ( ! function_exists( 'dark_neon_card_meta_row' ) ) :
	/**
	 * Print the views, likes and relative date row shown under a card title.
	 */
	function dark_neon_card_meta_row( $post_id ) {
		$post_id = absint( $post_id );
		?>
		<p class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-muted">
			<span class="text-accent">
				<i class="fa-solid fa-eye mr-1 text-[9px] text-pop/70" aria-hidden="true"></i>
				<?php echo esc_html( dark_neon_format_count( dark_neon_get_views( $post_id ) ) ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'views', 'dark-neon' ); ?></span>
			</span>
			<span class="text-accent">
				<i class="fa-solid fa-heart mr-1 text-[9px] text-warm/70" aria-hidden="true"></i>
				<?php echo esc_html( dark_neon_format_count( dark_neon_get_likes( $post_id ) ) ); ?>
				<span class="screen-reader-text"><?php esc_html_e( 'likes', 'dark-neon' ); ?></span>
			</span>
			<span><?php echo esc_html( dark_neon_get_time_ago( $post_id ) ); ?></span>
		</p>
		<?php
	}
endif;

if ( ! function_exists( 'dark_neon_card_taxonomy' ) ) :
	/**
	 * Print the category badge and first tags for a card.
	 */
	function dark_neon_card_taxonomy( $post_id ) {
		$post_id  = absint( $post_id );
		$category = dark_neon_get_primary_category( $post_id );
		$tags     = dark_neon_get_limited_tags( $post_id, 2 );

		if ( ! $category && ! $tags ) {
			return;
		}

		echo '<div class="mt-3.5 flex flex-wrap items-center gap-1.5">';

		if ( $category instanceof WP_Term ) {
			printf(
				'<a href="%1$s" class="inline-flex items-center gap-1.5 rounded-sharp border px-[9px] py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] transition-colors md:px-1.5 md:py-0.5 %4$s">%2$s %3$s</a>',
				esc_url( (string) get_category_link( $category->term_id ) ),
				wp_kses_post( dark_neon_get_icon( dark_neon_get_term_icon( $category->term_id ), 'text-[9px]' ) ),
				esc_html( $category->name ),
				esc_attr( dark_neon_term_tint( $category->term_id, 'chip' ) )
			);
		}

		foreach ( $tags as $tag ) {
			printf(
				'<a href="%1$s" class="inline-flex items-center gap-1 rounded-sharp border border-hair bg-panel/60 px-[9px] py-1.5 text-[10px] font-bold uppercase tracking-[0.1em] text-muted transition-colors hover:border-subtle hover:bg-panel hover:text-bright [&:hover>i]:text-bright md:px-1.5 md:py-0.5"><i class="fa-solid fa-hashtag text-[8px] text-pop/40" aria-hidden="true"></i> %2$s</a>',
				esc_url( (string) get_tag_link( $tag->term_id ) ),
				esc_html( $tag->name )
			);
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'dark_neon_like_button' ) ) :
	/**
	 * Print the like button.
	 */
	function dark_neon_like_button( $post_id ) {
		$post_id = absint( $post_id );
		$liked   = dark_neon_has_liked( $post_id );
		?>
		<button type="button"
			class="inline-flex items-center gap-2 rounded-sharp border border-subtle bg-panel px-[14px] py-2 text-[11px] font-black uppercase tracking-[0.1em] text-accent transition-colors hover:border-pop/30 hover:text-pop dn-like<?php echo $liked ? ' is-liked' : ''; ?>"
			data-post="<?php echo esc_attr( (string) $post_id ); ?>"
			aria-pressed="<?php echo $liked ? 'true' : 'false'; ?>">
			<i class="fa-solid fa-heart text-[9px]<?php echo $liked ? ' text-warm' : ''; ?>" aria-hidden="true"></i>
			<span class="dn-like-count"><?php echo esc_html( dark_neon_format_count( dark_neon_get_likes( $post_id ) ) ); ?></span>
		</button>
		<?php
	}
endif;

if ( ! function_exists( 'dark_neon_single_meta' ) ) :
	/**
	 * Print the icon meta row shown under a single post title.
	 */
	function dark_neon_single_meta( $post_id ) {
		$post_id    = absint( $post_id );
		$categories = get_the_category( $post_id );
		$tags       = get_the_tags( $post_id );
		?>
		<div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-3 border-b border-subtle pb-5">
			<span class="inline-flex items-center gap-2 text-[11px] text-accent">
				<i class="fa-solid fa-calendar text-[10px] text-pop" aria-hidden="true"></i>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_date( '', $post_id ) ); ?></time>
			</span>

			<?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
				<span class="inline-flex flex-wrap items-center gap-1.5 text-[11px] text-accent">
					<i class="fa-solid fa-folder-open text-[10px] text-pop" aria-hidden="true"></i>
					<?php foreach ( $categories as $category ) : ?>
						<a href="<?php echo esc_url( (string) get_category_link( $category->term_id ) ); ?>" class="inline-flex items-center gap-1.5 rounded-sharp border border-pop/40 bg-panel px-[9px] py-1.5 text-[10px] font-bold uppercase tracking-[0.15em] text-pop transition-colors md:px-1.5 md:py-0.5">
							<?php echo wp_kses_post( dark_neon_get_icon( dark_neon_get_term_icon( $category->term_id ), 'text-[9px]' ) ); ?>
							<?php echo esc_html( $category->name ); ?>
						</a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<?php if ( $tags && ! is_wp_error( $tags ) ) : ?>
				<span class="inline-flex flex-wrap items-center gap-1.5 text-[11px] text-accent">
					<i class="fa-solid fa-tags text-[10px] text-pop" aria-hidden="true"></i>
					<?php foreach ( $tags as $tag ) : ?>
						<a href="<?php echo esc_url( (string) get_tag_link( $tag->term_id ) ); ?>" class="inline-flex items-center gap-1 rounded-sharp border border-subtle bg-panel px-[9px] py-1.5 text-[10px] font-bold uppercase tracking-[0.15em] text-accent transition-colors hover:border-warm/40 hover:text-warm md:px-1.5 md:py-0.5">
							<i class="fa-solid fa-hashtag text-[8px]" aria-hidden="true"></i> <?php echo esc_html( $tag->name ); ?>
						</a>
					<?php endforeach; ?>
				</span>
			<?php endif; ?>

			<?php if ( dark_neon_is_gallery_mode() ) : ?>
				<span class="inline-flex items-center gap-2 text-[11px] text-accent">
					<i class="fa-solid fa-images text-[10px] text-pop" aria-hidden="true"></i>
					<?php
					$count = dark_neon_get_gallery_count( $post_id );

					printf(
						esc_html( _n( '%s photo', '%s photos', $count, 'dark-neon' ) ),
						esc_html( number_format_i18n( $count ) )
					);
					?>
				</span>
			<?php else : ?>
				<?php $duration = dark_neon_get_video_duration( $post_id ); ?>
				<?php if ( '' !== $duration ) : ?>
					<span class="inline-flex items-center gap-2 text-[11px] text-accent">
						<i class="fa-solid fa-clock text-[10px] text-pop" aria-hidden="true"></i>
						<?php echo esc_html( $duration ); ?>
					</span>
				<?php endif; ?>
			<?php endif; ?>

			<span class="inline-flex items-center gap-2 text-[11px] text-accent">
				<i class="fa-solid fa-eye text-[10px] text-pop" aria-hidden="true"></i>
				<?php
				printf(
					esc_html__( '%s views', 'dark-neon' ),
					esc_html( dark_neon_format_count( dark_neon_get_views( $post_id ) ) )
				);
				?>
			</span>

			<span class="inline-flex items-center gap-2 text-[11px] text-warm">
				<i class="fa-solid fa-heart text-[10px]" aria-hidden="true"></i>
				<span class="dn-like-count" data-post="<?php echo esc_attr( (string) $post_id ); ?>">
					<?php echo esc_html( dark_neon_format_count( dark_neon_get_likes( $post_id ) ) ); ?>
				</span>
			</span>

			<?php if ( comments_open( $post_id ) || get_comments_number( $post_id ) ) : ?>
				<a href="#comments" class="inline-flex items-center gap-2 text-[11px] text-accent transition-colors hover:text-pop">
					<i class="fa-solid fa-comments text-[10px] text-pop" aria-hidden="true"></i>
					<?php
					$comment_count = (int) get_comments_number( $post_id );

					printf(
						esc_html( _n( '%s comment', '%s comments', $comment_count, 'dark-neon' ) ),
						esc_html( number_format_i18n( $comment_count ) )
					);
					?>
				</a>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'dark_neon_comment' ) ) :
	/**
	 * Render a single comment.
	 */
	function dark_neon_comment( $comment, $args, $depth ) {
		static $moderators = [];

		$tag       = ! empty( $args['style'] ) && 'div' === $args['style'] ? 'div' : 'li';
		$author    = get_comment_author( $comment );
		$author_id = (int) $comment->user_id;
		$post_id   = (int) $comment->comment_post_ID;
		$is_author = $author_id && $author_id === (int) get_post_field( 'post_author', $post_id );

		if ( $author_id && ! isset( $moderators[ $author_id ] ) ) {
			$moderators[ $author_id ] = user_can( $author_id, 'moderate_comments' );
		}

		$is_mod = $author_id && $moderators[ $author_id ];
		?>
		<<?php echo esc_attr( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( 'rounded-sharp border border-subtle bg-panel p-4', $comment ); ?>>
			<div class="flex items-start gap-3">
				<?php if ( get_option( 'show_avatars' ) ) : ?>
					<span class="shrink-0 overflow-hidden rounded-sharp border border-subtle bg-surface">
						<?php echo get_avatar( $comment, 36, '', '', [ 'class' => 'block h-9 w-9' ] ); ?>
					</span>
				<?php else : ?>
					<span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sharp border border-subtle bg-surface text-[10px] font-black text-pop" aria-hidden="true">
						<?php echo esc_html( strtoupper( mb_substr( $author, 0, 2 ) ) ); ?>
					</span>
				<?php endif; ?>

				<div class="min-w-0 flex-1">
					<div class="flex flex-wrap items-center gap-2">
						<span class="text-[12px] font-black tracking-tight text-bright">
							<?php comment_author_link( $comment ); ?>
						</span>

						<?php if ( $is_author ) : ?>
							<span class="rounded-sharp bg-pop px-1.5 py-0.5 text-[9px] font-black uppercase tracking-widest text-surface">
								<?php esc_html_e( 'Author', 'dark-neon' ); ?>
							</span>
						<?php elseif ( $is_mod ) : ?>
							<span class="rounded-sharp bg-warm px-1.5 py-0.5 text-[9px] font-black uppercase tracking-widest text-surface">
								<?php esc_html_e( 'Moderator', 'dark-neon' ); ?>
							</span>
						<?php endif; ?>

						<a href="<?php echo esc_url( (string) get_comment_link( $comment ) ); ?>"
							class="text-[10px] font-bold uppercase tracking-widest text-accent transition-colors hover:text-pop">
							<time datetime="<?php echo esc_attr( get_comment_time( 'c', false, false, $comment ) ); ?>">
								<?php
								printf(
									esc_html__( '%1$s &middot; %2$s', 'dark-neon' ),
									esc_html( get_comment_date( '', $comment ) ),
									esc_html( get_comment_time( '', false, true, $comment ) )
								);
								?>
							</time>
						</a>
					</div>

					<?php if ( '0' === (string) $comment->comment_approved ) : ?>
						<p class="mt-2 text-[11px] font-bold uppercase tracking-widest text-warm">
							<?php esc_html_e( 'Awaiting moderation', 'dark-neon' ); ?>
						</p>
					<?php endif; ?>

					<div class="dn-copy mt-2 text-[13px] leading-relaxed">
						<?php comment_text( $comment ); ?>
					</div>

					<div class="mt-3 flex items-center gap-1.5">
						<?php
						comment_reply_link(
							array_merge(
								$args,
								[
									'depth'      => $depth,
									'max_depth'  => isset( $args['max_depth'] ) ? $args['max_depth'] : 5,
									'reply_text' => '<i class="fa-solid fa-reply mr-1 text-[9px]" aria-hidden="true"></i> ' . esc_html__( 'Reply', 'dark-neon' ),
									'before'     => '<span class="dn-reply">',
									'after'      => '</span>',
								]
							),
							$comment
						);
						?>

						<?php edit_comment_link( esc_html__( 'Edit', 'dark-neon' ), '<span class="dn-comment-edit">', '</span>' ); ?>
					</div>
				</div>
			</div>
		<?php
	}
endif;

if ( ! function_exists( 'dark_neon_term_pagination' ) ) :
	/**
	 * Print pagination for a term listing.
	 */
	function dark_neon_term_pagination( $current, $total ) {
		$current = max( 1, absint( $current ) );
		$total   = max( 1, absint( $total ) );

		if ( $total < 2 ) {
			return;
		}

		$items  = dark_neon_get_pagination_items( $current, $total );
		$number = 'inline-flex h-8 w-8 items-center justify-center rounded-sharp border border-subtle bg-panel text-[11px] font-black text-accent transition-colors hover:border-pop/30 hover:text-pop min-h-[44px] min-w-[40px] md:min-h-[32px] md:min-w-[32px]';
		$active = 'inline-flex h-8 w-8 items-center justify-center rounded-sharp bg-pop text-[11px] font-black text-surface min-h-[44px] min-w-[40px] md:min-h-[32px] md:min-w-[32px]';

		echo '<nav aria-label="' . esc_attr__( 'Pagination', 'dark-neon' ) . '" class="mt-10 flex flex-wrap items-center justify-center gap-1.5">';

		foreach ( $items as $item ) {
			if ( 'gap' === $item['type'] ) {
				echo '<span class="px-1 text-[11px] font-black text-muted">&hellip;</span>';

				continue;
			}

			printf(
				'<a href="%1$s" class="%2$s"%3$s>%4$s</a>',
				esc_url( (string) $item['url'] ),
				esc_attr( $item['current'] ? $active : $number ),
				$item['current'] ? ' aria-current="page"' : '',
				esc_html( number_format_i18n( $item['page'] ) )
			);
		}

		echo '</nav>';
	}
endif;
