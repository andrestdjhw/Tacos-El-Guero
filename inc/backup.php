<?php
/**
 * Respaldo de UpdraftPlus: la parte "Themes" solo guarda lo que se usa en producción.
 *
 * Se excluye lo de desarrollo: node_modules (dependencias de npm, cientos de MB), src
 * (código fuente de React y Tailwind; lo que corre es build/), el repositorio git y los
 * archivos de configuración y notas. El código fuente vive en git.
 * Para restaurar y seguir desarrollando: clonar el repo y correr `npm install`.
 *
 * UpdraftPlus gratis no tiene campo de exclusiones para temas; usa este filtro.
 * Las rutas son relativas a wp-content/themes.
 */

add_filter('updraftplus_include_themes_exclude', function ($exclude) {
  $theme = basename(get_stylesheet_directory());
  $dev   = array(
    'node_modules',
    'src',
    '.git',
    '.gitignore',
    '.claude',
    'package.json',
    'package-lock.json',
    'BRIEF.md',
    'CLAUDE.md',
  );
  foreach ($dev as $path) {
    $exclude[] = $theme . '/' . $path;
  }
  return $exclude;
});

// Archivos basura de macOS en cualquier carpeta.
add_filter('updraftplus_exclude_file', function ($excluded, $path) {
  return $excluded || basename($path) === '.DS_Store';
}, 10, 2);
