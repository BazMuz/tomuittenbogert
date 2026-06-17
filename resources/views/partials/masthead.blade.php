@php
    $isBlock = $is_block ?? false;

    $title = $isBlock ? $fields['subtitle'] ?? '' : $fields['subtitle'] ?? get_the_title();

    $description = $fields['description'] ?? '';
@endphp

@if ($title)
    <h1 class="text-6xl leading-[50px] md:text-[90px] md:leading-[70px] tracking-tighter uppercase mb-6 font-black">
        {{ $title }}
    </h1>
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
        <div class="mt-0 md:mb-0 md:mt-10">
            {!! $btn !!}
        </div>
    @endif
@endif
