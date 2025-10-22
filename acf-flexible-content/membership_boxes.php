<?php
$content = get_sub_field('content');
$theme = get_sub_field('theme');
$items = get_sub_field('items');
?>

<div class="membership-boxes container <?php echo $theme ? 'membership-boxes--theme-' . $theme : ''; ?>">
    <div class="membership-boxes__inner">
        <?php
        echo $content ? "<div class='membership-boxes__content'>$content</div>" : '';
        ?>

        <div class="membership-boxes__items">
            <?php foreach ($items as $item) {
                $title = $item['title'];
                $desc = $item['short_description'];
                $button = $item['button'];
                $image = $item['image'];
            ?>
                <div class="membership-box">
                    <div class="membership-box__inner">
                        <?php
                        echo $title ? "<h4 class='membership-box__title'>$title</h4>" : '';
                        echo $desc ? "<div class='membership-box__desc'>$desc</div>" : '';

                        if (isset($button['url'])) {
                            $url = $button['url'];
                            $text = $button['title'];
                            $rel = $button['target'] == '_blank' ? 'target="_blank"' : '';
                            $class = $theme === 'alt' ? 'btn btn--alt' : 'btn';

                            echo "<div class='membership-box__btn-wrapper'><a href='$url' class='$class' $rel>$text</a></div>";
                        }
                        ?>
                    </div>

                    <?php if ($image) { ?>
                        <div class="membership-box__img">
                            <?php echo wp_get_attachment_image($image['ID'], 'medium'); ?>
                        </div>
                    <?php } ?>
                </div>
            <?php
            } ?>
        </div>
    </div>
</div>