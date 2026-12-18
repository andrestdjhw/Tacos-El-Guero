<?php
/**
 * FAQ — /faq/ (BRIEF 4.11). Schema FAQPage con todas las preguntas publicadas.
 * Las preguntas sin respuesta confirmada no se publican (ver teg_faqs() en inc/content.php):
 * TODO: [CONFIRMAR] vegetarian options, delivery, seating, alcohol, large orders y "¿Hablan español?".
 */

get_header();

get_template_part('template-parts/page-hero', null, array(
  'title' => 'FAQ',
  'crumb' => 'FAQ',
));

get_template_part('template-parts/faq-list', null, array(
  'faqs'  => array_values(teg_faqs()),
  'title' => 'Quick answers',
  'id'    => 'faq',
));
?>

<!-- Contacto y links internos (BRIEF 11.1) -->
<div class="awning rotate-180" aria-hidden="true"></div>
<section class="print-green bg-serrano">
  <div class="mx-auto flex max-w-(--teg-container) flex-col justify-center gap-3.5 px-5 py-12 sm:flex-row lg:px-10">
    <a class="btn btn-salsa" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>" data-track="phone_click" data-location="faq_page">Call Us · <?php echo esc_html(teg('phone')); ?></a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/menu/')); ?>">See the Menu</a>
    <a class="btn btn-line text-masa" href="<?php echo esc_url(home_url('/visit/')); ?>">Get Directions</a>
  </div>
</section>
<div class="awning" aria-hidden="true"></div>

<?php get_footer();
