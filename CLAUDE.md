# Tacos El Güero — tema de WordPress

Lee `BRIEF.md`. El copy en inglés es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases. No inventes reseñas, calificaciones, número de reseñas, años, ventas, premios, ingredientes, cortes, tiempos de espera, horarios ni precios que no estén en `data/menu.json`. Cuando encuentres `[PENDIENTE]` o `[CONFIRMAR]`, deja un comentario `<!-- TODO: ... -->` en la plantilla y no muestres ese texto.

## Estructura
- React + Tailwind v4 para los componentes globales: Header (Navbar, barra superior, modal de pedido), Footer (+ barra fija móvil), Chatbot, Contact Form, y widgets como `TacoBuilder`. Viven en `src/components/` y se montan en `src/index.js`.
- Las páginas son plantillas PHP con clases de Tailwind (`front-page.php`, `page-{slug}.php`, …).
- Datos del negocio, links de Toast y banderas `[CONFIRMAR]`: `inc/config.php`. Nunca escribir esos valores a mano.
- Menú y precios: `data/menu.json` (helpers `teg_price()`, `teg_item()`, `teg_item_link()` en `inc/helpers.php`).
- SEO (meta, OG, JSON-LD): `inc/seo.php`. Navegación y FAQ: `inc/content.php`.
- React lee los datos de `window.TEG` (se arma en `functions.php`).
- Animaciones: `src/lib/motion.js` (GSAP + ScrollTrigger + SplitText). Funcionan por reglas (h2.t-display, tarjetas, ilustraciones, fotos, cenefas…), así que las páginas nuevas se animan solas. `data-no-motion` excluye un bloque; `data-m-stagger` anima sus hijos en cascada. Respetan `prefers-reduced-motion`.

## Comandos
- `npm start` — compila JS y Tailwind en modo watch.
- `npm run build` — compilación de producción (genera `build/`).
