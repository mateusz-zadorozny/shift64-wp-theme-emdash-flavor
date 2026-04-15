<?php
/**
 * Template Part: Post Card
 *
 * Reusable post card component used on homepage grid, archives, search, etc.
 */

$reading_time = emdash_flavor_reading_time( get_the_ID() );
$tags         = get_the_tags();
?>

<article class="post-card">
	<a href="<?php the_permalink(); ?>" class="card-link">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="card-image">
				<?php the_post_thumbnail( 'card-thumb' ); ?>
			</div>
		<?php else : ?>
			<div class="card-placeholder"></div>
		<?php endif; ?>

		<div class="card-body">
			<div class="card-meta">
				<div class="card-bylines">
					<span class="card-byline">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 18, '', '', array( 'class' => 'card-byline-avatar' ) ); ?>
						<span class="card-byline-name"><?php the_author(); ?></span>
					</span>
				</div>
				<span class="meta-dot"></span>
				<time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo get_the_date( 'j M Y' ); ?></time>
				<span class="meta-dot"></span>
				<span><?php echo $reading_time; ?> min</span>
			</div>
			<h2 class="card-title"><?php the_title(); ?></h2>
			<?php if ( has_excerpt() || get_the_excerpt() ) : ?>
				<p class="card-excerpt"><?php echo get_the_excerpt(); ?></p>
			<?php endif; ?>
		</div>
	</a>
	<?php if ( $tags ) : ?>
		<div class="card-tags">
			<?php
			$shown = 0;
			foreach ( $tags as $tag ) :
				if ( $shown >= 2 ) break;
			?>
				<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="card-tag"><?php echo esc_html( $tag->name ); ?></a>
			<?php
				$shown++;
			endforeach;
			?>
		</div>
	<?php endif; ?>
</article>
