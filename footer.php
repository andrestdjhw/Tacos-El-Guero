    </main>

    <?php get_template_part('template-parts/ugc'); ?>

    <!-- Footer + barra fija en móvil (React: src/components/Footer.js) -->
    <div id="teg-footer"></div>
    <noscript>
      <footer class="bg-serrano px-5 py-8 text-center text-masa">
        <p><?php echo esc_html(teg_address_line()); ?> · <?php echo esc_html(teg('phone')); ?></p>
        <p>&copy; <?php echo esc_html(date('Y')); ?> <?php echo esc_html(teg('name')); ?></p>
      </footer>
    </noscript>

    <!-- Chatbot (React: src/components/Chatbot.js) -->
    <div id="teg-chatbot"></div>

    <!-- Aviso de cookies (React: src/components/CookieConsent.js) -->
    <div id="teg-cookies"></div>

    <?php wp_footer(); ?>
  </body>
</html>
