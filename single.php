<?php
get_header();

$article_id = get_the_ID();
$article_title = get_the_title();
$article_date = get_the_date('', $article_id);
$article_categories = get_the_category_list(', ');
$article_content = get_the_content();
?>
<div class="page-sections">
    <div class="banner-small banner-small--article-header container">
        <div class="banner-small__inner">
            <div class="banner-small__main">
                <div class="banner-small__content">
                    <h1><?php echo $article_title; ?></h1>
                    <div class="banner-small__meta">
                        <span><?php echo __('Posted on: ', 'theme') . $article_date; ?></span>
                        <span><?php echo __('Under: ', 'theme') . $article_categories; ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="banner-small__bg-image"><?php echo wp_get_attachment_image(get_post_thumbnail_id($article_id), 'medium'); ?></div>
    </div>

    <div class="content-only content-only--width-narrow container">
        <div class="content-only__inner"><?php echo $article_content; ?></div>
    </div>
</div>
<?php
get_footer();
?>