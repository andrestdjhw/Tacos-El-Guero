<?php
/**
 * Helpers: links de Toast con UTM, menú, horario y marcadores de pendientes.
 */

if (!defined('ABSPATH')) {
  exit;
}

/* ---------------------------------------------------------------------------
 * Links de Toast (BRIEF 4.0)
 * ------------------------------------------------------------------------ */

/** URL externa con UTM: ?utm_source=website&utm_medium=button&utm_campaign={lugar} */
function teg_link($key, $campaign = '') {
  $url = teg('links.' . $key);
  if (!$url) {
    return '';
  }
  if ($campaign && in_array($key, array('order', 'gift_cards', 'loyalty'), true)) {
    $url = add_query_arg(
      array(
        'utm_source'   => 'website',
        'utm_medium'   => 'button',
        'utm_campaign' => $campaign,
      ),
      $url
    );
  }
  return $url;
}

/**
 * Link al artículo de Toast: {order}/item-{slug}_{guid}. Si el artículo no
 * tiene guid, va al link general de pedidos (nunca a un link roto).
 */
function teg_item_link($item_id, $campaign = '') {
  $item = teg_item($item_id);
  $base = teg('links.order');
  if ($item && !empty($item['toast_url'])) {
    // Link completo del platillo copiado de Toast (…/item-{slug}_{guid}).
    $base = $item['toast_url'];
  } elseif ($item && !empty($item['toast_guid']) && !empty($item['toast_slug'])) {
    $base = untrailingslashit($base) . '/item-' . $item['toast_slug'] . '_' . $item['toast_guid'];
  }
  if (!$campaign) {
    return $base;
  }
  return add_query_arg(
    array('utm_source' => 'website', 'utm_medium' => 'button', 'utm_campaign' => $campaign),
    $base
  );
}

/**
 * Atributos de un link externo con evento de GA4 (BRIEF 9).
 * Abre en pestaña nueva; en móvil el JS quita el target.
 */
function teg_track_attrs($event, $location = '', $item_name = '') {
  $attrs = ' target="_blank" rel="noopener" data-external data-track="' . esc_attr($event) . '"';
  if ($location) {
    $attrs .= ' data-location="' . esc_attr($location) . '"';
  }
  if ($item_name) {
    $attrs .= ' data-item="' . esc_attr($item_name) . '"';
  }
  return $attrs;
}

/* ---------------------------------------------------------------------------
 * Menú (data/menu.json)
 * ------------------------------------------------------------------------ */

function teg_menu() {
  static $menu = null;
  if ($menu === null) {
    $file = get_theme_file_path('/data/menu.json');
    $menu = file_exists($file) ? json_decode(file_get_contents($file), true) : array();
    if (!is_array($menu)) {
      $menu = array();
    }
  }
  return $menu;
}

function teg_item($id) {
  static $index = null;
  if ($index === null) {
    $index = array();
    foreach (teg_menu()['categories'] ?? array() as $category) {
      foreach ($category['items'] as $item) {
        $index[$item['id']] = $item;
      }
    }
  }
  return $index[$id] ?? null;
}

function teg_price($id) {
  $item = teg_item($id);
  return $item ? $item['price'] : '';
}

/** Precio sin el signo de dólar ("4.75"), para la hoja de menú impreso. */
function teg_price_number($id) {
  return ltrim(teg_price($id), '$');
}

function teg_cuts() {
  return teg_menu()['cuts'] ?? array();
}

/* ---------------------------------------------------------------------------
 * Horario
 * ------------------------------------------------------------------------ */

/** "11:00" -> "11AM", "21:30" -> "9:30PM" */
function teg_format_time($time) {
  list($h, $m) = array_map('intval', explode(':', $time));
  $suffix = $h >= 12 ? 'PM' : 'AM';
  $h12    = $h % 12 === 0 ? 12 : $h % 12;
  return $h12 . ($m ? ':' . str_pad($m, 2, '0', STR_PAD_LEFT) : '') . $suffix;
}

function teg_format_range($open, $close, $sep = '–') {
  return teg_format_time($open) . $sep . teg_format_time($close);
}

/** Horario de hoy en la zona del local. El JS lo recalcula en el navegador (caché). */
function teg_hours_today() {
  $now = new DateTime('now', new DateTimeZone(teg('timezone')));
  $day = (int) $now->format('w');
  foreach (teg('hours', array()) as $row) {
    if (in_array($day, $row['days'], true)) {
      return teg_format_range($row['open'], $row['close']);
    }
  }
  return '';
}

/* ---------------------------------------------------------------------------
 * Pendientes del brief
 * ------------------------------------------------------------------------ */

/** Solo los editores ven las notas de pendientes; el público nunca las ve. */
function teg_can_see_notes() {
  return is_user_logged_in() && current_user_can('edit_posts');
}

/**
 * Espacio de foto pendiente (rayado). La etiqueta solo la ven los editores.
 * BRIEF 7: nada de stock ni IA hasta que lleguen las fotos reales.
 */
function teg_photo_placeholder($label, $classes = '', $dark = false, $photo = array()) {
  if (!empty($photo['src'])) {
    teg_photo($photo['src'], $photo['alt'] ?? '', $classes, !empty($photo['stock']), $label, $photo['position'] ?? '');
    return;
  }
  $variant = $dark ? 'ph ph-dark' : 'ph';
  echo '<!-- TODO: [PENDIENTE foto real] ' . esc_html($label) . ' -->';
  echo '<div class="' . esc_attr($variant . ' ' . $classes) . '" aria-hidden="true">';
  if (teg_can_see_notes()) {
    echo '<span class="ph-label">' . esc_html($label) . '</span>';
  }
  echo '</div>';
}

/**
 * Foto en el lugar de un placeholder. $file es relativo a assets/img.
 * Si es stock (temporal) deja el TODO con la foto que debe ir ahí.
 */
function teg_photo($file, $alt, $classes = '', $stock = false, $label = '', $position = '') {
  if ($stock) {
    echo '<!-- TODO: foto de stock temporal (' . esc_html($file) . '). Reemplazar por: ' . esc_html($label) . ' -->';
  }
  $size = wp_getimagesize(get_theme_file_path('/assets/img/' . $file)) ?: array(800, 600);
  printf(
    '<img class="%s" src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async"%s>',
    esc_attr(trim('block w-full object-cover ' . $classes)),
    esc_url(teg_img($file)),
    esc_attr($alt),
    (int) $size[0],
    (int) $size[1],
    $position ? ' style="object-position:' . esc_attr($position) . '"' : ''
  );
}

/** Ícono de flor de talavera (va en los botones, BRIEF 8). */
function teg_flor($classes = 'size-4') {
  return '<svg class="' . esc_attr($classes) . '" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><use href="#teg-flor"></use></svg>';
}

function teg_img($file) {
  return get_theme_file_uri('/assets/img/' . $file);
}
