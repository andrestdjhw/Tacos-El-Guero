<?php
/**
 * Lista de preguntas frecuentes con schema FAQPage.
 * Args: faqs (array de ['q' => ..., 'a' => ...]), title (H2), id.
 */
$faqs  = $args['faqs'] ?? array();
$title = $args['title'] ?? 'Quick answers';
$id    = $args['id'] ?? 'faq';
if (!$faqs) {
  return;
}
?>
<section class="mx-auto max-w-(--teg-container) px-5 py-16 lg:px-10 lg:py-[90px]" aria-labelledby="<?php echo esc_attr($id); ?>-title">
  <h2 id="<?php echo esc_attr($id); ?>-title" class="t-display mb-10 text-center text-[40px] text-serrano lg:text-[58px]"><?php echo esc_html($title); ?></h2>
  <div class="grid gap-5 lg:grid-cols-2">
    <?php foreach ($faqs as $faq) : ?>
      <div class="rounded-r-xl border-l-[6px] border-salsa bg-white px-6 py-5">
        <h3 class="font-display text-2xl font-extrabold uppercase leading-[1.05]"><?php echo esc_html($faq['q']); ?></h3>
        <p class="mt-1.5 text-[15.5px]"><?php echo esc_html($faq['a']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php teg_faq_schema($faqs); ?>
