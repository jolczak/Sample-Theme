<?php
$content = get_sub_field('content');
$form = get_sub_field('gravity_form');

if(!$form) return;
?>

<div class="contact container">
    <div class="contact__inner" style="<?php echo !$content ? '--justify:center;' : ''; ?>">
        <?php echo $content ? "<div class='contact__content'>$content</div>" : ""; ?>

        <div class="contact__form-wrapper">
            <?php echo gravity_form($form, false, false, false, null, true, 768, true, null, null); ?>
        </div>
    </div>
</div>