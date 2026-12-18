<?php
/**
 * Tacos — /tacos/ (BRIEF 4.3). Los 10 cortes + tortillas hechas en casa.
 */

get_header();

$taco_price = teg_price('taco-1');
$cuts       = teg_cuts();

get_template_part('template-parts/page-hero', null, array(
  'title'      => 'Tacos in Wisconsin Dells, the way a real taquería does them',
  'crumb'      => 'Tacos',
  'long_title' => true,
  // La primera frase contesta la búsqueda (BRIEF 11.5).
  'intro'      => 'Tacos El Güero serves ten traditional taco cuts on homemade corn tortillas, made fresh every day at 231 Broadway in downtown Wisconsin Dells. Every taco is ' . $taco_price . ' and comes with cilantro and onion.',
  // TODO: [PENDIENTE foto 3] street-tacos-wisconsin-dells.webp
  'photo'      => 'FOTO 3 · Tres tacos de cortes distintos con limón y cebollitas',
  'photo_src' => array('media' => 'stock-street-tacos', 'alt' => 'Street tacos with cilantro, onion and lime on a plate', 'stock' => true),
  'photo_alt'  => 'Three street tacos on homemade corn tortillas with cilantro and onion at Tacos El Güero, Wisconsin Dells',
  'actions'    => '<a class="btn btn-masa" href="' . esc_url(teg_link('order', 'tacos_page')) . '"' . teg_track_attrs('order_click', 'tacos_page') . '>Order your tacos ' . teg_flor() . '</a>'
    . '<a class="btn btn-serrano" href="' . esc_url(home_url('/menu/')) . '">See the full menu</a>',
));
?>

<!-- ============ PICK YOUR CUT ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[90px]" aria-labelledby="cuts-title">
  <div class="mb-10 text-center">
    <p class="eyebrow text-salsa-deep">Every cut. No shortcuts.</p>
    <h2 id="cuts-title" class="t-display mt-2 text-[48px] text-serrano lg:text-[72px]">Pick your cut</h2>
  </div>

  <!-- TODO: [CONFIRMAR cada corte con el cliente: cuáles hay todos los días, de qué animal son las tripas y si alguno cuesta más]. Si uno no existe, quitarlo de data/menu.json. -->
  <!-- TODO: [PENDIENTE foto 5] taco-{corte}-wisconsin-dells.webp para cada corte; mientras, va la ilustración del manual. -->
  <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
    <?php
    $tilts = array('-rotate-1', 'rotate-1', '-rotate-[0.5deg]', 'rotate-[1.5deg]', '-rotate-[1.5deg]');
    foreach ($cuts as $i => $cut) : ?>
      <li id="<?php echo esc_attr($cut['id']); ?>" class="sticker-tilt flex items-center gap-4 rounded-card border-2 border-comal bg-white p-4 shadow-[6px_6px_0_var(--color-comal)] sm:flex-col sm:items-stretch sm:gap-0 sm:p-5 <?php echo esc_attr($tilts[$i % 5]); ?>">
        <div class="flex size-[76px] shrink-0 items-center justify-center rounded-full bg-masa sm:mx-auto sm:size-[120px]">
          <img class="h-[52px] w-auto sm:h-[84px] <?php echo $i % 2 ? '-scale-x-100' : ''; ?>" src="<?php echo esc_url(teg_img('ilustraciones/taco.webp')); ?>" alt="" width="640" height="488" loading="lazy">
        </div>
        <div>
        <h3 class="font-display text-[26px] sm:mt-4 sm:text-center sm:text-[30px] font-extrabold uppercase leading-none text-serrano"><?php echo esc_html($cut['name']); ?></h3>
        <p class="mt-1 text-[15px] leading-snug text-tinta sm:mt-2 sm:text-center"><?php echo esc_html($cut['description']); ?></p>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- ============ FIRST TIME? ============ -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano text-masa" aria-labelledby="howto-title">
  <div class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[90px]">
    <h2 id="howto-title" class="t-display text-center text-[44px] lg:text-[68px]">First time? <span class="text-maiz">Here's how to order.</span></h2>
    <ol class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
      <?php
      $steps = array(
        array('Pick how many.', 'One taco or ten, same price each.'),
        array('Mix your cuts.', 'Two asada, one lengua, one pastor. Your call.'),
        array('Add a side.', 'Grilled cebollitas, jalapeños or an extra stack of tortillas.'),
        array('Dip it.', 'Add a cup of consomé for ' . teg_price('consome-side') . ". You won't regret it."),
      );
      foreach ($steps as $i => $step) : ?>
        <li class="text-center lg:text-left">
          <span class="inline-flex size-14 items-center justify-center rounded-full border-[3px] border-comal bg-maiz font-display text-3xl font-extrabold text-comal shadow-[4px_4px_0_var(--color-comal)]"><?php echo $i + 1; ?></span>
          <h3 class="mt-4 font-display text-[30px] font-extrabold uppercase leading-none"><?php echo esc_html($step[0]); ?></h3>
          <p class="mt-2 text-[16px] opacity-90"><?php echo esc_html($step[1]); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<!-- ============ IT STARTS WITH THE TORTILLA ============ -->
<section class="mx-auto grid max-w-(--teg-container) items-center gap-10 px-5 py-16 lg:grid-cols-2 lg:gap-16 lg:px-10 lg:py-[100px]" aria-labelledby="tortilla-title">
  <?php
  // TODO: [PENDIENTE foto 2] homemade-corn-tortillas-tacos-el-guero.webp (tortilla en la prensa / comal).
  teg_photo_placeholder('FOTO 2 · Tortillas en la prensa y el comal', 'aspect-[4/3] rounded-card', false, array('media' => 'stock-tortilla-press', 'alt' => 'Hands pressing a corn tortilla by hand', 'stock' => true));
  ?>
  <div>
    <h2 id="tortilla-title" class="t-display text-[52px] text-serrano lg:text-[76px]">It starts with <span class="text-salsa">the tortilla</span></h2>
    <p class="mt-5 text-[19px]">A taco is only as good as what holds it. Ours are homemade corn tortillas, made fresh every day on Broadway. Want more? Get four to go for <?php echo esc_html(teg_price('homemade-tortillas')); ?>.</p>
  </div>
</section>

<!-- ============ THE LOCALS ALREADY KNOW ============ -->
<div class="papel" aria-hidden="true"></div>
<section class="bg-comal text-masa" aria-labelledby="locals-title">
  <div class="mx-auto max-w-[900px] px-5 py-16 text-center lg:py-[90px]">
    <p class="eyebrow text-rosa">Cabeza · Buche · Tripas · Lengua</p>
    <h2 id="locals-title" class="t-display mt-3 text-[48px] text-maiz lg:text-[72px]">The locals already know</h2>
    <!-- TODO: [CONFIRMAR "every day"] -->
    <p class="mx-auto mt-5 max-w-[680px] text-[19px]">Cabeza, buche, tripas and lengua aren't on most menus in town. They're on ours, every day. If you grew up with these, welcome. If you didn't, now's the time.</p>
  </div>
</section>
<div class="papel" aria-hidden="true"></div>

<!-- ============ CTA ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 pt-16 text-center lg:px-10 lg:pt-[90px]">
  <div class="flex flex-col justify-center gap-3.5 sm:flex-row">
    <a class="btn btn-salsa" href="<?php echo esc_url(teg_link('order', 'tacos_page')); ?>"<?php echo teg_track_attrs('order_click', 'tacos_page'); ?>>Order your tacos <?php echo teg_flor(); ?></a>
    <a class="btn btn-line text-serrano" href="<?php echo esc_url(home_url('/menu/')); ?>">See the full menu</a>
  </div>
</section>

<?php
/*
 * FAQ de la página (BRIEF 4.3). El brief trae solo las preguntas: las respuestas
 * se arman con copy ya aprobado (precio de 4.11 y descripciones de los cortes de 4.3).
 * TODO: [revisar con 828] que estas respuestas queden así.
 * TODO: [CONFIRMAR] "Are the tortillas gluten-free?": solo va si el cliente confirma
 * que la masa es 100% maíz y no hay contaminación cruzada.
 */
$cut_desc = array();
foreach ($cuts as $cut) {
  $cut_desc[$cut['id']] = $cut['description'];
}
$faqs = array(
  array('q' => 'How much are tacos at Tacos El Güero?', 'a' => $taco_price . ' each, any cut.'),
);
if (isset($cut_desc['suadero'])) {
  $faqs[] = array('q' => 'What is suadero?', 'a' => $cut_desc['suadero']);
}
if (isset($cut_desc['cabeza'], $cut_desc['lengua'])) {
  $faqs[] = array(
    'q' => "What's the difference between cabeza and lengua?",
    'a' => 'Cabeza: ' . $cut_desc['cabeza'] . ' Lengua: ' . $cut_desc['lengua'],
  );
}

get_template_part('template-parts/faq-list', null, array(
  'faqs'  => $faqs,
  'title' => 'Quick answers',
  'id'    => 'tacos-faq',
));

get_footer();
