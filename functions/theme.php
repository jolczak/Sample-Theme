<?php
add_action('init', function() {
    register_nav_menu('header-menu',__( 'Header' ));
	register_nav_menu('footer-1',__( 'Footer 1' ));
	register_nav_menu('footer-2',__( 'Footer 2' ));
});

add_action( 'after_setup_theme', function() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
});

add_shortcode( 'highlight', function($atts, $content) {
    if(isset($atts['color'])) {
        $color = 'var(--theme--color--'.$atts['color'].')';
    } else {
        $color = 'currentColor';
    }

    return '<span class="highlight highlight--border" style="--color: '.$color.'">' . $content . '</span>';
} );

add_filter('use_block_editor_for_post', '__return_false');