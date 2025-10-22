<?php
// Front end scripts and styles
add_action('wp_enqueue_scripts', function () {
	$frontend_style = include get_theme_file_path( 'dist/css/frontend.asset.php' );
	$frontend_script = include get_theme_file_path( 'dist/js/frontend.asset.php' );

	wp_enqueue_style(THEME_SLUG, get_theme_file_uri( 'dist/css/frontend.css' ), $frontend_style['dependencies'], $frontend_style['version'], 'screen');
	wp_enqueue_script(THEME_SLUG, get_theme_file_uri( 'dist/js/frontend.js' ), $frontend_script['dependencies'], $frontend_script['version'], ['in_footer' => 'true', 'strategy' => 'defer']);
    
}, 20);