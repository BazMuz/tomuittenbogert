<?php if ($faqs = get_sub_field('faq_items')): ?>
    <div class="c-faq" aria-labelledby="faq-heading">
        <div class="divide-y divide-gray-100">
            <?php foreach ($faqs as $faq): ?>
                <details class="group py-4 md:py-6">
                    <summary class="c-faq_q flex justify-between gap-2 items-center cursor-pointer text-xl font-bold">
                        <span><?= esc_html($faq['faq_q']) ?></span>
                        <span class="transition-transform rotate-90 group-open:rotate-180 text-blue-400">
                            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 13 11' fill='none' class="w-4 h-4">
                                <path fill-rule='evenodd' clip-rule='evenodd'
                                    d='M0.75 5.49993C0.75 5.30931 0.825725 5.12649 0.960517 4.9917C1.09531 4.85691 1.27813 4.78118 1.46875 4.78118H9.79619L6.70988 1.69631C6.57491 1.56134 6.49909 1.3783 6.49909 1.18743C6.49909 0.996567 6.57491 0.813519 6.70988 0.678557C6.84484 0.543594 7.02788 0.467773 7.21875 0.467773C7.40962 0.467773 7.59266 0.543594 7.72762 0.678557L12.0401 4.99106C12.1071 5.05782 12.1602 5.13714 12.1964 5.22446C12.2326 5.31178 12.2513 5.40539 12.2513 5.49993C12.2513 5.59447 12.2326 5.68808 12.1964 5.7754C12.1602 5.86273 12.1071 5.94204 12.0401 6.00881L7.72762 10.3213C7.59266 10.4563 7.40962 10.5321 7.21875 10.5321C7.02788 10.5321 6.84484 10.4563 6.70988 10.3213C6.57491 10.1863 6.49909 10.0033 6.49909 9.81243C6.49909 9.62157 6.57491 9.43852 6.70988 9.30356L9.79619 6.21868H1.46875C1.27813 6.21868 1.09531 6.14296 0.960517 6.00817C0.825725 5.87337 0.75 5.69056 0.75 5.49993Z'
                                    fill='currentColor' />
                            </svg>
                        </span>
                    </summary>
                    <p class="c-faq_a mt-2 text-black leading-8 prose prose-sm max-w-none">
                        <?= wp_kses_post($faq['faq_a']) ?>
                    </p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    $buttons = tomuittenbogert_buttons();
    ?>
    <?php if (!empty($buttons)): ?>
        <div class="mb-12 md:mb-0 text-center">
            <?php get_template_part('template-parts/components/button', null, ['buttons' => $buttons]); ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
