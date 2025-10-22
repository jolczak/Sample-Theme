<?php
// Remove some admin menu items
add_action('admin_menu', function () {
	if (!isLocalhost()) {
		remove_submenu_page('tools.php', 'site-health.php');
	}
	remove_menu_page('edit-comments.php');
    remove_submenu_page( 'themes.php', 'edit.php?post_type=wp_block' );
    remove_submenu_page( 'themes.php', 'site-editor.php?p=/pattern' );

});

// show admin bar only for admins
if (!current_user_can('manage_options')) {
    add_filter('show_admin_bar', '__return_false');
}