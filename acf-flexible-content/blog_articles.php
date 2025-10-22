<?php
$content = get_sub_field('content');
$type = get_sub_field('type');
$items = get_sub_field('items');

$args = [
    'post_type' => 'post',
    'posts_per_page' => 3,
    'post_status' => 'publish',
    'orderby' => 'date',
    'order' => 'DESC'
];

$articles = new WP_Query($args);

if (!$articles->posts) return;

$i = 0;
?>

<div class="blog-articles container">
    <div class="blog-articles__inner">
        <?php echo $content ? "<div class='blog-articles__content'>$content</div>" : ''; ?>

        <div class="blog-articles__items blog-articles__items--multi-col">
            <?php foreach ($articles->posts as $article) {
                $article_id = $article->ID;
                $article_title = $article->post_title;
                $article_url = get_permalink($article_id);
                $article_main_category = yoastGetPrimaryCategory($article_id);
                $article_main_category = isset($article_main_category['title']) ? $article_main_category['title'] : '';
                $article_date = get_the_date('', $article_id);
                $article_image = wp_get_attachment_image(get_post_thumbnail_id($article_id), 'medium');

                if($i != 0) {
                    $article_title = wp_trim_words( $article_title, "6", "..." );
                }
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
                $i++;
            }
            wp_reset_postdata();
            ?>
        </div>
    </div>
</div>