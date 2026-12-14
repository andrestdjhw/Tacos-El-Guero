<?php
/**
 * Our Story — /our-story/ (BRIEF 4.8). E-E-A-T: quién es El Güero y por qué la tortilla.
 */

get_header();

get_template_part('template-parts/page-hero', null, array(
  'title'     => 'It starts with the tortilla',
  'crumb'     => 'Our Story',
  // TODO: [CONFIRMAR] que el cliente autoriza publicar la foto de El Güero frente al letrero (la del branding).
  // TODO: [PENDIENTE foto 10] tacos-el-guero-team.webp
  'photo'     => 'FOTO 10 · El Güero frente al letrero',
  'photo_src' => array('src' => 'menu/taco-order-5-wisconsin-dells.webp', 'alt' => 'Taco on a homemade corn tortilla at Tacos El Güero', 'position' => '50% 60%'),
  'photo_alt' => '[Nombre], owner of Tacos El Güero, in front of the restaurant on Broadway in Wisconsin Dells',
));
?>

<!-- ============ HISTORIA ============ -->
<section class="relative mx-auto max-w-[820px] px-5 py-16 lg:py-[100px]" aria-label="Our story">
  <img class="absolute -right-4 top-10 hidden h-[110px] w-auto rotate-12 lg:-right-32 lg:block" src="<?php echo esc_url(teg_img('ic-lime.png')); ?>" alt="" loading="lazy">
  <div class="space-y-6 text-[19px] leading-[1.7] lg:text-xl">
    <p class="text-[22px] font-medium leading-[1.55] text-serrano lg:text-[26px]">In 2025, Tacos El Güero opened at 231 Broadway with a simple idea: make the tortillas in-house, every day, and serve the cuts you find at a real taquería. Not just the three or four safe ones. All of them.</p>

    <!-- TODO: [PENDIENTE: 2–3 frases sobre El Güero: nombre, de dónde es, cómo aprendió a hacer tacos, por qué Wisconsin Dells.] -->
    <?php if (teg_can_see_notes()) : ?>
      <p class="rounded-md border-2 border-dashed border-salsa/50 bg-white px-4 py-3 text-base text-tinta">[PENDIENTE: 2–3 frases sobre El Güero. Solo visible para editores.]</p>
    <?php endif; ?>

    <!-- TODO: [CONFIRMAR "a tortilla you can watch being made"]: solo va si se puede ver hacer la tortilla desde la fila. -->
    <p>We're new on Broadway, and we're fine with that. We don't have decades of history to show you. We have a tortilla you can watch being made and a menu that doesn't cut corners. Taste it and decide.</p>
  </div>
</section>

<!-- ============ MANTRA ============ -->
<section class="dots-bg relative overflow-hidden bg-salsa text-masa">
  <div class="relative mx-auto max-w-[1100px] px-5 py-20 text-center lg:py-28">
    <img class="mx-auto mb-6 h-[90px] w-auto -rotate-6" src="<?php echo esc_url(teg_img('ic-taco.png')); ?>" alt="" loading="lazy">
    <blockquote class="t-display text-[46px] leading-[0.95] lg:text-[84px]">
      <p>We believe a real taco starts with <span class="text-maiz">the tortilla.</span></p>
    </blockquote>
  </div>
</section>

<!-- ============ WHAT WE PROMISE ============ -->
<section class="mx-auto max-w-[1240px] px-5 py-16 lg:px-10 lg:py-[100px]" aria-labelledby="promise-title">
  <h2 id="promise-title" class="t-display text-center text-[48px] text-serrano lg:text-[72px]">What we promise</h2>
  <ul class="mt-12 grid gap-7 lg:grid-cols-3">
    <?php
    $promises = array(
      array('Homemade tortillas.', 'Every day.'),
      array('The full menu.', 'From asada to lengua.'),
      array('Same welcome', 'for first-timers and for neighbors who already know their order.'),
    );
    foreach ($promises as $i => $promise) : ?>
      <li class="sticker-tilt rounded-card border-2 border-comal bg-white p-7 shadow-[8px_8px_0_var(--color-comal)] <?php echo $i === 1 ? 'rotate-1' : '-rotate-1'; ?>">
        <span class="inline-flex size-12 items-center justify-center rounded-full border-[3px] border-comal bg-maiz font-display text-2xl font-extrabold"><?php echo $i + 1; ?></span>
        <p class="mt-5 font-display text-[30px] font-extrabold uppercase leading-none text-serrano"><?php echo esc_html($promise[0]); ?></p>
        <p class="mt-2 text-lg text-tinta"><?php echo esc_html($promise[1]); ?></p>
      </li>
    <?php endforeach; ?>
  </ul>
</section>

<!-- ============ CTA ============ -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="bg-serrano text-masa">
  <div class="mx-auto flex max-w-[1240px] flex-col items-center gap-6 px-5 py-14 text-center lg:flex-row lg:justify-between lg:px-10 lg:text-left">
    <h2 class="t-display text-[52px] lg:text-[72px]">Come <span class="text-maiz">hungry</span></h2>
    <div class="flex flex-col gap-3.5 sm:flex-row">
      <a class="btn btn-salsa" href="<?php echo esc_url(home_url('/visit/')); ?>">Plan your visit <?php echo teg_flor(); ?></a>
      <a class="btn btn-line" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
    </div>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php get_footer();
