<?php
$layout = get_sub_field('layout');
$small_title = get_sub_field('small_title');
$main_title = get_sub_field('main_title');
$content = get_sub_field('content');
$buttons = get_sub_field('buttons');
$image = get_sub_field('image');
$image_size = 'medium';
$padding = 'default';

if (!$content || !$image) return;

if(in_array($layout, ['bg-1', 'bg-2'])) {
    $image_size = 'full';
    $padding = get_sub_field('padding');
}
?>

<div class="content-image content-image--layout-<?php echo $layout ?> content-image--padding-<?php echo $padding; ?> container">
    <div class="content-image__inner">
        <div class="content-image__main">
            <?php
            echo $small_title ? "<h3 class='content-image__small-title'>$small_title</h3>" : "";
            echo $main_title ? "<h2 class='content-image__main-title'>$main_title</h2>" : "";
            echo $content ? "<div class='content-image__content'>$content</div>" : "";

            if ($buttons) { ?>
                <div class="content-image__btn-wrapper">
                    <?php foreach ($buttons as $button) {
                        $button = $button['button'];
                        if(isset($button['url'])) {
                            $url = $button['url'];
                            $text = $button['title'];
                            $rel = $button['target'] == '_blank' ? 'target="_blank"' : '';

                            echo "<a href='$url' class='btn' $rel>$text</a>";
                        }
                    } ?>
                </div>
            <?php }
            ?>
        </div>

        <div class="content-image__img">
            <?php echo wp_get_attachment_image($image['ID'], $image_size); ?>
        </div>
    </div>
</div>