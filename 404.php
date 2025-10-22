<?php get_header(); ?>
<div class="page-sections">
    <div class="content-only content-only--width-narrow container">
        <div class="content-only__inner">
            <h1><?php _e('Page not found', 'theme'); ?></h1>
            <p><?php _e('Sorry, the page you were looking for does not exist.', 'theme') ?></p>
            <a href="<?php echo get_bloginfo( 'url' ); ?>" class="btn">Visit Homepage</a>
        </div>
    </div>
</div>

<?php get_footer(); ?>