<?php
get_header();
?>
<div class="page-sections">
    <div class="banner-small container">
        <div class="banner-small__inner">
            <div class="banner-small__main">
                <div class="banner-small__content">
                    <h1><?php echo __('Your search results for: ', 'theme') . get_search_query(true) ?></h1>
                </div>
            </div>
        </div>

        <div class="banner-small__bg-image"><?php echo $bg_image; ?></div>
    </div>

    <div class="blog-articles container">
        <div class="blog-articles__inner">
            <?php if (have_posts()) { ?>
                <div class="blog-articles__items blog-articles__items--single-col">
                    <?php while (have_posts()) {
                        the_post();
                        $article_id = get_the_ID();
                        $article_title = get_the_title();
                        $article_url = get_permalink($article_id);
                        $article_main_category = get_post_type( $article_id );
                        $article_date = $article_main_category == 'post' ? get_the_date('', $article_id) : '';
                        $article_main_category = $article_main_category == 'post' ? 'article' : $article_main_category;
                    ?>
                        <div class="blog-articles-item">
                            <div class="blog-articles-item__inner">
                                <div class="blog-articles-item__main">
                                    <div class="blog-articles-item__meta">
                                        <?php echo !empty($article_main_category) ? "<span class='blog-articles-item__category'>$article_main_category</span>" : ''; ?>
                                        <?php echo !empty($article_date) ? "<span class='blog-articles-item__date'>$article_date</span>" : ''; ?>
                                    </div>

                                    <h3 class="blog-articles-item__title"><a href="<?php echo $article_url; ?>"><?php echo $article_title ?></a></h3>
                                </div>

                                <div class="blog-articles-item__btn-wrapper">
                                    <a href="<?php echo $article_url; ?>" class="btn"><?php _e('Read More', 'theme') ?></a>
                                </div>
                            </div>
                        </div>
                    <?php
                    } ?>
                </div>
            <?php } else {
                echo "<div class='blog-articles__not-found'>" . __('Sorry, there is nothing matching your search query', 'theme') . '</div>';
            } ?>
        </div>
    </div>
</div>
<?php
get_footer();
?>