<?php
/*
|--------------------------------------------------------------------------
| TinyMCE Editor instellingen en beperkingen
|--------------------------------------------------------------------------
*/

add_filter('tiny_mce_before_init', function ($init) {
    $init['block_formats'] = 'Kop 2=h2;Kop 3=h3;Paragraaf=p';
    $init['menubar'] = false;
    $init['textcolor_map'] = '';
    $init['textcolor_rows'] = 0;
    $init['textcolor_enable'] = false;
    $init['textcolor_cols'] = 0;
    $init['toolbar1'] = 'formatselect,bold,italic,bullist,numlist,link,unlink,undo,redo,removeformat';
    $init['toolbar2'] = '';

    add_filter('mce_buttons', function ($buttons) {
        return array_diff($buttons, ['forecolor', 'backcolor']);
    });
    add_filter('mce_buttons_2', function ($buttons) {
        return array_diff($buttons, ['forecolor', 'backcolor']);
    });

    $init['paste_as_text'] = true;                 // altijd platte tekst
    $init['paste_remove_styles'] = true;           // verwijder alle inline styles
    $init['paste_remove_spans'] = true;            // verwijder alle <span> tags bij plakken
    $init['paste_retain_style_properties'] = '';   // niets behouden
    $init['paste_word_valid_fonts'] = false;       // geen Word/GDocs rommel
    $init['valid_elements'] = '*[*]';              // sta HTML toe via editor zelf

    return $init;
});