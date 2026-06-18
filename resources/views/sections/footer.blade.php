@php
    $titlefooter = get_option('custom_titlefooter');
    $subtitlefooter = get_option('custom_subtitlefooter');
    $address = get_option('custom_address');
    $post = get_option('custom_post');
    $city = get_option('custom_location');
    $cookie = get_option('custom_cookie');
    $cookie_cta = get_option('custom_cookie_cta');
@endphp

<footer class="c-footer" aria-labelledby="footerHeading" id="contact">


    <div class="bg-brand-secondary">
        <div class="container max-w-7xl py-6 px-6 mx-auto">
            <div class="mb-2 lg:flex justify-between w-full text-sm">
                <div class="text-center md:text-left md:flex">
                    <p>&copy; {{ date('Y') }} {{ get_bloginfo('name') }}</p>
                    <nav class="c-footer_bottom flex justify-center">
                        {!! wp_nav_menu([
                            'theme_location' => 'footer-menu',
                            'menu_class' => 'c-footer_bottom_nav',
                            'echo' => false,
                        ]) !!}
                    </nav>
                </div>
                <div class="pt-2 md:pt-0 text-center md:text-right">
                    @include('components.socials')
                </div>

            </div>
            <div class="flex justify-end">
                <p>
                    Ontwerp & realisatie:
                    <a href="https://musstudio.nl" title="MUS studio" target="_blank" rel="noreferrer">MUS</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<div id="cookie-banner" class="fixed bottom-2 left-2 bg-gray-100 px-4 py-3 rounded-lg z-50 max-w-md w-[90%] hidden">

    <p class="text-sm mb-2">
        {{ esc_html($cookie) }}
    </p>

    <div class="flex justify-start">
        <button id="cookie-accept"
            class="bg-blue-800 text-white text-sm px-4 py-2 rounded hover:bg-blue-700">{{ esc_html($cookie_cta) }}</button>
    </div>
</div>
