<?php
/**
 * Template: Single Post
 *
 * Three-column layout: meta | content | TOC + sidebar.
 */
get_header();

while ( have_posts() ) :
	the_post();

	$reading_time = emdash_flavor_reading_time();
	$tags         = get_the_tags();
	$categories   = get_the_category();
	$pub_date     = get_the_date( 'j F Y' );
?>

<article class="article">
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="article-hero">
			<?php the_post_thumbnail( 'article-hero' ); ?>
		</div>
	<?php endif; ?>

	<div class="article-grid">
		<!-- Left column: Meta -->
		<aside class="article-meta-col">
			<div class="meta-sticky">
				<div class="meta-block byline-block">
					<span class="meta-label">Autor</span>
					<div class="bylines">
						<div class="byline">
							<?php echo get_avatar( get_the_author_meta( 'ID' ), 32, '', '', array( 'class' => 'byline-avatar' ) ); ?>
							<div class="byline-info">
								<span class="byline-name"><?php the_author(); ?></span>
							</div>
						</div>
					</div>
				</div>

				<div class="meta-block">
					<span class="meta-label">Opublikowano</span>
					<time class="meta-value" datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo esc_html( $pub_date ); ?></time>
				</div>

				<div class="meta-block">
					<span class="meta-label">Czas czytania</span>
					<span class="meta-value"><?php echo $reading_time; ?> min</span>
				</div>

				<?php if ( $tags ) : ?>
				<div class="meta-block">
					<span class="meta-label">Tagi</span>
					<div class="meta-tags">
						<?php foreach ( $tags as $tag ) : ?>
							<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="meta-tag"><?php echo esc_html( $tag->name ); ?></a>
						<?php endforeach; ?>
					</div>
				</div>
				<?php endif; ?>
			</div>
		</aside>

		<!-- Main content -->
		<div class="article-main">
			<header class="article-header">
				<div class="article-meta">
					<span class="article-meta-byline"><?php the_author(); ?></span>
					<span class="meta-dot"></span>
					<time datetime="<?php echo get_the_date( 'c' ); ?>"><?php echo esc_html( $pub_date ); ?></time>
					<span class="meta-dot"></span>
					<span><?php echo $reading_time; ?> min czytania</span>
				</div>
				<h1 class="article-title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article-excerpt"><?php echo get_the_excerpt(); ?></p>
				<?php endif; ?>
			</header>

			<div class="article-content">
				<?php the_content(); ?>
			</div>

			<div class="article-comments">
				<?php
				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</div>
		</div>

		<!-- Right column: TOC + Sidebar -->
		<aside class="article-sidebar">
			<div class="sidebar-sticky">
				<nav class="toc" aria-label="Table of contents">
					<h4 class="toc-title">Na tej stronie</h4>
					<div class="toc-content" id="toc-content">
						<!-- Populated by JS -->
					</div>
				</nav>
				<div class="sidebar-widgets">
					<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
						<?php dynamic_sidebar( 'sidebar-1' ); ?>
					<?php endif; ?>
				</div>
			</div>
		</aside>
	</div>
</article>

<?php
// Related Posts
$related = get_posts( array(
	'numberposts'  => 3,
	'orderby'      => 'date',
	'order'        => 'DESC',
	'post__not_in' => array( get_the_ID() ),
	'post_status'  => 'publish',
) );

if ( $related ) :
?>
<section class="more-posts">
	<div class="more-inner">
		<h2 class="more-title">Czytaj dalej</h2>
		<div class="more-grid">
			<?php
			foreach ( $related as $post ) :
				setup_postdata( $post );
				get_template_part( 'template-parts/post-card' );
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php endif;

endwhile;

get_footer();
