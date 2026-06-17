<?php
/*
|--------------------------------------------------------------------------
| Highlight woord metabox (frontpage)
|--------------------------------------------------------------------------
*/

function pp_add_highlight_metabox() {
    $front_page_id = (int) get_option('page_on_front');
    $screen = get_current_screen();

    if ($screen->id === 'page' && isset($_GET['post']) && (int) $_GET['post'] === $front_page_id) {
        add_meta_box(
            'pp_highlight_word',
            'Highlight woord',
            'pp_highlight_word_callback',
            'page',
            'side'
        );
    }
}
add_action('add_meta_boxes', 'pp_add_highlight_metabox');

function pp_highlight_word_callback($post) {
  $value = get_post_meta($post->ID, '_highlight_word', true);
  ?>
  <label for="pp_highlight_word">Woorden markeren (spatie gescheiden):</label>
  <input type="text" name="pp_highlight_word" id="pp_highlight_word" 
         value="<?php echo esc_attr($value); ?>" 
         style="width:100%" />
  <?php
}

function pp_save_highlight_word($post_id) {
  if (array_key_exists('pp_highlight_word', $_POST)) {
    update_post_meta(
      $post_id,
      '_highlight_word',
      sanitize_text_field($_POST['pp_highlight_word'])
    );
  }
}
add_action('save_post', 'pp_save_highlight_word');
