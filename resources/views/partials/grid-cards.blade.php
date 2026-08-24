 @if (get_row_layout() === 'card')
     @php
         $theme = get_sub_field('c_theme') ?: '';
         $title = get_sub_field('c_title');
         $content = get_sub_field('c_content');
         $link = get_sub_field('c_link') ?: '';
         $number = str_pad(get_row_index(), 2, '0', STR_PAD_LEFT);
     @endphp

     <dl class="c-card {{ $theme }}">
         {{-- @if ($link)
             <a href="{{ esc_url($link) }}">
         @endif --}}

         <dt class="c-card_number text-brand-primary mb-2 text-5xl font-thin">
             {{ $number }}
         </dt>

         <dd class="c-card_content">
             @if ($title)
                 <p class="font-bold">{{ html_entity_decode($title) }}</p>
             @endif

             @if ($content)
                 <div class="c-content">
                     {!! wp_kses_post($content) !!}
                 </div>
             @endif

             {{-- @if ($link)
                 <span class="c-card_cta">
                     <svg width="16" height="16" fill="currentColor" class="w-4 h-4" viewBox="0 0 16 16">
                         <path fill-rule="evenodd"
                             d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708" />
                     </svg>
                 </span>
             @endif --}}
         </dd>

         @if ($link)
             </a>
         @endif
     </dl>
 @endif
