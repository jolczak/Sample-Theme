<?php
$content = get_sub_field('content');
$image = get_sub_field('image');
$overlay = get_sub_field('overlay');
$align = get_sub_field('align');
$include_search = get_sub_field('include_search');
$include_social_icons = get_sub_field('include_social_icons');
$stats = get_sub_field('stats');
$text_color = get_sub_field('text_color');
$overlay_color = get_sub_field('overlay_color');

if ($align == 'cover') {
    $align = "banner-large__image--cover";
} else {
    $align = '';
}

$style = '';
if($text_color) {
    $style .= '--text-color:' . $text_color . ';';
}
if($overlay_color) {
    $style .= '--overlay:' . $overlay_color . ';';
}
?>

<div class="banner-large <?php echo $overlay_color ? "banner-large--with-overlay " : '';
                            echo $stats ? "banner-large--with-stats" : ''; ?> container" style="<?php echo $style; ?>">
    <div class="banner-large__wrapper">
        <div class="banner-large__inner">
            <div class="banner-large__main">
                <?php if ($content) {
                    echo "<div class='banner-large__content'>$content</div>";
                }

                if ($include_search) { ?>
                    <div class='banner-large__search'>
                        <form role="search" method="get" id="searchform-banner" class="searchform" action="<?php echo get_site_url(); ?>">
                            <label class="sr-only" for="s">Search for:</label>
                            <input type="text" value="" name="s" id="s" placeholder="Search" required>

                            <button type="submit">
                                <span class="sr-only">Search now</span>
                                <span class="theme-icon theme-icon__search"></span>
                            </button>
                        </form>
                    </div>
                <?php } ?>
            </div>

            <?php if ($include_social_icons) {
                $socials = get_field('theme_social_icons', 'option');
            ?>
                <div class="banner-large__icons">
                    <?php get_template_part('template-parts/social-icons', '', ['socials' => $socials]); ?>
                </div>
            <?php } ?>
        </div>

        <?php if ($stats) { ?>
            <div class="banner-large__stats">
                <?php foreach ($stats as $stat) {
                    $stat_main = $stat['number'];
                    $stat_text = $stat['text'];
                    $extra = '';
                    $number = '';
					preg_match_all('~(?:\d+(?:\.\d+)?|\w)+|[^\s\w]~', $stat_main, $matches);
					if(is_array($matches) && is_array($matches[0])) {
						$number = (float) $matches[0][0];
						$extra = isset($matches[0][1]) ? $matches[0][1] : '';
					}
                ?>
                    <div class="banner-stat">
                        <div class="banner-stat__main">
                            <span data-countup-number="<?php echo $number ?>"><?php echo $number; ?></span>
                            <span><?php echo $extra ?: ''; ?></span>
                        </div>
                        <div class="banner-stat__text">
                            <?php echo $stat_text; ?>
                        </div>
                    </div>
                <?php
                } ?>
            </div>
        <?php } ?>
    </div>

    <?php if ($image) {
        $image_url = wp_get_attachment_image($image['ID'], 'large');
        echo "<div class='banner-large__image $align'>$image_url</div>";
    }
    ?>
</div>