<?php
$title = $args['title'] ?? get_sub_field('title');
$subtitle = $args['subtitle'] ?? get_sub_field('subtitle');
$hidden = $args['hidden'] ?? get_sub_field('hidden_title');
$layoutType = $args['layoutType'] ?? '';
$sr_only = $hidden ? 'hidden' : '';
?>

<?php if ($title || $subtitle): ?>
    <div class="c-grid_titles flex flex-col <?= esc_html($layoutType === 'layout-small' ? 'text-center' : '') ?>">
        <?php if ($title): ?>
            <h2 class="uppercase font-thin text-3xl lg:text-5xl sm:mb-10 <?= esc_html($sr_only) ?>">
                <?= esc_html(html_entity_decode($title)) ?>
            </h2>
        <?php endif; ?>

        <?php if ($subtitle): ?>
            <h3 class="text-2xl mb-2 uppercase text-brand-primary font-light order-first <?= esc_html($sr_only) ?>">
                <?= esc_html(html_entity_decode($subtitle)) ?>
            </h3>
        <?php endif; ?>
    </div>
<?php endif; ?>
