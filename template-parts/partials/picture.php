<?php
$img = $args['image'] ?? null;
$imgID = is_array($img) ? ($img['ID'] ?? null) : ($args['image_id'] ?? null);
$sizeName = $args['size'] ?? 'large';
$sizesAttr = $args['sizes'] ?? '100vw';
$figClass = $args['figure_class'] ?? '';
$is_hero = $args['is_hero'] ?? ($sizeName === 'full');
$imgClass = trim(($is_hero ? '' : 'lazy ') . ($args['img_class'] ?? ''));

if (!$img && $imgID) {
    $img = ['ID' => $imgID];
}

$data = get_srcset($img ?? [], $sizeName);

$sectionTitle = $args['sectionTitle'] ?? (string) get_sub_field('title');

$alt = $img['alt'] ?? ($imgID ? get_post_meta($imgID, '_wp_attachment_image_alt', true) : '');
$alt = trim($alt);
if ($alt === '' && $sectionTitle !== '') {
    $alt = $sectionTitle;
}

$title = $img['title'] ?? ($imgID ? get_the_title($imgID) : '');

$loading = $is_hero ? 'eager' : 'lazy';
$priority = $is_hero ? 'high' : 'auto';

$sources = [
    'avif' => 'image/avif',
    'webp' => 'image/webp',
    'jpg' => 'image/jpeg,image/jpg,image/png',
];

$bestSrc = !empty($data['avif']) ? $data['avif'] : (!empty($data['webp']) ? $data['webp'] : $data['src'] ?? '');
?>

<?php if (!empty($data['webp']) || !empty($data['srcset']) || !empty($data['avif'])): ?>
    <figure class="<?= esc_html($figClass) ?>">
        <picture>
            <?php foreach ($sources as $key => $type): ?>
                <?php $srcsetKey = $key === 'jpg' ? 'srcset' : "srcset_{$key}"; ?>

                <?php if (!empty($data[$srcsetKey])): ?>
                    <source <?= $is_hero ? 'srcset="' . esc_attr($data[$srcsetKey]) . '"' : 'data-srcset="' . esc_attr($data[$srcsetKey]) . '"' ?> type="<?= esc_html($type) ?>" sizes="<?= esc_html($sizesAttr) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <img <?= $is_hero ? 'src="' . esc_url($bestSrc) . '"' : 'data-src="' . esc_url($bestSrc) . '"' ?> alt="<?= esc_html($alt) ?>"
                <?php if ($title || $alt): ?> title="<?= esc_html($title ?: $alt) ?>" <?php endif; ?> sizes="<?= esc_html($sizesAttr) ?>"
                class="<?= esc_html($imgClass) ?>" loading="<?= esc_html($loading) ?>" fetchpriority="<?= esc_html($priority) ?>"
                decoding="async">
        </picture>
    </figure>
<?php endif; ?>
