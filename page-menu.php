<?php
/**
 * Menu — /menu/ (BRIEF 4.2). Todo sale de data/menu.json.
 * Menú en HTML (no PDF ni imagen) para que Google y las IA lo puedan leer.
 */

get_header();

$menu       = teg_menu();
$categories = array();
foreach ($menu['categories'] ?? array() as $category) {
  $categories[$category['id']] = $category;
}
$price_note = teg_price_note();

// Chips fijos (BRIEF 4.2). "Quesadillas & More" agrupa Quesadillas y Appetizers & Fries.
$chips = array(
  'tacos'       => 'Tacos',
  'quesabirria' => 'Quesabirria',
  'burritos'    => 'Burritos',
  'quesadillas' => 'Quesadillas & More',
  'sides'       => 'Sides',
  'drinks'      => 'Drinks',
  'desserts'    => 'Desserts',
);

/** Encabezado de sección + nota de precios. */
function teg_menu_section_open($id, $title, $extra = '') {
  ?>
  <section id="<?php echo esc_attr($id); ?>" class="scroll-mt-[calc(var(--teg-admin-bar)+160px)] py-12 lg:scroll-mt-[calc(var(--teg-admin-bar)+170px)] lg:py-16" aria-labelledby="<?php echo esc_attr($id); ?>-title" data-spy-section>
    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
      <h2 id="<?php echo esc_attr($id); ?>-title" class="t-display text-[48px] text-salsa lg:text-[68px]"><?php echo esc_html($title); ?></h2>
      <?php echo $extra; // phpcs:ignore -- HTML armado en la plantilla ?>
    </div>
  <?php
}

function teg_menu_section_close($note) {
  ?>
    <p class="mt-6 text-[13px] text-[#6b6356]"><?php echo esc_html($note); ?></p>
  </section>
  <?php
}
?>

<?php
get_template_part('template-parts/page-hero', null, array(
  'title' => 'The Menu',
  'crumb' => 'Menu',
  'intro' => "Every taco is served on a homemade corn tortilla with cilantro and onion. Pick your cut, pick how many, and we'll take it from there.",
));
?>

<!-- Chips fijos de categorías -->
<nav aria-label="Menu categories" class="sticky top-[calc(var(--teg-admin-bar)+64px)] z-30 -mt-[26px] border-b-2 border-comal/10 bg-masa/95 pt-[26px] backdrop-blur lg:top-[calc(var(--teg-admin-bar)+72px)]" data-scrollspy>
  <ul class="mx-auto flex max-w-(--teg-container) gap-2 overflow-x-auto px-5 py-3 [scrollbar-width:none] lg:justify-center lg:px-10">
    <?php foreach ($chips as $id => $label) : ?>
      <li class="shrink-0">
        <a href="#<?php echo esc_attr($id); ?>" class="block rounded-full border-2 border-comal bg-white px-4 py-1.5 font-display text-base font-bold uppercase tracking-[0.06em] transition-colors hover:bg-maiz data-[active=true]:border-serrano data-[active=true]:bg-serrano data-[active=true]:text-masa">
          <?php echo esc_html($label); ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>

<div class="mx-auto max-w-(--teg-container) px-5 lg:px-10">

  <?php
  /* ---------- Tacos ---------- */
  $tacos   = $categories['tacos'];
  $builder = $tacos['builder'];
  teg_menu_section_open(
    'tacos',
    'Tacos',
    '<a class="btn btn-line btn-sm text-serrano" href="' . esc_url(home_url('/tacos/')) . '">Meet the Cuts</a>'
  );
  ?>
  <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
    <?php teg_menu_card(teg_item('taco-1')); ?>
    <?php teg_menu_card(teg_item('taco-dinner')); ?>

    <!-- Órdenes de 2 a 10: selector "How many?" (React: TacoBuilder) -->
    <article class="flex flex-col rounded-card border-2 border-comal bg-white p-6 shadow-[6px_6px_0_var(--color-comal)] md:col-span-2 lg:col-span-1">
      <?php $taco_3 = teg_item('taco-3'); /* El selector empieza en 3 */ ?>
      <?php if (!empty($taco_3['image'])) : ?>
        <img id="teg-taco-photo" class="-mx-6 -mt-6 mb-5 aspect-[4/3] w-[calc(100%+3rem)] max-w-none rounded-t-[calc(var(--radius-card)-2px)] border-b-2 border-comal object-cover object-[50%_62%] md:hidden lg:block" src="<?php echo esc_url(teg_img($taco_3['image'])); ?>" alt="<?php echo esc_attr($taco_3['alt'] ?? $taco_3['name']); ?>" width="540" height="720" loading="lazy" decoding="async">
      <?php endif; ?>
      <h3 class="pt-1 font-display text-[26px] font-extrabold uppercase leading-none text-serrano"><?php echo esc_html($builder['name']); ?></h3>
      <p class="mt-2 text-[15.5px] text-tinta"><?php echo esc_html($builder['description']); ?></p>
      <div id="teg-taco-builder" data-location="menu_item" data-button="Add on Toast" data-compact="true" data-photo="#teg-taco-photo" class="mt-auto pt-5">
        <a class="btn btn-salsa btn-sm" href="<?php echo esc_url(teg_link('order', 'menu_item')); ?>"<?php echo teg_track_attrs('order_click', 'menu_item'); ?>>Add on Toast</a>
      </div>
    </article>
  </div>
  <?php teg_menu_section_close($price_note); ?>

  <?php
  /* ---------- Secciones con tarjetas ---------- */
  foreach (array('quesabirria', 'burritos', 'quesadillas', 'appetizers') as $id) :
    $category = $categories[$id];
    $carousel = count($category['items']) > 3;
    teg_menu_section_open($id, $category['name'], $carousel ? teg_carousel_controls($id, $category['name']) : '');
    teg_menu_cards($category['items'], $id, $category['name']);
    teg_menu_section_close($price_note);
    ?>
  <?php endforeach; ?>

  <?php
  /* ---------- Listas simples ---------- */
  foreach (array('sides', 'drinks', 'desserts') as $id) :
    $category = $categories[$id];
    teg_menu_section_open($id, $category['name']);
    if (!empty($category['_todo'])) {
      echo '<!-- TODO: ' . esc_html($category['_todo']) . ' -->';
    }
    if ($id === 'drinks' && !teg_is_confirmed('alcohol')) {
      echo '<!-- TODO: [CONFIRMAR licencia] Micheladas & Margaritas: no se muestran hasta confirmar. -->';
    }
    teg_menu_list($category['items']);
    teg_menu_section_close($price_note);
  endforeach;
  ?>
</div>

<!-- CTA final -->
<section class="print-green bg-serrano text-masa">
  <div class="mx-auto flex max-w-(--teg-container) flex-col items-center gap-6 px-5 py-14 text-center lg:flex-row lg:justify-between lg:px-10 lg:text-left">
    <h2 class="t-display text-[40px] lg:text-[56px]">Ready? <span class="text-maiz">Order ahead and skip the line.</span></h2>
    <a class="btn btn-salsa shrink-0" href="<?php echo esc_url(teg_link('order', 'menu_bottom')); ?>"<?php echo teg_track_attrs('order_click', 'menu_bottom'); ?>>
      Order Ahead <?php echo teg_flor(); ?>
    </a>
  </div>
</section>

<?php
teg_menu_schema();
get_footer();
