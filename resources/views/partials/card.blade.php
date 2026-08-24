@php
    $postId = $postId ?? get_the_ID();
    $categories = get_the_terms($postId, 'category');
    $defaultCategoryId = (int) get_option('default_category');

    if ($categories && !is_wp_error($categories)) {
        $categories = array_values(
            array_filter($categories, fn($category) => (int) $category->term_id !== $defaultCategoryId),
        );
    }
@endphp

<article class="c-card bg-white shadow-lg">
    <a href="{{ get_permalink($postId) }}">
        <span class="relative block">
            @if (has_post_thumbnail($postId))
                {!! get_the_post_thumbnail($postId, 'medium') !!}
            @endif

            @if (!empty($categories))
                <span class="absolute right-4 bottom-0 bg-brand-primary px-2 py-1 uppercase text-white">
                    {{ $categories[0]->name }}
                </span>
            @endif
        </span>

        <div class="p-6">
            <p class="text-base">
                {{ get_field('when', $postId) ?: get_the_date('j F Y', $postId) }}
            </p>

            <h3 class="text-2xl font-medium text-brand-primary">
                {!! get_the_title($postId) !!}
            </h3>

            <p class="mt-2 text-gray-600">
                {{ wp_html_excerpt(html_entity_decode(wp_strip_all_tags(get_post_field('post_content', $postId))), 160, '...') }}
            </p>
        </div>
    </a>
</article>
