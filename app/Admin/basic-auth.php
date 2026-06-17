<?php
/*
|--------------------------------------------------------------------------
| Basic Auth beveiliging (WordPress)
|--------------------------------------------------------------------------


function wp_basic_auth() {
    $username = 'jan';
    $password = 'veelsucces';

    if (!is_user_logged_in()) {
        if (!isset($_SERVER['PHP_AUTH_USER'])) {
            if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
                list($_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW']) = explode(':', base64_decode(substr($_SERVER['HTTP_AUTHORIZATION'], 6)));
            }
        }

        if (!isset($_SERVER['PHP_AUTH_USER']) || $_SERVER['PHP_AUTH_USER'] !== $username || $_SERVER['PHP_AUTH_PW'] !== $password) {
            header('WWW-Authenticate: Basic realm="Restricted Area"');
            header('HTTP/1.0 401 Unauthorized');
            echo 'Je moet een geldige gebruikersnaam en wachtwoord invoeren om toegang te krijgen tot deze site.';
            exit;
        }
    }
}
add_action('init', 'wp_basic_auth');
*/