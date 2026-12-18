<?php
/**
 * SEO: meta title, description, Open Graph y JSON-LD (BRIEF 4, 5.6, 10 y 11).
 * Si más adelante se instala un plugin de SEO, quitar este archivo de functions.php.
 */

if (!defined('ABSPATH')) {
  exit;
}

/** Meta por página, con la URL (slug) como clave. */
function teg_page_meta() {
  $meta = array(
    'home' => array(
      'title'       => 'Tacos El Güero | Homemade Tortilla Tacos in Wisconsin Dells',
      'description' => 'Real tacos on homemade corn tortillas, made fresh every day. Quesabirria, burritos and 10 traditional cuts at 231 Broadway, Wisconsin Dells. Order ahead.',
    ),
    'menu' => array(
      'title'       => 'Menu | Tacos El Güero, Wisconsin Dells',
      'description' => 'Tacos on homemade corn tortillas, quesabirria, burritos, mulitas, sopes and aguas frescas, with prices. Order ahead for pickup at 231 Broadway.',
    ),
    'tacos' => array(
      'title'       => 'Tacos in Wisconsin Dells | 10 Cuts, Homemade Tortillas',
      'description' => 'Asada, pastor, tinga, suadero, carnitas, cabeza, buche, chorizo, tripas and lengua on homemade corn tortillas. ' . teg_price('taco-1') . ' each at 231 Broadway.',
    ),
    'quesabirria' => array(
      'title'       => 'Quesabirria & Birria Tacos in Wisconsin Dells | Tacos El Güero',
      'description' => 'Crispy quesabirria tacos with melted cheese and consomé for dipping, plus Pizza Birria. On Broadway in Wisconsin Dells. Order ahead for pickup.',
    ),
    'burritos-and-more' => array(
      'title'       => 'Burritos, Quesadillas & Mulitas in Wisconsin Dells | Tacos El Güero',
      'description' => 'Burritos, burrito bowls, quesadillas, mulitas, sopes and specialty fries with your choice of meat. 231 Broadway, Wisconsin Dells.',
    ),
    'drinks' => array(
      'title'       => 'Horchata, Jamaica & Jarritos | Tacos El Güero, Wisconsin Dells',
      'description' => 'Horchata, jamaica, Jarritos, Mexican Coke and Topo Chico to go with your tacos. 231 Broadway, Wisconsin Dells.',
    ),
    'visit' => array(
      'title'       => 'Visit Tacos El Güero | 231 Broadway, Wisconsin Dells',
      'description' => 'Hours, directions and parking for Tacos El Güero on Broadway in downtown Wisconsin Dells. Order ahead and skip the line.',
    ),
    'our-story' => array(
      'title'       => 'Our Story | Tacos El Güero, Wisconsin Dells',
      'description' => 'Tacos El Güero opened on Broadway in 2025 with one rule: make the tortillas in-house and keep the full taquería menu.',
    ),
    'rewards' => array(
      'title'       => 'Rewards & Gift Cards | Tacos El Güero',
      'description' => 'Earn points on every order and send Tacos El Güero gift cards. Powered by Toast.',
    ),
    // TODO: [revisar con 828] el brief no trae meta para FAQ; se armó con datos ya publicados.
    'faq' => array(
      'title'       => 'FAQ | Tacos El Güero, Wisconsin Dells',
      'description' => 'Hours, ordering ahead, homemade tortillas, prices and kids\' options at Tacos El Güero, 231 Broadway, Wisconsin Dells.',
    ),
    // TODO: [revisar con 828] el brief no trae meta para Contact.
    'contact' => array(
      'title'       => 'Contact | Tacos El Güero, Wisconsin Dells',
      'description' => 'Questions, big orders or feedback. Call Tacos El Güero at (608) 253-0012 or send a message. 231 Broadway, Wisconsin Dells.',
    ),
    'thank-you' => array(
      'title'       => 'Thank You | Tacos El Güero',
      'description' => '',
    ),
    'groups' => array(
      'title'       => 'Big Taco Orders for Groups in Wisconsin Dells | Tacos El Güero',
      'description' => 'Feeding a team, a family reunion or a waterpark crew? Order tacos and quesabirria in bulk from Tacos El Güero.',
    ),
  );
  return $meta;
}

function teg_current_meta_key() {
  if (is_front_page()) {
    return 'home';
  }
  if (is_page()) {
    return get_post_field('post_name', get_queried_object_id());
  }
  return '';
}

function teg_current_meta() {
  $all = teg_page_meta();
  $key = teg_current_meta_key();
  return $all[$key] ?? null;
}

add_filter('pre_get_document_title', function ($title) {
  if (is_404()) {
    return 'Page not found | Tacos El Güero';
  }
  $meta = teg_current_meta();
  return $meta ? $meta['title'] : $title;
});

add_action('wp_head', function () {
  $meta        = teg_current_meta();
  $description = $meta['description'] ?? '';

  if ($description) {
    echo '<meta name="description" content="' . esc_attr($description) . "\">\n";
  }

  if (is_page('thank-you')) {
    echo "<meta name=\"robots\" content=\"noindex, follow\">\n";
  }

  if (is_front_page()) {
    echo '<link rel="canonical" href="' . esc_url(home_url('/')) . "\">\n";
  }

  // Open Graph (BRIEF 5.6). TODO: foto de stock temporal en og:image; reemplazar por la quesabirria real 1200×630 con logo.
  $og_title = is_front_page() ? 'Tacos El Güero · Homemade tortillas. Real tacos.' : wp_get_document_title();
  $og_desc  = is_front_page()
    ? 'Ten traditional cuts on homemade corn tortillas, plus quesabirria with consomé. 231 Broadway, Wisconsin Dells.'
    : $description;
  echo '<meta property="og:type" content="website">' . "\n";
  echo '<meta property="og:site_name" content="Tacos El Güero">' . "\n";
  echo '<meta property="og:title" content="' . esc_attr($og_title) . "\">\n";
  if ($og_desc) {
    echo '<meta property="og:description" content="' . esc_attr($og_desc) . "\">\n";
  }
  echo '<meta property="og:url" content="' . esc_url(is_front_page() ? home_url('/') : get_permalink()) . "\">\n";
  echo '<meta property="og:image" content="' . esc_url(teg_img('og-quesabirria.jpg')) . "\">\n";
  echo '<meta property="og:image:width" content="1200">' . "\n";
  echo '<meta property="og:image:height" content="630">' . "\n";
  echo '<meta property="og:image:alt" content="Crispy birria tacos with consomé and salsas on a plate, with the Tacos El Güero logo">' . "\n";
  echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
  echo '<meta name="theme-color" content="#204827">' . "\n";
}, 1);

/** JSON-LD Restaurant (BRIEF 10). Va en Home y Plan Your Visit. */
function teg_restaurant_schema() {
  $hours = array();
  $names = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
  foreach (teg('hours', array()) as $row) {
    $days = array_map(function ($d) use ($names) {
      return $names[$d];
    }, $row['days']);
    $hours[] = array(
      '@type'     => 'OpeningHoursSpecification',
      'dayOfWeek' => count($days) === 1 ? $days[0] : $days,
      'opens'     => $row['open'],
      'closes'    => $row['close'],
    );
  }

  $same_as = array_values(array_filter(array(
    teg('social.facebook'),
    teg('social.google'),
    teg('social.instagram'),
    teg('social.tiktok'),
  )));

  // TODO: [PENDIENTE] image (foto de fachada), logo (SVG) y geo (latitud/longitud).
  $schema = array(
    '@context'                  => 'https://schema.org',
    '@type'                     => 'Restaurant',
    'name'                      => teg('name'),
    'url'                       => home_url('/'),
    'telephone'                 => '+1-608-253-0012',
    'servesCuisine'             => array('Mexican', 'Tacos', 'Birria'),
    'priceRange'                => '$',
    'foundingDate'              => teg('founded'),
    'address'                   => array(
      '@type'           => 'PostalAddress',
      'streetAddress'   => teg('street'),
      'addressLocality' => teg('city'),
      'addressRegion'   => teg('region'),
      'postalCode'      => teg('zip'),
      'addressCountry'  => 'US',
    ),
    'openingHoursSpecification' => $hours,
    'hasMenu'                   => home_url('/menu/'),
    'acceptsReservations'       => 'False',
    'potentialAction'           => array(
      '@type'          => 'OrderAction',
      'target'         => teg('links.order'),
      'deliveryMethod' => array('http://purl.org/goodrelations/v1#DeliveryModePickUp'),
    ),
    'sameAs'                    => $same_as,
  );

  teg_print_json_ld($schema);
}

/** JSON-LD FAQPage para las preguntas que se muestran en la página. */
function teg_faq_schema($faqs) {
  $entities = array();
  foreach ($faqs as $faq) {
    $entities[] = array(
      '@type'          => 'Question',
      'name'           => $faq['q'],
      'acceptedAnswer' => array('@type' => 'Answer', 'text' => $faq['a']),
    );
  }
  teg_print_json_ld(array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $entities,
  ));
}

function teg_print_json_ld($data) {
  echo '<script type="application/ld+json">' . wp_json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "</script>\n";
}

/** JSON-LD BreadcrumbList para páginas internas (BRIEF 11.1). */
function teg_breadcrumb_schema($crumbs) {
  $items = array();
  foreach ($crumbs as $i => $crumb) {
    $items[] = array(
      '@type'    => 'ListItem',
      'position' => $i + 1,
      'name'     => $crumb['label'],
      'item'     => $crumb['url'],
    );
  }
  teg_print_json_ld(array(
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => $items,
  ));
}

/** Precios numéricos de un texto: "small $5.50 / large $9.99" -> ['5.50', '9.99']. */
function teg_price_values($price) {
  preg_match_all('/\$(\d+(?:\.\d{2})?)/', $price, $matches);
  return $matches[1];
}

/** JSON-LD Menu con MenuSection y MenuItem desde menu.json (BRIEF 10). */
function teg_menu_schema() {
  $sections = array();
  foreach (teg_menu()['categories'] ?? array() as $category) {
    $items = array();
    foreach ($category['items'] as $item) {
      if (!empty($item['hidden'])) {
        continue;
      }
      $offers = array_map(function ($value) {
        return array('@type' => 'Offer', 'price' => $value, 'priceCurrency' => 'USD');
      }, teg_price_values($item['price']));

      $menu_item = array('@type' => 'MenuItem', 'name' => $item['name']);
      if (!empty($item['description'])) {
        $menu_item['description'] = $item['description'];
      }
      if (!empty($item['image']) && empty($item['stock'])) { // El stock no va a Google
        $menu_item['image'] = teg_img($item['image']);
      }
      if ($offers) {
        $menu_item['offers'] = count($offers) === 1 ? $offers[0] : $offers;
      }
      $items[] = $menu_item;
    }
    $sections[] = array(
      '@type'       => 'MenuSection',
      'name'        => $category['name'],
      'hasMenuItem' => $items,
    );
  }

  teg_print_json_ld(array(
    '@context'       => 'https://schema.org',
    '@type'          => 'Menu',
    'name'           => 'Tacos El Güero Menu',
    'url'            => home_url('/menu/'),
    'inLanguage'     => 'en',
    'hasMenuSection' => $sections,
  ));
}

/** Títulos sin meta propia: "Página | Tacos El Güero" (con diéresis, aunque Ajustes diga otra cosa). */
add_filter('document_title_parts', function ($parts) {
  if (isset($parts['site'])) {
    $parts['site'] = teg('name');
  }
  if (isset($parts['tagline'])) {
    unset($parts['tagline']);
  }
  return $parts;
});

add_filter('document_title_separator', function () {
  return '|';
});
