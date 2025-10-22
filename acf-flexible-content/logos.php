<?php
$title = get_sub_field('title');
$items = get_sub_field('items');
?>

<div class="members container">
    <div class="members__inner">
        <?php
        echo $title ? "<h2 class='members__title'>$title</h2>" : '';
        ?>

        <div class="members__logos splide">
            <div class="splide__track">
                <div class="splide__list">
                    <?php foreach ($items as $item) {
                        $image = wp_get_attachment_image($item['image']['ID'], 'medium');
                        $url = $item['url'];

                        if ($url) {
                            echo "<a href='$url' target='_blank' class='splide__slide'>$image</a>";
                        } else {
                            echo "<span class='splide__slide'>$image</span>";
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>
</div>