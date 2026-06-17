<?php
/*
|--------------------------------------------------------------------------
| Upload toestaan van specifieke bestandstypes
|--------------------------------------------------------------------------
*/

add_filter('upload_mimes', function ($mimes) {
    $mimes['pdf']  = 'application/pdf';
    $mimes['doc']  = 'application/msword';
    $mimes['docx'] = 'application/vnd.openxmlformats-officedocument.wordprocessingml.document';
    return $mimes;
});
