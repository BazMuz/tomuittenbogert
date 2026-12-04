<?php
$responses = have_comments() ? wp_list_comments(['style' => 'ol', 'short_ping' => true, 'echo' => false]) : '';
$count = (int) get_comments_number();
$title = sprintf(
    _nx('%1$s response to &ldquo;%2$s&rdquo;', '%1$s responses to &ldquo;%2$s&rdquo;', $count, 'comments title', 'sage'),
    $count === 1 ? _x('One', 'comments title', 'sage') : number_format_i18n($count),
    get_the_title()
);
$previous = get_previous_comments_link(__('&larr; Older comments', 'sage'));
$next = get_next_comments_link(__('Newer comments &rarr;', 'sage'));
$paginated = get_comment_pages_count() > 1 && get_option('page_comments');
$closed = !comments_open() && $count > 0 && post_type_supports(get_post_type(), 'comments');
?>
<?php if (!post_password_required()): ?>
    <section id="comments" class="comments">
        <?php if ($responses): ?>
            <h2>
                <?= $title ?>
            </h2>

            <ol class="comment-list">
                <?= $responses ?>
            </ol>

            <?php if ($paginated): ?>
                <nav aria-label="Comment">
                    <ul class="pager">
                        <?php if ($previous): ?>
                            <li class="previous">
                                <?= $previous ?>
                            </li>
                        <?php endif; ?>

                        <?php if ($next): ?>
                            <li class="next">
                                <?= $next ?>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($closed): ?>
            <?php get_template_part('template-parts/components/alert', null, ['message' => __('Comments are closed.', 'sage')]); ?>
        <?php endif; ?>

        <?php comment_form(); ?>
    </section>
<?php endif; ?>
