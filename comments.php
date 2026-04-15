<?php
/**
 * Template: Comments
 */

if ( post_password_required() ) {
	return;
}
?>

<?php if ( have_comments() ) : ?>
	<h2 class="comments-title">
		<?php
		$count = get_comments_number();
		printf(
			'%d %s',
			$count,
			emdash_flavor_plural( $count, 'komentarz', 'komentarze', 'komentarzy' )
		);
		?>
	</h2>

	<ol class="comment-list">
		<?php
		wp_list_comments( array(
			'style'      => 'ol',
			'short_ping' => true,
			'avatar_size' => 32,
		) );
		?>
	</ol>
<?php endif; ?>

<?php
comment_form( array(
	'title_reply'         => 'Dodaj komentarz',
	'label_submit'        => 'Wyślij',
	'comment_notes_after' => '',
) );
