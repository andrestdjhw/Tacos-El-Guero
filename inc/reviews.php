<?php
/**
 * Reseñas extra para el widget de Trustindex (config: reviews_extra).
 *
 * El plugin vacía su tabla cada vez que sincroniza con Google y la vuelve a llenar
 * con las 10 reseñas más recientes. Antes de pintar el widget revisamos que las
 * reseñas extra sigan ahí y, si faltan, las agregamos con el mismo formato del plugin.
 * Ocultar una desde wp-admin › Trustindex se respeta mientras no haya sincronización.
 */

add_filter('pre_do_shortcode_tag', function ($output, $tag) {
  if ($tag === 'trustindex') {
    teg_ensure_extra_reviews();
  }
  return $output;
}, 10, 2);

function teg_ensure_extra_reviews() {
  global $wpdb;
  $extra = teg('reviews_extra', array());
  if (!$extra) {
    return;
  }

  $table = $wpdb->prefix . 'trustindex_google_reviews';
  $ids   = wp_list_pluck($extra, 'id');
  $have  = $wpdb->get_col($wpdb->prepare(
    'SELECT reviewId FROM %i WHERE reviewId IN (' . implode(',', array_fill(0, count($ids), '%s')) . ')',
    array_merge(array($table), $ids)
  ));
  if ($wpdb->last_error) {
    return; // el plugin no está instalado o cambió su tabla
  }

  $added = false;
  foreach ($extra as $review) {
    if (in_array($review['id'], $have, true)) {
      continue;
    }
    $wpdb->insert($table, array(
      'user'       => $review['user'],
      'user_photo' => !empty($review['photo']) ? teg_img($review['photo']) : '',
      'text'       => $review['text'],
      'rating'     => $review['rating'],
      'date'       => $review['date'],
      'reviewId'   => $review['id'],
      'reply'      => '',
      'hidden'     => 0,
      'highlight'  => null,
      'photos'     => null,
    ));
    $added = true;
  }

  if ($added) {
    wp_cache_delete('ti-reviews-cache-google');
  }
}
