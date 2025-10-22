<?php
$site_url = get_site_url();
$site_name = get_bloginfo('name');
$logo = get_field('theme_main_logo', 'option');
$menu = wp_nav_menu([
    'theme_location' => 'header-menu',
    'echo' => false
]);
?>

<header class="site-header <?php echo $args['with_banner'] == 1 ? 'site-header--transparency-enabled site-header--transparent' : ''; ?> container">
    <div class="site-header__inner">
        <a href="<?php echo $site_url ?>" class="site-header__logo">
            <?php if ($logo) {
                echo wp_get_attachment_image($logo['ID'], 'medium');
            } else {
                echo $site_name;
            } ?>
        </a>

        <nav class="site-header__nav">
            <button class="site-header__mobile-nav-toggle">
                <span class="sr-only">Open Mobile Menu</span>
                <i></i><i></i><i></i>
            </button>
            <?php echo $menu; ?>
        </nav>

        <button type="button" class="site-header__search-toggle">
            <div class="open">
                <span class="sr-only">Open Search</span>
                <span class="theme-icon theme-icon__search"></span>
            </div>

            <div class="close">
                <span class="sr-only">Close Search</span>
                <span class="theme-icon theme-icon__close"></span>
            </div>
        </button>
    </div>

    <div class="site-search container">
        <div class="site-search__inner">
            <?php echo get_search_form() ?>
        </div>
    </div>
</header>