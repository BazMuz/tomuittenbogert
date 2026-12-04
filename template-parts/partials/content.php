<article class="c-article_item bg-white relative">
    <a href="<?= esc_html(get_permalink()) ?>" class="p-10 flex flex-col h-full">
        <?php get_template_part('template-parts/partials/picture', null, [
            'image_id' => get_post_thumbnail_id(),
            'size' => 'medium',
            'sizes' => '(max-width: 600px) 100vw, (max-width: 1024px) 50vw, 100vw',
            'figure_class' => 'h-full relative w-auto -mx-10 -mt-10',
            'img_class' => 'w-full h-[150px] object-cover rounded-tr-lg rounded-tl-lg',
        ]); ?>
        <header>
            <h2 class="text-3xl font-bold my-4">
                <?php the_title(); ?>
            </h2>
        </header>
        <div class="c-article_summary text-md font-medium mb-6 space-y-1">
            <p><?= wp_trim_words(get_the_excerpt(), 50) ?></p>
        </div>
        <span class="mt-auto">
            <span class="c-article_cta inline-flex items-center font-bold text-blue-400 ">
                Bekijk nieuws
                <svg class="pl-2 h-3" viewBox="0 0 13 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M0.75 5.50005C0.75 5.30943 0.825725 5.12661 0.960517 4.99182C1.09531 4.85703 1.27813 4.7813 1.46875 4.7813H9.79619L6.70988 1.69643C6.57491 1.56147 6.49909 1.37842 6.49909 1.18755C6.49909 0.996689 6.57491 0.813641 6.70988 0.678679C6.84484 0.543717 7.02788 0.467896 7.21875 0.467896C7.40962 0.467896 7.59266 0.543717 7.72762 0.678679L12.0401 4.99118C12.1071 5.05794 12.1602 5.13726 12.1964 5.22458C12.2326 5.3119 12.2513 5.40551 12.2513 5.50005C12.2513 5.59459 12.2326 5.68821 12.1964 5.77553C12.1602 5.86285 12.1071 5.94216 12.0401 6.00893L7.72762 10.3214C7.59266 10.4564 7.40962 10.5322 7.21875 10.5322C7.02788 10.5322 6.84484 10.4564 6.70988 10.3214C6.57491 10.1865 6.49909 10.0034 6.49909 9.81255C6.49909 9.62169 6.57491 9.43864 6.70988 9.30368L9.79619 6.2188H1.46875C1.27813 6.2188 1.09531 6.14308 0.960517 6.00829C0.825725 5.8735 0.75 5.69068 0.75 5.50005Z"
                        fill="currentColor" />
                </svg>
            </span>
        </span>
        <time class="uppercase text-xl mb-0" datetime="<?= esc_html(get_post_time('c', false)) ?>">
            <?= esc_html(get_the_date('j F Y')) ?>
        </time>
    </a>
</article>
