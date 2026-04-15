<?php
/**
 * Template: 404 Not Found
 */
get_header();
?>

<div class="not-found">
	<h1>404</h1>
	<p>Strona, kt&oacute;rej szukasz, nie istnieje.</p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Wr&oacute;&cacute; na stron&eogon; g&lstrok;&oacute;wn&aogon;</a>
</div>

<?php get_footer();
