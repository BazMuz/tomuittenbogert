<?php $buttons = $args['buttons'] ?? []; ?>

<?php if (!empty($buttons) && is_array($buttons)): ?>
    <?php foreach ($buttons as $button): ?>
        <?php
        $buttonLink = $button['button_link'] ?? null;
        $buttonTheme = $button['button_theme'] ?? '';
        $target = $buttonLink['target'] ?? '_self';
        $rel = $target === '_blank' ? 'noopener noreferrer' : '';
        ?>

        <?php if ($buttonLink): ?>
            <a href="<?= esc_url($buttonLink['url'] ?? '#') ?>" target="<?= esc_attr($target) ?>" rel="<?= esc_attr($rel) ?>"
                title="<?= esc_attr($buttonLink['title'] ?? '') ?>" class="c-button <?= esc_html($buttonTheme) ?>">
                <?= esc_html($buttonLink['title'] ?? 'Lees meer') ?>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>
