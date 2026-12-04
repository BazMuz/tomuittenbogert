<?php /* Template Name: Home Template */ ?>
<?php get_header(); ?>
<?php $agendaItems = $teamMembers = $references = []; ?>
<?php while (have_posts()): ?>
    <?php
    the_post();

    $blocks = parse_blocks(get_the_content());

    $heroBlock = null;
    $contentBlocks = [];

    foreach ($blocks as $block) {
        if (($block['blockName'] ?? '') === 'acf/frontpage-hero' && !$heroBlock) {
            $heroBlock = $block;
            continue;
        }

        $contentBlocks[] = $block;
    }

    $content = '';

    foreach ($contentBlocks as $block) {
        $content .= render_block($block);
    }
    $title = get_the_title();

    $agendaItems = get_posts([
        'post_type' => 'agenda',
        'posts_per_page' => 3,
        'post_status' => 'publish',
    ]);

    $teamMembers = get_posts([
        'post_type' => 'team',
        'posts_per_page' => 3,
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ]);

    $references = get_posts([
        'post_type' => 'reference',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'menu_order',
        'order' => 'ASC',
    ]);
    ?>

    <section class="c-masthead relative bg-brand-primary pt-6 md:pt-0 w-full">
        <div class="container mx-auto max-w-7xl px-6 relative z-10 h-full">
            <div class="w-full md:w-2/3 flex flex-col justify-center h-full text-white pr-6 relative">
                <?php get_template_part('template-parts/components/logo'); ?>
                <?php if ($title): ?>
                    <h1 class="text-5xl md:text-6xl tracking-tighter uppercase mb-6 font-extralight">
                        <?= esc_html(html_entity_decode($title)) ?>
                    </h1>
                <?php endif; ?>
                <?php if ($heroBlock): ?>
                    <?= render_block($heroBlock) ?>
                <?php else: ?>
                    <?php get_template_part('template-parts/partials/masthead', null, [
                        'fields' => [
                            'subtitle' => get_the_title(),
                            'description' => '',
                            'buttons' => [],
                        ],
                        'is_block' => false,
                    ]); ?>
                <?php endif; ?>
            </div>
        </div>

        <?php get_template_part('template-parts/partials/picture', null, [
            'image_id' => get_post_thumbnail_id(),
            'size' => 'full',
            'sizes' => '(max-width: 600px) 60vw, (max-width: 1024px) 50vw, 100vw',
            'figure_class' =>
                'bg-brand-primary aspect-square h-full relative left-0 w-full md:absolute top-0 md:left-[40%] md:w-2/3',
            'img_class' => 'w-full h-full object-cover -z-1',
        ]); ?>
    </section>

    <?php if ($content): ?>
        <section class="c-quote bg-white py-16 md:py-24">
            <div class="container mx-auto max-w-5xl  px-6">
                <?= $content ?>
            </div>
        </section>
    <?php endif; ?>
<?php endwhile; ?>

<?php get_template_part('template-parts/components/grid'); ?>

<?php if ($agendaItems): ?>
    <section class="c-agenda bg-white py-16 md:py-24">
        <div class="container mx-auto max-w-7xl px-6">
            <h2 class="font-thin">Agenda</h2>

            <div class="grid gap-6 md:grid-cols-3">
                <?php foreach ($agendaItems as $agenda_item): ?>
                    <?php get_template_part('template-parts/partials/card', null, [
                        'postId' => $agenda_item->ID,
                    ]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($teamMembers): ?>
    <section class="c-team bg-gray-50 py-16 md:py-24">
        <div class="container mx-auto max-w-5xl px-6 ">
            <h2 class="font-thin">Onze instructeurs</h2>
            <div class="grid gap-6 md:grid-cols-3">
                <?php foreach ($teamMembers as $member): ?>
                    <?php
                    $teamLink = get_field('team_link', $member->ID);
                    ?>
                    <article class="c-team-card flex flex-col items-center text-center">
                        <?php if ($teamLink && !empty($teamLink['url'])): ?>
                            <a class="justify-items-center" href="<?= esc_url($teamLink['url']) ?>"
                                target="<?= esc_attr($teamLink['target'] ?: '_self') ?>">
                        <?php endif; ?>

                        <?php if (has_post_thumbnail($member->ID)): ?>
                            <?= get_the_post_thumbnail($member->ID, 'medium') ?>
                        <?php endif; ?>

                        <h3 class="text-xl font-bold text-brand-primary mb-1 mt-2"><?= esc_html(get_the_title($member->ID)) ?></h3>

                        <?php if ($function = get_field('function', $member->ID)): ?>
                            <p><?= esc_html($function) ?></p>
                        <?php endif; ?>

                        <?php if ($teamLink && !empty($teamLink['url'])): ?>
                            </a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
    </section>
<?php endif; ?>

<?php if ($references): ?>
    <section class="c-feedback bg-white py-16 md:py-24">
        <div class="container mx-auto max-w-5xl px-6">
            <h2 class="font-thin">Reviews</h2>
            <div class="c-feedback-slider">
                <?php foreach ($references as $reference): ?>
                    <article class="c-feedback-slide">
                        <blockquote>
                            <div class="c-content">
                                <?= apply_filters('the_content', $reference->post_content) ?>
                            </div>

                            <footer>
                                <?php if (has_post_thumbnail($reference->ID)): ?>
                                    <?= get_the_post_thumbnail($reference->ID, 'thumbnail') ?>
                                <?php endif; ?>

                                <cite>
                                    <?= get_the_title($reference->ID) ?>

                                    <?php if ($function = get_field('function', $reference->ID)): ?>
                                        <span><?= $function ?></span>
                                    <?php endif; ?>
                                </cite>
                            </footer>
                        </blockquote>
                    </article>
                <?php endforeach; ?>
            </div>
            <div class="mt-6 mb-6 md:mb-0 md:mt-10">
                <a href="https://tomuittenbogert.nl/review/" target="" rel="" title="Schrijf een review"
                    class="c-button primary">
                    Schrijf een review
                </a>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php get_footer(); ?>
