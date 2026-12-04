<p>
    <span><?= esc_html(__('Door', 'sage')) ?></span>
    <a href="<?= esc_html(get_author_posts_url(get_the_author_meta('ID'))) ?>" class="p-author h-card">
        <?= esc_html(get_the_author()) ?>
    </a>
</p>
