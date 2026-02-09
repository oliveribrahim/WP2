<?php
// Parent theme functions
function xtnd_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
}
add_action('after_setup_theme', 'xtnd_setup');