<?php
/**
 * Intro de bienvenida: panel Chile Serrano con el copy del hero (BRIEF 4.1, literal)
 * que entra línea por línea y se levanta como toldo para destapar la página.
 *
 * - Una vez por sesión, solo en escritorio (≥1024px) y nunca con "reducir movimiento".
 * - La decisión se toma aquí, antes de pintar la página, para que no se vea un parpadeo.
 * - Es decorativa (aria-hidden): el mismo texto ya está en la página.
 * - Clic, tecla o rueda del mouse la saltan. Si el JS falla, la animación CSS igual la quita.
 * - Animación en src/index.css ("Intro de bienvenida").
 */
?>
<script>
  (function () {
    try {
      if (sessionStorage.getItem('teg_intro')) return;
      if (!matchMedia('(min-width: 1024px)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      sessionStorage.setItem('teg_intro', '1');
    } catch (e) {
      return;
    }
    document.documentElement.classList.add('teg-intro-on', 'teg-intro-played');
  })();
</script>

<div id="teg-intro" class="teg-intro" aria-hidden="true">
  <div class="teg-intro-text">
    <p class="teg-intro-eyebrow"><span>231 Broadway · Wisconsin Dells</span></p>
    <p class="teg-intro-line"><span>Homemade tortillas.</span></p>
    <p class="teg-intro-line teg-intro-accent"><span>Real tacos.</span></p>
    <span class="teg-intro-rule"></span>
  </div>
  <div class="awning teg-intro-awning"></div>
</div>

<script>
  (function () {
    var root = document.documentElement;
    var panel = document.getElementById('teg-intro');
    if (!root.classList.contains('teg-intro-on')) {
      panel.remove();
      return;
    }
    var events = ['keydown', 'pointerdown', 'wheel', 'touchstart'];
    function done() {
      if (!panel.isConnected) return;
      root.classList.remove('teg-intro-on');
      panel.remove();
      events.forEach(function (e) { window.removeEventListener(e, skip); });
    }
    function skip() {
      root.classList.add('teg-intro-skip');
      setTimeout(done, 300);
    }
    panel.addEventListener('animationend', function (e) {
      if (e.target === panel) done();
    });
    events.forEach(function (e) { window.addEventListener(e, skip, { passive: true, once: true }); });
    setTimeout(done, 4000); // red de seguridad
  })();
</script>
