<?php
/**
 * Medición y consentimiento (BRIEF 5.4 y 9).
 *
 * - Google Consent Mode v2: todo empieza en "denied"; se actualiza con la
 *   elección guardada (localStorage "teg_consent") o al elegir en el aviso.
 * - GTM (con GA4 dentro) se carga siempre que haya ID: con consentimiento
 *   negado solo manda pings sin cookies.
 * - Meta Pixel se carga solo si la persona aceptó anuncios.
 */

if (!defined('ABSPATH')) {
  exit;
}

const TEG_CONSENT_KEY = 'teg_consent';

add_action('wp_head', function () {
  $gtm   = teg('tracking.gtm_id');
  $pixel = teg('tracking.meta_pixel_id');
  ?>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
(function () {
  var stored = null;
  try { stored = JSON.parse(localStorage.getItem(<?php echo wp_json_encode(TEG_CONSENT_KEY); ?>)); } catch (e) {}
  gtag('consent', 'default', {
    analytics_storage: 'denied', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
    wait_for_update: 500
  });
  window.tegApplyConsent = function (c) {
    var a = c && c.analytics ? 'granted' : 'denied';
    var ads = c && c.ads ? 'granted' : 'denied';
    gtag('consent', 'update', { analytics_storage: a, ad_storage: ads, ad_user_data: ads, ad_personalization: ads });
    dataLayer.push({ event: 'consent_update', consent_analytics: a, consent_ads: ads });
    if (c && c.ads) { window.tegLoadPixel && window.tegLoadPixel(); }
    else if (window.fbq) { window.fbq('consent', 'revoke'); }
  };
  window.tegLoadPixel = function () {
<?php if ($pixel) : ?>
    if (window.fbq) { window.fbq('consent', 'grant'); return; }
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', <?php echo wp_json_encode($pixel); ?>);
    fbq('track', 'PageView');
<?php endif; ?>
  };
  if (stored) { window.tegApplyConsent(stored); }
})();
</script>
<?php if ($gtm) : ?>
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',<?php echo wp_json_encode($gtm); ?>);</script>
<?php endif; ?>
  <?php
}, 0);

add_action('wp_body_open', function () {
  $gtm = teg('tracking.gtm_id');
  if ($gtm) {
    echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr($gtm) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
  }
}, 0);
