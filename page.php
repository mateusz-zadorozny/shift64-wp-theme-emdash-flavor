<?php
/**
 * Template: Static Page
 */
get_header();

while ( have_posts() ) :
	the_post();
?>

<article class="page-article">
	<header class="page-header">
		<h1 class="page-title"><?php the_title(); ?></h1>
	</header>

	<div class="page-content">
		<?php the_content(); ?>
	</div>
</article>

<?php
endwhile;

get_footer();
