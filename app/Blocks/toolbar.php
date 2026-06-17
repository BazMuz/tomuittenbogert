<?php
/*
|--------------------------------------------------------------------------
| Beperkte toolbar voor ACF WYSIWYG
|--------------------------------------------------------------------------
*/

add_filter('acf/fields/wysiwyg/toolbars', function ($toolbars) {
    $toolbars['Beperkt'] = [];
    $toolbars['Beperkt'][1] = [
        'bold',
        'italic',
        'bullist',
        'numlist',
        'link',
        'unlink',
        'undo',
        'redo',
        'removeformat',
        'formatselect',
    ];
    return $toolbars;
});
