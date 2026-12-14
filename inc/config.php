<?php
/**
 * Datos del negocio y links externos. Única fuente: nunca escribir estos
 * valores a mano en plantillas ni en componentes (BRIEF 4.0).
 */

if (!defined('ABSPATH')) {
  exit;
}

function teg_config() {
  static $config = null;
  if ($config !== null) {
    return $config;
  }

  $config = array(
    'name'      => 'Tacos El Güero',
    'phone'     => '(608) 253-0012',
    'phone_tel' => '+16082530012',
    'street'    => '231 Broadway',
    'city'      => 'Wisconsin Dells',
    'region'    => 'WI',
    'zip'       => '53965',
    'founded'   => '2025',
    'timezone'  => 'America/Chicago',

    // Horario de Toast al 9 dic 2026. [CONFIRMAR por temporada]
    // Días: 0 = domingo ... 6 = sábado. Formato 24 h.
    'hours' => array(
      array('days' => array(0), 'open' => '10:00', 'close' => '21:00', 'label' => 'Sunday'),
      array('days' => array(1, 2, 3, 4), 'open' => '11:00', 'close' => '21:00', 'label' => 'Monday – Thursday'),
      array('days' => array(5, 6), 'open' => '11:00', 'close' => '22:00', 'label' => 'Friday – Saturday'),
    ),

    'links' => array(
      // TODO: [PENDIENTE: link público de Online Ordering, probable
      // https://www.toasttab.com/local/order/tacos-el-guero-231-broadway].
      // Mientras tanto se usa el de Toast Websites, que hoy funciona.
      'order'      => 'https://tacoselguero.toast.site/order',
      'gift_cards' => 'https://www.toasttab.com/tacos-el-guero-231-broadway/giftcards',
      // TODO: [PENDIENTE: link oficial de Toast Loyalty]. Hoy: toast.site/join-our-loyalty
      'loyalty'    => 'https://tacoselguero.toast.site/join-our-loyalty',
      // TODO: cambiar por el link "Compartir" del GBP cuando lo tengamos.
      'maps'       => 'https://www.google.com/maps/search/?api=1&query=Tacos+El+G%C3%BCero+231+Broadway+Wisconsin+Dells+WI+53965',
      // TODO: [PENDIENTE: link directo de reseña del GBP]. Vacío = el botón no se muestra.
      'review'     => '',
      'agency'     => 'https://828marketingsolutions.com',
    ),

    'social' => array(
      'facebook'  => 'https://www.facebook.com/profile.php?id=61574523426725',
      // TODO: [CONFIRMAR usuario de Instagram; el reporte usa @tacosElGueroWI]
      'instagram' => '',
      'instagram_handle' => '',
      // TODO: [CONFIRMAR si hay TikTok]
      'tiktok'    => '',
    ),

    // Banderas [CONFIRMAR]: en false, el bloque no se muestra.
    'confirmed' => array(
      'spanish'     => false, // "Se habla español" en barra superior, Visit y FAQ
      'delivery'    => false, // Botón "Order Delivery" del modal
      'san_antonio' => false, // Banda "Staying for dinner?"
      'alcohol'     => false, // Micheladas & Margaritas
      'groups'      => false, // Página Groups y respuesta del chatbot
    ),

    // TODO: [PENDIENTE] shortcode del widget de reseñas (Trustindex) conectado al GBP.
    'reviews_shortcode' => '',

    // Medición (BRIEF 9). TODO: [PENDIENTE: IDs de Carlos]. Vacíos = no se carga nada.
    'tracking' => array(
      'gtm_id'        => '', // GTM-XXXXXXX (GA4 va dentro del contenedor)
      'meta_pixel_id' => '',
    ),

    // Formularios (BRIEF 4.12 y 5.3). EmailJS manda los correos; reCAPTCHA v3 filtra bots.
    // La clave secreta de reCAPTCHA NO va aquí: definir TEG_RECAPTCHA_SECRET en wp-config.php.
    'forms' => array(
      // TODO: [PENDIENTE: correo del cliente] se configura como destinatario en la plantilla de EmailJS.
      'emailjs_public_key'        => '',
      'emailjs_service_id'        => '',
      'emailjs_template_business' => '', // "New website message from {{name}}"
      'emailjs_template_autoreply'=> '', // "We got your message · Tacos El Güero"
      'recaptcha_site_key'        => '',
    ),
  );

  return $config;
}

/** Valor de configuración con notación de puntos: teg('links.order'). */
function teg($path, $default = '') {
  $value = teg_config();
  foreach (explode('.', $path) as $key) {
    if (!is_array($value) || !array_key_exists($key, $value)) {
      return $default;
    }
    $value = $value[$key];
  }
  return $value;
}

function teg_is_confirmed($flag) {
  return (bool) teg('confirmed.' . $flag, false);
}

function teg_address_line() {
  return teg('street') . ', ' . teg('city') . ', ' . teg('region') . ' ' . teg('zip');
}
