<?php
/**
 * Quesabirria — /quesabirria/ (BRIEF 4.4). El ítem más fotografiado; SEO birria.
 */

get_header();

$order_url = teg_item_link('quesabirria-consome', 'quesabirria_page');
$order_btn = function ($classes = 'btn btn-salsa') use ($order_url) {
  return '<a class="' . esc_attr($classes) . '" href="' . esc_url($order_url) . '"'
    . teg_track_attrs('order_click', 'quesabirria_page', 'Quesabirria con Consomé') . '>Order quesabirria ' . teg_flor() . '</a>';
};

get_template_part('template-parts/page-hero', null, array(
  'title'   => 'Quesabirria in Wisconsin Dells',
  'crumb'   => 'Quesabirria',
  'intro'   => 'Tacos El Güero makes quesabirria tacos with slow-braised beef birria and melted cheese, crisped on the griddle and served with a cup of consomé for dipping. Find us at 231 Broadway.',
  'actions' => $order_btn('btn btn-masa'),
));
?>

<!-- ============ VIDEO / FOTO + HOW TO EAT IT ============ -->
<div class="papel" aria-hidden="true"></div>
<section class="bg-comal text-masa" aria-labelledby="how-title">
  <div class="mx-auto grid max-w-(--teg-container) items-center gap-12 px-5 py-16 lg:grid-cols-[minmax(0,520px)_1fr] lg:gap-20 lg:px-10 lg:py-[100px]">
    <?php
    // TODO: [PENDIENTE video 11 / foto 1] quesabirria-dip.mp4 (vertical, 10–15 s) o la foto del queso estirándose.
    // El video no hace autoplay en móvil (BRIEF 11.2): usar poster + controles.
    // Alt: "Quesabirria taco being dipped in birria consomé with melted cheese stretching, Tacos El Güero Wisconsin Dells"
    teg_photo_placeholder('VIDEO 11 · El queso estirándose al sacar el taco del consomé (vertical)', 'order-2 mx-auto h-[380px] w-full max-w-[340px] rounded-t-[300px] rounded-b-[20px] border-4 border-salsa lg:order-1 lg:h-[660px] lg:max-w-none', true, array('video' => 'quesabirria-dip.mp4', 'poster' => 'stock/quesabirria-dip-poster.webp', 'alt' => 'Crispy birria taco dipped in consomé, dripping as it is lifted', 'stock' => true));
    ?>
    <div class="order-1 lg:order-2">
      <p class="eyebrow text-rosa">The one everybody films</p>
      <h2 id="how-title" class="t-display mt-3 text-[46px] text-maiz lg:text-[68px]">How to eat it <span class="block text-masa">(yes, there's a right way)</span></h2>
      <ol class="mt-8 space-y-6">
        <?php
        $steps = array(
          'Pick it up. Dip it in the consomé. Bite. Repeat.',
          'Squeeze a little lime on top.',
          "When the tacos are gone, drink the consomé. Nobody's judging.",
        );
        foreach ($steps as $i => $step) : ?>
          <li class="flex items-start gap-4">
            <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-salsa font-display text-2xl font-extrabold text-white"><?php echo $i + 1; ?></span>
            <p class="pt-1.5 text-xl"><?php echo esc_html($step); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
<div class="papel" aria-hidden="true"></div>

<!-- ============ THREE WAYS ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[100px]" aria-labelledby="ways-title">
  <h2 id="ways-title" class="t-display text-center text-[44px] text-serrano lg:text-[68px]">Three ways to get your birria</h2>
  <ul class="mt-12 grid gap-7 lg:grid-cols-3">
    <?php
    // Descripciones propias de esta página (BRIEF 4.4); las de 4.2 viven en menu.json.
    $ways = array(
      array('quesabirria-consome', 'Three tacos, one cup of consomé. The classic.', 'ilustraciones/quesabirria.webp'),
      array('pizza-birria', 'Birria and cheese in a pizza-size tortilla. Built for sharing (and for the camera).', 'ilustraciones/quesadilla.webp'),
      array('quesabirria-side', 'One taco on the side of anything else.', 'ilustraciones/taco.webp'),
    );
    // TODO: [PENDIENTE foto 4] pizza-birria-wisconsin-dells.webp; mientras, ilustraciones oficiales de producto.
    foreach ($ways as $i => $way) :
      $item = teg_item($way[0]); ?>
      <li class="sticker-tilt flex flex-col rounded-card border-2 border-comal bg-white p-7 shadow-[8px_8px_0_var(--color-comal)] <?php echo $i === 1 ? 'lg:-translate-y-4 lg:rotate-1' : '-rotate-1'; ?>">
        <img class="mx-auto h-[110px] w-auto" src="<?php echo esc_url(teg_img($way[2])); ?>" alt="" loading="lazy">
        <div class="mt-5 flex items-start justify-between gap-4">
          <h3 class="font-display text-[30px] font-extrabold uppercase leading-none text-serrano"><?php echo esc_html($item['name']); ?></h3>
          <span class="flex size-[78px] shrink-0 items-center justify-center rounded-full border-2 border-comal bg-maiz font-display text-[23px] font-extrabold"><?php echo esc_html($item['price']); ?></span>
        </div>
        <p class="mt-3 text-[16px] text-tinta"><?php echo esc_html($way[1]); ?></p>
        <div class="mt-auto pt-6">
          <a class="btn btn-salsa btn-sm" href="<?php echo esc_url(teg_item_link($way[0], 'quesabirria_page')); ?>"<?php echo teg_track_attrs('order_click', 'quesabirria_page', $item['name']); ?>>Order this <?php echo teg_flor(); ?></a>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- ============ WHAT IS BIRRIA? ============ -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano text-masa" aria-labelledby="birria-title">
  <div class="mx-auto grid max-w-(--teg-container) items-center gap-10 px-5 py-16 lg:grid-cols-[1fr_auto] lg:gap-20 lg:px-10 lg:py-[90px]">
    <div>
      <h2 id="birria-title" class="t-display text-[52px] text-maiz lg:text-[76px]">What is birria?</h2>
      <!-- TODO: [CONFIRMAR receta: res, chiles, tiempo] -->
      <p class="mt-5 max-w-[640px] text-[19px]">Birria is beef slow-braised with dried chiles and spices until it pulls apart. The braising liquid becomes the consomé. Put the beef and cheese in a tortilla, crisp it up, and you've got quesabirria.</p>
      <div class="mt-8"><?php echo $order_btn(); ?></div>
    </div>
    <img class="mx-auto h-[200px] w-auto rotate-6 drop-shadow-[6px_8px_0_rgba(0,0,0,0.3)] lg:h-[260px]" src="<?php echo esc_url(teg_img('ilustraciones/consome.webp')); ?>" alt="" loading="lazy">
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php
/*
 * FAQ (BRIEF 4.4). El brief trae las preguntas; las respuestas salen de copy aprobado
 * ("What is birria?" de esta página, 4.11 y el precio del Consomé Side de menu.json).
 * TODO: [revisar con 828] la redacción de estas respuestas.
 * TODO: [CONFIRMAR] "Is quesabirria spicy?": no se publica sin respuesta del cliente.
 */
$faqs = array_merge(
  array_values(teg_faqs_pick(array('quesabirria'))),
  array(
    array(
      'q' => "What's the difference between birria and quesabirria?",
      'a' => "Birria is beef slow-braised with dried chiles and spices until it pulls apart. Put the beef and cheese in a tortilla, crisp it up, and you've got quesabirria.",
    ),
    array(
      'q' => 'Can I get extra consomé?',
      'a' => 'Yes. Add a Consomé Side for ' . teg_price('consome-side') . '.',
    ),
  )
);

get_template_part('template-parts/faq-list', null, array(
  'faqs'  => $faqs,
  'title' => 'Quick answers',
  'id'    => 'birria-faq',
));
?>

<!-- Links internos (BRIEF 11.1) -->
<div class="mx-auto -mt-6 flex max-w-(--teg-container) flex-col justify-center gap-3.5 px-5 pb-16 sm:flex-row lg:px-10">
  <a class="btn btn-line btn-sm text-serrano" href="<?php echo esc_url(home_url('/tacos/')); ?>">Meet the Cuts</a>
  <a class="btn btn-line btn-sm text-serrano" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
  <a class="btn btn-line btn-sm text-serrano" href="<?php echo esc_url(home_url('/visit/')); ?>">Get Directions</a>
</div>

<?php get_footer();
