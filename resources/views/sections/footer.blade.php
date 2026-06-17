@php
    $titlefooter = get_option('custom_titlefooter');
    $subtitlefooter = get_option('custom_subtitlefooter');
    $titlefooterjob = get_option('custom_titlefooterjob');
    $subtitlefooterjob = get_option('custom_subtitlefooterjob');
    $titlefootercandidate = get_option('custom_titlefootercandidate');
    $subtitlefootercandidate = get_option('custom_subtitlefootercandidate');
    $address = get_option('custom_address');
    $post = get_option('custom_post');
    $city = get_option('custom_location');
    $cookie = get_option('custom_cookie');
    $cookie_cta = get_option('custom_cookie_cta');
    $current_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $is_vacature_detail = strpos($current_path, 'vacatures/') === 0 && $current_path !== 'vacatures';
    $is_kandidaten_page = $current_path === 'kandidaten';
    $nieuws = new WP_Query([
        'post_type' => 'post',
        'posts_per_page' => 4,
        'orderby' => 'date',
        'order' => 'DESC',
    ]);
@endphp

<footer class="c-footer" aria-labelledby="footerHeading" id="contact">
    <div class="bg-blue-800">
        <div class="container max-w-7xl pt-24 pb-12 px-6 mx-auto">
            <div class="max-w-7xl mx-auto md:flex gap-12 md:gap-20">

                <div class="mb-12 md:mb-0 md:w-1/3">
                    @include('components.socials')

                </div>

                <div class="md:w-2/3" id="solliciteren">
                    <div class="c-form c-form_contact">

                        {{-- Kandidatenpagina --}}
                        @if ($is_kandidaten_page && !empty($titlefootercandidate))
                            <div class="flex flex-col">
                                <h2 class="uppercase font-black text-white text-3xl lg:text-5xl sm:mb-10">
                                    {{ esc_html($titlefootercandidate) }}
                                </h2>
                                @if (!empty($subtitlefootercandidate))
                                    <h3 class="text-2xl mb-2 uppercase text-white font-light order-first">
                                        {{ esc_html($subtitlefootercandidate) }}
                                    </h3>
                                @endif
                            </div>
                            {!! do_shortcode('[contact-form-7 id="5a49a5c" title="Kandidatenformulier"]') !!}

                            {{-- Vacature detailpagina --}}
                        @elseif ($is_vacature_detail && !empty($titlefooterjob))
                            <div class="flex flex-col">
                                <h2 class="uppercase font-black text-white text-3xl lg:text-5xl sm:mb-10">
                                    {{ esc_html($titlefooterjob) }}
                                </h2>
                                @if (!empty($subtitlefooterjob))
                                    <h3 class="text-2xl mb-2 uppercase text-white font-light order-first">
                                        {{ esc_html($subtitlefooterjob) }}
                                    </h3>
                                @endif
                            </div>
                            {!! do_shortcode('[contact-form-7 id="ed3ce56" title="Sollicitatieformulier"]') !!}

                            {{-- Overige pagina’s --}}
                        @elseif (!$is_vacature_detail)
                            @if (!empty($titlefooter))
                                <div class="flex flex-col">
                                    <h2 class="uppercase font-black text-white text-3xl lg:text-4xl sm:mb-10">
                                        {{ esc_html($titlefooter) }}
                                    </h2>
                                    @if (!empty($subtitlefooter))
                                        <h3 class="text-2xl mb-2 uppercase text-white font-light order-first">
                                            {{ esc_html($subtitlefooter) }}
                                        </h3>
                                    @endif
                                </div>
                            @endif
                            {!! do_shortcode('[contact-form-7 id="310b4ae" title="Contactformulier"]') !!}
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-blue-900">
        <div class="container max-w-7xl py-12 px-6 mx-auto">
            <div class="md:flex">
                <div class="md:w-1/3">
                    @include('components.logo')
                </div>
            </div>

            <div class="md:flex mt-8 md:mt-20 gap-8 text-xl leading-relaxed">

                <div class="mb-8 md:mb-0 md:w-1/4">
                    @if (!empty($address))
                        <address class="not-italic">
                            <strong>{{ get_bloginfo('name') }}</strong><br>
                            {{ esc_attr($address) }}<br>
                            @if (!empty($post))
                                {{ esc_attr($post) }}
                            @endif
                            @if (!empty($city))
                                {{ esc_attr($city) }}
                            @endif
                        </address>
                    @endif
                </div>
                <div class="mb-8 md:mb-0 md:w-1/4">
                    <strong>Laatste nieuws</strong><br>
                    <nav class="footer-nieuws">
                        @if (!empty($nieuws) && $nieuws->have_posts())
                            <ul>
                                @while ($nieuws->have_posts())
                                    @php($nieuws->the_post())
                                    <li>
                                        <a href="{{ get_permalink() }}">
                                            {{ wp_html_excerpt(wp_strip_all_tags(get_the_title()), 22, '…') }}
                                        </a>
                                    </li>
                                @endwhile
                            </ul>
                            @php(wp_reset_postdata())
                        @else
                            <p>Geen nieuwsberichten gevonden.</p>
                        @endif
                    </nav>
                </div>
                <div class="mb-8 md:mb-0 md:w-1/4">
                    <strong>Meer informatie</strong><br>
                    <nav class="c-footer_nav">
                        {!! wp_nav_menu([
                            'menu' => 'Landingspagina',
                            'menu_class' => 'c-footer_nav-list',
                            'echo' => false,
                        ]) !!}
                    </nav>
                </div>

                <div class="mb-8 md:mb-0 md:w-1/4">
                    <strong>Snel naar</strong><br>
                    <nav class="c-footer_nav">
                        {!! wp_nav_menu([
                            'theme_location' => 'snel-naar',
                            'menu_class' => 'c-footer_nav-list',
                            'echo' => false,
                        ]) !!}
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-[#000]">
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
                {{-- <div class="pt-2 md:pt-0 text-center md:text-right">
                    <p>
                        Ontwerp & realisatie:
                        <a href="https://musstudio.nl" title="MUS studio" target="_blank" rel="noreferrer">MUS</a>
                    </p>
                </div> --}}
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
