<?php
/**
 * Verificación de reCAPTCHA v3 para los formularios (BRIEF 4.12).
 *
 * EmailJS solo valida reCAPTCHA v2 por su cuenta, así que el token v3 se
 * revisa aquí, en WordPress, antes de que el navegador mande el correo.
 * Complementa (no sustituye) la lista de dominios permitidos en EmailJS.
 */

if (!defined('ABSPATH')) {
  exit;
}

const TEG_RECAPTCHA_MIN_SCORE = 0.5;

add_action('rest_api_init', function () {
  register_rest_route('teg/v1', '/verify', array(
    'methods'             => 'POST',
    'permission_callback' => '__return_true',
    'args'                => array(
      'token'  => array('type' => 'string', 'required' => false),
      'action' => array('type' => 'string', 'required' => false),
    ),
    'callback'            => 'teg_verify_recaptcha',
  ));
});

function teg_verify_recaptcha(WP_REST_Request $request) {
  // Sin clave secreta configurada (desarrollo): no se bloquea el envío.
  if (!defined('TEG_RECAPTCHA_SECRET') || !TEG_RECAPTCHA_SECRET) {
    return array('ok' => true, 'skipped' => true);
  }

  $token = (string) $request->get_param('token');
  if ($token === '') {
    return new WP_REST_Response(array('ok' => false), 400);
  }

  $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
    'timeout' => 8,
    'body'    => array(
      'secret'   => TEG_RECAPTCHA_SECRET,
      'response' => $token,
      'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
    ),
  ));

  if (is_wp_error($response)) {
    return new WP_REST_Response(array('ok' => false), 502);
  }

  $body   = json_decode(wp_remote_retrieve_body($response), true);
  $action = (string) $request->get_param('action');
  $ok     = !empty($body['success'])
    && ($body['score'] ?? 0) >= TEG_RECAPTCHA_MIN_SCORE
    && (!$action || ($body['action'] ?? '') === $action);

  return new WP_REST_Response(array('ok' => $ok), $ok ? 200 : 403);
}

/** Datos de los formularios para React (window.TEG.forms). Sin secretos. */
function teg_forms_js_data() {
  $forms = teg('forms', array());
  return array(
    'emailjs'          => array(
      'publicKey'         => $forms['emailjs_public_key'] ?? '',
      'serviceId'         => $forms['emailjs_service_id'] ?? '',
      'templateBusiness'  => $forms['emailjs_template_business'] ?? '',
      'templateAutoreply' => $forms['emailjs_template_autoreply'] ?? '',
    ),
    'recaptchaSiteKey' => $forms['recaptcha_site_key'] ?? '',
    'verifyUrl'        => rest_url('teg/v1/verify'),
    'thankYouUrl'      => home_url('/thank-you/'),
  );
}
