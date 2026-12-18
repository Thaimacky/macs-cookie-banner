<?php
/**
 * Plugin Name: MCB Testumgebung (nur lokal)
 * Description: Bildet eine typische Kundenseite nach: Google-/Meta-Tags hart im <head> (Test-IDs),
 *              Sticky-Kopfzeile, langer Inhalt, Fusszeile mit «Cookie-Einstellungen»,
 *              Avada-«Nach oben»-Pfeil (rechts 75 px, unten 30 px, sichtbar ab 200 px Scrollweite
 *              wie avada-to-top.js), Chat-Knopf unten links. Nie auf einer echten Website einsetzen.
 */
add_action( 'wp_head', function () { ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-TEST123');</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=GT-TESTABC1"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','GT-TESTABC1');gtag('config','G-TEST12345');</script>
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-123456789"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','AW-123456789');</script>
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','0000000000000002');fbq('track','PageView');</script>
<style>#mcb-test-sticky{position:fixed;top:0;left:0;right:0;height:56px;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,.15);z-index:10010;font:16px/56px Arial,sans-serif;padding:0 20px}
body{padding-top:56px}
#toTop{position:fixed;right:75px;bottom:30px;width:48px;height:35px;background:#333;border-radius:6px 6px 0 0;z-index:10000;opacity:0;pointer-events:none;transition:opacity .4s}
#toTop.fusion-to-top-active{opacity:.9;pointer-events:auto}
#mcb-test-chat{position:fixed;left:20px;bottom:20px;width:56px;height:56px;border-radius:50%;background:#2a7;z-index:2147483000}</style>
<?php }, 5 );
add_action( 'wp_body_open', function () { echo '<div id="mcb-test-sticky">Sticky-Kopfzeile</div>'; } );
add_action( 'wp_footer', function () { ?>
<div id="mcb-test-content" style="height:2200px;background:linear-gradient(#f4f7fb,#dfe8f3)"></div>
<footer id="mcb-test-footer" style="padding:16px 60px 20px 20px;text-align:right;font:14px/20px Arial,sans-serif;background:#1d2733;color:#fff">
<a href="#impressum" style="color:#fff">Impressum</a> · <a href="#datenschutz" style="color:#fff">Datenschutz</a> · <a href="#cookie-settings" data-lscc-open-consent-settings style="color:#fff">Cookie-Einstellungen</a>
</footer>
<section class="to-top-container to-top-right"><a href="#" id="toTop" class="fusion-top-top-link" aria-label="Nach oben"></a></section>
<button id="mcb-test-chat" type="button" aria-label="Chat"></button>
<script>(function(){var t=document.getElementById('toTop');function u(){t.classList.toggle('fusion-to-top-active',(window.pageYOffset||0)>200);}window.addEventListener('scroll',u,{passive:true});u();})();</script>
<?php }, 5 );
