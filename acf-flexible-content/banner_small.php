<?php
$content = get_sub_field('content');
$bg_image = get_sub_field('background_image');
$text_color = get_sub_field('text_color');
$overlay_color = get_sub_field('overlay_color');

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

<div class="banner-small <?php echo $overlay_color ? 'banner-small--with-overlay' : ''; ?> container" style="<?php echo $style; ?>">
    <div class="banner-small__inner">
        <div class="banner-small__main">
            <?php if ($content) {
                echo "<div class='banner-small__content'>$content</div>";
            } ?>
        </div>
    </div>

    <div class="banner-small__bg-image"><?php echo $bg_image; ?></div>
</div>