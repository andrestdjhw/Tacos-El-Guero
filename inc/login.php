<?php
/**
 * Pantalla de acceso de WordPress (wp-login.php) con el estilo del sitio:
 * fondo Salsa Brava con puntos (como el hero), toldo Chile Serrano arriba,
 * logo principal en Masa Madre y el formulario como tarjeta crema con sombra de sticker.
 */

add_action('login_enqueue_scripts', function () {
  wp_enqueue_style(
    'tacos-el-guero-login-fonts',
    'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700;800&family=Outfit:wght@400;500;600&display=swap',
    array(),
    null
  );

  $logo = esc_url(teg_img('brand/logo-principal-masa.webp'));
  $css  = <<<CSS
:root {
  --serrano: #204827; --salsa: #D8313A; --salsa-deep: #B8242D; --masa: #F8EFDA;
  --maiz: #EEE31D; --comal: #1A1919; --tinta: #4a4339;
}
body.login {
  position: relative;
  min-height: 100vh;
  background: var(--salsa);
  font-family: "Outfit", system-ui, sans-serif;
  color: var(--comal);
}
/* Puntos del hero */
body.login::before {
  content: "";
  position: fixed;
  inset: 0;
  opacity: 0.1;
  pointer-events: none;
  background:
    radial-gradient(circle at 30px 30px, #fff 7px, transparent 7.5px) 0 0 / 60px 60px,
    radial-gradient(circle at 0 0, #fff 3px, transparent 3.5px) 0 0 / 60px 60px;
}
/* Toldo festoneado */
body.login::after {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 70px;
  background:
    radial-gradient(circle at 20px 44px, var(--serrano) 19px, transparent 20px) 0 0 / 40px 70px repeat-x,
    linear-gradient(var(--serrano), var(--serrano)) 0 0 / 100% 44px no-repeat;
  pointer-events: none;
}
#login {
  position: relative;
  z-index: 1;
  width: 360px;
  padding: 9vh 0 40px;
}
#login h1 a {
  width: 260px;
  height: 145px;
  margin: 0 auto 28px;
  background: url("$logo") center / contain no-repeat;
  filter: drop-shadow(0 4px 0 rgba(0, 0, 0, 0.25));
}
.login form {
  margin-top: 0;
  padding: 28px 28px 24px;
  border: 3px solid var(--comal);
  border-radius: 18px;
  background: var(--masa);
  box-shadow: 10px 10px 0 var(--comal);
}
.login label {
  font-family: "Barlow Condensed", "Arial Narrow", sans-serif;
  font-size: 17px;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--serrano);
}
.login form .input,
.login input[type="text"],
.login input[type="password"],
.login input[type="email"] {
  min-height: 48px;
  margin-top: 4px;
  border: 2px solid var(--comal);
  border-radius: 12px;
  background: #fff;
  box-shadow: none;
  font-size: 18px;
}
.login form .input:focus,
.login input[type="text"]:focus,
.login input[type="password"]:focus {
  border-color: var(--comal);
  box-shadow: 0 0 0 3px var(--maiz);
  outline: none;
}
.login .button.wp-hide-pw { color: var(--comal); min-height: 48px; top: 4px; }
.login .button.wp-hide-pw:focus { box-shadow: 0 0 0 3px var(--maiz); border-color: transparent; }
.login input[type="checkbox"] { border: 2px solid var(--comal); accent-color: var(--salsa); }
.login input[type="checkbox"]:checked::before { content: none; }
.login input[type="checkbox"]:checked { background: var(--salsa); }
.login input[type="checkbox"]:focus { box-shadow: 0 0 0 3px var(--maiz); border-color: var(--comal); }
.login .forgetmenot label { font-family: "Outfit", system-ui, sans-serif; font-size: 15px; font-weight: 500; letter-spacing: 0; text-transform: none; color: var(--comal); }
.login .button-primary,
.wp-core-ui .button-primary {
  min-height: 46px;
  padding: 0 24px;
  border: 2px solid var(--comal);
  border-radius: 999px;
  background: var(--salsa);
  box-shadow: 3px 3px 0 var(--comal);
  font-family: "Barlow Condensed", "Arial Narrow", sans-serif;
  font-size: 18px;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  text-shadow: none;
  color: #fff;
  transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
}
.login .button-primary:hover,
.wp-core-ui .button-primary:hover {
  border-color: var(--comal);
  background: var(--salsa-deep);
  color: #fff;
}
.login .button-primary:active { transform: translate(3px, 3px); box-shadow: none; }
/* WordPress achica el botón en pantallas chicas: se mantiene el tamaño de la marca. */
@media screen and (max-width: 782px) {
  .login .button-primary, .wp-core-ui.login .button-primary { min-height: 46px; padding: 0 24px; font-size: 18px; line-height: 1; }
}
.login .button-primary:focus,
.wp-core-ui .button-primary:focus {
  border-color: var(--comal);
  box-shadow: 3px 3px 0 var(--comal), 0 0 0 4px var(--maiz);
  outline: none;
}
/* Avisos ("You are now logged out", errores) */
.login .notice,
.login .message,
.login #login_error {
  margin-bottom: 18px;
  border: 3px solid var(--comal);
  border-left-width: 10px;
  border-left-color: var(--serrano);
  border-radius: 14px;
  background: var(--masa);
  box-shadow: none;
  color: var(--comal);
}
.login #login_error,
.login .notice-error { border-left-color: var(--salsa-deep); }
/* Links bajo el formulario */
.login #nav,
.login #backtoblog {
  padding: 0 4px;
  font-size: 15px;
}
.login #nav a,
.login #backtoblog a,
.login .privacy-policy-page-link a {
  color: var(--masa);
  text-decoration: underline;
  text-underline-offset: 3px;
}
.login #nav a:hover,
.login #backtoblog a:hover,
.login .privacy-policy-page-link a:hover { color: var(--maiz); }
.login a:focus { box-shadow: none; outline: 3px dashed var(--maiz); outline-offset: 3px; }
/* Selector de idioma */
.language-switcher { position: relative; z-index: 1; }
.language-switcher label .dashicons { color: var(--masa); }
.language-switcher .button { border: 2px solid var(--comal); border-radius: 999px; background: var(--masa); color: var(--comal); }
CSS;

  wp_register_style('tacos-el-guero-login', false, array('login'), null);
  wp_enqueue_style('tacos-el-guero-login');
  wp_add_inline_style('tacos-el-guero-login', $css);
});

// El logo lleva al sitio, no a wordpress.org.
add_filter('login_headerurl', function () {
  return home_url('/');
});
add_filter('login_headertext', function () {
  return teg('name');
});
