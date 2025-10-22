<?php 
if(!isset($args['socials'])) return;

$socials = $args['socials'];

foreach ($socials as $social) {
    $url = $social['url'];
    $network = $social['network'];

    echo '<a href="'.$url.'" target="_blank"><span class="sr-only">'.$network.'</span><span class="theme-icon theme-icon__'.$network.'"></span></a>';
} ?>