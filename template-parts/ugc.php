<?php
/**
 * Banda de UGC (BRIEF 4.0): antes del footer, en todas las páginas.
 * TODO: [PENDIENTE] feed de Instagram (6 fotos) o 6 fotos propias en cuadrícula.
 */
$handle = teg('social.instagram_handle');
?>
<section class="relative overflow-hidden" aria-labelledby="ugc-title">
  <div aria-hidden="true" class="pointer-events-none absolute left-1/2 top-10 -translate-x-1/2 whitespace-nowrap font-display text-[110px] font-extrabold leading-none text-salsa/[0.08] lg:text-[220px]">#TACOSELGUERO</div>
  <div class="relative mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[90px]">
    <h2 id="ugc-title" class="t-display text-[40px] text-serrano lg:text-[58px]">Show us the cheese pull.</h2>
    <p class="mb-8 mt-1.5">
      <?php if ($handle) : ?>
        Tag <a class="font-semibold text-salsa-deep underline-offset-4 hover:underline" href="<?php echo esc_url(teg('social.instagram')); ?>" target="_blank" rel="noopener">@<?php echo esc_html($handle); ?></a> and #TacosElGuero. We repost our favorites every week.
      <?php else : ?>
        <!-- TODO: [CONFIRMAR usuario de Instagram] para completar "Tag @usuario and #TacosElGuero." -->
        Tag #TacosElGuero. We repost our favorites every week.
      <?php endif; ?>
    </p>
    <div class="grid grid-cols-2 grid-rows-[150px_150px_150px] gap-3.5 lg:grid-cols-[2fr_1fr_1fr_1.4fr] lg:grid-rows-[200px_200px]">
      <?php
      // Fotos reales de Toast mientras llegan las de clientes / Instagram.
      $ugc = array(
        array('UGC 1', 'rounded-xl lg:row-span-2', 1),
        array('UGC 2', 'rounded-xl', 3),
        array('UGC 3', 'rounded-xl', 6),
        array('UGC 4 (video)', 'rounded-xl lg:col-start-4 lg:row-span-2 lg:row-start-1', 5),
        array('UGC 5', 'rounded-xl', 9),
        array('UGC 6', 'rounded-xl', 10),
      );
      foreach ($ugc as $tile) {
        teg_photo_placeholder($tile[0], 'h-full ' . $tile[1], false, array(
          'src'      => 'menu/taco-order-' . $tile[2] . '-wisconsin-dells.webp',
          'alt'      => 'Taco on a homemade corn tortilla at Tacos El Güero',
          'position' => '50% 60%',
        ));
      }
      ?>
    </div>
  </div>
</section>
