<?php

require_once get_theme_file_path('/inc/config.php');
require_once get_theme_file_path('/inc/helpers.php');
require_once get_theme_file_path('/inc/menu-render.php');
require_once get_theme_file_path('/inc/content.php');
require_once get_theme_file_path('/inc/seo.php');
require_once get_theme_file_path('/inc/setup.php');
require_once get_theme_file_path('/inc/forms.php');
require_once get_theme_file_path('/inc/tracking.php');
require_once get_theme_file_path('/inc/reviews.php');
require_once get_theme_file_path('/inc/login.php');
require_once get_theme_file_path('/inc/backup.php');

function tacos_el_guero_load_assets() {
  $asset = include get_theme_file_path('/build/index.asset.php');

  // Barlow Condensed (títulos) y Outfit (cuerpo, respaldo de Brandon Grotesque). BRIEF 8.
  // TODO: [PENDIENTE licencia web de Brandon Grotesque]; si 828 la tiene, cargarla de Adobe Fonts.
  wp_enqueue_style(
    'tacos-el-guero-fonts',
    'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Outfit:wght@400;500;600&display=swap',
    array(),
    null
  );

  wp_enqueue_style(
    'tacos-el-guero-main',
    get_theme_file_uri('/build/index.css'),
    array('tacos-el-guero-fonts'),
    filemtime(get_theme_file_path('/build/index.css'))
  );

  wp_enqueue_script(
    'tacos-el-guero-main',
    get_theme_file_uri('/build/index.js'),
    $asset['dependencies'],
    $asset['version'],
    true
  );

  wp_add_inline_script(
    'tacos-el-guero-main',
    'window.TEG = ' . wp_json_encode(tacos_el_guero_js_data(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';',
    'before'
  );
}

add_action('wp_enqueue_scripts', 'tacos_el_guero_load_assets');

/** Datos que leen los componentes de React (window.TEG). */
function tacos_el_guero_js_data() {
  $taco_orders = array();
  for ($n = 1; $n <= 10; $n++) {
    $id            = 'taco-' . $n;
    $taco_orders[] = array(
      'count' => $n,
      'name'  => teg_item($id)['name'] ?? '',
      'price' => teg_price($id),
      'url'   => teg_item_link($id),
      'image' => !empty(teg_item($id)['image']) ? teg_img(teg_item($id)['image']) : '',
      'alt'   => teg_item($id)['alt'] ?? '',
    );
  }

  return array(
    'home'      => home_url('/'),
    'name'      => teg('name'),
    'phone'     => teg('phone'),
    'phoneTel'  => teg('phone_tel'),
    'street'    => teg('street'),
    'address'   => teg_address_line(),
    'timezone'  => teg('timezone'),
    'hours'     => teg('hours'),
    'links'     => teg('links'),
    'social'    => teg('social'),
    'confirmed' => teg('confirmed'),
    'nav'       => teg_nav(),
    // Logos del branding (wp media, dic 2026) en Masa Madre / Salsa Brava: assets/img/brand/.
    'logo'      => array(
      'masa'       => teg_img('brand/logo-principal-masa.webp'),
      'salsa'      => teg_img('brand/logo-principal-salsa.webp'),
    ),
    'menu'      => array(
      'tacoOrders'   => $taco_orders,
      'quesabirria'  => teg_price('quesabirria-consome'),
      'taco'         => teg_price('taco-1'),
      'quesabirriaUrl' => teg_item_link('quesabirria-consome'),
    ),
    'forms'     => teg_forms_js_data(),
  );
}

/**
 * Intro de bienvenida (template-parts/intro.php). Fuera de Privacy, Terms, Thank you y 404.
 */
function teg_intro_enabled() {
  return !is_404() && !is_page(array('privacy-policy', 'privacy', 'terms', 'terms-of-service', 'thank-you'));
}

function tacos_el_guero_add_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
}

add_action('after_setup_theme', 'tacos_el_guero_add_support');

/** Preconexión a Google Fonts. */
add_filter('wp_resource_hints', function ($urls, $relation) {
  if ($relation === 'preconnect') {
    $urls[] = 'https://fonts.googleapis.com';
    $urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin');
  }
  return $urls;
}, 10, 2);
