@if (have_rows('page_content'))
    @while (have_rows('page_content')) @php the_row() @endphp

        {{-- Controleer of de layout een grid is --}}
        @if (get_row_layout() === 'grid')
            {{-- Haal het thema en de layout breedte van de grid op --}}
            @php
                // Basisinstellingen
                $theme = get_sub_field('theme') ?? '';
                $layout = get_sub_field('layout_width') ?? 'layout-container';
                $cols = get_sub_field('layout_cols') ?? 1;
                $section_title = get_sub_field('title');
                $section_subtitle = get_sub_field('subtitle');
                $section_hiddentitle = get_sub_field('hidden_title');

                // Kolommen ophalen
                $columns = get_sub_field('columns') ?: [];
                $content_count = collect($columns)->where('acf_fc_layout', 'content')->count();

                // Layout-logica
                $hasContentLayout = $content_count > 0;
                $show_title_above = $content_count > 1;

                $is_cards_only =
                    count($columns) > 0 && collect($columns)->every(fn($column) => $column['acf_fc_layout'] === 'card');

            @endphp

            {{-- Start de grid-sectie --}}
            <section
                class="c-grid {{ $is_cards_only ? 'pt-0 pb-12 md:pb-32' : ($layout === 'layout-full' ? 'py-4' : 'py-12 md:py-32') }} {{ $theme }}">
                <div class="c-grid_container {{ $layout }} grid px-6">
                    @if ($show_title_above === $hasContentLayout)
                        @include('partials.grid-titles', [
                            'title' => get_sub_field('title'),
                            'subtitle' => get_sub_field('subtitle'),
                            'hidden' => get_sub_field('hidden_title'),
                            'layoutType' => $layout,
                        ])
                    @endif
                    {{-- Controleer of er kolommen zijn --}}
                    @if (have_rows('columns'))
                        {{-- Start grid --}}
                        <div
                            class="c-grid_columns {{ $cols == 0 ? 'flex flex-col md:flex-row' : 'grid gap-12 md:gap-20 md:grid-cols-' . $cols }} relative">

                            {{-- Kolommen --}}
                            @while (have_rows('columns'))
                                @php the_row() @endphp

                                {{-- Content Layout --}}
                                @if (get_row_layout() === 'content')
                                    @include('partials.grid-content')
                                @endif

                                {{-- clients Layout --}}
                                @if (get_row_layout() === 'clients')
                                    @include('partials.grid-clients')
                                @endif

                                {{-- cards Layout --}}
                                @if (get_row_layout() === 'card')
                                    @include('partials.grid-cards')
                                @endif

                                {{-- TEAM Layout --}}
                                @if (get_row_layout() === 'team')
                                    @php
                                        $teamlid = get_sub_field('teamlid');
                                    @endphp
                                    @if ($teamlid)
                                        @include('partials.team-section', ['teamlid' => $teamlid])
                                    @endif
                                @endif

                                {{-- FAQ Layout --}}
                                @if (get_row_layout() === 'faq')
                                    @include('partials.grid-faq')
                                @endif
                            @endwhile

                        </div>
                    @else
                        {{-- Geen kolommen gevonden --}}
                    @endif

                </div>
            </section>
        @endif

    @endwhile
@else
    {{-- Geen grid gevonden --}}
@endif
