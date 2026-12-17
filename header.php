<!DOCTYPE html>
<html <?php language_attributes(); ?>>
  <head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
  </head>
  <body <?php body_class('pb-[62px] lg:pb-0'); ?>>
    <?php wp_body_open(); ?>

    <?php if (teg_intro_enabled()) get_template_part('template-parts/intro'); ?>

    <svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false">
      <symbol id="teg-flor" viewBox="0 0 20 20">
        <g fill="currentColor">
          <circle cx="10" cy="10" r="2.4"/>
          <ellipse cx="10" cy="4" rx="2.2" ry="3.4"/>
          <ellipse cx="10" cy="16" rx="2.2" ry="3.4"/>
          <ellipse cx="4" cy="10" rx="3.4" ry="2.2"/>
          <ellipse cx="16" cy="10" rx="3.4" ry="2.2"/>
        </g>
      </symbol>
    </svg>

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-md focus:bg-maiz focus:px-4 focus:py-2 focus:font-display focus:font-bold focus:uppercase">Skip to content</a>

    <!-- Barra superior + Navbar + modal de pedido (React: src/components/Header.js) -->
    <div id="teg-header" class="sticky top-[var(--teg-admin-bar)] z-40 lg:top-[calc(var(--teg-admin-bar)-38px)]"></div>
    <noscript>
      <nav class="bg-serrano px-5 py-4 text-masa">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="font-display text-2xl font-bold uppercase"><?php echo esc_html(teg('name')); ?></a>
        <ul class="mt-2 flex flex-wrap gap-4 font-display uppercase">
          <?php foreach (teg_nav()['footer'] as $link) : ?>
            <li><a href="<?php echo esc_url($link['url']); ?>"><?php echo esc_html($link['label']); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </noscript>

    <main id="main">
