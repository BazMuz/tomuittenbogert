<?php get_header(); ?>
<section class="relative bg-white">
    <div class="container mx-auto pt-24 pb-12 md:pb-32 px-6 max-w-3xl text-center">
        <h1 class="text-4xl lg:text-6xl leading-normal"><?= esc_html(__('Niet gevonden', 'sage')) ?></h1>
        <div class="c-content relative ">
            <?php if (!have_posts()): ?>
                <p>
                    <?= __('Oeps! Deze pagina is niet gevonden', 'sage') ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>
