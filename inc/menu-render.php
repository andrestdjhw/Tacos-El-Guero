<?php
/**
 * Piezas del menú que comparten Menu, Burritos & More y Drinks.
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Tarjeta de producto (BRIEF 8): blanca, borde Comal, sombra de sticker, precio en círculo Maíz.
 * $args: class, campaign (UTM y button_location), label (texto del botón),
 *        image (archivo de assets/img), flip (bool) para voltear la ilustración.
 */
function teg_menu_card($item, $args = array()) {
  $args = wp_parse_args($args, array(
    'class'    => '',
    'campaign' => 'menu_item',
    'label'    => 'Add on Toast',
    'image'    => '',
    'flip'     => false,
  ));
  $available = !empty($item['available']);
  ?>
  <article class="sticker-tilt flex flex-col rounded-card border-2 border-comal bg-white p-6 shadow-[6px_6px_0_var(--color-comal)] <?php echo esc_attr($args['class']); ?>">
    <?php
    $photo_class = '-mx-6 -mt-6 mb-5 aspect-[4/3] w-[calc(100%+3rem)] max-w-none rounded-t-[calc(var(--radius-card)-2px)] border-b-2 border-comal object-cover';
    $media_img   = !empty($item['media']) ? teg_media_img($item['media'], $item['alt'] ?? $item['name'], $photo_class, array('sizes' => '(min-width: 1024px) 380px, (min-width: 768px) 50vw, 100vw', 'size' => 'large')) : '';
    if ($media_img || !empty($item['image'])) : /* Foto del artículo: biblioteca de medios, luego archivo del tema; tiene prioridad sobre la ilustración. */ ?>
      <?php if (!empty($item['stock'])) : ?><!-- TODO: foto de stock temporal (<?php echo esc_html($item['media'] ?? $item['image']); ?>). Reemplazar por la foto real de Toast antes del lanzamiento. --><?php endif; ?>
      <?php if ($media_img) : echo $media_img; // phpcs:ignore -- wp_get_attachment_image
      else : $size = wp_getimagesize(get_theme_file_path('/assets/img/' . $item['image'])) ?: array(540, 720); ?>
        <img class="<?php echo esc_attr($photo_class); ?> object-[50%_62%]" src="<?php echo esc_url(teg_img($item['image'])); ?>" alt="<?php echo esc_attr($item['alt'] ?? $item['name']); ?>" width="<?php echo (int) $size[0]; ?>" height="<?php echo (int) $size[1]; ?>" loading="lazy" decoding="async">
      <?php endif; ?>
    <?php elseif ($args['image']) : ?>
      <img class="mx-auto mb-4 h-[100px] w-auto <?php echo $args['flip'] ? '-scale-x-100' : ''; ?>" src="<?php echo esc_url(teg_img($args['image'])); ?>" alt="" loading="lazy">
    <?php endif; ?>
    <div class="flex items-start justify-between gap-4">
      <h3 class="pt-1 font-display text-[26px] font-extrabold uppercase leading-none text-serrano"><?php echo esc_html($item['name']); ?></h3>
      <span class="flex size-[74px] shrink-0 items-center justify-center rounded-full border-2 border-comal bg-maiz font-display text-[22px] font-extrabold">
        <?php echo esc_html($item['price']); ?>
      </span>
    </div>
    <?php if (!empty($item['description'])) : ?>
      <?php if (!empty($item['_todo'])) : ?><!-- TODO: <?php echo esc_html($item['_todo']); ?> --><?php endif; ?>
      <p class="mt-2 text-[15.5px] text-tinta"><?php echo esc_html($item['description']); ?></p>
    <?php endif; ?>
    <?php if (!empty($item['badges'])) : ?>
      <ul class="mt-3 flex flex-wrap gap-2">
        <?php foreach ($item['badges'] as $badge) : ?>
          <li class="rounded-full bg-serrano px-3 py-0.5 font-display text-sm font-bold uppercase tracking-[0.08em] text-masa"><?php echo esc_html($badge); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <div class="mt-auto pt-5">
      <?php if ($available) : ?>
        <a class="btn btn-salsa btn-sm" href="<?php echo esc_url(teg_item_link($item['id'], $args['campaign'])); ?>"<?php echo teg_track_attrs('order_click', $args['campaign'], $item['name']); ?>>
          <?php echo esc_html($args['label']); ?> <?php echo teg_flor(); ?>
        </a>
      <?php else : ?>
        <span class="btn btn-sm btn-off cursor-not-allowed">Sold out</span>
      <?php endif; ?>
    </div>
  </article>
  <?php
}

/**
 * Tarjetas de una sección del menú. Hasta 3: cuadrícula. Más de 3: carrusel con scroll-snap
 * (3 visibles en escritorio, 2 en tablet, 1 y un poco de la siguiente en móvil).
 * Las flechas van en el encabezado de la sección: teg_carousel_controls($id).
 */
function teg_menu_cards($items, $id, $label, $card_args = array()) {
  $items = array_values(array_filter($items));
  if (count($items) <= 3) {
    echo '<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">';
    foreach ($items as $item) {
      teg_menu_card($item, $card_args);
    }
    echo '</div>';
    return;
  }
  $total = count($items);
  ?>
  <div id="<?php echo esc_attr($id); ?>-track" class="teg-carousel-track -mx-5 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-px-5 px-5 pb-6 pt-3 lg:-mx-4 lg:scroll-px-4 lg:px-4" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr($label); ?>" tabindex="0" data-carousel-track>
    <?php foreach ($items as $i => $item) : ?>
      <div class="flex w-[85%] shrink-0 snap-start md:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)]" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr(($i + 1) . ' of ' . $total); ?>" data-slide>
        <?php teg_menu_card($item, wp_parse_args(array('class' => 'w-full'), $card_args)); ?>
      </div>
    <?php endforeach; ?>
  </div>
  <?php
}

/** Flechas del carrusel (van junto al título de la sección). */
function teg_carousel_controls($id, $label) {
  $btn     = 'grid size-12 place-items-center rounded-full border-[3px] border-comal bg-masa text-comal shadow-[3px_3px_0_var(--color-salsa)] transition hover:bg-salsa hover:text-white focus-visible:outline-[3px] focus-visible:outline-offset-2 focus-visible:outline-dashed focus-visible:outline-salsa-deep disabled:pointer-events-none disabled:opacity-35';
  $chevron = '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="%s"/></svg>';
  ob_start();
  ?>
  <div class="flex gap-3" data-carousel-controls="<?php echo esc_attr($id); ?>-track" hidden>
    <button type="button" class="<?php echo esc_attr($btn); ?>" aria-controls="<?php echo esc_attr($id); ?>-track" aria-label="<?php echo esc_attr('Previous: ' . $label); ?>" data-carousel-prev><?php printf($chevron, 'M15 5l-7 7 7 7'); ?></button>
    <button type="button" class="<?php echo esc_attr($btn); ?>" aria-controls="<?php echo esc_attr($id); ?>-track" aria-label="<?php echo esc_attr('Next: ' . $label); ?>" data-carousel-next><?php printf($chevron, 'M9 5l7 7-7 7'); ?></button>
  </div>
  <?php
  return ob_get_clean();
}

/** Lista simple con puntos guía (Sides, Drinks, Desserts): estilo menú impreso. */
function teg_menu_list($items) {
  ?>
  <ul class="grid gap-x-16 rounded-md border-[3px] border-salsa bg-masa px-6 py-6 outline-[6px] -outline-offset-[12px] outline-masa lg:grid-cols-2 lg:px-12 lg:py-10">
    <?php foreach ($items as $item) :
      $highlight = $item['id'] === 'homemade-tortillas'; ?>
      <li class="flex items-baseline gap-2.5 py-2.5<?php echo empty($item['available']) ? ' opacity-50' : ''; ?>">
        <span class="font-display text-[22px] uppercase leading-tight <?php echo $highlight ? 'font-extrabold text-salsa-deep' : 'font-bold text-serrano'; ?>"><?php echo esc_html($item['name']); ?></span>
        <span class="leader" aria-hidden="true"></span>
        <span class="whitespace-nowrap font-display text-xl font-bold"><?php echo esc_html(empty($item['available']) ? 'Sold out' : $item['price']); ?></span>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php
}

/** Nota de precios que va debajo de cada lista (BRIEF 4.0). */
function teg_price_note() {
  return 'Prices as of ' . (teg_menu()['price_date'] ?? '') . '. Final price and availability are confirmed when you order on Toast.';
}
