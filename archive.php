<?php
/**
 * Template: Archive (Category, Tag)
 *
 * Post grid with archive header showing label, title, count.
 */
get_header();

$total = $wp_query->found_posts;
$label = emdash_flavor_plural( $total, 'wpis', 'wpisy', 'wpis&oacute;w' );

// Determine archive type label
$archive_label = 'Archiwum';
if ( is_category() ) {
	$archive_label = 'Kategoria';
} elseif ( is_tag() ) {
	$archive_label = 'Tag';
}
?>

<section class="archive-section">
	<header class="archive-header">
		<span class="archive-label"><?php echo esc_html( $archive_label ); ?></span>
		<h1 class="archive-title"><?php single_term_title(); ?></h1>
		<p class="archive-count"><?php echo $total . ' ' . $label; ?></p>
	</header>

	<?php if ( ! have_posts() ) : ?>
		<p class="no-posts">Brak wpis&oacute;w.</p>
	<?php else : ?>
		<div class="posts-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post-card' );
			endwhile;
			?>
		</div>
	<?php endif; ?>
</section>

<?php get_footer();
