<?php
$content = get_sub_field('content');
$columns = get_sub_field('columns');
$align = get_sub_field('align');
$items = get_sub_field('items');
$theme = get_sub_field('theme');

if (!$items) return;
?>

<div class="content-boxes container <?php echo $theme ? 'content-boxes--theme-' . $theme : ''; ?>" style="--cols:<?php echo $columns; ?>; <?php echo $align == 'center' ? "--align:center; --text-align:center;" : ''; ?>">
    <div class="content-boxes__inner">
        <?php echo $content ? "<div class='content-boxes__content'>$content</div>" : ''; ?>

        <div class="content-boxes__items <?php echo count($items) === 1 ? 'content-boxes__items--single' : ''; ?>">
            <?php foreach ($items as $item) {
                $tag = $item['tag'];
                $box_content = $item['content'];
                $bg_image = $item['background_image'];
                $buttons = $item['buttons'];
            ?>
                <div class="content-box">
                    <div class="content-box__inner">
                        <?php
                        echo $tag ? "<div class='content-box__tag'>$tag</div>" : '';
                        echo $box_content ? "<div class='content-box__content'>$box_content</div>" : '';

                        if ($buttons) {
                            echo "<div class='content-box__btn-wrapper'>";

                            foreach ($buttons as $button) {
                                $button = $button['button'];

                                if(isset($button['url'])) {
                                    $url = $button['url'];
                                    $text = $button['title'];
                                    $rel = $button['target'] == '_blank' ? 'target="_blank"' : '';
                                    $class = $theme === 'alt' ? 'btn btn--alt' : 'btn';
    
                                    echo "<a href='$url' class='$class' $rel>$text</a>";
                                }

                            }

                            echo "</div>";
                        }
                        ?>
                    </div>

                    <?php if ($bg_image) { ?>
                        <div class="content-box__img">
                            <?php echo wp_get_attachment_image($bg_image['ID'], 'medium'); ?>
                        </div>
                    <?php } ?>
                </div>
            <?php
            } ?>
        </div>
    </div>
</div>