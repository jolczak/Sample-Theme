<?php
$content = get_sub_field('content');
$width = get_sub_field('width');
?>

<div class="content-only content-only--width-<?php echo $width; ?> container">
    <div class="content-only__inner"><?php echo $content; ?></div>
</div>