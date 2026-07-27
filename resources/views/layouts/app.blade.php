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
 <html @php(language_attributes())>

 <head>
     <meta charset="utf-8">
     <meta name="viewport" content="width=device-width, initial-scale=1">

     @php(do_action('get_header'))
     @php(wp_head())

     @vite(['resources/scripts/app.js'])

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

 <body @php(body_class())>
     @php(wp_body_open())

     <div class="flex flex-col min-h-screen">
         <div id="app" class="grow">

             <a class="sr-only text-white focus:not-sr-only" href="#main" tabindex="0">
                 {{ __('Ga naar inhoud') }}
             </a>

             @include('sections.header')

             <main id="main" role="main" class="c-main">
                 @yield('content')
             </main>

         </div>

         @include('sections.footer')
         @php(do_action('get_footer'))
         @php(wp_footer())
     </div>
 </body>

 </html>
