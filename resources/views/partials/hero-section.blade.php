       @php
           $has_thumb = has_post_thumbnail();
       @endphp
       <section class="bg-blue-800">
           <div class="container mx-auto pt-12 {{ $has_thumb ? 'pb-8' : 'pb-20' }} px-6 max-w-7xl">
               <div class="flex flex-col">
                   <h1 class="text-white text-center">@include('partials.page-header')</h1>
               </div>
           </div>
       </section>
