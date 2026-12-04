<?php $c_cols = get_sub_field('c_cols') ?? 0; ?>
<div class="grid w-full content-center items-center gap-8 md:gap-10 <?= esc_html('grid-cols-2 lg:grid-cols-' . $c_cols) ?>">
    <?php if ($gallery = get_sub_field('logos')): ?>
        <?php foreach ($gallery as $image): ?>
            <?php
            $image_srcset = get_srcset($image);
            ?>
            <div class="c-clients">
                <picture>
                    <?php if ($image_srcset['webp'] !== $image_srcset['default']): ?>
                        <source srcset="<?= esc_html($image_srcset['webp']) ?>" type="image/webp"
                            sizes="(max-width: 600px) 50vw, 300px">
                    <?php endif; ?>
                    <source srcset="<?= esc_html($image_srcset['default']) ?>" sizes="(max-width: 600px) 50vw, 300px">
                    <img src="<?= esc_html($image_srcset['default']) ?>" alt="" title=""
                        class="justify-self-center w-[120px] h-auto lg:w-auto lg:h-[150px] object-contain"
                        loading="lazy">
                </picture>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Geen afbeeldingen gevonden.</p>
    <?php endif; ?>

</div>
