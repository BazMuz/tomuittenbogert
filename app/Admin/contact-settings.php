<?php
/*
|--------------------------------------------------------------------------
| Contactgegevens instellingenpagina (Editors & hoger)
|--------------------------------------------------------------------------
*/

function custom_contact_settings_init() {
    add_settings_section(
        'custom_contact_section',
        'Contactgegevens',
        '__return_null',
        'custom_contact'
    );

    $fields = [
        'custom_phone'       => 'Telefoonnummer',
        'custom_whatsapp'    => 'WhatsApp-nummer',
        'custom_email'       => 'E-mailadres',
        'custom_youtube'     => 'YouTube',
        'custom_instagram'   => 'Instagram',
        'custom_facebook'    => 'Facebook',
        'custom_kvk'         => 'KVK-nummer',
        'custom_address'     => 'Adres & huisnummer',
        'custom_post'        => 'Postcode',
        'custom_location'    => 'Woonplaats',
        'custom_regio'       => 'Provincie',
        'custom_cookie'      => 'Cookie melding',
        'custom_cookie_cta'  => 'Cookie CTA',
    ];

    foreach ($fields as $field => $label) {
        add_settings_field(
            $field,
            $label,
            function() use ($field) {
                $value = esc_attr(get_option($field, ''));
                echo "<input type='text' name='$field' value='$value' class='regular-text'>";
            },
            'custom_contact',
            'custom_contact_section'
        );
    }
}
add_action('admin_init', 'custom_contact_settings_init');

function custom_contact_menu_page() {
    add_menu_page(
        'Contactgegevens',
        'Contactgegevens',
        'edit_pages',
        'custom-contact',
        'custom_contact_page_html',
        'dashicons-id',
        80
    );
}
add_action('admin_menu', 'custom_contact_menu_page');

function custom_contact_page_html() {
    if (!current_user_can('edit_pages')) {
        return;
    }

    ?>
    <div class="wrap">
        <h1>Contactgegevens</h1>
        <form method="post" action="<?php echo admin_url('admin-post.php'); ?>">
            <?php wp_nonce_field('custom_contact_save'); ?>
            <input type="hidden" name="action" value="custom_contact_save">

            <?php do_settings_sections('custom_contact'); ?>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

function custom_contact_save() {
    if (!current_user_can('edit_pages')) {
        wp_die(__('Geen rechten.'));
    }

    check_admin_referer('custom_contact_save');

    $fields = [
        'custom_phone',
        'custom_whatsapp',
        'custom_email',
        'custom_youtube',
        'custom_instagram',
        'custom_facebook',
        'custom_kvk',
        'custom_address',
        'custom_post',
        'custom_location',
        'custom_regio',
        'custom_cookie',
        'custom_cookie_cta',
    ];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_option($field, sanitize_text_field(wp_unslash($_POST[$field])));
        }
    }

    wp_safe_redirect(add_query_arg('updated', 'true', wp_get_referer()));
    exit;
}
add_action('admin_post_custom_contact_save', 'custom_contact_save');