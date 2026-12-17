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
/**
 * Espacio de foto. $photo admite:
 *   media    nombre del archivo en la biblioteca de medios, sin extensión (ej. 'stock-corn-masa')
 *   src      archivo del tema (assets/img), se usa si no hay media
 *   video    archivo del tema (assets/video) + poster (assets/img)
 *   alt, stock (bool), position (object-position), sizes (atributo sizes), eager (bool)
 * Si no hay nada, queda el placeholder rayado.
 */
function teg_photo_placeholder($label, $classes = '', $dark = false, $photo = array()) {
  if (!empty($photo['stock'])) {
    echo '<!-- TODO: foto de stock temporal. Reemplazar por: ' . esc_html($label) . ' -->';
  }
  if (!empty($photo['video'])) {
    teg_video($photo, $classes);
    return;
  }
  if (!empty($photo['media']) && teg_media_id($photo['media'])) {
    echo teg_media_img($photo['media'], $photo['alt'] ?? '', $classes, $photo);
    return;
  }
  if (!empty($photo['src'])) {
    teg_photo($photo['src'], $photo['alt'] ?? '', $classes, $photo['position'] ?? '');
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

/** Foto del tema (assets/img). */
function teg_photo($file, $alt, $classes = '', $position = '') {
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

/**
 * ID de un adjunto de la biblioteca de medios por su nombre de archivo
 * (sin extensión ni "-scaled"): 'stock-corn-masa' → 44. Una sola consulta por página.
 */
function teg_media_id($name) {
  static $map = null;
  if ($map === null) {
    $map = wp_cache_get('teg_media_map', 'teg');
    if ($map === false) {
      global $wpdb;
      $rows = $wpdb->get_results(
        "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' ORDER BY post_id ASC"
      );
      $map = array();
      foreach ($rows as $row) {
        $base = preg_replace('/(-scaled)?\.[a-z0-9]+$/i', '', wp_basename($row->meta_value));
        $map[$base] = (int) $row->post_id;
      }
      wp_cache_set('teg_media_map', $map, 'teg', HOUR_IN_SECONDS);
    }
  }
  return $map[$name] ?? 0;
}

/** Al subir o borrar medios se vuelve a armar el mapa. */
function teg_flush_media_map() {
  wp_cache_delete('teg_media_map', 'teg');
}
add_action('add_attachment', 'teg_flush_media_map');
add_action('delete_attachment', 'teg_flush_media_map');

/** <img> de la biblioteca de medios con srcset (WordPress elige el tamaño). */
function teg_media_img($name, $alt, $classes = '', $opts = array()) {
  $id = teg_media_id($name);
  if (!$id) {
    return '';
  }
  $attrs = array(
    // w-full solo si la clase no trae su propio ancho (las tarjetas usan w-[calc(100%+3rem)]).
    'class'    => trim('block ' . (preg_match('/(^|\s)w-/', $classes) ? '' : 'w-full ') . 'object-cover ' . $classes),
    'alt'      => $alt,
    'loading'  => empty($opts['eager']) ? 'lazy' : 'eager',
    'decoding' => 'async',
    'sizes'    => $opts['sizes'] ?? '(min-width: 1024px) 600px, 100vw',
  );
  if (!empty($opts['eager'])) {
    $attrs['fetchpriority'] = 'high';
  }
  if (!empty($opts['position'])) {
    $attrs['style'] = 'object-position:' . $opts['position'];
  }
  return wp_get_attachment_image($id, $opts['size'] ?? '2048x2048', false, $attrs);
}

/**
 * Video corto en bucle, sin sonido (assets/video). Con "reducir movimiento"
 * activado se queda quieto en el póster.
 */
function teg_video($opts, $classes = '') {
  printf(
    '<video class="%s" autoplay muted loop playsinline preload="metadata" poster="%s" aria-label="%s" data-teg-video%s><source src="%s" type="video/mp4"></video>',
    esc_attr(trim('block w-full object-cover ' . $classes)),
    esc_url(teg_img($opts['poster'])),
    esc_attr($opts['alt'] ?? ''),
    !empty($opts['position']) ? ' style="object-position:' . esc_attr($opts['position']) . '"' : '',
    esc_url(get_theme_file_uri('/assets/video/' . $opts['video']))
  );
}

/** Ícono de flor de talavera (va en los botones, BRIEF 8). */
function teg_flor($classes = 'size-4') {
  return '<svg class="' . esc_attr($classes) . '" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><use href="#teg-flor"></use></svg>';
}

function teg_img($file) {
  return get_theme_file_uri('/assets/img/' . $file);
}
