<?php
/** 404 (BRIEF 5.5). */
get_header(); ?>

<section class="print-red relative -mt-[26px] overflow-hidden bg-salsa pt-[26px] text-masa">
  <div class="relative mx-auto max-w-[900px] px-5 py-24 text-center lg:py-32">
    <img class="mx-auto mb-6 h-[120px] w-auto -rotate-6" src="<?php echo esc_url(teg_img('ilustraciones/taco.webp')); ?>" alt="" width="640" height="488">
    <h1 class="t-display text-[56px] lg:text-[96px]">This page got eaten.</h1>
    <p class="mt-4 text-xl">The tacos are still here, though.</p>
    <div class="mt-8 flex flex-col justify-center gap-3.5 sm:flex-row">
      <a class="btn btn-masa" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu <?php echo teg_flor(); ?></a>
      <a class="btn btn-serrano" href="<?php echo esc_url(home_url('/')); ?>">Go Home</a>
    </div>
  </div>
</section>

<?php get_footer();
