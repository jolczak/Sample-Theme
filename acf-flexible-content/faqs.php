<?php
$content = get_sub_field('content');
$buttons = get_sub_field('buttons');
$items = get_sub_field('items');
?>

<div class="faqs container">
    <div class="faqs__inner">
        <div class="faqs__main">
            <?php echo $content ? "<div class='faqs__content'>$content</div>" : '';

            if ($buttons) { ?>
                <div class="faqs__btn-wrapper">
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

        <div class="faqs__items">
            <?php foreach ($items as $item) {
                $q = $item['question'];
                $a = $item['answer'];
                ?>
                <div class="faq-item">
                    <button class="faq-item__toggle">
                        <?php echo $q; ?>

                        <span class="theme-icon theme-icon__chevron"></span>
                    </button>

                    <div class="faq-item__content">
                        <?php echo $a; ?>
                    </div>
                </div>
                <?php
            } ?>
        </div>
    </div>
</div>