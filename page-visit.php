<?php
/**
 * Plan Your Visit — /visit/ (BRIEF 4.7).
 */

get_header();

$maps_attrs = teg_track_attrs('directions_click', 'visit_page');

// Horario por día, de lunes a domingo; los días cerrados no aparecen.
$day_names = array(1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 0 => 'Sunday');
$by_day    = array();
foreach ($day_names as $index => $name) {
  foreach (teg('hours') as $row) {
    if (in_array($index, $row['days'], true)) {
      $by_day[$index] = array('name' => $name, 'hours' => teg_format_range($row['open'], $row['close'], ' – '));
    }
  }
}

$map_query = rawurlencode('Tacos El Güero, ' . teg_address_line());

get_template_part('template-parts/page-hero', null, array(
  'title'     => 'Plan your visit',
  'crumb'     => 'Plan Your Visit',
  'intro'     => 'Tacos El Güero is at 231 Broadway in downtown Wisconsin Dells, WI 53965. Walk in and order at the counter, or order ahead on Toast and pick up.',
  // TODO: [PENDIENTE foto 8] tacos-el-guero-231-broadway.webp (fachada con el letrero, de día).
  'photo'     => 'FOTO 8 · Fachada con el letrero, de día',
  'photo_src' => array('media' => 'stock-taqueria-counter', 'alt' => 'Cook working at a taqueria counter with fresh toppings', 'stock' => true, 'position' => '50% 40%'),
  'photo_alt' => 'Tacos El Güero storefront and sign at 231 Broadway in downtown Wisconsin Dells',
  'actions'   => '<a class="btn btn-masa" href="' . esc_url(teg_link('maps')) . '"' . $maps_attrs . '>Get Directions ' . teg_flor() . '</a>'
    . '<a class="btn btn-serrano" href="' . esc_url(teg_link('order', 'visit_page')) . '"' . teg_track_attrs('order_click', 'visit_page') . '>Order Ahead</a>',
));
?>

<!-- ============ DATOS + MAPA ============ -->
<section class="mx-auto grid max-w-(--teg-container) gap-8 px-5 py-16 lg:grid-cols-[480px_1fr] lg:gap-10 lg:px-10 lg:py-[90px]" aria-label="Address and hours">
  <div class="rounded-2xl border-[3px] border-comal bg-serrano p-7 text-masa shadow-[10px_10px_0_var(--color-comal)] lg:p-10">
    <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-salsa px-3.5 py-1 font-display text-base font-extrabold tracking-[0.14em] text-white data-[closed]:hidden" data-open-today<?php echo teg_hours_today() ? '' : ' data-closed'; ?>>
      <span class="size-2 rounded-full bg-white" aria-hidden="true"></span>
      OPEN TODAY · <span data-hours-today><?php echo esc_html(teg_hours_today()); ?></span>
    </p>

    <address class="not-italic">
      <a class="block font-display text-[34px] font-extrabold uppercase leading-none hover:text-maiz lg:text-[40px]" href="<?php echo esc_url(teg_link('maps')); ?>"<?php echo $maps_attrs; ?>>
        231 Broadway
        <span class="mt-1 block text-[22px] text-maiz">Wisconsin Dells, WI 53965</span>
      </a>
      <a class="mt-4 inline-block font-display text-2xl font-bold tracking-[0.04em] hover:text-maiz" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>" data-track="phone_click" data-location="visit_page"><?php echo esc_html(teg('phone')); ?></a>
    </address>

    <?php if (teg_is_confirmed('spanish')) : ?>
      <p class="mt-2 font-display text-lg font-bold uppercase tracking-[0.08em] text-maiz">Se habla español</p>
    <?php else : ?>
      <!-- TODO: [CONFIRMAR "Se habla español"] -->
    <?php endif; ?>

    <dl class="mt-6 text-[15.5px]">
      <?php foreach ($by_day as $index => $day) : ?>
        <div class="flex justify-between border-b border-dashed border-masa/35 px-2 py-2 data-[today=true]:rounded-md data-[today=true]:border-transparent data-[today=true]:bg-masa data-[today=true]:font-semibold data-[today=true]:text-comal" data-day="<?php echo esc_attr($index); ?>">
          <dt><?php echo esc_html($day['name']); ?></dt>
          <dd><?php echo esc_html($day['hours']); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>

    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
      <a class="btn btn-salsa btn-sm" href="<?php echo esc_url(teg_link('maps')); ?>"<?php echo $maps_attrs; ?>>Get Directions</a>
      <a class="btn btn-line btn-sm" href="<?php echo esc_url(teg_link('order', 'visit_page')); ?>"<?php echo teg_track_attrs('order_click', 'visit_page'); ?>>Order Ahead</a>
    </div>
  </div>

  <!-- Mapa embebido (lazy-load). TODO: cambiar por el embed del GBP cuando lo tengamos. -->
  <div class="min-h-[320px] overflow-hidden rounded-2xl border-[3px] border-comal shadow-[10px_10px_0_var(--color-comal)]">
    <iframe
      title="Map to Tacos El Güero, 231 Broadway, Wisconsin Dells"
      src="https://www.google.com/maps?q=<?php echo esc_attr($map_query); ?>&amp;output=embed"
      class="size-full min-h-[320px]"
      loading="lazy"
      referrerpolicy="no-referrer-when-downgrade"
      allowfullscreen
    ></iframe>
  </div>
</section>

<!-- ============ GETTING HERE · EAT HERE · BUSY TIMES ============ -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano text-masa" aria-label="Tips for your visit">
  <div class="mx-auto grid max-w-(--teg-container) gap-10 px-5 py-16 lg:grid-cols-3 lg:gap-12 lg:px-10 lg:py-[90px]">
    <div>
      <img class="h-[90px] w-auto" src="<?php echo esc_url(teg_img('ilustraciones/lime-chile.webp')); ?>" alt="" loading="lazy">
      <h2 class="t-display mt-5 text-[40px] text-maiz lg:text-[48px]">Getting here</h2>
      <p class="mt-3 text-[17px]">We're on Broadway, the main street downtown, between the river and the shops.</p>
      <!-- TODO: [PENDIENTE: estacionamiento recomendado y tiempo en auto desde el área de los waterparks (ej. Wisconsin Dells Pkwy). El cliente lo confirma.] -->
    </div>
    <div>
      <img class="h-[90px] w-auto" src="<?php echo esc_url(teg_img('ilustraciones/taco.webp')); ?>" alt="" loading="lazy">
      <h2 class="t-display mt-5 text-[40px] text-maiz lg:text-[48px]">Eat here or take it with you</h2>
      <!-- TODO: [PENDIENTE: mesas adentro/afuera] va antes de este texto. -->
      <p class="mt-3 text-[17px]">Short on time between activities? Order ahead and your food will be ready when you walk in.</p>
    </div>
    <div>
      <img class="h-[90px] w-auto" src="<?php echo esc_url(teg_img('ilustraciones/salsa-picante.webp')); ?>" alt="" loading="lazy">
      <h2 class="t-display mt-5 text-[40px] text-maiz lg:text-[48px]">Busy times</h2>
      <!-- TODO: [CONFIRMAR horas pico con el cliente] -->
      <p class="mt-3 text-[17px]">Summer lunch rush on Broadway is real. If you're coming between noon and 2 PM in June, July or August, order ahead.</p>
    </div>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php if (teg_is_confirmed('san_antonio')) : ?>
  <section class="mx-auto max-w-[900px] px-5 pt-16 text-center">
    <p class="rounded-2xl border-2 border-comal bg-white px-6 py-5 text-lg"><b class="font-display text-2xl uppercase text-salsa-deep">Staying for dinner?</b> Our family also runs San Antonio Mexican Restaurant next door at 229 Broadway.</p>
  </section>
<?php else : ?>
  <!-- TODO: [CONFIRMAR] banda "Staying for dinner?" con link a San Antonio Mexican Restaurant. -->
<?php endif; ?>

<!-- Links internos (BRIEF 11.1) -->
<section class="mx-auto max-w-(--teg-container) px-5 py-16 text-center lg:px-10">
  <div class="flex flex-col justify-center gap-3.5 sm:flex-row">
    <a class="btn btn-salsa" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu <?php echo teg_flor(); ?></a>
    <a class="btn btn-line text-serrano" href="<?php echo esc_url(home_url('/tacos/')); ?>">Meet the Cuts</a>
    <a class="btn btn-line text-serrano" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>" data-track="phone_click" data-location="visit_page">Call Us</a>
  </div>
</section>

<?php
teg_restaurant_schema();
get_footer();
