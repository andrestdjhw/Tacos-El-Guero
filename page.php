<?php
/** Página genérica: legales (Privacy, Terms) y páginas sin plantilla propia. El texto se edita en wp-admin. */
get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
  <?php get_template_part('template-parts/page-hero', null, array('title' => get_the_title())); ?>
  <div class="prose prose-lg mx-auto max-w-[760px] text-comal prose-p:text-comal prose-li:text-comal prose-strong:text-comal px-5 py-14 lg:py-20 prose-headings:font-display prose-headings:uppercase prose-headings:text-serrano prose-a:text-salsa-deep prose-a:underline-offset-4">
    <?php the_content(); ?>
  </div>
<?php endwhile; ?>

<?php get_footer();
