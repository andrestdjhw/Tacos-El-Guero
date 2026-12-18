<?php
/**
 * Home (BRIEF 4.1). Hero opción A · Plato (mockup-home-v3a).
 */

get_header();

$taco_price = teg_price('taco-1');
$cuts       = teg_cuts();
$home_faqs  = teg_faqs_pick(array('order', 'tortillas', 'price', 'kids'));
?>

<!-- ============ HERO A · PLATO ============ -->
<section class="dots-bg relative -mt-[26px] overflow-hidden bg-salsa pt-[26px] text-white" data-home-hero>
  <div class="relative mx-auto grid max-w-(--teg-container) items-center gap-5 px-5 pt-8 lg:min-h-[660px] lg:grid-cols-[1.05fr_1fr] lg:px-10 lg:pt-0">
    <div class="relative z-10">
      <p class="eyebrow text-maiz" data-intro style="--i:0">231 Broadway · Wisconsin Dells</p>
      <h1 data-intro style="--i:1" class="t-display mb-5 mt-3.5 text-[62px] text-masa sm:text-[84px] xl:text-[118px]">
        Homemade tortillas. <span class="block text-maiz">Real tacos.</span>
      </h1>
      <p class="max-w-[500px] text-[17px] lg:text-xl" data-intro style="--i:2">Homemade corn tortillas, made fresh every day. Ten traditional cuts, from asada to lengua. Quesabirria with consomé for dipping.</p>
      <div class="mt-8 flex flex-col gap-3.5 sm:flex-row" data-intro style="--i:3">
        <a class="btn btn-masa" href="<?php echo esc_url(teg_link('order', 'home_hero')); ?>"<?php echo teg_track_attrs('order_click', 'home_hero'); ?>>
          Order Ahead <?php echo teg_flor(); ?>
        </a>
        <a class="btn btn-serrano" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
      </div>
    </div>

    <div data-intro style="--i:2" class="relative mx-auto my-8 size-[330px] sm:size-[440px] lg:my-0 lg:-mb-[120px] lg:-mr-[60px] lg:ml-auto lg:size-[600px] lg:self-end">
      <div data-plate class="absolute inset-0 overflow-hidden rounded-full border-[12px] border-masa shadow-[0_0_0_6px_var(--color-comal),14px_18px_0_6px_rgba(26,25,25,0.35)] lg:border-[16px]">
        <?php
        // TODO: [PENDIENTE foto 1b] tacos-plate-top-view-wisconsin-dells.webp (cenital, recorte circular).
        // Alt: "Quesabirria tacos with melted cheese and a cup of birria consomé at Tacos El Güero in Wisconsin Dells"
        teg_photo_placeholder('FOTO 1b · Quesabirria y tacos desde arriba, en plato', 'size-full rounded-full', true, array(
          'media'    => 'stock-quesabirria-plate-top-view',
          'src'      => 'menu/taco-dinner-wisconsin-dells.webp', // respaldo: foto real de Toast
          'alt'      => 'Crispy birria tacos with salsa and consomé on a plate, seen from above',
          'stock'    => true,
          'position' => '40% 50%',
          'sizes'    => '(min-width: 1024px) 900px, 660px',
          'eager'    => true,
        ));
        ?>
      </div>
      <img class="absolute -left-5 top-[60px] w-[90px] -rotate-[14deg] drop-shadow-[4px_5px_0_rgba(26,25,25,0.35)] lg:-left-[70px] lg:w-[150px]" src="<?php echo esc_url(teg_img('ilustraciones/lime-chile.webp')); ?>" alt="" width="640" height="596">
      <img class="absolute -top-[30px] right-0 w-[80px] rotate-12 drop-shadow-[4px_5px_0_rgba(26,25,25,0.35)] lg:right-10 lg:w-[130px]" src="<?php echo esc_url(teg_img('ilustraciones/consome.webp')); ?>" alt="" width="640" height="465">
      <img class="absolute -left-10 bottom-[170px] hidden w-[140px] rotate-[8deg] drop-shadow-[4px_5px_0_rgba(26,25,25,0.35)] lg:block" src="<?php echo esc_url(teg_img('ilustraciones/molcajete.webp')); ?>" alt="" width="640" height="585">
      <div class="price-sticker absolute -left-2.5 bottom-10 size-[104px] lg:bottom-[150px] lg:left-[60px] lg:size-[170px]">
        <span class="font-display text-xs font-bold tracking-[0.12em] lg:text-[17px]">TACOS</span>
        <span class="font-display text-[34px] font-extrabold leading-[0.85] lg:text-[58px]"><?php echo esc_html($taco_price); ?></span>
        <span class="font-display text-xs font-bold tracking-[0.12em] lg:text-[17px]">EACH</span>
      </div>
    </div>
  </div>
</section>

<!-- ============ PLACA DE CONFIANZA ============ -->
<div data-m-stagger class="relative z-10 mx-4 -mt-[30px] grid grid-cols-2 rounded-2xl border-[3px] border-comal bg-masa shadow-sticker lg:mx-auto lg:mt-10 lg:max-w-[1100px] lg:grid-cols-4">
  <?php
  $trust = array(
    array('Homemade tortillas', 'Made fresh in our kitchen, every day.'),
    array('Every cut', 'From asada to lengua. No shortcuts.'),
    // TODO: [CONFIRMAR referencia "Steps from the river walk and the shops."]; mientras, va el texto de respaldo del brief.
    array('On Broadway', 'Right in downtown Wisconsin Dells.'),
    array('Order ahead', 'Skip the line with pickup on Toast.'),
  );
  foreach ($trust as $i => $row) :
    $border = $i < 2 ? 'border-b-2 lg:border-b-0' : '';
    $border .= $i < 3 ? ' lg:border-r-2' : '';
    ?>
    <div class="<?php echo esc_attr($border); ?> border-dashed border-comal/35 px-2.5 py-4 text-center lg:px-5 lg:py-6">
      <h2 class="font-display text-[19px] font-extrabold uppercase leading-none text-salsa-deep lg:text-[25px]"><?php echo esc_html($row[0]); ?></h2>
      <p class="mt-1.5 text-[13px] leading-snug lg:text-[14.5px]"><?php echo esc_html($row[1]); ?></p>
    </div>
  <?php endforeach; ?>
</div>

<!-- ============ RESEÑAS (tickets) ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[90px]" aria-labelledby="reviews-title">
  <div class="mb-11 text-center">
    <p class="eyebrow text-salsa-deep">Real reviews from Google</p>
    <h2 id="reviews-title" class="t-display mt-2 text-[40px] text-serrano lg:text-[64px]">The locals already know.<br>Now you do too.</h2>
  </div>

  <?php if (teg('reviews_shortcode')) : ?>
    <div class="teg-reviews"><?php echo do_shortcode(teg('reviews_shortcode')); ?></div>
  <?php else : ?>
    <!-- TODO: [PENDIENTE] widget de Trustindex conectado al GBP, con estilo de ticket (sin calificación escrita a mano). -->
    <?php if (teg_can_see_notes()) : ?>
      <div class="flex flex-col items-center gap-8 lg:flex-row lg:items-start lg:justify-center">
        <?php foreach (array('-rotate-[2.5deg]', 'rotate-[1.5deg] lg:mt-8', '-rotate-1') as $tilt) : ?>
          <div class="ticket-edge w-full max-w-[330px] bg-white px-6 pb-8 pt-6 font-mono text-[15px] shadow-[0_10px_24px_rgba(0,0,0,0.12)] <?php echo esc_attr($tilt); ?>">
            <div class="mb-3 border-b-[1.5px] border-dashed border-[#999] pb-2.5 text-center font-bold">TACOS EL GÜERO<br>231 BROADWAY</div>
            <p>[Reseña real de Google, palabra por palabra · solo visible para editores]</p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>

  <?php if (teg('links.review')) : ?>
    <div class="mt-12 text-center">
      <a class="btn btn-salsa" href="<?php echo esc_url(teg('links.review')); ?>"<?php echo teg_track_attrs('review_click', 'home_reviews'); ?>>Leave a review</a>
    </div>
  <?php else : ?>
    <!-- TODO: [PENDIENTE link directo de reseña del GBP] para mostrar el botón "Leave a review". -->
  <?php endif; ?>
</section>

<!-- ============ PICK YOUR TACO (menú impreso) ============ -->
<section class="print-green print-light bg-serrano py-12 lg:pb-[100px] lg:pt-[90px]" aria-labelledby="pick-title">
  <div class="relative mx-3 max-w-[1080px] rounded-md border-[3px] border-salsa bg-masa px-5 pb-8 pt-10 shadow-[0_18px_0_rgba(0,0,0,0.25)] outline-[10px] -outline-offset-[16px] outline-masa lg:mx-auto lg:px-16 lg:pb-12 lg:pt-14 lg:-outline-offset-[26px]">
    <div class="mb-8 text-center">
      <p class="eyebrow text-serrano">Every cut. No shortcuts.</p>
      <h2 id="pick-title" class="t-display my-1.5 text-[52px] text-salsa lg:text-[84px]">Pick your taco</h2>
      <p class="font-display text-lg font-bold uppercase tracking-[0.05em] lg:text-2xl">On a homemade corn tortilla · cilantro &amp; onion · <?php echo esc_html($taco_price); ?> each</p>
    </div>

    <!-- TODO: [CONFIRMAR cada corte con el cliente]; si uno no existe, quitarlo de data/menu.json. -->
    <ul class="grid gap-x-16 gap-y-1.5 lg:grid-flow-col lg:grid-cols-2 lg:grid-rows-5">
      <?php foreach ($cuts as $cut) : ?>
        <li class="py-3">
          <div class="flex items-baseline gap-2.5">
            <h3 class="font-display text-[23px] font-extrabold uppercase text-serrano lg:text-[28px]"><?php echo esc_html($cut['name']); ?></h3>
            <span class="leader" aria-hidden="true"></span>
            <span class="font-display text-2xl font-bold"><span class="sr-only">$</span><?php echo esc_html(teg_price_number('taco-1')); ?></span>
          </div>
          <p class="mt-0.5 text-[15px] text-tinta"><?php echo esc_html($cut['description']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>

    <!-- Selector "How many?" (React: src/components/TacoBuilder.js) -->
    <div id="teg-taco-builder" data-location="home_taco_builder" class="mt-10 border-t-[3px] border-comal pt-8">
      <a class="btn btn-salsa" href="<?php echo esc_url(teg_link('order', 'home_taco_builder')); ?>"<?php echo teg_track_attrs('order_click', 'home_taco_builder'); ?>>Order these</a>
    </div>

    <div class="mt-6 flex flex-col gap-1.5 text-center text-sm text-[#6b6356] lg:flex-row lg:justify-between lg:text-left">
      <span>Mix and match your cuts. Add a cup of consomé for <?php echo esc_html(teg_price('consome-side')); ?>.</span>
      <a class="font-semibold text-salsa-deep hover:underline" href="<?php echo esc_url(home_url('/menu/')); ?>">Full menu: burritos, sopes, mulitas &amp; more →</a>
    </div>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<!-- ============ HOMEMADE, EVERY DAY ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[100px]" aria-labelledby="tortilla-title">
  <div class="mb-11 grid items-end gap-4 lg:grid-cols-2 lg:gap-[60px]">
    <h2 id="tortilla-title" class="t-display text-[56px] text-serrano lg:text-[80px]">Homemade tortillas.<br><span class="text-salsa">Every single day.</span></h2>
    <p class="text-[19px]">Everyone says "authentic." We'd rather show you. Every corn tortilla at Tacos El Güero is homemade, made fresh every day in our kitchen on Broadway. It's the first thing you'll taste and the reason people come back.</p>
  </div>
  <!-- TODO: [CONFIRMAR proceso de la tortilla: masa de nixtamal o harina, si se hace en el local todos los días] -->
  <ol class="grid gap-5 lg:grid-cols-[1.3fr_1fr_1fr]">
    <?php
    $steps = array(
      // Videos de stock (Envato), 4 s en bucle; el póster es su primer cuadro.
      array('The masa', 'Fresh corn masa, every morning.', 'FOTO 2a · La masa', 'tortilla-masa', 'Hands kneading dough in a bowl'),
      array('Pressed in our kitchen', 'Fresh, every day.', 'FOTO 2b · Manos y prensa', 'tortilla-press', 'Hand pressing dough flat on a clay comal'),
      array('Off the comal', 'Straight to your taco.', 'FOTO 2c · Tortillas en el comal', 'tortilla-comal', 'Corn tortillas cooking on a flat griddle'),
    );
    foreach ($steps as $i => $step) : ?>
      <li>
        <?php teg_photo_placeholder($step[2], 'h-[230px] rounded-card lg:h-[360px]', false, array('video' => $step[3] . '.mp4', 'poster' => 'stock/' . $step[3] . '-poster.webp', 'alt' => $step[4], 'stock' => true)); ?>
        <h3 class="mt-4 flex items-center gap-3 font-display text-[28px] font-extrabold uppercase">
          <span class="inline-flex size-[38px] items-center justify-center rounded-full border-2 border-comal bg-maiz text-xl"><?php echo $i + 1; ?></span>
          <?php echo esc_html($step[0]); ?>
        </h3>
        <p class="mt-1 text-[15.5px]"><?php echo esc_html($step[1]); ?></p>
      </li>
    <?php endforeach; ?>
  </ol>
</section>

<!-- ============ QUESABIRRIA ============ -->
<div class="papel" aria-hidden="true"></div>
<section class="bg-comal text-masa" aria-labelledby="birria-title">
  <div class="mx-auto grid max-w-(--teg-container) items-center gap-8 px-5 py-16 lg:grid-cols-[1fr_minmax(0,480px)_1fr] lg:px-10 lg:py-[100px]">
    <div>
      <p class="eyebrow text-rosa">The one everybody films</p>
      <h2 id="birria-title" class="t-display mb-5 mt-2.5 text-[56px] text-maiz lg:text-[80px]">Quesa&shy;birria</h2>
      <ol class="space-y-6">
        <?php
        $how = array(
          array('Dip it', 'Straight into the consomé.'),
          array('Squeeze the lime', 'A little goes a long way.'),
          array('Drink the consomé', "When the tacos are gone. Nobody's judging."),
        );
        foreach ($how as $i => $row) : ?>
          <li>
            <h3 class="flex items-center gap-3 font-display text-[30px] font-extrabold uppercase text-white">
              <span class="inline-flex size-10 items-center justify-center rounded-full bg-salsa text-[22px]"><?php echo $i + 1; ?></span>
              <?php echo esc_html($row[0]); ?>
            </h3>
            <p class="ml-[52px] text-base opacity-85"><?php echo esc_html($row[1]); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>

    <?php
    // TODO: [PENDIENTE foto 1 / video 11] vertical del queso estirándose.
    // Alt: "Quesabirria taco being dipped in birria consomé with melted cheese stretching"
    teg_photo_placeholder('FOTO 11 · Queso estirándose al sacar el taco del consomé (vertical)', 'h-[420px] rounded-t-[300px] rounded-b-[20px] border-4 border-salsa lg:h-[620px]', true, array(
      'video' => 'quesabirria-dip.mp4', 'poster' => 'stock/quesabirria-dip-poster.webp', 'alt' => 'Crispy birria taco dipped in consomé, dripping as it is lifted', 'stock' => true,
    ));
    ?>

    <div>
      <ul class="border-t-2 border-masa/25">
        <?php foreach (array('quesabirria-consome', 'pizza-birria', 'quesabirria-side') as $id) :
          $item = teg_item($id); ?>
          <li class="border-b-2 border-masa/25 py-4">
            <div class="flex justify-between gap-4 font-display text-[26px] font-extrabold uppercase leading-tight">
              <h3><?php echo esc_html($item['name']); ?></h3>
              <span class="text-maiz"><?php echo esc_html($item['price']); ?></span>
            </div>
            <p class="text-[14.5px] opacity-80"><?php echo esc_html($item['description']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
      <a class="btn btn-salsa mt-7" href="<?php echo esc_url(teg_item_link('quesabirria-consome', 'home_quesabirria')); ?>"<?php echo teg_track_attrs('order_click', 'home_quesabirria', 'Quesabirria con Consomé'); ?>>
        Order quesabirria <?php echo teg_flor(); ?>
      </a>
    </div>
  </div>
</section>
<div class="papel" aria-hidden="true"></div>

<!-- ============ NOT A TACO PERSON TODAY? ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 py-16 text-center lg:px-10 lg:py-[90px]" aria-labelledby="more-title">
  <h2 id="more-title" class="t-display text-[40px] text-serrano lg:text-[58px]">Not a taco person today?</h2>
  <p class="mb-10 mt-2">Same meats, more ways. Easy wins for the kids, too.</p>
  <ul class="grid grid-cols-2 gap-5 lg:grid-cols-5">
    <?php
    $more = array(
      array('quesadilla', 'Quesadilla', 'ilustraciones/quesadilla.webp', 'Cheese-only ' . teg_price('quesadilla-queso') . '. Kid-approved.', ''),
      array('burrito', 'Burrito', 'ilustraciones/burrito.webp', 'Or a bowl, no tortilla needed.', ''),
      array('guac-chips', 'Guac & Chips', 'ilustraciones/molcajete.webp', 'Fresh guacamole, crispy chips.', ''),
      array('sope', 'Sope', 'ilustraciones/sopes.webp', 'Thick homemade masa base.', ''),
      array('specialty-fries', 'Specialty Fries', 'ilustraciones/fries.webp', 'Meat, cheese, sour cream, guac.', ''),
    );
    // Ilustraciones oficiales de producto (assets/img/ilustraciones, de la biblioteca de medios).
    foreach ($more as $i => $row) : ?>
      <li class="<?php echo $i === 4 ? 'col-span-2 lg:col-span-1' : ''; ?>">
        <a class="group block" href="<?php echo esc_url(home_url('/burritos-and-more/')); ?>">
          <img class="mx-auto h-[100px] w-auto transition-transform duration-200 group-hover:rotate-3 lg:h-[120px] <?php echo esc_attr($row[4]); ?>" src="<?php echo esc_url(teg_img($row[2])); ?>" alt="" loading="lazy">
          <h3 class="mt-4 font-display text-2xl font-extrabold uppercase leading-none"><?php echo esc_html($row[1]); ?></h3>
          <span class="font-display text-xl font-bold text-salsa-deep"><?php echo esc_html(teg_price($row[0])); ?></span>
          <small class="mt-1 block text-[13.5px] leading-tight text-[#5d5548]"><?php echo esc_html($row[3]); ?></small>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- ============ VISIT ============ -->
<section class="relative lg:h-[780px]" aria-labelledby="visit-title">
  <?php
  // TODO: [PENDIENTE foto 8] tacos-el-guero-231-broadway.webp (fachada con el letrero, de noche).
  teg_photo_placeholder('FOTO 8 · Fachada con el letrero, de noche (a todo lo ancho)', 'h-[260px] lg:absolute lg:inset-0 lg:h-full', false, array(
    'media' => 'stock-taqueria-ambience', 'alt' => 'Open kitchen with warm pendant lights', 'stock' => true, 'sizes' => '100vw',
  ));
  ?>
  <div class="relative mx-4 -mt-10 rounded-2xl border-[3px] border-comal bg-serrano p-7 text-masa shadow-[10px_10px_0_var(--color-comal)] lg:absolute lg:left-[max(40px,calc(50%-580px))] lg:top-[70px] lg:m-0 lg:w-[480px] lg:p-10">
    <p class="mb-3.5 inline-flex items-center gap-2 rounded-full bg-salsa px-3.5 py-1 font-display text-base font-extrabold tracking-[0.14em] text-white data-[closed]:hidden" data-open-today<?php echo teg_hours_today() ? '' : ' data-closed'; ?>>
      <span class="size-2 rounded-full bg-white" aria-hidden="true"></span>
      OPEN TODAY · <span data-hours-today><?php echo esc_html(teg_hours_today()); ?></span>
    </p>
    <p class="eyebrow text-maiz">Plan your visit</p>
    <h2 id="visit-title" class="t-display mb-3.5 mt-2 text-[42px] lg:text-[60px]">231 Broadway.<br>You can't miss the sign.</h2>
    <!-- TODO: [CONFIRMAR mesas] "eat here" depende de que haya asientos. -->
    <p class="mb-4">Downtown Wisconsin Dells. Walk in, order at the counter, eat here or take it to go.</p>
    <dl class="text-[15.5px]">
      <?php foreach (teg('hours') as $row) : ?>
        <div class="flex justify-between border-b border-dashed border-masa/35 py-1.5">
          <dt><?php echo esc_html($row['label']); ?></dt>
          <dd><?php echo esc_html(teg_format_range($row['open'], $row['close'], ' – ')); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
      <a class="btn btn-salsa btn-sm" href="<?php echo esc_url(teg_link('maps')); ?>"<?php echo teg_track_attrs('directions_click', 'home_visit'); ?>>Get Directions</a>
      <a class="btn btn-line btn-sm" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>" data-track="phone_click" data-location="home_visit"><?php echo esc_html(teg('phone')); ?></a>
    </div>
    <?php if (teg_is_confirmed('san_antonio')) : ?>
      <p class="mt-5 border-t-2 border-masa/25 pt-3.5 text-sm"><b class="text-maiz">Staying for dinner?</b> Our family also runs San Antonio Mexican Restaurant next door at 229 Broadway.</p>
    <?php else : ?>
      <!-- TODO: [CONFIRMAR] banda "Staying for dinner?" con link a San Antonio Mexican Restaurant. -->
    <?php endif; ?>
  </div>
</section>

<!-- ============ QUICK ANSWERS ============ -->
<section class="mx-auto max-w-(--teg-container) px-5 pb-16 pt-16 lg:px-10 lg:pb-[90px] lg:pt-[100px]" aria-labelledby="faq-title">
  <h2 id="faq-title" class="t-display mb-10 text-center text-[40px] text-serrano lg:text-[58px]">Quick answers</h2>
  <div class="grid gap-5 lg:grid-cols-2">
    <?php foreach ($home_faqs as $faq) : ?>
      <div class="rounded-r-xl border-l-[6px] border-salsa bg-white px-6 py-5">
        <h3 class="font-display text-2xl font-extrabold uppercase leading-[1.05]"><?php echo esc_html($faq['q']); ?></h3>
        <p class="mt-1.5 text-[15.5px]"><?php echo esc_html($faq['a']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php teg_faq_schema($home_faqs); ?>

<!-- ============ REWARDS ============ -->
<section class="print-ochre bg-maiz" aria-labelledby="rewards-title">
  <div class="mx-auto grid max-w-(--teg-container) items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:gap-[60px] lg:px-10 lg:py-20">
    <div>
      <h2 id="rewards-title" class="t-display text-[46px] lg:text-[68px]">Earn tacos while you eat tacos.</h2>
      <p class="mb-6 mt-3 text-lg">Join Tacos El Güero Rewards and earn points every time you order, in person or online.</p>
      <div class="flex flex-wrap gap-3.5">
        <a class="btn btn-salsa" href="<?php echo esc_url(teg_link('loyalty', 'home_rewards')); ?>"<?php echo teg_track_attrs('rewards_click', 'home_rewards'); ?>>Join Rewards</a>
        <a class="btn btn-line" href="<?php echo esc_url(teg_link('gift_cards', 'home_rewards')); ?>"<?php echo teg_track_attrs('giftcard_click', 'home_rewards'); ?>>Gift Cards</a>
      </div>
    </div>
    <?php get_template_part('template-parts/punch-card'); ?>
  </div>
</section>

<?php
teg_restaurant_schema();
get_footer();
