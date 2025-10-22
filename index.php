<?php get_header(); ?>

<div class="page-sections">
    <div class="banner-small container">
        <div class="banner-small__inner">
            <div class="banner-small__main">
                <div class="banner-small__content">
                    <h1><?php echo get_the_title( get_option( 'page_for_posts' ) ) ?></h1>
                </div>
            </div>
        </div>

        <div class="banner-small__bg-image"><img src="<?php echo get_stylesheet_directory_uri() . '/assets/images/banner-medium-bg.webp'; ?>" alt="" decoding="async"></div>
    </div>

    <div class="blog-articles container">
        <div class="blog-articles__inner" style="--row-gap:clamp(30px, 3.47vw, 50px);">
            <?php if (have_posts()) { ?>
                <ul class="blog-articles__categories">
                    <?php wp_list_categories( ['exclude' => 1] ) ?>
                </ul>

                <div class="blog-articles__items blog-articles__items--grid">
                    <?php while (have_posts()) {
                        the_post();
                        $article_id = get_the_ID();
                        $article_title = get_the_title();
                        $article_url = get_permalink($article_id);
                        $article_main_category = yoastGetPrimaryCategory($article_id);
                        $article_main_category = isset($article_main_category['title']) ? $article_main_category['title'] : '';
                        $article_date = get_the_date('', $article_id);
                        $article_image = wp_get_attachment_image(get_post_thumbnail_id($article_id), 'medium');
                    ?>
                        <div class="blog-articles-item">
                            <div class="blog-articles-item__inner">
                                <div class="blog-articles-item__main">
                                    <div class="blog-articles-item__meta">
                                        <?php echo !empty($article_main_category) ? "<span class='blog-articles-item__category'>$article_main_category</span>" : ''; ?>
                                        <span class="blog-articles-item__date"><?php echo $article_date; ?></span>
                                    </div>

                                    <h3 class="blog-articles-item__title"><a href="<?php echo $article_url; ?>"><?php echo $article_title ?></a></h3>
                                </div>

                                <div class="blog-articles-item__btn-wrapper">
                                    <a href="<?php echo $article_url; ?>" class="btn"><?php _e('Read More', 'theme') ?></a>
                                </div>
                            </div>

                            <?php if ($article_image) { ?>
                                <div class="blog-articles-item__image">
                                    <?php echo $article_image; ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php
                    } ?>
                </div>

                <div class="blog-articles__pagination">
                    <?php echo paginate_links([
                        'prev_text' => "<",
                        'next_text' => ">",
                        'mid_size' => 1
                    ]); ?>
                </div>
            <?php } else { ?>
                <div class="blog-articles__not-found"><?php _e('Sorry, there are currently no articles here.', 'theme'); ?></div>
            <?php } ?>
        </div>
    </div>
</div>

<?php if( have_posts() ) {
	while( have_posts() ) {
		the_post();
	}
} ?>

<?php get_footer();