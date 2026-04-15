<?php
/**
 * EmDash Flavor — functions and definitions.
 */

// ── Theme Setup ───────────────────────────────────────────
function emdash_flavor_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
	add_theme_support( 'automatic-feed-links' );

	// Custom image sizes matching the EmDash design
	add_image_size( 'card-thumb', 600, 375, true );    // 16:10
	add_image_size( 'featured-hero', 1200, 900, true ); // 4:3
	add_image_size( 'article-hero', 1200, 500, true );  // Article hero

	// Navigation menus
	register_nav_menus( array(
		'primary' => 'Menu Główne',
	) );
}
add_action( 'after_setup_theme', 'emdash_flavor_setup' );

// ── Enqueue Styles & Scripts ──────────────────────────────
function emdash_flavor_scripts() {
	// Google Fonts
	wp_enqueue_style(
		'emdash-flavor-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&family=JetBrains+Mono:wght@400;500&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'emdash-flavor-style',
		get_stylesheet_uri(),
		array( 'emdash-flavor-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	// Theme JS (dark mode, TOC, Ctrl+K)
	wp_enqueue_script(
		'emdash-flavor-theme',
		get_template_directory_uri() . '/assets/js/theme.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'emdash_flavor_scripts' );

// ── Widget Areas ──────────────────────────────────────────
function emdash_flavor_widgets_init() {
	register_sidebar( array(
		'name'          => 'Sidebar',
		'id'            => 'sidebar-1',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );

	register_sidebar( array(
		'name'          => 'Stopka',
		'id'            => 'footer-1',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'emdash_flavor_widgets_init' );

// ── Reading Time ──────────────────────────────────────────
function emdash_flavor_reading_time( $post_id = null ) {
	if ( ! $post_id ) {
		$post_id = get_the_ID();
	}
	$content    = get_post_field( 'post_content', $post_id );
	$word_count = str_word_count( wp_strip_all_tags( $content ) );
	$minutes    = max( 1, (int) ceil( $word_count / 200 ) );
	return $minutes;
}

// ── Polish Pluralization ──────────────────────────────────
function emdash_flavor_plural( $count, $one, $few, $many ) {
	if ( $count === 1 ) {
		return $one;
	}
	$mod10  = $count % 10;
	$mod100 = $count % 100;
	if ( $mod10 >= 2 && $mod10 <= 4 && ( $mod100 < 12 || $mod100 > 14 ) ) {
		return $few;
	}
	return $many;
}

// ── Excerpt Length ─────────────────────────────────────────
function emdash_flavor_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'emdash_flavor_excerpt_length' );

function emdash_flavor_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'emdash_flavor_excerpt_more' );

// ── Dark Mode Cookie Script (inline in head to prevent flash) ──
function emdash_flavor_dark_mode_inline() {
	?>
	<script>
	(function(){
		var c=document.cookie;
		var i=c.indexOf("theme=");
		var theme=i>=0?c.slice(i+6).split(";")[0]:null;
		if(theme==="dark"||theme==="light"){
			document.documentElement.classList.add(theme);
		}else if(window.matchMedia("(prefers-color-scheme: dark)").matches){
			document.documentElement.classList.add("dark");
		}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'emdash_flavor_dark_mode_inline', 1 );

// ── Remove WP Emoji Scripts (clean output) ────────────────
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// ── Custom Search Form ────────────────────────────────────
function emdash_flavor_search_form( $form ) {
	$form = '<form role="search" method="get" class="site-search" action="' . esc_url( home_url( '/' ) ) . '">'
		. '<label><span class="screen-reader-text">Szukaj:</span>'
		. '<input type="search" class="site-search-input" placeholder="Szukaj..." value="' . get_search_query() . '" name="s" />'
		. '</label>'
		. '<input type="submit" class="search-submit" value="Szukaj" />'
		. '</form>';
	return $form;
}
add_filter( 'get_search_form', 'emdash_flavor_search_form' );
