<?php
/**
 * Encabezado de página interna con breadcrumbs (BRIEF 11.1).
 * Args:
 *  - title (H1), intro (opcional), crumb (texto de la miga actual)
 *  - long_title (bool): H1 más chico para títulos largos
 *  - photo (string, opcional): etiqueta de la foto pendiente que va a la derecha
 *  - photo_alt (string, opcional): alt final de esa foto (queda en el TODO)
 */
$title      = $args['title'] ?? get_the_title();
$intro      = $args['intro'] ?? '';
$crumb      = $args['crumb'] ?? $title;
$long_title = !empty($args['long_title']);
$photo      = $args['photo'] ?? '';
$photo_alt  = $args['photo_alt'] ?? '';

$crumbs = array(
  array('label' => 'Home', 'url' => home_url('/')),
  array('label' => $crumb, 'url' => get_permalink()),
);

$title_size = $long_title ? 'text-[44px] lg:text-[72px]' : 'text-[56px] lg:text-[96px]';
?>
<section class="print-red relative -mt-[26px] overflow-hidden bg-salsa pt-[26px] text-masa" data-page-hero>
  <div class="relative mx-auto grid max-w-(--teg-container) items-center gap-10 px-5 pb-14 pt-10 lg:px-10 lg:pb-20 lg:pt-14 <?php echo $photo ? 'lg:grid-cols-[1.15fr_1fr]' : ''; ?>">
    <div>
      <nav aria-label="Breadcrumb" class="eyebrow text-[14px] text-maiz">
        <ol class="flex flex-wrap items-center gap-2">
          <li><a class="hover:underline" href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li aria-hidden="true">·</li>
          <li aria-current="page"><?php echo esc_html($crumb); ?></li>
        </ol>
      </nav>
      <h1 class="t-display mt-4 <?php echo esc_attr($title_size); ?>"><?php echo esc_html($title); ?></h1>
      <?php if ($intro) : ?>
        <p class="mt-5 max-w-[680px] text-lg lg:text-xl"><?php echo esc_html($intro); ?></p>
      <?php endif; ?>
      <?php if (!empty($args['actions'])) : ?>
        <div class="mt-8 flex flex-col gap-3.5 sm:flex-row"><?php echo $args['actions']; // phpcs:ignore -- HTML armado en la plantilla ?></div>
      <?php endif; ?>
    </div>
    <?php if ($photo) : ?>
      <?php if ($photo_alt) : ?><!-- Alt de la foto: "<?php echo esc_html($photo_alt); ?>" --><?php endif; ?>
      <?php teg_photo_placeholder($photo, 'aspect-[4/3] rounded-card border-[6px] border-masa shadow-[10px_10px_0_rgba(26,25,25,0.35)] lg:rotate-2', true, $args['photo_src'] ?? array()); ?>
    <?php endif; ?>
  </div>
</section>
<?php teg_breadcrumb_schema($crumbs); ?>
