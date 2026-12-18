<?php
/**
 * Burritos & More — /burritos-and-more/ (BRIEF 4.5). Descripciones de 4.2 (menu.json).
 */

get_header();

get_template_part('template-parts/page-hero', null, array(
  'title'      => 'Burritos, bowls and everything in between',
  'crumb'      => 'Burritos & More',
  'long_title' => true,
  // TODO: [CONFIRMAR: ¿todos los cortes están disponibles para burritos?]
  'intro'      => 'Not a taco person today? Every meat on our menu also goes into burritos, bowls, quesadillas, mulitas, sopes and specialty fries.',
  // TODO: [PENDIENTE foto 6] family-mexican-food-wisconsin-dells.webp (mesa con burrito, quesadilla, chips y guac).
  'photo'      => 'FOTO 6 · Mesa familiar con burrito, quesadilla, chips y guac',
  'photo_src' => array('media' => 'stock-mexican-food-table', 'alt' => 'Tortillas, avocado, beans, cheese and salsas on a table', 'stock' => true),
  'photo_alt'  => 'Burrito, quesadilla, chips and guacamole on a family table at Tacos El Güero in Wisconsin Dells',
  'actions'    => '<a class="btn btn-masa" href="' . esc_url(teg_link('order', 'burritos_page')) . '"' . teg_track_attrs('order_click', 'burritos_page') . '>Order for pickup ' . teg_flor() . '</a>'
    . '<a class="btn btn-serrano" href="' . esc_url(home_url('/menu/')) . '">See the Menu</a>',
));

// Artículo => ilustración oficial de producto (TODO: [PENDIENTE] fotos reales de cada platillo).
$blocks = array(
  'burrito'          => array('ilustraciones/burrito.webp', false),
  'burrito-dinner'   => array('ilustraciones/burrito.webp', true),
  'burrito-bowl'     => array('ilustraciones/arroz.webp', false),
  'quesadilla'       => array('ilustraciones/quesadilla.webp', false),
  'quesadilla-queso' => array('ilustraciones/quesadilla.webp', true),
  'mulita'           => array('ilustraciones/mulitas.webp', false),
  'sope'             => array('ilustraciones/sopes.webp', false),
  'specialty-fries'  => array('ilustraciones/fries.webp', false),
  'nachos'           => array('ilustraciones/chips-salsa.webp', false),
);
?>

<section class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[90px]" aria-label="Burritos, quesadillas and more">
  <div class="grid gap-7 md:grid-cols-2 lg:grid-cols-3">
    <?php foreach ($blocks as $id => $image) {
      $item = teg_item($id);
      if ($item) {
        teg_menu_card($item, array(
          'campaign' => 'burritos_page',
          'label'    => 'Order this',
          'image'    => $image[0],
          'flip'     => $image[1],
        ));
      }
    } ?>
  </div>
  <p class="mt-8 text-[13px] text-[#6b6356]"><?php echo esc_html(teg_price_note()); ?></p>
</section>

<!-- ============ FOR THE KIDS ============ -->
<section class="print-ochre bg-maiz" aria-labelledby="kids-title">
  <div class="mx-auto grid max-w-(--teg-container) items-center gap-10 px-5 py-16 lg:grid-cols-[1fr_auto] lg:px-10 lg:py-[90px]">
    <div>
      <h2 id="kids-title" class="t-display text-[46px] lg:text-[68px]">For the kids <span class="block text-salsa-deep">(and the picky adults)</span></h2>
      <p class="mt-4 max-w-[600px] text-lg">Cheese quesadilla, chips and salsa, a side of fries. Simple, mild and ready fast.</p>
    </div>
    <ul class="flex flex-wrap justify-center gap-6 lg:justify-end">
      <?php foreach (array('quesadilla-queso', 'chips-salsa', 'side-fries') as $id) :
        $item = teg_item($id); ?>
        <li class="sticker-tilt w-[170px] -rotate-2 rounded-card border-2 border-comal bg-white p-4 text-center shadow-[5px_5px_0_var(--color-comal)] even:rotate-2">
          <p class="font-display text-xl font-extrabold uppercase leading-tight text-serrano"><?php echo esc_html($item['name']); ?></p>
          <p class="mt-1 font-display text-2xl font-extrabold"><?php echo esc_html($item['price']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ============ CTA ============ -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano">
  <div class="mx-auto flex max-w-(--teg-container) flex-col justify-center gap-3.5 px-5 py-12 sm:flex-row lg:px-10">
    <a class="btn btn-salsa" href="<?php echo esc_url(teg_link('order', 'burritos_page')); ?>"<?php echo teg_track_attrs('order_click', 'burritos_page'); ?>>Order for pickup <?php echo teg_flor(); ?></a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/tacos/')); ?>">Meet the Cuts</a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/visit/')); ?>">Get Directions</a>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php get_footer();
