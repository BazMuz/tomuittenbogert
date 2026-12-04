<?php if (have_rows('page_content')): ?>
    <?php while (have_rows('page_content')): ?> <?php the_row(); ?>

        <?php if (get_row_layout() === 'grid'): ?>

            <?php
            // Basisinstellingen
            $theme = get_sub_field('theme') ?? '';
            $layout = get_sub_field('layout_width') ?? 'layout-container';
            $cols = get_sub_field('layout_cols') ?? 1;
            $section_title = get_sub_field('title');
            $section_subtitle = get_sub_field('subtitle');
            $section_hiddentitle = get_sub_field('hidden_title');

            // Kolommen ophalen
            $columns = get_sub_field('columns') ?: [];
            $layouts = array_count_values(array_column($columns, 'acf_fc_layout'));
            $content_count = $layouts['content'] ?? 0;

            // Layout-logica
            $hasContentLayout = $content_count > 0;
            $show_title_above = $content_count > 1;

            $is_cards_only =
                $columns && ($layouts['card'] ?? 0) === count($columns);
            ?>

            <section
                class="c-grid <?= esc_html($is_cards_only ? 'pt-0 pb-12 md:pb-32' : ($layout === 'layout-full' ? 'py-4' : 'py-12 md:py-32')) ?> <?= esc_html($theme) ?>">
                <div class="c-grid_container <?= esc_html($layout) ?> grid px-6">
                    <?php if ($show_title_above === $hasContentLayout): ?>
                        <?php get_template_part('template-parts/partials/grid-titles', null, [
                            'title' => get_sub_field('title'),
                            'subtitle' => get_sub_field('subtitle'),
                            'hidden' => get_sub_field('hidden_title'),
                            'layoutType' => $layout,
                        ]); ?>
                    <?php endif; ?>

                    <?php if (have_rows('columns')): ?>

                        <div
                            class="c-grid_columns <?= esc_html($cols == 0 ? 'flex flex-col md:flex-row' : 'grid gap-12 md:gap-20 md:grid-cols-' . $cols) ?> relative">

                            <?php while (have_rows('columns')): ?>
                                <?php the_row(); ?>

                                <?php if (get_row_layout() === 'content'): ?>
                                    <?php get_template_part('template-parts/partials/grid-content', null, compact('section_title', 'section_subtitle', 'section_hiddentitle', 'layout', 'show_title_above')); ?>
                                <?php endif; ?>

                                <?php if (get_row_layout() === 'card'): ?>
                                    <?php get_template_part('template-parts/partials/grid-cards'); ?>
                                <?php endif; ?>
                            <?php endwhile; ?>

                        </div>
                    <?php endif; ?>

                </div>
            </section>
        <?php endif; ?>

    <?php endwhile; ?>
<?php endif; ?>
