<?php
/**
 * Drinks — /drinks/ (BRIEF 4.6, página corta).
 */

get_header();

$drinks = array();
foreach (teg_menu()['categories'] ?? array() as $category) {
  if ($category['id'] === 'drinks') {
    $drinks = $category['items'];
  }
}

get_template_part('template-parts/page-hero', null, array(
  'title'     => 'Something cold with your tacos',
  'crumb'     => 'Drinks',
  'intro'     => 'Horchata and jamaica, Mexican Coke in the glass bottle, Jarritos in five flavors and Topo Chico. The classics, ice cold.',
  // TODO: [PENDIENTE foto 7] horchata-jamaica-wisconsin-dells.webp
  'photo'     => 'FOTO 7 · Horchata y jamaica grandes',
  'photo_src' => array('media' => 'stock-horchata-jamaica', 'alt' => 'Two jars of horchata with cinnamon sticks', 'stock' => true),
  'photo_alt' => 'Large horchata and jamaica aguas frescas next to tacos at Tacos El Güero',
));
?>

<section class="mx-auto max-w-[1080px] px-5 py-16 lg:px-10 lg:py-[90px]" aria-labelledby="drinks-title">
  <h2 id="drinks-title" class="t-display mb-8 text-center text-[48px] text-salsa lg:text-[68px]">Drinks</h2>
  <?php teg_menu_list($drinks); ?>
  <p class="mt-6 text-[13px] text-[#6b6356]"><?php echo esc_html(teg_price_note()); ?></p>
</section>

<?php if (teg_is_confirmed('alcohol')) : ?>
  <section class="bg-comal text-masa" aria-labelledby="micheladas-title">
    <div class="mx-auto max-w-[900px] px-5 py-16 text-center lg:py-[90px]">
      <h2 id="micheladas-title" class="t-display text-[48px] text-maiz lg:text-[68px]">Micheladas &amp; Margaritas</h2>
      <p class="mt-4 text-lg">A cold michelada with your tacos is the whole point of vacation. Ask at the counter. Must be 21+.</p>
    </div>
  </section>
<?php else : ?>
  <!-- TODO: [CONFIRMAR licencia] Micheladas & Margaritas: el bloque aparece al activar confirmed.alcohol. -->
<?php endif; ?>

<!-- Links internos (BRIEF 11.1) -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano">
  <div class="mx-auto flex max-w-(--teg-container) flex-col justify-center gap-3.5 px-5 py-12 sm:flex-row lg:px-10">
    <a class="btn btn-salsa" href="<?php echo esc_url(teg_link('order', 'drinks_page')); ?>"<?php echo teg_track_attrs('order_click', 'drinks_page'); ?>>Order Ahead <?php echo teg_flor(); ?></a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/visit/')); ?>">Get Directions</a>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php get_footer();
