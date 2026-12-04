<article <?php post_class(); ?>>
    <header>
        <h2 class="entry-title">
            <a href="<?= esc_html(get_permalink()) ?>">
                <?php the_title(); ?>
            </a>
        </h2>

        <?php if (get_post_type() === 'post') { get_template_part('template-parts/partials/entry-meta'); } ?>
    </header>

    <div class="entry-summary">
        <?php the_excerpt(); ?>
    </div>
</article>
