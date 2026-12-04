<?php
$fields = $args['fields'] ?? [];
$subtitle = $fields['subtitle'] ?? '';
$description = $fields['description'] ?? '';
?>

<?php if ($subtitle): ?>
    <h2 class="text-4xl md:text-7xl tracking-tighter uppercase mb-6 font-extralight">
        <?= esc_html($subtitle) ?>
    </h2>
<?php endif; ?>

<?php if ($description): ?>
    <div class="flex flex-col">
        <?= $description ?>
    </div>
<?php endif; ?>

<?php
$buttons = tomuittenbogert_buttons();
?>

<?php if ($buttons): ?>
    <div class="mt-6 mb-6 md:mb-0 md:mt-10">
        <?php get_template_part('template-parts/components/button', null, ['buttons' => $buttons]); ?>
    </div>
<?php endif; ?>
