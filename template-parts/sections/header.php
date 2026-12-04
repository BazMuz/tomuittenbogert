<?php
$phone = get_option('custom_phone');
$phone_clean = preg_replace('/\D+/', '', trim($phone));
$phone_clean = preg_replace('/^0/', '+31', $phone_clean);
?>

<header role="banner" class="c-header">

    <div class="container mx-auto max-w-7xl px-6">
        <div class="flex sm:items-center justify-between">
            <div class="c-brand_logo flex-1">
                <a href="/" class="inline-flex">
                    <span class="sr-only"><?= esc_html(get_bloginfo('name')) ?></span>
                    <?php get_template_part('template-parts/components/logo'); ?>
                </a>
            </div>

            <div class="c-header_nav flex ">

                <?php if (!empty($phone)): ?>
                    <span class="c-socials_phone flex items-center mr-6 opacity-100">
                        <a target="_blank" rel="noopener"
                            class="fixed bottom-2 right-2 bg-yellow-400 text-blue-800 sm:text-white sm:bg-transparent sm:static flex items-center font-medium border border-yellow-400 hover:text-blue-800 hover:bg-yellow-400 px-4 py-2 transition-colors"
                            href="tel:<?= esc_attr($phone_clean) ?>" title="bel ons">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5 mr-2"
                                viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z" />
                            </svg>
                            <span><?= esc_html($phone) ?></span>
                        </a>
                    </span>
                <?php endif; ?>

                <!-- Primary Navigation -->
                <?php if (has_nav_menu('primary_navigation')): ?>
                    <nav class="nav-primary flex" aria-label="<?= esc_html(wp_get_nav_menu_name('primary_navigation')) ?>">
                        <?= wp_nav_menu([
                            'theme_location' => 'primary_navigation',
                            'menu_class' => 'c-nav inline-flex px-0 gap-4 flex-col',
                            'echo' => false,
                            'walker' => new \App\WpBootstrapNavwalker(),
                        ]) ?>

                    </nav>
                    <!-- Hamburger Menu -->
                    <button class="c-hamburgermenu flex items-center" id="menuOpen" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navbarMobile" aria-controls="navbarMobile"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="c-hamburgermenu-txt sr-only">Menu</span>
                        <span class="c-hamburgermenu-icon"></span>
                    </button>
                <?php endif; ?>
            </div>

        </div>
    </div>

</header>
