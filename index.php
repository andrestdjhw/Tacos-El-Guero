<?php
/** Listado de entradas (Journal) y respaldo general. */
get_header(); ?>

<section class="print-green bg-serrano -mt-[26px] pt-[26px] text-masa">
  <div class="mx-auto max-w-(--teg-container) px-5 py-14 lg:px-10 lg:py-20">
    <h1 class="t-display text-[48px] lg:text-[72px]"><?php echo is_home() ? 'Journal' : esc_html(get_the_archive_title()); ?></h1>
  </div>
</section>

<div class="mx-auto grid max-w-(--teg-container) gap-8 px-5 py-14 md:grid-cols-2 lg:px-10">
  <?php while (have_posts()) : the_post(); ?>
    <article class="rounded-card border-2 border-comal bg-white p-7 shadow-card">
      <h2 class="font-display text-3xl font-extrabold uppercase leading-none text-serrano">
        <a class="hover:text-salsa-deep" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
      </h2>
      <div class="mt-3 text-[15.5px]"><?php the_excerpt(); ?></div>
    </article>
  <?php endwhile; ?>
</div>

<?php get_footer();
