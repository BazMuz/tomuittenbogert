 <?php if (get_row_layout() === 'card'): ?>
     <?php
     $theme = get_sub_field('c_theme') ?: '';
     $title = get_sub_field('c_title');
     $content = get_sub_field('c_content');
     $number = str_pad(get_row_index(), 2, '0', STR_PAD_LEFT);
     ?>

     <dl class="c-card <?= esc_html($theme) ?>">

         <dt class="c-card_number text-brand-primary mb-2 text-5xl font-thin">
             <?= esc_html($number) ?>
         </dt>

         <dd class="c-card_content">
             <?php if ($title): ?>
                 <p class="font-bold"><?= esc_html(html_entity_decode($title)) ?></p>
             <?php endif; ?>

             <?php if ($content): ?>
                 <div class="c-content">
                     <?= wp_kses_post($content) ?>
                 </div>
             <?php endif; ?>

         </dd>

     </dl>
 <?php endif; ?>
