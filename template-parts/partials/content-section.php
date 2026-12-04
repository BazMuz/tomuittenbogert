    <?php
    $has_thumb = has_post_thumbnail();
    $content = apply_filters('the_content', get_the_content());
    $content = preg_replace('/<p>(\s|&nbsp;)*<\/p>/i', '', $content);
    ?>
    <div class="bg-brand-primary">
        <?php get_template_part('template-parts/partials/picture', null, [
            'image_id' => get_post_thumbnail_id(),
            'size' => 'large',
            'is_hero' => true,
            'sizes' => '(max-width: 600px) 60vw, (max-width: 1024px) 50vw, 100vw',
            'figure_class' => 'container mx-auto max-w-5xl relative z-10 md:-mb-12',
            'img_class' => 'w-full h-[200px] md:h-[450px] object-cover',
        ]); ?>
    </div>
    <section class="relative bg-white">
        <div class="container mx-auto max-w-3xl">
            <div
                class="c-content bg-white relative px-6 <?= esc_html($has_thumb ? 'pt-12 pb-6 md:pt-20 md:pb-12' : 'py-12 md:py-20') ?> ">
                <?= $content ?>
            </div>
        </div>
    </section>
