       <?php
       $has_thumb = has_post_thumbnail();
       ?>
       <section class="bg-brand-primary">
           <div class="container mx-auto pt-12 <?= esc_html($has_thumb ? 'pb-8' : 'pb-20') ?> px-6 max-w-7xl">
               <div class="flex flex-col">
                   <h1 class="text-white text-center"><?php get_template_part('template-parts/partials/page-header'); ?></h1>
               </div>
           </div>
       </section>
