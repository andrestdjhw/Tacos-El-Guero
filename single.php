<?php
/** Artículo del Journal. */
get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
  <article>
    <header class="bg-serrano -mt-[26px] pt-[26px] text-masa">
      <div class="mx-auto max-w-[900px] px-5 py-14 lg:py-20">
        <p class="eyebrow text-maiz"><a href="<?php echo esc_url(home_url('/journal/')); ?>">Journal</a></p>
        <h1 class="t-display mt-3 text-[44px] lg:text-[68px]"><?php the_title(); ?></h1>
      </div>
    </header>
    <div class="prose prose-lg mx-auto max-w-[760px] text-comal prose-p:text-comal prose-li:text-comal prose-strong:text-comal px-5 py-14 prose-headings:font-display prose-headings:uppercase prose-headings:text-serrano prose-a:text-salsa-deep">
      <?php the_content(); ?>
    </div>
  </article>
<?php endwhile; ?>

<?php get_footer();
