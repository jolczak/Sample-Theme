<?php
$footer_logo = get_field('theme_footer_logo', 'option');
$main_content = get_field('theme_footer_main_text', 'option');
$socials = get_field('theme_social_icons', 'option');

$menu_1_name = wp_get_nav_menu_name( 'footer-1' );
$menu_1 = wp_nav_menu([
    'theme_location' => 'footer-1',
    'echo' => false
]);

$menu_2_name = wp_get_nav_menu_name( 'footer-2' );
$menu_2 = wp_nav_menu([
    'theme_location' => 'footer-2',
    'echo' => false
]);

$address = get_field('theme_address', 'option');
$email = get_field('theme_email', 'option');

$bottom_left_content = get_field('theme_footer_bottom_left', 'option');
$bottom_right_content = get_field('theme_footer_bottom_right', 'option');
?>

<footer class="site-footer container">
    <div class="site-footer__inner">
        <div class="site-footer__main-content">
            <?php if ($footer_logo) {
                echo wp_get_attachment_image($footer_logo['ID'], 'medium');
            } 
            
            echo !empty($main_content) ? $main_content : '';

            if($socials) { ?>
                <div class="site-footer__socials">
                    <?php get_template_part( 'template-parts/social-icons', '', ['socials' => $socials] ) ?>
                </div>
            <?php } ?>
        </div>

        <div class="site-footer__navs">
            <div class="site-footer__nav">
                <?php if($menu_1_name) {
                    echo "<h4>$menu_1_name</h4>";
                    echo $menu_1;
                } ?>
            </div>

            <div class="site-footer__nav">
                <?php if($menu_2_name) {
                    echo "<h4>$menu_2_name</h4>";
                    echo $menu_2;
                } ?>
            </div>
        </div>

        <?php if($address || $email) { ?>
            <div class="site-footer__contact">
                <h4><?php _e('Contact', 'theme') ?></h4>

                <?php if($address) { ?>
                    <div class="site-footer__contact-row">
                        <span class="theme-icon theme-icon__pin"></span>
                        <div><?php echo $address; ?></div>
                    </div>
                <?php }

                if($email) { ?>
                    <div class="site-footer__contact-row">
                        <span class="theme-icon theme-icon__email"></span>
                        <div><?php echo $email; ?></div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <?php if($bottom_left_content || $bottom_right_content) { ?>
        <hr class="site-footer__separator">

        <div class="site-footer__inner site-footer__inner--bottom">
            <?php if($bottom_left_content) {
                echo "<div class='site-footer__additional-content'>$bottom_left_content</div>";
            }

            if($bottom_right_content) {
                echo "<div class='site-footer__additional-content'>$bottom_right_content</div>";
            } ?>
        </div>
    <?php } ?>

</footer>