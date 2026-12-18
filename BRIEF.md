# BRIEF — Sitio nuevo de Tacos El Güero · Wisconsin Dells

**Cliente:** Tacos El Güero (taquería, abrió en 2025) · mismo grupo que San Antonio Mexican Restaurant
**Local:** 231 Broadway, Wisconsin Dells, WI 53965 · (608) 253-0012
**Sitio actual:** https://tacoselguero.toast.site (sitio de **Toast Websites**, con pedidos en línea, lealtad y tarjetas de regalo de Toast)
**Para:** Daniel (Dani) y Ricardo, para usar con Claude Code dentro de la carpeta del tema
**Preparado por:** 828 Marketing Solutions · 9 dic 2026 · v2 (layout propio, distinto al de Bobalicious)
**Fuentes:** Propuesta de marca Tacos El Güero (828, jul 2026), reporte "Inteligencia Estratégica de Mercado — San Antonio & Tacos El Güero" de Manuel Luna (50 láminas, 2026), sitio actual, menú, precios y horario de Toast (revisados el 9 dic 2026), y el brief de Bobalicious (mismo Broadway, mismo esquema con Toast).

> Idiomas: lo que es para el equipo está en español. **Todo el texto del sitio está en inglés y es el texto final.** Lo que está entre `[PENDIENTE: …]` o `[CONFIRMAR: …]` no se publica hasta que se llene.

---

## 0. Cómo usar este archivo con Claude Code

1. Guarda este archivo como `BRIEF.md` en la raíz de la carpeta del tema (junto a `functions.php`).
2. En el `CLAUDE.md` del tema (o en el primer mensaje) pon:
   > "Lee BRIEF.md. El copy en inglés es final: úsalo **literal**, sin reescribirlo, resumirlo ni agregar frases. No inventes reseñas, calificaciones, número de reseñas, años, ventas, premios, ingredientes, cortes, tiempos de espera, horarios ni precios que no estén en `menu.json`. Cuando encuentres `[PENDIENTE]` o `[CONFIRMAR]`, deja un comentario `<!-- TODO: ... -->` en la plantilla y no muestres ese texto."
3. **Este sitio NO tiene checkout propio.** Toast hace los pedidos, el cobro, las tarjetas de regalo y el programa de lealtad. El sitio de WordPress se encarga de que el turista **entienda en 3 segundos qué venden, cuánto cuesta y dónde están**, de posicionar en Google, y de mandar a Toast con un clic (secciones 4.0 y 9).
4. Construye en este orden: `menu.json` y helper de links de Toast → componentes globales → Home → Menu → Tacos → Quesabirria → Plan Your Visit → Our Story → Rewards & Gift Cards → FAQ → Drinks → Groups → artículos.
5. **Dirección visual:** la propuesta de marca (jul 2026): verde Chile Serrano, rojo Salsa Brava, crema Masa Madre, logo script "Tacos el Güero" con banner "Homemade Tortillas", estampado de talavera e ilustraciones con doble contorno. El reporte pide **"verse claro y rápido, no explicar demasiado"**: foto grande de comida, precio a la vista, dos botones (pedir y llegar). **Mockups (aprobados por Eunice, 9 dic 2026): el resto del Home es igual en los tres; cambia solo el hero. Hay 3 opciones de hero para que elijas (sección 4.1): `mockup-home-v3a.png` (A · Plato, recomendado), `mockup-home-v3b.png` (B · Mural) y `mockup-home-v2.png` (C · Foto a todo lo ancho). Cada uno tiene su versión `-mobile.png` y `-mobile-first-screen.png`, y su `.html` para abrir en el navegador. El v1 queda descartado. El logo y los íconos de `assets/` son recortes del manual para el mockup; para el sitio se usan los SVG originales.**

---

## 1. PENDIENTES (llenar antes de publicar)

### Bloquean el lanzamiento
- [ ] **[PENDIENTE: logo en vector]** Del branding (lo tiene el equipo de diseño de 828): SVG del logo principal (con banner "Homemade Tortillas"), horizontal, "el Güero" corto, monograma "TG", versión en crema para fondos verdes y rojos. Más las ilustraciones de apoyo (taco, salsa, chile, guacamole, limón, botella) y el patrón de talavera en SVG. **Ilustraciones de producto recibidas (17 dic 2026):** 16 PNG oficiales en la biblioteca de medios (`Ilustracion_01`–`16`), aplicadas en el sitio como WebP en `assets/img/ilustraciones/`.
- [ ] **[PENDIENTE: licencias web de Thrillington y Brandon Grotesque]** Thrillington solo se usa dentro del logo (va como imagen). Brandon Grotesque: si 828 no tiene la licencia web (Adobe Fonts la incluye), se usa **Outfit** de Google Fonts. Barlow Condensed es libre (Google Fonts). Ver sección 8.
- [ ] **[PENDIENTE: fotos reales]** Lista en la sección 7. La foto principal de todo el sitio es **la quesabirria con consomé y el queso estirándose** (el reporte la pide como imagen principal en Google y en el sitio). Nada de stock ni IA. Las fotos del manual de marca son mockups; no se usan en el sitio.
- [ ] **[PENDIENTE: link oficial de pedidos]** Hoy los botones del sitio de Toast van a `tacoselguero.toast.site/order`. Al quitar Toast Websites esa URL deja de existir. Hay que copiar de Toast Web › Online Ordering el link público tipo `https://www.toasttab.com/local/order/tacos-el-guero-231-broadway` y confirmarlo (sección 4.0).
- [ ] **[PENDIENTE: link de alta en lealtad]** El de hoy es `tacoselguero.toast.site/join-our-loyalty`. Copiar el link oficial de Toast Loyalty.
- [ ] **[PENDIENTE: ID de GA4 y de Meta Pixel]** Los da Carlos (sección 9). Dani solo los pega en WordPress. Carlos los pega también en Toast.
- [ ] **[PENDIENTE: dominio]** El sitio vive en un subdominio de Toast (`tacoselguero.toast.site`). **No hay dominio propio.** Propuesta: `tacoselguerowi.com` o `tacoselguerodells.com` (revisar disponibilidad; el cliente decide). Se compra a nombre del cliente con acceso para 828.
- [ ] **[CONFIRMAR: pedidos]** Toast dice "Only accepting scheduled orders" y el sitio actual dice "Delivery Or Pickup". ¿Aceptan pedidos para ya o solo programados? ¿Hay delivery por Toast? ¿DoorDash o Uber Eats? El sitio empuja **pickup** (el reporte recomienda que el delivery no pase del 15–20% del ingreso). Si solo es programado, los botones dicen "Order Ahead" y no "Order Now". **Respuesta parcial (17 dic 2026):** hay delivery por **DoorDash y Uber Eats** (links en `inc/config.php`; flotante "Delivery" abajo a la izquierda en escritorio). Sigue pendiente: pedidos para ya vs. programados y delivery por Toast.

### El cliente debe confirmar (si algo no es cierto, se borra la frase completa)
- [ ] **Los 10 cortes:** asada, pastor, tinga, suadero, carnitas, cabeza, buche, chorizo, tripas y lengua (vienen del branding). En Toast los tacos dicen "your choice of meat" y no se listan. Confirmar **cuáles hay todos los días**, de qué animal es cada uno (tripas de res o de cerdo) y si alguno cuesta más. La página Tacos describe cada corte (sección 4.3); si uno no existe, se quita su tarjeta.
- [ ] **Tortillas hechas en casa (homemade, no "handmade"):** ¿todas las tortillas de maíz se hacen en el local, todos los días? ¿Con masa de nixtamal o con harina de maíz (Maseca)? ¿Se pueden ver hacer desde la fila? El sitio dice "homemade, made fresh every day" y "you can watch them being made" solo si es cierto. Las tortillas de harina (burritos, quesadillas): ¿también son de la casa? Si no, el sitio solo habla de las de maíz.
- [ ] **Bebidas con alcohol:** el branding menciona micheladas, margaritas y cervezas, pero el menú de Toast no tiene alcohol. ¿Tienen licencia? Si sí, sumar la sección "Micheladas & Margaritas" (copy ya escrito en 4.8, marcado). Si no, esa sección no existe.
- [ ] **El Güero:** ¿quién es? Nombre del dueño o de quien da nombre a la taquería, de dónde es (estado de México), y si se puede publicar su foto (la del branding, frente al letrero). Es la historia de Our Story.
- [ ] **San Antonio Mexican Restaurant:** el reporte dice que es del mismo grupo, en 229 Broadway, con 14 años en Dells. ¿El cliente quiere que se mencione en el sitio? (Propuesta: una banda "Staying for dinner?" en Home y Visit con link a San Antonio. Es la estrategia del reporte: almuerzo en Tacos, cena en San Antonio.) Si no, se quita.
- [ ] **Tiempo de espera:** el reporte pone la meta de menos de 5 minutos por orden. **No se publica ningún tiempo** hasta que el cliente lo mida y lo confirme. El copy dice "fast" de forma general solo si el cliente está de acuerdo.
- [ ] **Asientos:** ¿hay mesas adentro? ¿afuera? ¿cuántas aprox.? Va en Plan Your Visit.
- [ ] **Estacionamiento** más cercano (Broadway tiene parquímetros y lotes municipales; confirmar cuál recomiendan).
- [x] **Horario.** Confirmado por el cliente el 15 dic 2026: Fri–Sat 10AM–10PM, Sun 10AM–9PM (lunes a jueves no se publica horario). Va igual en sitio, Toast, Google y schema.
- [ ] **Se habla español:** el reporte dice que la comunidad hispana local es la base fuera de temporada. ¿Se atiende en español? Si sí, va "Se habla español" en la barra superior y en Visit.
- [ ] **Redes:** Facebook `facebook.com/profile.php?id=61574523426725` (está en el sitio actual). El reporte usa `@tacosElGueroWI` para Instagram; confirmar que existe y el usuario exacto. ¿TikTok? Pedir que reserven un usuario corto en Facebook (ej. `facebook.com/tacoselguerodells`).
- [ ] **Reseñas reales** de Google para destacar (3–5, palabra por palabra) y la calificación actual. El widget va igual (estándar 828), pero sin número de estrellas escrito a mano.
- [ ] **Pedidos grandes y grupos** (equipos, familias grandes, grupos de waterpark). El menú ya vende tacos hasta de 10 en 10. ¿Aceptan pedidos de 30+ tacos con aviso? Si sí, va la página Groups (4.9).
- [ ] **Recargos:** ¿Toast cobra recargo por tarjeta? Si sí, se menciona en la FAQ.
- [ ] **Postres:** tres leches, flan y choco flan salen "out of stock" en Toast. ¿Siguen en el menú? Si no, se quitan de `menu.json`.

### Datos confirmados (fuente entre paréntesis)
- **Nombre visible:** Tacos El Güero (con diéresis; en URLs, correos y hashtags va sin diéresis: `tacoselguero`).
- **Dirección:** 231 Broadway, Wisconsin Dells, WI 53965 (sitio actual, Toast y branding).
- **Teléfono:** (608) 253-0012 · `tel:+16082530012` (sitio actual y Toast).
- **Año de apertura:** 2025 (branding, lámina "Sobre Tacos El Güero").
- **Horario (confirmado por el cliente, 15 dic 2026):** Fri–Sat 10:00AM–10:00PM · Sun 10:00AM–9:00PM. Lunes a jueves no se publica horario. Toast y Google deben actualizarse para coincidir.
- **Lealtad y tarjetas de regalo:** existen en Toast. Gift cards: `https://www.toasttab.com/tacos-el-guero-231-broadway/giftcards`.
- **Menú y precios:** los de Toast al 9 dic 2026 (sección 4.2).

---

## 2. Estrategia en una página

### La idea central (del reporte de Manuel)
Tacos El Güero es una **máquina de volumen**, no de experiencia: el turista decide en 15 segundos caminando por Broadway, o en 3 clics en Google Maps. Compra **velocidad, autenticidad y cero riesgo** ("comimos en una taquería de verdad, no en una cadena", y a ~$15 por persona no hay nada que justificar). Por eso el sitio **no explica: muestra**. Foto de la quesabirria, precio a la vista, "homemade tortillas", dirección y botón de pedido. El branding pone la prueba que hace creíble todo: **la tortilla hecha a mano** y **el menú completo de cortes**, que la competencia no tiene.

### Quién compra (reporte, láminas 15 y 16; branding, "Nuestro reto")
| Segmento | Qué busca | Qué le da el sitio |
|---|---|---|
| **Familia turista** (~40% del tráfico) | Hambre entre el waterpark y la siguiente actividad. Decide el papá o la mamá en el teléfono: foto, precio, rating. El niño tiene veto. | Hero con foto y precio, menú con fotos, "kid-approved" (quesadilla de queso, chips), dirección y "order ahead". |
| **Grupo de jóvenes** (~25%) | Almuerzo tardío casual, contenido para Instagram/TikTok, (bebidas si hay licencia). | Quesabirria y pizza birria como estrellas, UGC, hashtag, micheladas `[CONFIRMAR]`. |
| **Pareja** (~20%) | Algo casual, real, sin cadena. | Historia corta, cortes tradicionales, reseñas. |
| **Comunidad local e hispana** (~15%) | Cortes de verdad (cabeza, buche, tripas, lengua), consistencia, trato de vecino. Sostiene el invierno. | Página Tacos con todos los cortes, lealtad, español `[CONFIRMAR]`. |

### Qué tiene que lograr el sitio (en orden)
1. **Que el turista que busca "tacos Wisconsin Dells" o "birria Wisconsin Dells" lo encuentre y decida en segundos** (SEO local + hero claro).
2. **Pedido en línea por Toast** (pickup) — evento `order_click` y `purchase`.
3. **Visita al local** — `directions_click` y `phone_click`.
4. **Reseñas** — el reporte lo marca como la prioridad #1 del año 1 (negocio nuevo, sin historial).
5. **Lealtad** — que el local y el turista que regresa se inscriban.

### Brechas que aprovechamos (reporte, sección 7, y branding)
- **Asador Mexican Grill & Bar** (505 Broadway): cadena de Chicago, ~3.7 de rating, enfocada en mariscos. **Nosotros:** taquería, tortillas hechas en casa, cortes tradicionales.
- **Taco Bell Cantina / Qdoba:** cadenas, sin autenticidad. **Nosotros:** "real tacos", no comida rápida genérica.
- **Cinco Niños, Jose's:** restaurantes de sentarse, no compiten en el almuerzo rápido.
- **Nadie en Dells comunica tortillas hechas en casa + 10 cortes.** Ese es el territorio. (Nunca nombrar competidores en el sitio.)

### Lo que NO va en el sitio (aunque esté en el reporte)
- Ningún número del reporte (5M turistas, $2.05B, ventas, ticket, transacciones, márgenes, empleados, IBISWorld).
- Promos sugeridas por el reporte ("Miércoles de quesabirria a $12", "10% en tu próxima visita") **hasta que el cliente las apruebe**.
- "Authentic", "traditional recipe", "homemade" como adjetivos sueltos sin prueba. El branding lo prohíbe: siempre va con el hecho que lo prueba (la tortilla, el corte, el consomé).

---

## 3. Mapa del sitio

### Menú principal (escritorio)
`Menu` · `Tacos` · `Quesabirria` · `Visit` · `Rewards` · botón secundario `Directions` (borde) · botón principal `Order Ahead` (Salsa Brava).

En **"More"** (y en el footer): `Our Story` · `Drinks` · `Groups` · `Gift Cards` · `FAQ` · `Journal` · `Contact`

### Páginas
| Página | URL | Para qué | Keyword principal (volumen: `[PENDIENTE: Carlos/SEO saca volúmenes en Keyword Planner]`) |
|---|---|---|---|
| Home | `/` | Decidir en segundos, pedir, llegar, ver reseñas | tacos Wisconsin Dells |
| Menu | `/menu/` | Menú completo con precios, fotos y link de pedido | Mexican food menu Wisconsin Dells |
| Tacos | `/tacos/` | Los 10 cortes + tortillas hechas en casa (SEO y local hispano) | tacos Wisconsin Dells · taqueria Wisconsin Dells |
| Quesabirria | `/quesabirria/` | El ítem más fotografiado; SEO birria | birria Wisconsin Dells · quesabirria near me |
| Burritos & More | `/burritos-and-more/` | Burritos, bowls, quesadillas, mulitas, sopes, fries | burrito Wisconsin Dells |
| Drinks | `/drinks/` | Aguas frescas, Jarritos, Mexican Coke (+ micheladas `[CONFIRMAR]`) | horchata Wisconsin Dells |
| Plan Your Visit | `/visit/` | Dirección, horario, estacionamiento, cómo llegar | Mexican restaurant Broadway Wisconsin Dells |
| Our Story | `/our-story/` | Quién es El Güero y por qué la tortilla hecha en casa (E-E-A-T) | homemade tortillas Wisconsin Dells |
| Rewards & Gift Cards | `/rewards/` | Lealtad y tarjetas de regalo (links a Toast) | — |
| Groups & Big Orders | `/groups/` | Pedidos grandes `[CONFIRMAR]` | taco catering Wisconsin Dells |
| FAQ | `/faq/` | Preguntas reales; schema FAQPage | — |
| Journal | `/journal/` | 4 artículos (sección 5.10) | — |
| Contact | `/contact/` | Formulario corto | — |
| Privacy · Terms · Thank You | `/privacy-policy/` · `/terms/` · `/thank-you/` (noindex) | Legales | — |

### Redirecciones
El sitio actual está en `tacoselguero.toast.site` (subdominio de Toast), no en un dominio del cliente, así que no hay 301 que poner en WordPress. Al quitar Toast Websites:
- Confirmar con Toast si el subdominio redirige a algún lado o se apaga. Si Toast permite poner un link de "sitio externo", apuntarlo al dominio nuevo.
- Actualizar el sitio web en: Google Business Profile, Facebook, Travel Wisconsin (tiene ficha de Tacos El Güero), Yelp, TripAdvisor, Apple Maps.

---

## 4. Páginas y copy

### 4.0 Componentes globales

#### Links de Toast (una sola fuente; nunca escritos a mano en plantillas)
Crear en el tema `inc/toast-links.php` (o página de opciones con ACF):

| Clave | URL | Estado |
|---|---|---|
| `order` | `[PENDIENTE: link público de Online Ordering, probable https://www.toasttab.com/local/order/tacos-el-guero-231-broadway]` | Copiar de Toast Web y probar |
| `order_item_base` | `{order}/item-{slug}_{guid}` | Formato de Toast (igual que Bobalicious). El `guid` de cada artículo va en `menu.json`. |
| `gift_cards` | `https://www.toasttab.com/tacos-el-guero-231-broadway/giftcards` | Confirmado (9 dic 2026) |
| `loyalty` | `[PENDIENTE: link oficial de Toast Loyalty]` | Hoy: `tacoselguero.toast.site/join-our-loyalty` |
| `maps` | `https://www.google.com/maps/search/?api=1&query=Tacos+El+G%C3%BCero+231+Broadway+Wisconsin+Dells+WI+53965` | Cambiar por el link "Compartir" del GBP cuando lo tengamos |
| `review` | `[PENDIENTE: link directo de reseña del GBP]` | GBP › Pedir reseñas |

Reglas:
- Todos los links a Toast llevan UTM: `?utm_source=website&utm_medium=button&utm_campaign={lugar}` (ej. `home_hero`, `menu_item`, `sticky_mobile`, `quesabirria_page`).
- Todos disparan `order_click` con `button_location` (sección 9).
- Si un artículo no tiene `guid`, su botón va a `order`. Nunca a un link roto.
- En escritorio abren en pestaña nueva (`target="_blank" rel="noopener"`); en móvil, en la misma.

#### `menu.json` (fuente única del menú)
- **Recomendado: CPT "Menu Item" con ACF** (el cliente puede cambiar precios y marcar "agotado" en wp-admin). Campos: `name`, `category`, `description` (la de 4.2, literal), `price` (texto, ej. "$4.75"), `toast_guid`, `toast_slug`, `badges` (`Fan favorite`, `Kid-approved`, `Spicy` solo si está confirmado), `image`, `alt`, `available`.
- Debajo de cada lista de precios: *"Prices as of [PRICE_DATE]. Final price and availability are confirmed when you order on Toast."*
- Responsable de actualizar precios: `[PENDIENTE]`.

#### Barra superior (escritorio; en móvil se esconde)
`231 Broadway, Wisconsin Dells` (link a Maps) · punto verde + `Open today · [HOURS_TODAY]` (se calcula del horario) · `(608) 253-0012` · íconos de Facebook, Instagram y TikTok · `[Se habla español — CONFIRMAR]`

Fondo Chile Serrano, texto Masa Madre, Barlow Condensed 14px en mayúsculas con espaciado.

#### Navbar (fija, React)
- Fondo Chile Serrano. **Logo al centro** (versión crema), como el letrero de la fachada; a la izquierda Menu · Tacos · Quesabirria, a la derecha Visit · Rewards · **More ▾** (desplegable con Burritos & More, Drinks, Our Story, Gift Cards, FAQ y Contact) y el botón **Order Ahead** (Salsa Brava). En móvil, "More" va en el menú móvil y en el footer.
- Debajo, borde de toldo festoneado en Chile Serrano (ver mockup v2).
- Logo centrado en la barra (mismo espacio arriba y abajo). Al hacer scroll se encoge a 72px y el logo baja a 56px. En móvil: logo a la izquierda + Order Ahead; Directions vive en la barra fija.

#### Modal de pedido (aparece al dar clic en "Order Ahead" del header, **no** al cargar la página)
- **Título:** Order ahead. Skip the line.
- **Texto:** Pick up at 231 Broadway, Wisconsin Dells.
- **Botón 1 (principal):** Order for Pickup → `order`
- **Botón 2:** `[CONFIRMAR delivery]` Order Delivery → `order`
- **Botón 3:** Buy a Gift Card → `gift_cards`
- **Link:** Join Rewards → `loyalty`
- **Línea chica:** Ordering is powered by Toast. Earn rewards with every order.

#### Barra fija en móvil (estándar 828, adaptada a turista)
Dos botones del mismo ancho: **Order Ahead** (Salsa Brava) · **Directions** (Chile Serrano). El teléfono vive en el menú hamburguesa y en Visit.

#### Tira de confianza (debajo del hero, fondo Masa Madre, con las ilustraciones de apoyo del manual)
- **Homemade tortillas** — Made fresh in our kitchen, every day.
- **Every cut** — From asada to lengua. No shortcuts.
- **On Broadway** — Steps from the river walk and the shops. `[CONFIRMAR referencia; si no, "Right in downtown Wisconsin Dells."]`
- **Order ahead** — Skip the line with pickup on Toast.

#### Widget de reseñas (estándar 828: arriba en el Home, justo después de la tira de confianza)
Trustindex (o el que use 828) conectado al GBP, con botón **"Leave a review"** → `review`.
- **Título:** The locals already know. Now you do too.
- Sin número de estrellas ni de reseñas escrito a mano.

#### Banda de UGC (antes del footer, en todas las páginas)
- **Título:** Show us the cheese pull.
- **Texto:** Tag @`[usuario de Instagram — CONFIRMAR]` and #TacosElGuero. We repost our favorites every week.
- Feed de Instagram (6 fotos) o, si no hay, 6 fotos propias en cuadrícula.

#### Footer (fondo Chile Serrano, patrón de talavera en la parte superior)
- Logo en Masa Madre · **"Homemade tortillas. Real tacos."**
- Dirección (link a Maps) · teléfono · horario completo
- Links: Menu · Tacos · Quesabirria · Burritos & More · Drinks · Plan Your Visit · Our Story · Rewards · Gift Cards · Groups · FAQ · Journal · Contact
- Botones: Order Ahead · Get Directions
- Redes · Privacy · Terms · Cookie Settings
- "© 2026 Tacos El Güero" · **"Crafted by 828 Marketing Solutions"** (link a 828)

---

### 4.1 Home — `/` (mockups v3a, v3b y v2; el v1 queda descartado porque repetía la estructura de Bobalicious)
**Meta title:** Tacos El Güero | Homemade Tortilla Tacos in Wisconsin Dells
**Meta description:** Real tacos on homemade corn tortillas, made fresh every day. Quesabirria, burritos and 10 traditional cuts at 231 Broadway, Wisconsin Dells. Order ahead.

**Concepto del layout (v2):** la taquería de letrero pintado y menú impreso. Navbar verde con el logo **al centro** como letrero (links a los lados), borde de toldo festoneado, hero a todo lo ancho con foto, el menú de tacos como **hoja de menú impreso** con puntos guía y precio, reseñas como **tickets de la caja**, tarjeta de lealtad **perforada**. Nada de filas de tarjetas iguales.

**Hero — 3 opciones aprobadas (Dani elige con Eunice; el copy es el mismo en las tres)**
- **H1:** Homemade tortillas. **Real tacos.**
- **Texto:** Homemade corn tortillas, made fresh every day. Ten traditional cuts, from asada to lengua. Quesabirria with consomé for dipping.
- **Sticker de precio** (Maíz Dorado, borde punteado, girado): TACOS $4.75 EACH
- **Botones:** Order Ahead → `order` (`home_hero`) · See the Menu → `/menu/`
- **Imagen:** quesabirria con consomé. **Alt:** "Quesabirria tacos with melted cheese and a cup of birria consomé at Tacos El Güero in Wisconsin Dells"

| Opción | Mockup | Cómo es | Cuándo conviene |
|---|---|---|---|
| **A · Plato (recomendada)** | `mockup-home-v3a.png` | Fondo Salsa Brava con puntos sutiles. Título grande a la izquierda ("Real tacos." en Maíz Dorado), botones crema y verde. A la derecha, la foto de la comida **recortada en círculo como plato** con borde crema, rodeada de 3 ilustraciones del manual (limón, consomé, guacamole) y el sticker de precio. El plato se sale por abajo del hero. | Es la que cumple el reporte (la quesabirria es lo primero que se ve) y se siente como la bolsa roja del manual. Necesita una foto **cenital** (desde arriba) de un plato. |
| **B · Mural** | `mockup-home-v3b.png` | Fondo Chile Serrano con las ilustraciones del manual repartidas como el mural del local. Al centro, un **letrero crema** con borde punteado rojo que tiene el logo grande, el título, los botones y "Open today". El sticker de precio va en la esquina del letrero. | Si todavía no hay buena foto: funciona sin foto. Si se elige, **la navbar no lleva logo al centro** (se repetiría): usar los links a la izquierda y el botón a la derecha. |
| **C · Foto a todo lo ancho** | `mockup-home-v2.png` | Foto de la quesabirria de fondo con degradado oscuro y texto centrado en blanco ("Real tacos." en rojo con contorno crema). | Solo si la foto horizontal es excelente y deja espacio limpio en el centro. |

**Placa de confianza** (crema, borde Comal, sombra de sticker, montada sobre el borde inferior del hero; textos de 4.0 "Tira de confianza")

**Reseñas como tickets** (widget de Trustindex con estilo de ticket: fondo blanco, Courier, borde dentado abajo, ligeramente girados)
- Etiqueta: REAL REVIEWS FROM GOOGLE
- **H2:** The locals already know. Now you do too.
- **Botón:** Leave a review → `review`

**Pick your taco** (fondo Chile Serrano; encima una hoja de menú impreso crema con marco rojo)
- Etiqueta: EVERY CUT. NO SHORTCUTS.
- **H2:** Pick your taco
- Subtítulo: On a homemade corn tortilla · cilantro & onion · $4.75 each
- Los 10 cortes en dos columnas, nombre + puntos guía + precio + la descripción corta de 4.3 (asada, pastor, tinga, suadero, carnitas | cabeza, buche, chorizo, tripas, lengua). `[CONFIRMAR cada corte]`
- **Selector "How many?"** 1–10 (componente React): al elegir, cambia el total ($4.75 × n, de `menu.json`) y el botón **Order these** lleva al artículo "Order of n Tacos" de Toast (`home_taco_builder`).
- Pie: Mix and match your cuts. Add a cup of consomé for $3.99. · Link: Full menu: burritos, sopes, mulitas & more →

**Homemade, every day** (crema; título a la izquierda y texto a la derecha; abajo 3 fotos de proceso numeradas)
- **H2:** Homemade tortillas. **Every single day.**
- **Texto:** Everyone says "authentic." We'd rather show you. Every corn tortilla at Tacos El Güero is homemade, made fresh every day in our kitchen on Broadway. It's the first thing you'll taste and the reason people come back.
- Paso 1 — **The masa** — Fresh corn masa, every morning. `[CONFIRMAR proceso]`
- Paso 2 — **Pressed in our kitchen** — Fresh, every day. `[CONFIRMAR]`
- Paso 3 — **Off the comal** — Straight to your taco.

**Quesabirria** (fondo Comal Negro, entre dos cenefas de papel picado; foto vertical en arco al centro)
- Etiqueta: THE ONE EVERYBODY FILMS · **H2:** Quesabirria
- Izquierda, "cómo se come": 1 **Dip it** — Straight into the consomé. · 2 **Squeeze the lime** — A little goes a long way. · 3 **Drink the consomé** — When the tacos are gone. Nobody's judging.
- Derecha, lista con precios: Quesabirria con Consomé $18.99 · Pizza Birria $21.99 · Quesabirria Side $5.99 (descripciones de 4.2) · **Botón:** Order quesabirria
- Al centro: foto o video vertical del queso estirándose. **Alt:** "Quesabirria taco being dipped in birria consomé with melted cheese stretching"

**Not a taco person today?** (crema; ilustraciones del manual en vez de fotos)
- **H2:** Not a taco person today? · **Texto:** Same meats, more ways. Easy wins for the kids, too.
- Quesadilla $13.99 (Cheese-only $11.99. Kid-approved.) · Burrito $13.99 (Or a bowl, no tortilla needed.) · Guac & Chips $9.99 · Sope $6.99 · Specialty Fries $13.99

**Visit** (foto de la fachada de noche a todo lo ancho; encima una tarjeta verde tipo letrero)
- Pastilla roja: OPEN TODAY · [HOURS_TODAY]
- **H2:** 231 Broadway. You can't miss the sign.
- **Texto:** Downtown Wisconsin Dells. Walk in, order at the counter, eat here or take it to go. `[CONFIRMAR mesas]`
- Horario completo · **Botones:** Get Directions · (608) 253-0012
- `[CONFIRMAR]` **Staying for dinner?** Our family also runs San Antonio Mexican Restaurant next door at 229 Broadway.

**Quick answers** (4 preguntas de 4.11 en cuadrícula 2×2, abiertas, con schema FAQPage)

**Rewards** (banda Maíz Dorado con tarjeta de lealtad perforada ilustrada)
- **H2:** Earn tacos while you eat tacos.
- **Texto:** Join Tacos El Güero Rewards and earn points every time you order, in person or online.
- **Botones:** Join Rewards → `loyalty` · Gift Cards → `gift_cards`
- La tarjeta es ilustración; no muestra reglas de puntos hasta confirmarlas en Toast.

**UGC** (masonry de 6 con un video; "#TACOSELGUERO" gigante de fondo en rojo al 8%) — textos de 4.0 · **Footer** centrado (4.0)

---

### 4.2 Menu — `/menu/`
**Meta title:** Menu | Tacos El Güero, Wisconsin Dells
**Meta description:** Tacos on homemade corn tortillas, quesabirria, burritos, mulitas, sopes and aguas frescas, with prices. Order ahead for pickup at 231 Broadway.

- **H1:** The Menu
- **Texto:** Every taco is served on a homemade corn tortilla with cilantro and onion. Pick your cut, pick how many, and we'll take it from there.
- Filtros fijos arriba (chips): Tacos · Quesabirria · Burritos · Quesadillas & More · Sides · Drinks · Desserts
- Cada artículo: foto (si hay), nombre, descripción, precio, botón **Add on Toast** → `order_item_base` con UTM `menu_item`.
- **Menú en HTML** (no PDF ni imagen; Google y las IA tienen que poder leerlo).

**Descripciones finales** (más cortas que las de Toast; Toast puede quedarse con las suyas):

**Tacos**
| Artículo | Precio | Descripción para el sitio |
|---|---|---|
| Order of 1 Taco | $4.75 | Your choice of cut on a homemade corn tortilla, with cilantro and onion. |
| Order of 2–10 Tacos | $9.50 · $14.25 · $19.00 · $23.75 · $28.50 · $33.25 · $38.00 · $42.75 · $47.50 | Same taco, more of them. Mix and match your cuts. (Mostrar como selector "How many?" 1–10 con el precio que cambia; cada número lleva a su artículo de Toast.) |
| Taco Dinner | $18.99 | Three tacos, your choice of cuts, with Mexican rice and beans. |

**Quesabirrias**
| Quesabirria con Consomé | $18.99 | Three crispy birria tacos with melted cheese and slow-braised beef, topped with onion and cilantro. Consomé on the side for dipping. |
| Pizza Birria | $21.99 | Shredded beef birria and melted cheese in a golden, pizza-style tortilla. Cilantro, onion and consomé for dipping. |
| Quesabirria Side | $5.99 | One crispy birria taco with melted cheese. The perfect add-on. |
| Consomé Side | $3.99 | Slow-simmered birria broth with onion and cilantro. For dipping, or for sipping. |

**Burritos**
| Burrito | $13.99 | Flour tortilla with your choice of meat, beans, lettuce, tomato, cheese and sour cream. |
| Burrito Dinner | $17.99 | A big burrito with your choice of meat, beans, lettuce, tomato and cheese. Rice, beans and sour cream on the side. |
| Burrito Bowl | $13.99 | Everything you love in the burrito, over rice. No tortilla needed. |

**Quesadillas, Mulitas & Sopes**
| Quesadilla | $13.99 | Your choice of meat and melted Chihuahua cheese in a golden flour tortilla. Lettuce, tomato and sour cream on the side. |
| Quesadilla de Queso | $11.99 | Just melted Chihuahua cheese in a crispy flour tortilla. Kid-approved. |
| Mulita | $8.99 | Your choice of meat, Chihuahua cheese, onion, cilantro and guacamole between two corn tortillas. |
| Sope | $6.99 | A thick homemade masa base topped with your choice of meat, beans, lettuce, tomato, cheese and sour cream. Crisp outside, soft inside. |

**Appetizers & Fries**
| Nachos | $16.99 | Your choice of meat, Chihuahua cheese, beans, sour cream, onion, tomato, cilantro and guacamole. |
| Guacamole with Chips | $9.99 | Fresh guacamole made in-house, with crispy chips. `[CONFIRMAR "made in-house"]` |
| Chips and Salsa | $5.99 | Crispy chips with our homemade salsa. |
| Specialty Fries | $13.99 | Golden fries with your choice of meat, Chihuahua cheese, sour cream and guacamole. |
| Side of Fries | $5.99 | Golden, crispy, salted. |

**Sides** — lista simple con precio (de Toast): Rice and Beans $6.99 · Rice $4.99 · Beans $4.99 · Guacamole $6.99 · Avocado $5.99 · Lime $1.50 · Sour Cream $1.99 · Nopales $6.99 · Cebollitas $5.99 · Grilled Jalapeños (3) $4.99 · Chihuahua Cheese $2.99 · Chips $3.99 · **Homemade Tortillas (4) $1.99** · Clamato $3.99

**Drinks** — Horchata (small $5.50 / large $9.99) · Jamaica (small $5.50 / large $9.99) · Mexican Coke $4.99 · Jarritos (Mandarin, Fruit Punch, Lime, Pineapple, Tamarind) $4.99 · Sidral $4.99 · Sangría (soda) $4.99 · Topo Chico $4.99 · Coke / Diet Coke (can) $3.99 · Bottled Water $2.99

**Desserts** `[CONFIRMAR si siguen]` — Pastel de Tres Leches $8.99 · Flan $6.99 · Choco Flan $8.99

- **CTA al final:** Ready? Order ahead and skip the line. → `order` (`menu_bottom`)

---

### 4.3 Tacos — `/tacos/`
**Meta title:** Tacos in Wisconsin Dells | 10 Cuts, Homemade Tortillas
**Meta description:** Asada, pastor, tinga, suadero, carnitas, cabeza, buche, chorizo, tripas and lengua on homemade corn tortillas. $4.75 each at 231 Broadway.

- **H1:** Tacos in Wisconsin Dells, the way a real taquería does them
- **Intro (primera frase contesta la búsqueda):** Tacos El Güero serves ten traditional taco cuts on homemade corn tortillas, made fresh every day at 231 Broadway in downtown Wisconsin Dells. Every taco is $4.75 and comes with cilantro and onion.
- **H2:** Pick your cut

Tarjetas (ilustración o foto, nombre, una línea). **Cada una `[CONFIRMAR]` con el cliente:**
- **Asada** — Grilled steak, chopped on the board. The one everybody knows.
- **Pastor** — Marinated pork with that red chile color. A taquería classic.
- **Tinga** — Shredded chicken in a smoky chipotle-tomato sauce.
- **Suadero** — Tender beef cooked low and slow. Ask anyone from Mexico City.
- **Carnitas** — Pork braised until it falls apart, crispy at the edges.
- **Cabeza** — Slow-steamed beef head meat. Soft, rich and a local favorite.
- **Buche** — Pork stomach, cooked tender. For the ones who know.
- **Chorizo** — Mexican sausage with chile and spices, griddled.
- **Tripas** — Tripe, cooked and crisped on the plancha. Ask for it extra crispy.
- **Lengua** — Beef tongue, braised until buttery. Don't knock it till you try it.

- **H2:** First time? Here's how to order.
- 1. Pick how many. One taco or ten, same price each.
- 2. Mix your cuts. Two asada, one lengua, one pastor. Your call.
- 3. Add a side. Grilled cebollitas, jalapeños or an extra stack of tortillas.
- 4. Dip it. Add a cup of consomé for $3.99. You won't regret it.

- **H2:** It starts with the tortilla
- **Texto:** A taco is only as good as what holds it. Ours are homemade corn tortillas, made fresh every day on Broadway. Want more? Get four to go for $1.99.

- **H2 (bloque local):** The locals already know
- **Texto:** Cabeza, buche, tripas and lengua aren't on most menus in town. They're on ours, every day `[CONFIRMAR "every day"]`. If you grew up with these, welcome. If you didn't, now's the time.

- **CTA:** Order your tacos → `order` (`tacos_page`) · See the full menu
- **FAQ de la página:** "How much are tacos at Tacos El Güero?" · "What is suadero?" · "What's the difference between cabeza and lengua?" · "Are the tortillas gluten-free?" (`[CONFIRMAR]`: solo se responde si el cliente confirma que la masa es 100% maíz y no hay contaminación; si no, la pregunta no va).
- **Imagen:** tres tacos de cortes distintos sobre plato con limón y cebollitas. **Alt:** "Three street tacos on homemade corn tortillas with cilantro and onion at Tacos El Güero, Wisconsin Dells"

---

### 4.4 Quesabirria — `/quesabirria/`
**Meta title:** Quesabirria & Birria Tacos in Wisconsin Dells | Tacos El Güero
**Meta description:** Crispy quesabirria tacos with melted cheese and consomé for dipping, plus Pizza Birria. On Broadway in Wisconsin Dells. Order ahead for pickup.

- **H1:** Quesabirria in Wisconsin Dells
- **Intro:** Tacos El Güero makes quesabirria tacos with slow-braised beef birria and melted cheese, crisped on the griddle and served with a cup of consomé for dipping. Find us at 231 Broadway.
- **Video o foto grande:** el queso estirándose al sacar el taco del consomé (el clip que también va a TikTok).
- **H2:** How to eat it (yes, there's a right way)
  - Pick it up. Dip it in the consomé. Bite. Repeat.
  - Squeeze a little lime on top.
  - When the tacos are gone, drink the consomé. Nobody's judging.
- **H2:** Three ways to get your birria
  - **Quesabirria con Consomé** · $18.99 — Three tacos, one cup of consomé. The classic.
  - **Pizza Birria** · $21.99 — Birria and cheese in a pizza-size tortilla. Built for sharing (and for the camera).
  - **Quesabirria Side** · $5.99 — One taco on the side of anything else.
- **H2:** What is birria?
- **Texto:** Birria is beef slow-braised with dried chiles and spices until it pulls apart. The braising liquid becomes the consomé. Put the beef and cheese in a tortilla, crisp it up, and you've got quesabirria. `[CONFIRMAR receta: res, chiles, tiempo]`
- **CTA:** Order quesabirria → artículo de Toast (`quesabirria_page`)
- **FAQ:** "Is quesabirria spicy?" `[CONFIRMAR]` · "What's the difference between birria and quesabirria?" · "Can I get extra consomé?" (Sí, Consomé Side $3.99).
- **Alt:** "Quesabirria taco being dipped in birria consomé with melted cheese stretching, Tacos El Güero Wisconsin Dells"

---

### 4.5 Burritos & More — `/burritos-and-more/`
**Meta title:** Burritos, Quesadillas & Mulitas in Wisconsin Dells | Tacos El Güero
**Meta description:** Burritos, burrito bowls, quesadillas, mulitas, sopes and specialty fries with your choice of meat. 231 Broadway, Wisconsin Dells.

- **H1:** Burritos, bowls and everything in between
- **Intro:** Not a taco person today? Every meat on our menu also goes into burritos, bowls, quesadillas, mulitas, sopes and specialty fries. `[CONFIRMAR: ¿todos los cortes están disponibles para burritos?]`
- Bloques (foto + texto + precio + botón) con las descripciones de 4.2: Burrito, Burrito Dinner, Burrito Bowl, Quesadilla, Quesadilla de Queso, Mulita, Sope, Specialty Fries, Nachos.
- **H2:** For the kids (and the picky adults)
- **Texto:** Cheese quesadilla, chips and salsa, a side of fries. Simple, mild and ready fast.
- **CTA:** Order for pickup → `order`

---

### 4.6 Drinks — `/drinks/` (página corta)
**Meta title:** Horchata, Jamaica & Jarritos | Tacos El Güero, Wisconsin Dells
**Meta description:** Horchata, jamaica, Jarritos, Mexican Coke and Topo Chico to go with your tacos. 231 Broadway, Wisconsin Dells.

- **H1:** Something cold with your tacos
- **Texto:** Horchata and jamaica, Mexican Coke in the glass bottle, Jarritos in five flavors and Topo Chico. The classics, ice cold.
- Lista con precios (4.2).
- `[CONFIRMAR licencia]` **H2:** Micheladas & Margaritas — **Texto:** A cold michelada with your tacos is the whole point of vacation. Ask at the counter. Must be 21+. (Si no hay licencia, este bloque no existe.)
- **Alt:** "Large horchata and jamaica aguas frescas next to tacos at Tacos El Güero"

---

### 4.7 Plan Your Visit — `/visit/`
**Meta title:** Visit Tacos El Güero | 231 Broadway, Wisconsin Dells
**Meta description:** Hours, directions and parking for Tacos El Güero on Broadway in downtown Wisconsin Dells. Order ahead and skip the line.

- **H1:** Plan your visit
- **Intro:** Tacos El Güero is at 231 Broadway in downtown Wisconsin Dells, WI 53965. Walk in and order at the counter, or order ahead on Toast and pick up.
- **Bloque datos:** dirección (link a Maps) · teléfono · horario completo por día (solo los días que abren) · **Botones:** Get Directions · Order Ahead
- **H2:** Getting here
- **Texto:** We're on Broadway, the main street downtown, between the river and the shops. `[PENDIENTE: estacionamiento recomendado y tiempo en auto desde el área de los waterparks (ej. Wisconsin Dells Pkwy). El reporte pide indicaciones desde los parques; el cliente las confirma.]`
- **H2:** Eat here or take it with you
- **Texto:** `[PENDIENTE: mesas adentro/afuera]` Short on time between activities? Order ahead and your food will be ready when you walk in.
- **H2:** Busy times
- **Texto:** Summer lunch rush on Broadway is real. If you're coming between noon and 2 PM in June, July or August, order ahead. `[CONFIRMAR horas pico con el cliente]`
- `[CONFIRMAR]` **Staying for dinner?** Our family also runs San Antonio Mexican Restaurant next door at 229 Broadway.
- Mapa embebido (lazy-load).

---

### 4.8 Our Story — `/our-story/`
**Meta title:** Our Story | Tacos El Güero, Wisconsin Dells
**Meta description:** Tacos El Güero opened on Broadway in 2025 with one rule: make the tortillas in-house and keep the full taquería menu.

- **H1:** It starts with the tortilla
- **Texto (borrador sobre el storytelling aprobado; completar con datos reales del Güero):**
  In 2025, Tacos El Güero opened at 231 Broadway with a simple idea: make the tortillas in-house, every day, and serve the cuts you find at a real taquería. Not just the three or four safe ones. All of them.
  `[PENDIENTE: 2–3 frases sobre El Güero: nombre, de dónde es, cómo aprendió a hacer tacos, por qué Wisconsin Dells.]`
  We're new on Broadway, and we're fine with that. We don't have decades of history to show you. We have a tortilla you can watch being made `[CONFIRMAR]` and a menu that doesn't cut corners. Taste it and decide.
- **Bloque mantra** (fondo Salsa Brava): "We believe a real taco starts with the tortilla."
- **H2:** What we promise
  - Homemade tortillas. Every day.
  - The full menu. From asada to lengua.
  - Same welcome for first-timers and for neighbors who already know their order.
- **Foto:** El Güero frente al letrero (la del branding, si autoriza). **Alt:** "[Nombre], owner of Tacos El Güero, in front of the restaurant on Broadway in Wisconsin Dells"
- **CTA:** Come hungry → Plan your visit

---

### 4.9 Rewards & Gift Cards — `/rewards/`
**Meta title:** Rewards & Gift Cards | Tacos El Güero
**Meta description:** Earn points on every order and send Tacos El Güero gift cards. Powered by Toast.

- **H1:** Rewards & Gift Cards
- **H2:** Earn tacos while you eat tacos
- **Texto:** Join Tacos El Güero Rewards and earn points every time you order, at the counter or online. `[CONFIRMAR: cómo se ganan y canjean puntos en Toast]`
- **Botón:** Join Rewards → `loyalty`
- **H2 (id `gift-cards`):** Give the gift of tacos
- **Texto:** Gift cards for birthdays, teachers, coaches, or the friend who drove you to the Dells. Sent by email in minutes.
- **Botón:** Buy a Gift Card → `gift_cards`

---

### 4.10 Groups & Big Orders — `/groups/` `[CONFIRMAR que se aceptan]`
**Meta title:** Big Taco Orders for Groups in Wisconsin Dells | Tacos El Güero
**Meta description:** Feeding a team, a family reunion or a waterpark crew? Order tacos and quesabirria in bulk from Tacos El Güero.

- **H1:** Feeding a group? We've got tacos for days.
- **Texto:** Sports teams, family reunions, the whole cabin. Tell us how many people and when, and we'll get it ready on Broadway.
- **Formulario corto:** Name · Phone · Email · Date and pickup time · Number of people · What you'd like (texto libre) · Botón **Request my order**
- **Nota:** For orders of 30+ tacos, please give us `[PENDIENTE: horas de aviso]` hours' notice.

---

### 4.11 FAQ — `/faq/` (schema FAQPage; en el Home van las 4 primeras)
- **Where is Tacos El Güero?** At 231 Broadway in downtown Wisconsin Dells, WI 53965.
- **What are your hours?** Friday and Saturday 10 AM–10 PM, and Sunday 10 AM–9 PM.
- **Can I order ahead?** Yes. Order online through Toast and pick up at the counter.
- **Are your tortillas really homemade?** Yes. Our corn tortillas are made fresh every day in our kitchen.
- **How much is a taco?** $4.75 each, any cut. `[se actualiza desde menu.json]`
- **What cuts do you have?** Asada, pastor, tinga, suadero, carnitas, cabeza, buche, chorizo, tripas and lengua. `[CONFIRMAR]`
- **What is quesabirria?** Crispy tacos filled with slow-braised beef birria and melted cheese, served with consomé for dipping.
- **Do you have options for kids?** Yes. Cheese quesadillas, chips and salsa, fries and burritos are easy wins.
- **Do you have vegetarian options?** `[CONFIRMAR: quesadilla de queso, nopales, burrito de frijol?]`
- **Do you deliver?** `[CONFIRMAR]`
- **Is there seating?** `[CONFIRMAR]`
- **Do you serve alcohol?** `[CONFIRMAR]`
- **Do you take large orders?** `[CONFIRMAR]` Yes. See our Groups page or call (608) 253-0012.
- **¿Hablan español?** `[CONFIRMAR]` Sí. Con gusto le atendemos en español.

---

### 4.12 Contact — `/contact/`
- **H1:** Say hola
- **Texto:** Questions, big orders or feedback. Call us at (608) 253-0012 or send a message and we'll get back to you.
- **Formulario (EmailJS + reCAPTCHA v3):** Name · Email · Phone (optional) · Message · Botón **Send message**
- Correo que recibe: `[PENDIENTE: correo del cliente]`

### 4.13 Thank You — `/thank-you/` (noindex)
- **H1:** Gracias. We got your message.
- **Texto:** We'll get back to you soon. Hungry in the meantime?
- **Botones:** Order Ahead · See the Menu

---

## 5. Textos de apoyo (todo redactado)

### 5.1 Chatbot — guion (React; corto, botones rápidos)
- **Saludo:** Hola. Hungry? I can help you order, find us, or answer a quick question.
- **Botones:** Order ahead · Hours · Directions · What's good? · Big order
- **Order ahead →** Here's our online ordering. Pick up at 231 Broadway. [Order Ahead]
- **Hours →** Today we're open [HOURS_TODAY]. Full hours: Fri–Sat 10–10, Sun 10–9.
- **Directions →** We're at 231 Broadway, downtown Wisconsin Dells. [Get Directions]
- **What's good? →** First time? Get the Quesabirria con Consomé ($18.99) and one taco of something new, like suadero or lengua ($4.75). Dip everything.
- **Big order →** `[CONFIRMAR]` Call us at (608) 253-0012 or send the details on our Groups page.
- **No entiende:** I'm just the taco bot. For anything else, call (608) 253-0012.
- **Fuera de horario:** We're closed right now. We open [NEXT_OPEN]. You can still schedule an order ahead.

### 5.2 Mensajes del formulario
- Éxito: Gracias. Your message is on its way. We'll get back to you soon.
- Error: Something went wrong. Please try again, or call us at (608) 253-0012.
- Campo requerido: Please fill this in.
- Correo no válido: That email doesn't look right.

### 5.3 Correos de EmailJS
- **Al cliente (auto-respuesta)** — Asunto: We got your message · Tacos El Güero
  > Hi {{name}}, thanks for reaching out to Tacos El Güero. We got your message and we'll get back to you soon. If it's urgent, call us at (608) 253-0012. See you on Broadway. — Tacos El Güero · 231 Broadway, Wisconsin Dells
- **Al negocio** — Asunto: New website message from {{name}}
  > Name: {{name}} · Email: {{email}} · Phone: {{phone}} · Page: {{page}} · Message: {{message}}
- **Groups (al negocio)** — Asunto: Big order request: {{people}} people on {{date}}

### 5.4 Aviso de cookies
We use cookies to see what's working on our site and to show you relevant ads. [Accept] [Decline] [Settings]

### 5.5 Página 404
- **H1:** This page got eaten.
- **Texto:** The tacos are still here, though.
- **Botones:** See the Menu · Go Home

### 5.6 Open Graph
- Título: Tacos El Güero · Homemade tortillas. Real tacos.
- Descripción: Ten traditional cuts on homemade corn tortillas, plus quesabirria with consomé. 231 Broadway, Wisconsin Dells.
- Imagen: foto de quesabirria 1200×630 con logo.

### 5.7 Microcopy de botones
Order Ahead · See the Menu · Get Directions · Call Us · Join Rewards · Buy a Gift Card · Meet the Cuts · Order this · Leave a review

### 5.8 Privacy Policy (borrador; lo revisa quien lleve lo legal en 828)
Tacos El Güero ("we") runs this website. We collect what you send us through forms (name, email, phone, message) only to answer you. We use Google Analytics and the Meta Pixel to understand visits and show ads; they use cookies, which you can decline. Online orders, payments, rewards and gift cards are handled by Toast under Toast's own privacy policy (pos.toasttab.com/privacy). We don't sell your information. Questions: (608) 253-0012 · 231 Broadway, Wisconsin Dells, WI 53965. Last updated: [FECHA].

### 5.9 Terms (borrador corto)
Menu items, prices and hours on this site may change without notice. Final prices and availability are shown on Toast at checkout. Photos are for illustration. Content on this site belongs to Tacos El Güero and may not be reused without permission.

### 5.10 Artículos del Journal (`/journal/`)
Firmados por `[El Güero / dueño]`. 600–900 palabras cada uno. Primera frase contesta la pregunta.

#### Artículo 1 — `/journal/best-tacos-wisconsin-dells-guide/`
**Título:** Where to Get Real Tacos in Wisconsin Dells (and What to Order)
**Keyword:** tacos Wisconsin Dells · best tacos Wisconsin Dells
**Esquema:** Qué hace a un taco "real" (tortilla, cortes, salsa) · Cómo pedir en una taquería (por cantidad, mezclar cortes, cebollitas) · Los 10 cortes en una línea cada uno · Cuándo ir (evitar la hora pico de verano o pedir antes) · CTA a Menu y Visit. Sin nombrar competidores.

#### Artículo 2 — `/journal/what-is-quesabirria/`
**Título:** What Is Quesabirria? A First-Timer's Guide to Birria Tacos and Consomé
**Keyword:** what is quesabirria · birria tacos
**Esquema:** De dónde viene la birria · Qué es el consomé · Cómo comerla (dip, limón, tomarse el consomé) · Quesabirria vs. pizza birria · Dónde probarla en Wisconsin Dells.

#### Artículo 3 — `/journal/taco-cuts-explained/`
**Título:** Suadero, Cabeza, Buche, Lengua: Taco Cuts Explained
**Keyword:** suadero vs asada · what is buche taco · cabeza tacos
**Esquema:** Un párrafo por corte (sabor, textura, para quién) · "Si te gusta X, prueba Y" · Cómo armar una orden de 5 para probarlos.

#### Artículo 4 — `/journal/quick-lunch-wisconsin-dells-broadway/`
**Título:** A Quick, Real Lunch on Broadway Between Waterpark Days
**Keyword:** lunch Wisconsin Dells · quick food Wisconsin Dells downtown
**Esquema:** Itinerario de un día en Dells (mañana en parque, almuerzo en Broadway, tarde en el río) · Pedir antes para no esperar · Opciones para niños · Dónde estacionar `[CONFIRMAR]` · `[CONFIRMAR]` cena en San Antonio.

---

## 6. Tono y lo que se evita (voz de marca aprobada)

**Así suena** (de la propuesta de marca):
- Directo. Lo importante va primero.
- Confiado sin arrogancia. Habla con hechos (la tortilla, el corte), no con adjetivos.
- Cálido con carácter, humor que sale de la situación. **Sin signos de exclamación.**
- Frases cortas. Dos o tres ideas por párrafo.
- Inglés americano conversacional, con palabras en español del producto (consomé, suadero, aguas frescas) sin traducirlas ni ponerlas en cursiva.
- Medio informal: como alguien que conoce el lugar y te lo está recomendando.

**Frases aprobadas del manual que se pueden usar:** "Homemade tortillas. Real tacos." · "Every cut. No shortcuts." · "From asada to lengua, we don't cut corners." · "Suadero, cabeza, lengua — pick one. Or don't. Get all three." · "The locals already know. Now you do too." · "Wisconsin Dells has a lot of options. We make our tortillas by hand." · "You drove four hours. The tortillas are worth it." (esta solo en anuncios a Chicago/Minneapolis).

**Se evita:**
- **Homemade ≠ handmade** (Eunice, 9 dic 2026). Las tortillas son *homemade* (hechas en casa, en el local). Nunca decir "handmade", "made by hand", "pressed by hand" ni "no machine" salvo que el cliente lo confirme. Por eso no se usa la frase del manual "Made by hand. Every single one."
- "Authentic", "traditional recipe", "homemade" sin la prueba al lado.
- "The flavor of Mexico", "fiesta", sombreros, clichés. (El mockup web del manual usa "The Flavor of Mexico"; **no se usa**, contradice la voz de marca.)
- "Best tacos in Wisconsin" o cualquier superlativo que no podamos probar.
- Tiempos de espera ("ready in 5 minutes") hasta que el cliente lo confirme.
- Números del reporte. Precios escritos a mano fuera de `menu.json`.

---

## 7. Fotos (para Angel, Susana y José)

Lista de tomas. Luz natural o cálida, fondo de madera o del mostrador, nada de IA.

| # | Toma | Dónde va | Nombre de archivo |
|---|---|---|---|
| 1 | **Quesabirria con consomé, queso estirándose** (horizontal y vertical) | Hero Home, Quesabirria, GBP portada, OG | `quesabirria-consome-wisconsin-dells.webp` |
| 1b | **Plato desde arriba (cenital)**: quesabirria, consomé y tacos en un plato redondo, fondo liso | Hero opción A (recorte circular) | `tacos-plate-top-view-wisconsin-dells.webp` |
| 2 | Manos haciendo tortilla en la prensa/comal | Home "The tortilla", Our Story | `homemade-corn-tortillas-tacos-el-guero.webp` |
| 3 | Tres tacos de cortes distintos con limón y cebollitas | Tacos, Home "Start here" | `street-tacos-wisconsin-dells.webp` |
| 4 | Pizza birria desde arriba | Home, Quesabirria | `pizza-birria-wisconsin-dells.webp` |
| 5 | Cada corte en la plancha o en taco (10 fotos) | Tacos | `taco-{corte}-wisconsin-dells.webp` |
| 6 | Mesa familiar con burrito, quesadilla, chips y guac | Home "crew", Burritos & More | `family-mexican-food-wisconsin-dells.webp` |
| 7 | Horchata y jamaica grandes | Drinks | `horchata-jamaica-wisconsin-dells.webp` |
| 8 | Fachada con el letrero, de día y de noche | Visit, Home "Find us", schema | `tacos-el-guero-231-broadway.webp` |
| 9 | Mostrador con gente / fila en verano | Visit | `tacos-el-guero-counter.webp` |
| 10 | El Güero y el equipo | Our Story | `tacos-el-guero-team.webp` |
| 11 | Video 10–15 s: dip en el consomé (vertical) | Quesabirria, TikTok/Reels | `quesabirria-dip.mp4` |

Retoque: colores reales, sin saturar el rojo del consomé. Exportar WebP, máx. 200 KB (hero 350 KB), 2x para retina.

---

## 8. Identidad visual (Propuesta de marca 828, jul 2026)

### Concepto
"La tortilla como prueba de que aquí no se toman atajos, y el menú como prueba de que no se simplifica la tradición." Taquería de letrero pintado a mano: script con carácter, sans condensada en mayúsculas, talavera, ilustraciones con doble contorno. Se siente como la fachada del manual, no como un restaurante de cadena.

### Logo
- Principal: "Tacos el Güero" en script + banner "HOMEMADE TORTILLAS". Variantes: horizontal, "el Güero" corto, monograma "TG".
- Navbar: horizontal en Salsa Brava. Footer y fondos verdes: en Masa Madre. Favicon: "TG".
- No deformar, no poner sobre fotos sin una capa oscura.

### Paleta (hex tomados de la lámina "Paleta de color"; contraste revisado, WCAG)
| Nombre | Hex | Uso | Contraste |
|---|---|---|---|
| Chile Serrano | `#204827` | Fondo del hero, top bar, footer, texto de títulos sobre crema | Blanco 10.4:1 · sobre Masa 9.1:1 ✅ |
| Salsa Brava | `#D8313A` | Botón principal, bandas de acento, logo | Texto blanco 4.75:1 ✅ AA · **sobre Masa 4.15:1: solo texto grande (≥24px o ≥19px bold)** |
| Salsa Deep | `#B8242D` | Hover del botón, texto rojo chico sobre crema (derivado, no está en el manual) | Sobre Masa 5.5:1 ✅ |
| Masa Madre | `#F8EFDA` | Fondo general | — |
| Maíz Dorado | `#EEE31D` | Sticker de precio, etiquetas, banda Rewards | Texto Comal 13:1 ✅ · **nunca texto amarillo sobre crema** |
| Comal Negro | `#1A1919` | Texto de cuerpo | Sobre Masa 15.3:1 ✅ |
| Serrano Claro | `#61AD48` | Detalles de ilustración, punto "Open" | Solo decorativo (2.4:1 sobre crema) |
| Naranja Comal | `#E99F62` · Canela `#AD701A` · Rosa `#F4687E` | Tonos secundarios del manual: talavera e ilustraciones | Solo decorativo |

### Tailwind v4
```css
@import "tailwindcss";

@theme {
  --color-serrano: #204827;
  --color-serrano-light: #61AD48;
  --color-salsa: #D8313A;
  --color-salsa-deep: #B8242D;
  --color-masa: #F8EFDA;
  --color-maiz: #EEE31D;
  --color-comal: #1A1919;
  --color-canela: #AD701A;
  --color-naranja: #E99F62;
  --color-rosa: #F4687E;

  --font-display: "Barlow Condensed", "Arial Narrow", sans-serif;
  --font-body: "Brandon Grotesque", "Outfit", system-ui, sans-serif;

  --radius-card: 14px;
  --shadow-card: 0 6px 0 0 rgb(26 25 25 / 0.12);
}
```

### Tipografía (manual)
- **Thrillington** (script): solo en el logo y, como máximo, en una palabra decorativa por página (ej. "Gracias"). Siempre como SVG, no como fuente web.
- **Barlow Condensed** (Google Fonts): títulos H1–H3 en **mayúsculas**, 700–800; botones, etiquetas y navbar en 600 con `tracking-wide`. H1 escritorio 72–88px, móvil 44px.
- **Brandon Grotesque** (Adobe Fonts) o **Outfit** de respaldo: cuerpo 17–18px, 400; line-height 1.6.

### Estilo de componentes
- Botones rectangulares con esquinas poco redondeadas (6px), mayúsculas Barlow Condensed, con el ícono de flor de talavera chico a la derecha (como en el mockup del manual).
- Tarjetas de producto: fondo blanco sobre Masa Madre, borde Comal 2px, sombra "de sticker" desplazada (no difusa). Precio en un círculo Maíz Dorado.
- Separadores: cenefa de talavera (versión simple) entre secciones; borde rasgado/papel entre el hero y la tira de confianza (como el mockup del manual).
- Íconos: las ilustraciones de apoyo del manual (taco, salsa, chile, guacamole, limón). Nada de íconos genéricos de línea.
- Animación mínima: los stickers giran 3° al hover. Sin parallax pesado (el sitio tiene que cargar rápido en el celular del turista).

### Aplicaciones del manual que el sitio debe reflejar
La fachada (letrero Chile Serrano con banner), el menú impreso (crema con títulos rojos), la bolsa roja y el sticker "Wisconsin's Best Decision" `[no usar esa frase en el sitio: es un superlativo sin prueba]`.

---

## 9. GA4, conversiones y Toast (Carlos configura; Dani solo pega IDs)

La compra ocurre en Toast, no en WordPress (igual que Bobalicious):
1. **En WordPress (Dani):** GA4 por GTM (ID de Carlos). Evento `order_click` en cada botón a Toast, con `button_location` (home_hero, home_start_here, home_family, menu_item, tacos_page, quesabirria_page, sticky_mobile, modal) e `item_name` cuando aplique. Además: `directions_click`, `phone_click`, `rewards_click`, `giftcard_click`, `review_click`, `form_submit` (contact y groups).
2. **En Toast (Carlos, con acceso del cliente):** Toast Web › Online Ordering › Digital Storefront Settings › Integrations: pegar el mismo ID de GA4 (`G-`) o el contenedor GTM, no los dos. Toast manda `add_to_cart`, `begin_checkout` y `purchase`. Meta Pixel en el mismo lugar.
3. **Key events en GA4:** `purchase` (Toast) principal; `order_click`, `directions_click` y `phone_click` secundarios. Si Toast no está conectado, el reporte dice "no medido", no cero.
4. Carlos revisa cross-domain (dominio nuevo ↔ toasttab.com). Las UTM de los botones ayudan aunque se pierda la sesión.
5. GBP: el link "Order" del perfil apunta a Toast con `utm_source=google&utm_medium=gbp`.
6. Meta Pixel en el sitio para retargeting (el reporte lo pide para la campaña de retargeting).

---

## 10. Schema (JSON-LD) — Home y Plan Your Visit

```json
{
  "@context": "https://schema.org",
  "@type": "Restaurant",
  "name": "Tacos El Güero",
  "url": "[PENDIENTE: dominio]",
  "telephone": "+1-608-253-0012",
  "image": "[URL foto de fachada]",
  "logo": "[URL logo]",
  "servesCuisine": ["Mexican", "Tacos", "Birria"],
  "priceRange": "$",
  "foundingDate": "2025",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "231 Broadway",
    "addressLocality": "Wisconsin Dells",
    "addressRegion": "WI",
    "postalCode": "53965",
    "addressCountry": "US"
  },
  "geo": { "@type": "GeoCoordinates", "latitude": "[PENDIENTE]", "longitude": "[PENDIENTE]" },
  "openingHoursSpecification": [
    { "@type": "OpeningHoursSpecification", "dayOfWeek": "Sunday", "opens": "10:00", "closes": "21:00" },
    { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday"], "opens": "11:00", "closes": "21:00" },
    { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Friday","Saturday"], "opens": "11:00", "closes": "22:00" }
  ],
  "hasMenu": "[dominio]/menu/",
  "acceptsReservations": "False",
  "potentialAction": {
    "@type": "OrderAction",
    "target": "[PENDIENTE: link de pedidos de Toast]",
    "deliveryMethod": ["http://purl.org/goodrelations/v1#DeliveryModePickUp"]
  },
  "sameAs": ["https://www.facebook.com/profile.php?id=61574523426725", "[Instagram]", "[TikTok]"]
}
```
- Horario: Fri–Sat 10AM–10PM, Sun 10AM–9PM (cliente, 15 dic 2026); si cambia, cambiar aquí, en Toast y en GBP el mismo día.
- `/menu/`: schema `Menu` con `MenuSection` y `MenuItem` (nombre, descripción, `offers.price`, `priceCurrency: USD`) desde `menu.json`.
- FAQ: `FAQPage`. **Sin `aggregateRating`** hasta que se muestren reseñas reales en la página.
- `[CONFIRMAR]` Si se menciona San Antonio: `"parentOrganization"` o `"sameAs"` no aplica; solo un link normal.

---

## 11. SEO

### 11.1 On-page (Dani)
Un H1 por página (los de arriba). Meta title ≤ 60 caracteres, description ≤ 155. URLs de la sección 3. Links internos: cada página enlaza a Menu, Tacos o Quesabirria, y a Visit. Breadcrumbs en páginas internas.

### 11.2 Técnico (Dani)
- LCP < 2.5 s en móvil (el turista está en la calle con datos). Hero como imagen optimizada; nada de video autoplay en móvil.
- `sitemap.xml`, `robots.txt`, canonical, `noindex` en Thank You.
- Probar todos los links de Toast en iPhone y Android antes de lanzar.
- Checklist de lanzamiento de Dani + skill `pre-launch-site-audit`.

### 11.3 Local (828; el reporte lo pone como prioridad #1 del año 1)
- **Google Business Profile:** categoría principal "Taco restaurant"; secundarias "Mexican restaurant", "Restaurant". Descripción con "tacos Wisconsin Dells", "homemade tortillas", "quesabirria". **Portada: quesabirria con consomé** (reporte). 20+ fotos; 2 nuevas por semana en temporada alta. Horario idéntico a Toast y sitio. Menú enlazado a `/menu/`; link de pedido a Toast con UTM. Atributos: dine-in/takeout, "Hispanic-owned" `[CONFIRMAR]`.
- **Reseñas:** QR en cada bolsa ("Déjanos una reseña en Google — gracias"), en el mostrador y en el recibo. Responder todas en < 24 h. Meta del reporte: 15 reseñas en los primeros 3 meses, 50+ con 4.3+ al año.
- **Directorios:** Apple Business Connect, Yelp, TripAdvisor, Bing Places, Wisconsin Dells Visitor & Convention Bureau (wisdells.com), Travel Wisconsin (ya tiene ficha; actualizar), Facebook. Mismo nombre, dirección y teléfono.

### 11.4 Contenido y E-E-A-T
Our Story con El Güero real y foto. Artículos firmados por él. Fotos propias. Página Tacos con descripciones de cortes que solo escribe alguien que los conoce.

### 11.5 AEO / GEO (respuestas de IA)
- La primera frase de cada página contesta la búsqueda ("Tacos El Güero serves ten traditional taco cuts on homemade corn tortillas at 231 Broadway in Wisconsin Dells.").
- FAQ con respuestas de 1–2 frases.
- Mismo NAP en todos lados; schema completo; menú en HTML con precios.
- Página `/quesabirria/` y artículo "What is quesabirria" para preguntas tipo "where can I get birria in Wisconsin Dells".

### 11.6 Imágenes y video
Nombres de archivo de la sección 7. Alt text descriptivo con ciudad. Video corto del dip de quesabirria embebido en `/quesabirria/` y subido a TikTok/Reels con #WisconsinDells #Quesabirria #TacosElGuero (calendario del reporte, sección 10).

### 11.7 Enlaces (828)
wisdells.com, Travel Wisconsin, blogs de viaje de Chicago/Milwaukee/Minneapolis, guías de "where to eat in Wisconsin Dells", cámara de comercio local. `[CONFIRMAR]` Link cruzado con el sitio de San Antonio.

### 11.8 Español
El reporte y el branding dicen que la comunidad hispana local sostiene el negocio fuera de temporada. **Fase 1:** "Se habla español" `[CONFIRMAR]` y la FAQ en español. **Fase 2:** `/es/` con Menu, Tacos y Visit traducidos (hreflang).

---

## 12. Números que el sitio puede usar (y nada más)

| Número | Dónde | Fuente |
|---|---|---|
| 231 Broadway, Wisconsin Dells, WI 53965 | Global | Sitio actual, Toast, branding |
| (608) 253-0012 | Global | Sitio actual y Toast |
| 2025 (año de apertura) | Our Story, schema | Branding |
| 10 cortes de taco | Home, Tacos | Branding (`[CONFIRMAR]` con cliente) |
| Precios del menú (4.2) | Menu, tarjetas, chatbot, sticker | Toast, 9 dic 2026 (en `menu.json`) |
| Tacos por orden de 1 a 10 | Menu, Home | Toast |
| 4 tortillas por $1.99 | Tacos, Menu | Toast |
| Horario | Global | Cliente, 15 dic 2026 (Fri–Sat 10–10, Sun 10–9) |

**Prohibido:** cualquier número del reporte de Manuel (turistas, impacto económico, ventas, ticket, transacciones, márgenes, empleados, IBISWorld, % de segmentos), calificaciones o número de reseñas escritos a mano, tiempos de espera, "X tacos vendidos", superlativos ("best in Wisconsin").
