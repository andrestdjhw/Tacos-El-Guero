<?php
/**
 * Rewards & Gift Cards — /rewards/ (BRIEF 4.9). Lealtad y tarjetas de regalo viven en Toast.
 */

get_header();

$join_btn = '<a class="btn btn-salsa" href="' . esc_url(teg_link('loyalty', 'rewards_page')) . '"' . teg_track_attrs('rewards_click', 'rewards_page') . '>Join Rewards ' . teg_flor() . '</a>';
$gift_btn = '<a class="btn btn-serrano" href="' . esc_url(teg_link('gift_cards', 'rewards_page')) . '"' . teg_track_attrs('giftcard_click', 'rewards_page') . '>Buy a Gift Card</a>';

get_template_part('template-parts/page-hero', null, array(
  'title'   => 'Rewards & Gift Cards',
  'crumb'   => 'Rewards & Gift Cards',
  'actions' => str_replace('btn btn-salsa', 'btn btn-masa', $join_btn) . $gift_btn,
));
?>

<!-- ============ REWARDS ============ -->
<section class="print-ochre bg-maiz" aria-labelledby="rewards-title">
  <div class="mx-auto grid max-w-(--teg-container) items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:gap-[60px] lg:px-10 lg:py-[100px]">
    <div>
      <h2 id="rewards-title" class="t-display text-[46px] lg:text-[72px]">Earn tacos while you eat tacos</h2>
      <!-- TODO: [CONFIRMAR: cómo se ganan y canjean puntos en Toast]. No publicar reglas hasta confirmarlas. -->
      <p class="mb-7 mt-4 text-lg">Join Tacos El Güero Rewards and earn points every time you order, at the counter or online.</p>
      <?php echo $join_btn; // phpcs:ignore -- HTML armado arriba ?>
    </div>
    <?php get_template_part('template-parts/punch-card'); ?>
  </div>
</section>

<!-- ============ GIFT CARDS ============ -->
<section id="gift-cards" class="scroll-mt-[calc(var(--teg-admin-bar)+120px)] mx-auto grid max-w-(--teg-container) items-center gap-12 px-5 py-16 lg:grid-cols-2 lg:gap-[60px] lg:px-10 lg:py-[100px]" aria-labelledby="gift-title">
  <!-- Tarjeta de regalo ilustrada (no es la tarjeta real de Toast). -->
  <div class="order-2 lg:order-1" aria-hidden="true">
    <div class="sticker-tilt relative mx-auto aspect-[1.6] w-full max-w-[500px] rotate-3 overflow-hidden rounded-[22px] border-[3px] border-comal bg-serrano shadow-[12px_12px_0_var(--color-comal)]">
      <div class="talavera absolute inset-x-0 top-0"></div>
      <div class="talavera absolute inset-x-0 bottom-0 rotate-180"></div>
      <div class="absolute inset-0 flex flex-col items-center justify-center gap-2">
        <img class="h-[44%] w-auto" src="<?php echo esc_url(teg_img('brand/logo-principal-masa.webp')); ?>" alt="" loading="lazy">
        <span class="rounded-full bg-maiz px-4 py-0.5 font-display text-lg font-extrabold tracking-[0.16em] text-comal">GIFT CARD</span>
      </div>
    </div>
  </div>
  <div class="order-1 lg:order-2">
    <h2 id="gift-title" class="t-display text-[46px] text-serrano lg:text-[72px]">Give the gift of <span class="text-salsa">tacos</span></h2>
    <p class="mb-7 mt-4 text-lg">Gift cards for birthdays, teachers, coaches, or the friend who drove you to the Dells. Sent by email in minutes.</p>
    <?php echo $gift_btn; // phpcs:ignore -- HTML armado arriba ?>
  </div>
</section>

<!-- Links internos (BRIEF 11.1) -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano">
  <div class="mx-auto flex max-w-(--teg-container) flex-col justify-center gap-3.5 px-5 py-12 sm:flex-row lg:px-10">
    <a class="btn btn-salsa" href="<?php echo esc_url(teg_link('order', 'rewards_page')); ?>"<?php echo teg_track_attrs('order_click', 'rewards_page'); ?>>Order Ahead <?php echo teg_flor(); ?></a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/visit/')); ?>">Get Directions</a>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php get_footer();
