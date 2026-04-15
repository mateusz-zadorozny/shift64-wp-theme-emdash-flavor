<?php
/**
 * Template: Sidebar
 */

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside class="sidebar-widgets">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
