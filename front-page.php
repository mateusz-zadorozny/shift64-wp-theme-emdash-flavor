<?php
/**
 * Template: Front Page (Homepage)
 *
 * Hero section + featured post (side-by-side) + latest posts grid.
 */
get_header();

$all_posts = get_posts( array(
	'numberposts' => 20,
	'orderby'     => 'date',
	'order'       => 'DESC',
	'post_status' => 'publish',
) );

$total = count( $all_posts );

// Find the first post with a featured image
$featured_post  = null;
$featured_index = -1;
foreach ( $all_posts as $i => $p ) {
	if ( has_post_thumbnail( $p ) ) {
		$featured_post  = $p;
		$featured_index = $i;
		break;
	}
}

// Grid posts: exclude featured, limit to 6
$grid_posts = array();
foreach ( $all_posts as $i => $p ) {
	if ( $i === $featured_index ) continue;
	$grid_posts[] = $p;
	if ( count( $grid_posts ) >= 6 ) break;
}

$total_shown   = ( $featured_post ? 1 : 0 ) + count( $grid_posts );
$has_more      = $total > $total_shown;

if ( $total === 0 ) : ?>
	<section class="empty-state">
		<h2>Brak wpis&oacute;w</h2>
		<p>Utw&oacute;rz pierwszy wpis w panelu administracyjnym.</p>
		<a href="<?php echo esc_url( admin_url( 'post-new.php' ) ); ?>" class="btn">Utw&oacute;rz wpis</a>
	</section>
<?php else : ?>
	<div class="home-content">
		<!-- Hero -->
		<section class="hero">
			<div class="hero-content">
				<h1 class="hero-title">EmDash CMS <span class="hero-accent">Polska</span></h1>
				<p class="hero-description">Nowoczesny CMS od Cloudflare &mdash; open source alternatywa dla WordPress. Poradniki, por&oacute;wnania i wszystko, co musisz wiedzie&cacute;.</p>
				<div class="hero-links">
					<a href="https://github.com/emdash-cms/emdash" target="_blank" rel="noopener noreferrer" class="hero-btn hero-btn--primary">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
						GitHub
					</a>
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="hero-btn hero-btn--secondary">Czytaj blog &rarr;</a>
					<a href="https://emdashcms.com" target="_blank" rel="noopener noreferrer" class="hero-btn hero-btn--secondary">emdashcms.com</a>
				</div>
			</div>
			<div class="hero-stats">
				<div class="hero-stat">
					<span class="hero-stat-value">TypeScript</span>
					<span class="hero-stat-label">J&eogon;zyk</span>
				</div>
				<div class="hero-stat">
					<span class="hero-stat-value">MIT</span>
					<span class="hero-stat-label">Licencja</span>
				</div>
				<div class="hero-stat">
					<span class="hero-stat-value">Serverless</span>
					<span class="hero-stat-label">Architektura</span>
				</div>
			</div>
		</section>

		<?php if ( $featured_post ) :
			$f_id       = $featured_post->ID;
			$f_tags     = get_the_tags( $f_id );
			$f_reading  = emdash_flavor_reading_time( $f_id );
			$f_date     = get_the_date( 'j F Y', $f_id );
		?>
		<!-- Featured Post - Side by side -->
		<section class="featured-section">
			<div class="featured-grid">
				<a href="<?php echo esc_url( get_permalink( $f_id ) ); ?>" class="featured-image-link">
					<div class="featured-image">
						<?php echo get_the_post_thumbnail( $f_id, 'featured-hero' ); ?>
					</div>
				</a>
				<div class="featured-content">
					<div class="featured-meta">
						<div class="featured-bylines">
							<span class="featured-byline">
								<?php echo get_avatar( get_post_field( 'post_author', $f_id ), 24, '', '', array( 'class' => 'featured-byline-avatar' ) ); ?>
								<span class="featured-byline-name"><?php echo esc_html( get_the_author_meta( 'display_name', get_post_field( 'post_author', $f_id ) ) ); ?></span>
							</span>
						</div>
						<span class="meta-dot"></span>
						<time datetime="<?php echo get_the_date( 'c', $f_id ); ?>"><?php echo esc_html( $f_date ); ?></time>
						<span class="meta-dot"></span>
						<span><?php echo $f_reading; ?> min czytania</span>
					</div>
					<a href="<?php echo esc_url( get_permalink( $f_id ) ); ?>" class="featured-title-link">
						<h1 class="featured-title"><?php echo esc_html( get_the_title( $f_id ) ); ?></h1>
					</a>
					<?php if ( $featured_post->post_excerpt ) : ?>
						<p class="featured-excerpt"><?php echo esc_html( $featured_post->post_excerpt ); ?></p>
					<?php endif; ?>
					<?php if ( $f_tags ) : ?>
						<div class="featured-tags">
							<?php foreach ( $f_tags as $tag ) : ?>
								<a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>" class="featured-tag"><?php echo esc_html( $tag->name ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php if ( ! empty( $grid_posts ) ) : ?>
		<!-- Latest Posts -->
		<section class="posts-section">
			<header class="section-header">
				<h2 class="section-title">Najnowsze</h2>
				<?php if ( $has_more ) : ?>
					<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="section-link">Zobacz wszystkie</a>
				<?php endif; ?>
			</header>
			<div class="posts-grid">
				<?php
				foreach ( $grid_posts as $post ) :
					setup_postdata( $post );
					get_template_part( 'template-parts/post-card' );
				endforeach;
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php endif; ?>
	</div>
<?php endif;

get_footer();
