<?php
$content = get_sub_field('content');
$buttons = get_sub_field('buttons');
$image = get_sub_field('image');
$bg_image = get_sub_field('background_image');
$text_color = get_sub_field('text_color');
$overlay_color = get_sub_field('overlay_color');

if ($image) {
    $with_image = "banner-medium--with-image";
} else {
    $with_image = '';
}

if ($bg_image) {
    $bg_image = wp_get_attachment_image($bg_image['ID'], 'large');
} else {
    $bg_image = get_stylesheet_directory_uri() . '/assets/images/banner-medium-bg.webp';
    $bg_image = "<img src='$bg_image' alt='' />";
}

$style = '';
if($text_color) {
    $style .= '--text-color:' . $text_color . ';';
}
if($overlay_color) {
    $style .= '--overlay:' . $overlay_color . ';';
}
?>

<div class="banner-medium <?php echo $overlay_color ? 'banner-medium--with-overlay' : ''; ?> <?php echo $with_image; ?> container" style="<?php echo $style; ?>">
    <div class="banner-medium__inner">
        <div class="banner-medium__main">
            <?php if ($content) {
                echo "<div class='banner-medium__content'>$content</div>";

                if ($buttons) {
                    echo "<div class='banner-medium__btn-wrapper'>";

                    foreach ($buttons as $button) {
                        $button = $button['button'];

                        if(isset($button['url'])) {
                            $url = $button['url'];
                            $text = $button['title'];
                            $rel = $button['target'] == '_blank' ? 'target="_blank"' : '';

                            echo "<a href='$url' class='btn btn--alt' $rel>$text</a>";
                        }
                    }

                    echo "</div>";
                }
            } ?>
        </div>

        <?php if ($image) {
            echo '<div class="banner-medium__image">' . wp_get_attachment_image($image['ID'], 'medium') . '</div>';
        } ?>
    </div>

    <div class="banner-medium__bg-image"><?php echo $bg_image; ?></div>
</div>