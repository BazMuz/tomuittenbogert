 <!--
##################################
 __    __     __  __     ______
/\ "-./  \   /\ \/\ \   /\  ___\
\ \ \-./\ \  \ \ \_\ \  \ \___  \
 \ \_\ \ \_\  \ \_____\  \/\_____\
  \/_/  \/_/   \/_____/   \/_____/

##############  MUS  ##############

   toegankelijke websites & apps

                  bas@musstudio.nl
                      musstudio.nl

##################################
// -->
 <!doctype html>
 <html <?php language_attributes(); ?>>

 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">

     <?php wp_head(); ?>



     <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-CWR3H5WNJG"></script>
     <script>
         window.dataLayer = window.dataLayer || [];

         function gtag() {
             dataLayer.push(arguments);
         }

         // Default: geen toestemming
         gtag('consent', 'default', {
             ad_storage: 'denied',
             analytics_storage: 'denied'
         });

         gtag('js', new Date());

         gtag('config', 'G-CWR3H5WNJG', {
             anonymize_ip: true
         });
     </script>

 </head>

 <body <?php body_class(); ?>>
     <?php wp_body_open(); ?>

     <div class="flex flex-col min-h-screen">
         <div id="app" class="grow">

             <a class="sr-only text-white focus:not-sr-only" href="#main" tabindex="0">
                 <?= esc_html(__('Ga naar inhoud')) ?>
             </a>

             <?php get_template_part('template-parts/sections/header'); ?>

             <main id="main" role="main" class="c-main">
