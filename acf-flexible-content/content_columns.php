<?php
$content_left = get_sub_field('left_content');
$content_right = get_sub_field('right_content');
$buttons_left = get_sub_field('left_buttons');
$buttons_right = get_sub_field('right_buttons');
?>

<div class="content-columns container">
    <div class="content-columns__inner">
        <div class="content-columns__main content-columns__main--left">
            <div class="content-columns__content"><?php echo $content_left; ?></div>

            <?php if ($buttons_left) { ?>
                <div class="content-columns__btn-wrapper">
                    <?php foreach ($buttons_left as $button) {
                        $button = $button['button'];

                        if(isset($button['url'])) {
                            $url = $button['url'];
                            $text = $button['title'];
                            $rel = $button['target'] == '_blank' ? 'target="_blank"' : '';
    
                            echo "<a href='$url' class='btn' $rel>$text</a>";
                        }

                    } ?>
                </div>
            <?php } ?>
        </div>
        <div class="content-columns__main content-columns__main--right">
            <div class="content-columns__content"><?php echo $content_right; ?></div>

            <?php if ($buttons_right) { ?>
                <div class="content-columns__btn-wrapper">
                    <?php foreach ($buttons_right as $button) {
                        $button = $button['button'];
                        
                        if(isset($button['url'])) {
                            $url = $button['url'];
                            $text = $button['title'];
                            $rel = $button['target'] == '_blank' ? 'target="_blank"' : '';
    
                            echo "<a href='$url' class='btn' $rel>$text</a>";
                        }
                    } ?>
                </div>
            <?php } ?>
        </div>
    </div>
</div>