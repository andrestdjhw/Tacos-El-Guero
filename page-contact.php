<?php
/**
 * Contact — /contact/ (BRIEF 4.12). Formulario en React (src/components/ContactForm.js).
 * TODO: [PENDIENTE: correo del cliente] que recibe los mensajes (se configura en EmailJS).
 */

get_header();

get_template_part('template-parts/page-hero', null, array(
  'title' => 'Say hola',
  'crumb' => 'Contact',
  'intro' => "Questions, big orders or feedback. Call us at (608) 253-0012 or send a message and we'll get back to you.",
));
?>

<section class="mx-auto grid max-w-(--teg-container) gap-10 px-5 py-16 lg:grid-cols-[1.4fr_1fr] lg:gap-12 lg:px-10 lg:py-[90px]" aria-label="Contact">
  <div class="relative rounded-2xl border-[3px] border-comal bg-masa p-6 shadow-[10px_10px_0_var(--color-comal)] sm:p-9">
    <div id="teg-contact-form" data-form="contact">
      <noscript>
        <p>Call us at <a class="font-semibold text-salsa-deep" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>"><?php echo esc_html(teg('phone')); ?></a>.</p>
      </noscript>
    </div>
  </div>

  <aside class="h-fit rounded-2xl border-[3px] border-comal bg-serrano p-7 text-masa shadow-[10px_10px_0_var(--color-comal)] lg:p-9">
    <a class="block font-display text-[34px] font-extrabold leading-none tracking-[0.02em] hover:text-maiz" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>" data-track="phone_click" data-location="contact_page"><?php echo esc_html(teg('phone')); ?></a>
    <address class="mt-5 not-italic">
      <a class="font-display text-2xl font-bold uppercase leading-tight hover:text-maiz" href="<?php echo esc_url(teg_link('maps')); ?>"<?php echo teg_track_attrs('directions_click', 'contact_page'); ?>>
        231 Broadway<span class="block text-maiz">Wisconsin Dells, WI 53965</span>
      </a>
    </address>
    <dl class="mt-6 text-[15.5px]">
      <?php foreach (teg('hours') as $row) : ?>
        <div class="flex justify-between border-b border-dashed border-masa/35 py-1.5">
          <dt><?php echo esc_html($row['label']); ?></dt>
          <dd><?php echo esc_html(teg_format_range($row['open'], $row['close'], ' – ')); ?></dd>
        </div>
      <?php endforeach; ?>
    </dl>
    <div class="mt-7 flex flex-col gap-3">
      <a class="btn btn-salsa btn-sm" href="tel:<?php echo esc_attr(teg('phone_tel')); ?>" data-track="phone_click" data-location="contact_page">Call Us</a>
      <a class="btn btn-line btn-sm" href="<?php echo esc_url(teg_link('maps')); ?>"<?php echo teg_track_attrs('directions_click', 'contact_page'); ?>>Get Directions</a>
    </div>
  </aside>
</section>

<?php get_footer();
