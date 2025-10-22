<?php
$content = get_sub_field('content');
$style = get_sub_field('style');
$items = get_sub_field('items');
?>

<div class="the-board <?php echo $style != 'default' ? 'the-board--style-grid' : ''; ?> container">
    <div class="the-board__inner">
        <?php echo $content ? "<div class='the-board__content'>$content</div>" : ''; ?>

        <div class="the-board__items <?php echo $style == 'default' ? 'splide' : ''; ?>">
            <div class="<?php echo $style == 'default' ? 'splide__track' : ''; ?>">
                <div class="<?php echo $style == 'default' ? 'splide__list' : 'the-board__grid'; ?>">
                    <?php foreach ($items as $item) {
                        $name = $item['full_name'];
                        $role = $item['role'];
                        $image = $item['image'];
                        $link = $item['link'];
                    ?>
                        <div class="splide__slide the-board-member">
                            <?php if (is_array($link)) { 
                                $url = $link['url'];
                                ?>
                                <a href="<?php echo $url; ?>" class="the-board-member__inner">
                                    <div class="the-board-member__image"><?php echo isset($image['ID']) ? wp_get_attachment_image($image['ID'], 'medium') : ''; ?></div>

                                    <div class="the-board-member__main">
                                        <div class="the-board-member__name"><?php echo $name; ?></div>

                                        <?php if ($role) {
                                            echo "<div class='the-board-member__role'>$role</div>";
                                        } ?>

                                        <div class="the-board-member__bg-image"><img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/board-member-bg.webp" alt="" decoding="async"></div>
                                    </div>
                                </a>
                            <?php } else { ?>
                                <div class="the-board-member__inner">
                                    <div class="the-board-member__image"><?php echo isset($image['ID']) ? wp_get_attachment_image($image['ID'], 'medium') : ''; ?></div>

                                    <div class="the-board-member__main">
                                        <div class="the-board-member__name"><?php echo $name; ?></div>

                                        <?php if ($role) {
                                            echo "<div class='the-board-member__role'>$role</div>";
                                        } ?>

                                        <div class="the-board-member__bg-image"><img src="<?php echo get_stylesheet_directory_uri() ?>/assets/images/board-member-bg.webp" alt="" decoding="async"></div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    <?php
                    } ?>
                </div>
            </div>
        </div>
    </div>
</div>