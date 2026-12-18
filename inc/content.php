<?php
/**
 * Contenido compartido entre plantillas y React: navegación y FAQ (BRIEF 3 y 4.11).
 * El copy en inglés es final: usarlo literal.
 */

if (!defined('ABSPATH')) {
  exit;
}

function teg_nav() {
  return array(
    'left'  => array(
      array('label' => 'Menu', 'url' => home_url('/menu/')),
      array('label' => 'Tacos', 'url' => home_url('/tacos/')),
      array('label' => 'Quesabirria', 'url' => home_url('/quesabirria/')),
    ),
    'right' => array(
      array('label' => 'Visit', 'url' => home_url('/visit/')),
      array('label' => 'Rewards', 'url' => home_url('/rewards/')),
    ),
    // Desplegable "More" del navbar de escritorio (a la derecha, después de Rewards).
    'dropdown' => array_values(array_filter(array(
      array('label' => 'Burritos & More', 'url' => home_url('/burritos-and-more/')),
      array('label' => 'Drinks', 'url' => home_url('/drinks/')),
      array('label' => 'Our Story', 'url' => home_url('/our-story/')),
      array('label' => 'Gift Cards', 'url' => home_url('/rewards/#gift-cards')),
      // TODO: [CONFIRMAR que se aceptan pedidos grandes] antes de mostrar Groups.
      teg_is_confirmed('groups') ? array('label' => 'Groups', 'url' => home_url('/groups/')) : null,
      array('label' => 'FAQ', 'url' => home_url('/faq/')),
      array('label' => 'Contact', 'url' => home_url('/contact/')),
    ))),
    'more'  => array(
      array('label' => 'Our Story', 'url' => home_url('/our-story/')),
      array('label' => 'Drinks', 'url' => home_url('/drinks/')),
      // TODO: [CONFIRMAR que se aceptan pedidos grandes] antes de mostrar Groups.
      teg_is_confirmed('groups') ? array('label' => 'Groups', 'url' => home_url('/groups/')) : null,
      array('label' => 'Gift Cards', 'url' => home_url('/rewards/#gift-cards')),
      array('label' => 'FAQ', 'url' => home_url('/faq/')),
      array('label' => 'Journal', 'url' => home_url('/journal/')),
      array('label' => 'Contact', 'url' => home_url('/contact/')),
    ),
    'footer' => array_values(array_filter(array(
      array('label' => 'Menu', 'url' => home_url('/menu/')),
      array('label' => 'Tacos', 'url' => home_url('/tacos/')),
      array('label' => 'Quesabirria', 'url' => home_url('/quesabirria/')),
      array('label' => 'Burritos & More', 'url' => home_url('/burritos-and-more/')),
      array('label' => 'Drinks', 'url' => home_url('/drinks/')),
      array('label' => 'Plan Your Visit', 'url' => home_url('/visit/')),
      array('label' => 'Our Story', 'url' => home_url('/our-story/')),
      array('label' => 'Rewards', 'url' => home_url('/rewards/')),
      array('label' => 'Gift Cards', 'url' => home_url('/rewards/#gift-cards')),
      teg_is_confirmed('groups') ? array('label' => 'Groups', 'url' => home_url('/groups/')) : null,
      array('label' => 'FAQ', 'url' => home_url('/faq/')),
      array('label' => 'Journal', 'url' => home_url('/journal/')),
      array('label' => 'Contact', 'url' => home_url('/contact/')),
    ))),
  );
}

/**
 * Preguntas frecuentes. Las que no tienen respuesta confirmada no se publican.
 */
function teg_faqs() {
  $hours = 'Friday and Saturday 10 AM–10 PM, and Sunday 10 AM–9 PM.'; // igual que inc/config.php

  $faqs = array(
    'where'      => array('q' => 'Where is Tacos El Güero?', 'a' => 'At 231 Broadway in downtown Wisconsin Dells, WI 53965.'),
    'hours'      => array('q' => 'What are your hours?', 'a' => $hours),
    'order'      => array('q' => 'Can I order ahead?', 'a' => 'Yes. Order online through Toast and pick up at the counter.'),
    'tortillas'  => array('q' => 'Are your tortillas really homemade?', 'a' => 'Yes. Our corn tortillas are made fresh every day in our kitchen.'),
    'price'      => array('q' => 'How much is a taco?', 'a' => teg_price('taco-1') . ' each, any cut.'),
    // TODO: [CONFIRMAR los 10 cortes]
    'cuts'       => array('q' => 'What cuts do you have?', 'a' => 'Asada, pastor, tinga, suadero, carnitas, cabeza, buche, chorizo, tripas and lengua.'),
    'quesabirria'=> array('q' => 'What is quesabirria?', 'a' => 'Crispy tacos filled with slow-braised beef birria and melted cheese, served with consomé for dipping.'),
    'kids'       => array('q' => 'Do you have options for kids?', 'a' => 'Yes. Cheese quesadillas, chips and salsa, fries and burritos are easy wins.'),
    // TODO: [CONFIRMAR] vegetarian, delivery, seating y alcohol: no se publican sin respuesta.
  );

  if (teg_is_confirmed('groups')) {
    $faqs['groups'] = array('q' => 'Do you take large orders?', 'a' => 'Yes. See our Groups page or call (608) 253-0012.');
  }
  if (teg_is_confirmed('spanish')) {
    $faqs['spanish'] = array('q' => '¿Hablan español?', 'a' => 'Sí. Con gusto le atendemos en español.');
  }

  return $faqs;
}

/** FAQ por clave, en el orden pedido. */
function teg_faqs_pick($keys) {
  $all = teg_faqs();
  $out = array();
  foreach ($keys as $key) {
    if (isset($all[$key])) {
      $out[$key] = $all[$key];
    }
  }
  return $out;
}
