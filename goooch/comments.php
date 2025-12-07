<?php
/**
 * The template for displaying comments
 *
 * @package Goooch
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area mt-5 pt-5 border-top">

	<?php
	// You can start editing here -- including this comment!
	if ( have_comments() ) {
		?>
		<h3 class="comments-title">
			<?php
			$comment_count = get_comments_number();
			if ( '1' === $comment_count ) {
				esc_html_e( 'One comment', 'goooch' );
			} else {
				printf(
					/* translators: 1: comment count number */
					esc_html( _nx( '%1$s comment', '%1$s comments', $comment_count, 'comments title', 'goooch' ) ),
					number_format_i18n( $comment_count )
				);
			}
			?>
		</h3>

		<ul class="comment-list list-unstyled">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ul',
					'short_ping'  => true,
					'avatar_size' => 56,
					'callback'    => 'goooch_comment_callback',
				)
			);
			?>
		</ul>

		<?php
		the_comments_pagination(
			array(
				'prev_text' => esc_html__( 'Older Comments', 'goooch' ),
				'next_text' => esc_html__( 'Newer Comments', 'goooch' ),
			)
		);
	}
	?>

	<?php
	if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) {
		?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'goooch' ); ?></p>
		<?php
	}
	?>

	<?php
	comment_form(
		array(
			'class_container' => 'comment-respond mt-4',
			'title_reply'     => esc_html__( 'Leave a Reply', 'goooch' ),
			'label_submit'    => esc_html__( 'Post Comment', 'goooch' ),
			'submit_button'   => '<button name="%1$s" type="submit" id="%2$s" class="%3$s btn btn-primary">%4$s</button>',
			'fields'          => array(
				'author' => '<div class="row mb-3"><div class="col-md-6">' .
					'<label for="author" class="form-label">' . esc_html__( 'Name', 'goooch' ) . '<span class="text-danger">*</span></label>' .
					'<input id="author" name="author" type="text" class="form-control" value="' . esc_attr( $commenter['comment_author'] ) . '" required>' .
					'</div>',
				'email' => '<div class="col-md-6">' .
					'<label for="email" class="form-label">' . esc_html__( 'Email', 'goooch' ) . '<span class="text-danger">*</span></label>' .
					'<input id="email" name="email" type="email" class="form-control" value="' . esc_attr( $commenter['comment_author_email'] ) . '" required>' .
					'</div></div>',
				'url'   => '<div class="row mb-3"><div class="col-12">' .
					'<label for="url" class="form-label">' . esc_html__( 'Website', 'goooch' ) . '</label>' .
					'<input id="url" name="url" type="url" class="form-control" value="' . esc_attr( $commenter['comment_author_url'] ) . '">' .
					'</div></div>',
			),
			'comment_field'   => '<div class="mb-3">' .
				'<label for="comment" class="form-label">' . esc_html__( 'Comment', 'goooch' ) . '</label>' .
				'<textarea id="comment" name="comment" class="form-control" rows="4" required></textarea>' .
				'</div>',
		)
	);
	?>
</div>
