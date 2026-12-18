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

    // Horario confirmado por el cliente el 15 dic 2026: solo viernes, sábado y domingo.
    // Los días que no aparecen se tratan como cerrados (no se muestra "Open today").
    // Días: 0 = domingo ... 6 = sábado. Formato 24 h. El orden es el que se muestra.
    'hours' => array(
      array('days' => array(5, 6), 'open' => '10:00', 'close' => '22:00', 'label' => 'Friday – Saturday'),
      array('days' => array(0), 'open' => '10:00', 'close' => '21:00', 'label' => 'Sunday'),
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
      'review'     => 'https://search.google.com/local/writereview?placeid=ChIJh4qL3ZRHB4gRTgFf7WYI6H0', // Place ID del GBP (231 Broadway), el mismo que usa Trustindex
      'agency'     => 'https://828marketingsolutions.com',
      // Delivery por terceros (cliente, 17 dic 2026). Links limpios, sin tokens de sesión ni UTM de Google.
      // Vacío = ese servicio no se muestra en el flotante "Delivery" (src/components/DeliveryFloat.js).
      'doordash'   => 'https://www.doordash.com/store/tacos-el-g%C3%BCero-wisconsin-dells-35462029/',
      'ubereats'   => 'https://www.ubereats.com/store/tacos-el-guero/0kTBcLPuXiSV0eE2NUCOqg',
    ),

    'social' => array(
      'facebook'  => 'https://www.facebook.com/profile.php?id=61574523426725',
      // Perfil de Google Business (GMB) por Place ID: el mismo de Trustindex y del link de reseña.
      'google'    => 'https://www.google.com/maps/place/?q=place_id:ChIJh4qL3ZRHB4gRTgFf7WYI6H0',
      // TODO: [CONFIRMAR usuario de Instagram; el reporte usa @tacosElGueroWI]
      'instagram' => '',
      'instagram_handle' => '',
      // TODO: [CONFIRMAR si hay TikTok]
      'tiktok'    => '',
    ),

    // Banderas [CONFIRMAR]: en false, el bloque no se muestra.
    'confirmed' => array(
      'spanish'     => false, // "Se habla español" en barra superior, Visit y FAQ
      'delivery'    => false, // Delivery propio por Toast: sin uso. DoorDash y Uber Eats salen de links.doordash / links.ubereats
      'san_antonio' => false, // Banda "Staying for dinner?"
      'alcohol'     => false, // Micheladas & Margaritas
      'groups'      => false, // Página Groups y respuesta del chatbot
    ),

    // Widget de reseñas de Google (plugin Trustindex, conectado al GBP de 231 Broadway; se configura en wp-admin › Trustindex).
    'reviews_shortcode' => '[trustindex no-registration=google]',

    // Reseñas reales de Google más antiguas que el plugin gratuito no descarga (solo baja las 10 recientes).
    // Copiadas palabra por palabra de Google Maps; nunca escribir ni editar el texto. Las agrega inc/reviews.php.
    'reviews_extra' => array(
      array(
        'id'     => 'teg-manual-jackline-carrera', // id propio: el plugin no lo borra ni lo duplica
        'user'   => 'Jackline Carrera',
        'photo'  => 'reviews/avatar-j.svg',          // Google solo muestra la inicial
        'rating' => 5,
        'date'   => '2026-09-15',                    // "3 months ago" al 15 dic 2026
        'text'   => 'High Recommended Tacos El Guero I came try for the first time the Specialty Fries & Tacos They Are Really Good Fresh Meat & The Horchata Water Really Good Really Good Flavor ! On the other side they have a mini station which you can add extra sauces, cilantro, and onions on your food which if perfect 👌 Finally Found A Really Good Mexican Restaurant In The Dells!',
      ),
    ),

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
