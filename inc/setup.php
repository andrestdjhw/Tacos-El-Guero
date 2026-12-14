<?php
/**
 * Crea las páginas del sitio. Corre una sola vez por versión de la lista.
 *
 * - Páginas con plantilla propia (page-{slug}.php): se crean vacías.
 * - Páginas legales: se crean con el borrador del brief como contenido,
 *   para que se puedan editar en wp-admin sin tocar código.
 * - Nunca toca una página publicada. Si existe un borrador con el mismo slug
 *   (p. ej. el "Privacy Policy" de ejemplo de WordPress), lo publica con el texto del brief.
 *
 * Para agregar una página: sumarla a la lista y subir TEG_PAGES_VERSION.
 */

if (!defined('ABSPATH')) {
  exit;
}

const TEG_PAGES_VERSION = '10';

function teg_site_pages() {
  return array(
    'menu'              => array('title' => 'Menu'),
    'tacos'             => array('title' => 'Tacos'),
    'quesabirria'       => array('title' => 'Quesabirria'),
    'visit'             => array('title' => 'Plan Your Visit'),
    'our-story'         => array('title' => 'Our Story'),
    'rewards'           => array('title' => 'Rewards & Gift Cards'),
    'faq'               => array('title' => 'FAQ'),
    'burritos-and-more' => array('title' => 'Burritos & More'),
    'drinks'            => array('title' => 'Drinks'),
    'contact'           => array('title' => 'Contact'),
    'thank-you'         => array('title' => 'Thank You'),
    'privacy-policy'    => array('title' => 'Privacy Policy', 'content' => teg_privacy_content(), 'privacy' => true),
    'terms'             => array('title' => 'Terms', 'content' => teg_terms_content()),
  );
}

add_action('init', function () {
  if (get_option('teg_pages_version') === TEG_PAGES_VERSION) {
    return;
  }

  foreach (teg_site_pages() as $slug => $page) {
    $content  = $page['content'] ?? '';
    $existing = get_page_by_path($slug, OBJECT, 'page');

    if (!$existing) {
      $page_id = wp_insert_post(array(
        'post_type'    => 'page',
        'post_status'  => 'publish',
        'post_name'    => $slug,
        'post_title'   => $page['title'],
        'post_content' => $content,
      ));
    } elseif ($existing->post_status !== 'publish' && $content) {
      $page_id = wp_update_post(array(
        'ID'           => $existing->ID,
        'post_status'  => 'publish',
        'post_title'   => $page['title'],
        'post_content' => $content,
      ));
    } else {
      $page_id = $existing->ID;
    }

    if (!empty($page['privacy']) && $page_id && !is_wp_error($page_id)) {
      update_option('wp_page_for_privacy_policy', (int) $page_id);
    }
  }

  update_option('teg_pages_version', TEG_PAGES_VERSION, false);
});

/** Bloque de párrafo de Gutenberg. */
function teg_block_p($text) {
  return "<!-- wp:paragraph -->\n<p>" . $text . "</p>\n<!-- /wp:paragraph -->\n\n";
}

/**
 * Privacy Policy (BRIEF 5.8). Borrador: lo revisa quien lleve lo legal en 828.
 */
function teg_privacy_content() {
  return "<!-- TODO: [revisión legal 828] borrador del BRIEF 5.8. Falta la fecha de \"Last updated\". -->\n\n"
    . teg_block_p('Tacos El Güero ("we") runs this website. We collect what you send us through forms (name, email, phone, message) only to answer you.')
    . teg_block_p('We use Google Analytics and the Meta Pixel to understand visits and show ads; they use cookies, which you can decline.')
    . teg_block_p('Online orders, payments, rewards and gift cards are handled by Toast under Toast\'s own privacy policy (<a href="https://pos.toasttab.com/privacy" target="_blank" rel="noopener">pos.toasttab.com/privacy</a>). We don\'t sell your information.')
    . teg_block_p('Questions: <a href="tel:+16082530012">(608) 253-0012</a> · 231 Broadway, Wisconsin Dells, WI 53965.');
}

/**
 * Terms (BRIEF 5.9). Borrador corto.
 */
function teg_terms_content() {
  return "<!-- TODO: [revisión legal 828] borrador del BRIEF 5.9. -->\n\n"
    . teg_block_p('Menu items, prices and hours on this site may change without notice. Final prices and availability are shown on Toast at checkout.')
    . teg_block_p('Photos are for illustration.')
    . teg_block_p('Content on this site belongs to Tacos El Güero and may not be reused without permission.');
}
