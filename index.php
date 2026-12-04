<?php get_header(); ?>
<?php get_template_part('template-parts/partials/hero-section'); ?>

<section class="bg-white px-6 py-12 text-black md:py-32">
    <div class="container mx-auto max-w-7xl">
        <?php if (have_posts()): ?>
            <div class="grid gap-6 md:grid-cols-3">
                <?php while (have_posts()): ?>
                    <?php the_post(); ?>

                    <?php get_template_part('template-parts/partials/card', null, [
                        'postId' => get_the_ID(),
                    ]); ?>
                <?php endwhile; ?>
            </div>

            <div class="mt-10">
                <?= get_the_posts_navigation() ?>
            </div>
        <?php else: ?>
            <p class="text-center">Geen resultaten zijn gevonden.</p>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
