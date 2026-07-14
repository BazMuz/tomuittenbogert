@php
    $isBlock = $is_block ?? false;
    $subtitle = $fields['subtitle'] ?? '';
    $description = $fields['description'] ?? '';
@endphp


@if ($subtitle)
    <h2 class="text-4xl md:text-7xl tracking-tighter uppercase mb-6 font-extralight">
        {{ $subtitle }}
    </h2>
@endif

@if ($description)
    <div class="flex flex-col">
        {!! $description !!}
    </div>
@endif

@if (View::exists('components.button'))
    @php
        $btn = trim(
            view('components.button', [
                'buttons' => $fields['buttons']['button'] ?? [],
            ])->render(),
        );
    @endphp

    @if ($btn)
        <div class="mt-6 mb-6 md:mb-0 md:mt-10">
            {!! $btn !!}
        </div>
    @endif
@endif
