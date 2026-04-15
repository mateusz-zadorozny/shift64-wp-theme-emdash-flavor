<?php
/**
 * Template: Search Results
 */
get_header();

$query = get_search_query();
$total = $wp_query->found_posts;
?>

<section class="search-page">
	<h1 class="search-title">Szukaj</h1>

	<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-form-custom">
		<input type="search" name="s" value="<?php echo esc_attr( $query ); ?>" placeholder="Szukaj wpis&oacute;w..." class="search-input" autofocus>
		<button type="submit" class="search-button">Szukaj</button>
	</form>

	<?php if ( $query ) : ?>
		<p class="search-summary">
			<?php
			if ( $total === 0 ) {
				printf( 'Brak wynik&oacute;w dla &ldquo;%s&rdquo;', esc_html( $query ) );
			} else {
				$label = emdash_flavor_plural( $total, 'wynik', 'wyniki', 'wynik&oacute;w' );
				printf( '%d %s dla &ldquo;%s&rdquo;', $total, $label, esc_html( $query ) );
			}
			?>
		</p>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<div class="search-results">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/post-card' );
			endwhile;
			?>
		</div>
	<?php else : ?>
		<?php if ( ! $query ) : ?>
			<p class="search-hint">Wpisz fraz&eogon;, aby znale&zacute;&cacute; wpisy.</p>
		<?php endif; ?>
	<?php endif; ?>
</section>

<?php get_footer();
