<?php
/*
|--------------------------------------------------------------------------
| Custom menu registraties
|--------------------------------------------------------------------------
*/

function register_my_menus() {
    register_nav_menus([
        'footer-menu' => __('Footer Menu', 'sage'), 
        'snel-naar'   => __('Snel Naar', 'sage'), 
    ]);
}
add_action('after_setup_theme', 'register_my_menus');
