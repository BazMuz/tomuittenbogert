<?php get_header(); ?>
<?php if (get_query_var('post_type') === 'vacature'): ?>

    <section class="py-12 md:py-32 px-6 bg-blue-800 text-white">
        <div class="container mx-auto max-w-4xl text-center">
            <h1 class="md:mb-10">
                Zoekresultaten voor: "<?= esc_html(get_search_query()) ?>"
            </h1>
        </div>
    </section>
    <section class="py-12 md:py-32 px-6 bg-white">
        <div class="container mx-auto max-w-4xl">

            <?php if (have_posts()): ?>
                <div class="grid md:grid-cols-2 gap-12">
                    <?php while (have_posts()): ?>
                        <?php the_post(); ?>
                        <?php get_template_part('template-parts/partials/card'); ?>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="font-bold">
                    Geen vacatures gevonden. Probeer anders.
                </p>
            <?php endif; ?>
        </div>
    </section>
<?php else: ?>

    <h1 class="md:mb-10"><?php get_template_part('template-parts/partials/page-header'); ?></h1>

    <?php if (!have_posts()): ?>
        <?php get_template_part('template-parts/components/alert', null, ['message' => __('Sorry, no results were found.', 'sage')]); ?>

        <?= get_search_form(false) ?>
    <?php endif; ?>

    <?php while (have_posts()): ?>
        <?php the_post(); ?>
        <?php get_template_part('template-parts/partials/content-search'); ?>
    <?php endwhile; ?>

    <?= get_the_posts_navigation() ?>
<?php endif; ?>
<?php get_footer(); ?>
