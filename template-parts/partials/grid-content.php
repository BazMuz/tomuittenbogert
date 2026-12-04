<?php
$section_title = $args['section_title'];
$section_subtitle = $args['section_subtitle'];
$section_hiddentitle = $args['section_hiddentitle'];
$layout = $args['layout'];
$show_title_above = $args['show_title_above'];
?>
<div class="c-feature">

    <?php if ($image = get_sub_field('image')): ?>
        <div class="c-feature-box <?= esc_html(get_sub_field('img_right') ? 'order-last' : 'order-last md:order-first') ?>">

            <?php get_template_part('template-parts/partials/picture', null, [
                'sectionTitle' => $section_title,
                'image' => $image,
                'sizes' => '(max-width: 600px) 600px, (max-width: 1024px) 1024px, (max-width: 1280px) 100vw',
                'figure_class' => 'relative w-screen md:w-full h-full left-0 top-0 -mx-6 md:mx-0',
                'img_class' => 'c-feature-box_img object-cover',
            ]); ?>

        </div>
    <?php endif; ?>

    <div
        class="c-grid_content w-full h-full <?php if ($image): ?> c-feature-content <?= esc_html(get_sub_field('img_right') ? 'c-feature-last md:pr-12 lg:pr-[100px]' : 'md:pl-12 lg:pl-[100px]') ?> <?php endif; ?>">
        <?php if (!$show_title_above): ?>
            <?php get_template_part('template-parts/partials/grid-titles', null, [
                'title' => $section_title,
                'subtitle' => $section_subtitle,
                'hidden' => $section_hiddentitle,
                'layoutType' => $layout,
            ]); ?>
        <?php endif; ?>
        <?php if (get_sub_field('content')): ?>
            <?php
            $content = get_sub_field('content');

            if ($content) {
                // verwijder inline styles
                $content = preg_replace('/\sstyle=("|\')(.*?)("|\')/i', '', $content);
                // verwijder aria-level
                $content = preg_replace('/\saria-level=("|\')(.*?)("|\')/i', '', $content);
                // verwijder spans maar behoud inhoud
                $content = preg_replace('/<span[^>]*>(.*?)<\/span>/i', '$1', $content);
                // verwijder lege p’s
                $content = preg_replace('/<p>(\s|&nbsp;)*<\/p>/i', '', $content);
            }
            ?>

            <div class="c-content">
                <?= $content ?>
            </div>
        <?php endif; ?>

        <?php
        $buttons = tomuittenbogert_buttons();
        ?>
        <?php if (!empty($buttons)): ?>
            <div
                class="<?= esc_html($image ? 'mb-12' : 'mb-0') ?> mt-0 md:mb-0 md:mt-10 <?= esc_html($layout === 'layout-small' ? 'text-center' : 'text-left') ?>">
                <?php get_template_part('template-parts/components/button', null, ['buttons' => $buttons]); ?>
            </div>
        <?php endif; ?>

    </div>
</div>
