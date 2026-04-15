<?php
/**
 * Template: Blog Index / Posts List
 *
 * Used for the posts page (Settings → Reading → Posts page).
 */
get_header();

$total = $wp_query->found_posts;
$label = emdash_flavor_plural( $total, 'artyku&lstrok;', 'artyku&lstrok;y', 'artyku&lstrok;&oacute;w' );
?>

<div class="posts-page">
	<header class="page-header">
		<h1 class="page-title">Wszystkie wpisy</h1>
		<p class="page-description"><?php echo $total . ' ' . $label; ?></p>
	</header>

	<?php if ( ! have_posts() ) : ?>
		<p class="empty">Brak wpis&oacute;w.</p>
	<?php else : ?>
		<div class="posts-list">
			<?php while ( have_posts() ) : the_post();
				$reading_time = emdash_flavor_reading_time();
				$tags         = get_the_tags();
			?>
			<article class="post-item">
				<a href="<?php the_permalink(); ?>" class="post-link">
					<div class="post-meta">
						<div class="post-bylines">
							<span class="post-byline">
								<?php echo get_avatar( get_the_author_meta( 'ID' ), 20, '', '', array( 'class' => 'post-byline-avatar' ) ); ?>
								<span class="post-byline-name"><?php the_author(); ?></span>
							</span>
						</div>
						<span class="meta-dot"></span>
						<time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date( 'j F Y' ); ?></time>
						<span class="meta-dot"></span>
						<span><?php echo $reading_time; ?> min czytania</span>
					</div>
					<h2 class="post-title"><?php the_title(); ?></h2>
					<?php if ( has_excerpt() || get_the_excerpt() ) : ?>
						<p class="post-excerpt"><?php echo get_the_excerpt(); ?></p>
					<?php endif; ?>
				</a>
				<?php if ( $tags ) : ?>
					<div class="post-tags">
						<?php
						$shown = 0;
						foreach ( $tags as $tag ) :
							if ( $shown >= 3 ) break;
						?>
							<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="post-tag"><?php echo esc_html( $tag->name ); ?></a>
						<?php
							$shown++;
						endforeach;
						?>
					</div>
				<?php endif; ?>
			</article>
			<?php endwhile; ?>
		</div>
	<?php endif; ?>
</div>

<?php get_footer();
