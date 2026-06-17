 @if (get_row_layout() === 'card')
     @php
         $theme = get_sub_field('c_theme') ? get_sub_field('c_theme') : '';
         $image = get_sub_field('c_image');
         $image_id = is_array($image) ? $image['ID'] : $image;
         $srcset_default = $image_id ? wp_get_attachment_image_srcset($image_id) : '';
         $fallback_image = $image_id ? wp_get_attachment_image_url($image_id, 'large') : '';
         $sizes = '(max-width: 600px) 300px, (max-width: 1024px) 500px, 1024px';
         $link = get_sub_field('c_link') ?: '';
     @endphp

     <div class="c-card {{ $theme }}">
         @if ($link)
             <a class="relative h-full p-8" href="{{ $link }}">
             @else
                 <span class="relative h-full p-8">
         @endif

         @if (get_sub_field('c_title'))
             <h4>{{ get_sub_field('c_title') }}</h4>
         @endif
         @if (get_sub_field('c_content'))
             <div class="c-content">
                 {!! get_sub_field('c_content') !!}
             </div>
         @endif
         @if ($fallback_image)
             <picture class="lazy-load">
                 @if (!empty($srcset_default))
                     <source data-srcset="{{ $srcset_default }}" sizes="{{ $sizes }}">
                 @endif
                 <img data-src="{{ $fallback_image }}" alt="{{ get_sub_field('c_title') }}"
                     title="{{ get_sub_field('c_title') }}" class="c-card_img lazy " loading="lazy">
             </picture>
         @endif
         <div class="c-card_bot mt-auto flex justify-between items-center">
             <span class="c-card_cta">
                 <svg width="16" height="16" fill="currentColor" class="w-4 h-4" viewBox="0 0 16 16">
                     <path fill-rule="evenodd"
                         d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708" />
                 </svg>
             </span>
         </div>
         @if ($link)
             </a>
         @else
             </span>
         @endif
     </div>
 @endif
