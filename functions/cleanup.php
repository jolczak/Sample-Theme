<?php
// Move Yoast meta box to the bottom
add_filter('wpseo_metabox_prio', function() {
    return 'low';
});
