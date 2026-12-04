<article class="relative">
    <header>
        <h1 class="">
            <?php get_template_part('template-parts/partials/page-header'); ?>
        </h1>
        <time class="uppercase text-xl mb-0" datetime="<?= esc_html(get_post_time('c', false)) ?>">
            <?= esc_html(get_the_date('j F Y')) ?>
        </time>
    </header>
    <?php get_template_part('template-parts/partials/picture', null, [
        'image_id' => get_post_thumbnail_id(),
        'size' => 'large',
        'is_hero' => true,
        'sizes' => '(max-width: 600px) 60vw, (max-width: 1024px) 50vw, 100vw',
        'figure_class' => 'h-full relative w-full',
        'img_class' => 'w-full h-[200px] md:h-[450px] object-cover mt-6',
    ]); ?>
    <div class="mt-6">
        <div class="c-content">
            <?php the_content(); ?>
        </div>
    </div>
</article>
