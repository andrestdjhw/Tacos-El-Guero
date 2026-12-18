<?php
/** Tarjeta de lealtad perforada (ilustración). Home y Rewards. */
?>
<!-- Tarjeta de lealtad ilustrada. TODO: [CONFIRMAR reglas de puntos en Toast]; no mostrar reglas hasta entonces. -->
<div class="sticker-tilt mx-auto w-full max-w-[520px] -rotate-3 rounded-[18px] border-[3px] border-comal bg-masa p-6 shadow-[10px_10px_0_var(--color-comal)] lg:p-8" aria-hidden="true">
  <div class="mb-5 flex items-center justify-between">
    <img class="h-[58px] w-auto" src="<?php echo esc_url(teg_img('brand/logo-principal-salsa.webp')); ?>" alt="" loading="lazy">
    <span class="font-display text-[22px] font-extrabold tracking-[0.1em]">REWARDS</span>
  </div>
  <div class="grid grid-cols-5 gap-3.5">
    <?php for ($i = 0; $i < 10; $i++) : ?>
      <?php if ($i < 4) : ?>
        <span class="aspect-square rounded-full bg-[length:88%] bg-center bg-no-repeat" style="background-image:url('<?php echo esc_url(teg_img('ilustraciones/taco.webp')); ?>')"></span>
      <?php else : ?>
        <span class="aspect-square rounded-full border-[3px] border-dashed border-comal"></span>
      <?php endif; ?>
    <?php endfor; ?>
  </div>
</div>
