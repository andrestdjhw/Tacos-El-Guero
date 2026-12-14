<?php
/**
 * Thank You — /thank-you/ (BRIEF 4.13). noindex (inc/seo.php).
 * TODO: [PENDIENTE] "Gracias" en Thrillington como SVG (BRIEF 8: una palabra decorativa por página).
 */

get_header(); ?>

<section class="dots-bg relative -mt-[26px] overflow-hidden bg-salsa pt-[26px] text-masa">
  <div class="relative mx-auto max-w-[900px] px-5 py-24 text-center lg:py-32">
    <img class="mx-auto mb-6 h-[110px] w-auto -rotate-6" src="<?php echo esc_url(teg_img('ic-taco.png')); ?>" alt="" width="290" height="244">
    <h1 class="t-display text-[52px] lg:text-[88px]">Gracias. <span class="text-maiz">We got your message.</span></h1>
    <p class="mt-5 text-xl">We'll get back to you soon. Hungry in the meantime?</p>
    <div class="mt-8 flex flex-col justify-center gap-3.5 sm:flex-row">
      <a class="btn btn-masa shadow-[0_4px_0_var(--color-salsa-deep)]" href="<?php echo esc_url(teg_link('order', 'thank_you')); ?>"<?php echo teg_track_attrs('order_click', 'thank_you'); ?>>Order Ahead <?php echo teg_flor(); ?></a>
      <a class="btn btn-serrano" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
    </div>
  </div>
</section>

<?php get_footer();
