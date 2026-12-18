/**
 * Animaciones del sitio con GSAP + ScrollTrigger + SplitText.
 *
 * Funcionan por reglas (selectores), no por plantilla: cualquier página nueva que use las
 * mismas piezas (h2.t-display, tarjetas sticker-tilt, ilustraciones, fotos, cenefas…) se anima sola.
 *  - Entradas: títulos palabra por palabra, eyebrows, párrafos, tarjetas, filas del menú, números,
 *    botones, fotos e ilustraciones. Se repiten cada vez que vuelves a una sección: al salir por
 *    completo de la pantalla (arriba o abajo) se rearman, y al regresar se animan otra vez.
 *  - Continuas (ligadas al scroll): parallax de ilustraciones y fotos, plato del hero que gira,
 *    sticker de precio, cenefas (toldo, papel picado, talavera) y puntos de fondo que se desplazan.
 * Nada corre si el usuario pidió menos movimiento (prefers-reduced-motion).
 * Con data-no-motion en un elemento, ni él ni su contenido se animan.
 */
import { gsap } from "gsap"
import { ScrollTrigger } from "gsap/ScrollTrigger"
import { SplitText } from "gsap/SplitText"

gsap.registerPlugin(ScrollTrigger, SplitText)

const $$ = (selector, root = document) => [...root.querySelectorAll(selector)]

/** Marca el elemento para que otra regla no lo vuelva a animar. */
function claim(elements, tag = "") {
  return elements.filter(el => {
    if (el.dataset.m !== undefined || el.closest("[data-no-motion]")) return false
    el.dataset.m = tag
    return true
  })
}

// Si el intro de bienvenida está en pantalla, lo que ya se ve espera a que termine.
const introDelay = () => (document.documentElement.classList.contains("teg-intro-on") ? 2.05 : 0)
const inHero = el => Boolean(el.closest("[data-intro], [data-page-hero]"))

// Al terminar se quitan los estilos en línea, para que vuelvan los hover y transiciones del CSS.
const release = "transform,opacity,transition"

/**
 * Entrada que se repite. build() devuelve la animación (un from/timeline); aquí se pausa en su
 * estado inicial y se reproduce cada vez que el bloque entra a la pantalla, bajando o subiendo.
 * Se rearma (vuelve al estado inicial) cuando el bloque sale por completo de la vista, así nunca
 * se ve el "salto" hacia atrás.
 */
function replay(trigger, build, start = "top 88%") {
  const anim = build()
  anim.pause(0)
  const play = () => anim.restart(true)
  const reset = () => anim.pause(0)
  ScrollTrigger.create({ trigger, start, end: "bottom top", onEnter: play, onEnterBack: play, onLeave: reset })
  ScrollTrigger.create({ trigger, start: "top bottom", onLeaveBack: reset })
  return anim
}

/** Mientras corre la entrada se apaga la transición CSS (si no, cada cuadro llega tarde). */
const freezeOnStart = targets => () => gsap.set(targets, { transition: "none" })

/** Agrupa elementos por su contenedor, para animarlos en cascada dentro de cada grupo. */
function byParent(items) {
  const groups = new Map()
  items.forEach(el => {
    const key = el.parentElement
    if (!groups.has(key)) groups.set(key, [])
    groups.get(key).push(el)
  })
  return groups
}

export function initMotion() {
  if (!window.matchMedia("(prefers-reduced-motion: no-preference)").matches) return

  const main = document.getElementById("main")
  if (!main) return

  pageHero(main)
  homeHero(main)

  const rest = () => {
    headings(main)
    eyebrowsAndText(main)
    cards(main)
    menuRows(main)
    badges(main)
    photos(main)
    illustrations(main)
    buttons(main)
    stagger(main)
    decor(document)
    onFooterReady(footer)
  }

  // Con el intro de bienvenida en pantalla (lo tapa todo), las reglas de scroll se arman justo
  // antes de que se levante, o en cuanto el usuario lo salta.
  const html = document.documentElement
  if (html.classList.contains("teg-intro-on")) {
    let done = false
    const observer = new MutationObserver(() => {
      if (html.classList.contains("teg-intro-skip") || !html.classList.contains("teg-intro-on")) go()
    })
    const go = () => {
      if (done) return
      done = true
      observer.disconnect()
      rest()
    }
    observer.observe(html, { attributes: true, attributeFilter: ["class"] })
    gsap.delayedCall(1.6, go)
  } else {
    rest()
  }

  // El widget de reseñas y las imágenes diferidas cambian la altura de la página: recalcular.
  let timer
  new ResizeObserver(() => {
    clearTimeout(timer)
    timer = setTimeout(() => ScrollTrigger.refresh(), 200)
  }).observe(main)
}

/* ---------- Encabezado de páginas internas (al cargar; al volver arriba se repite) ---------- */
function pageHero(main) {
  const hero = main.querySelector("[data-page-hero]")
  if (!hero) return
  const h1 = hero.querySelector("h1")
  const tl = gsap.timeline({ paused: true })

  const crumbs = claim($$("nav", hero))
  if (crumbs.length) tl.from(crumbs, { opacity: 0, x: -20, duration: 0.5, ease: "power2.out" }, 0)

  if (h1 && claim([h1]).length) {
    const split = SplitText.create(h1, { type: "words", mask: "words" })
    tl.from(split.words, { yPercent: 110, duration: 0.9, stagger: 0.07, ease: "power4.out" }, 0.1)
  }

  const rest = claim($$(":scope > div > div > :not(nav):not(h1)", hero))
  if (rest.length) tl.from(rest, { opacity: 0, y: 24, duration: 0.6, stagger: 0.1, ease: "power2.out", clearProps: release }, 0.45)

  const photo = claim($$(":scope > div > :is(img, .ph, picture, video)", hero))
  if (photo.length) {
    tl.from(photo, { opacity: 0, scale: 0.9, rotation: -8, duration: 1, ease: "back.out(1.4)" }, 0.25)
    // Al bajar, la foto se va inclinando y bajando más lento que la página.
    gsap.to(photo, { y: 60, rotation: 3, ease: "none", scrollTrigger: { trigger: hero, start: "top top", end: "bottom top", scrub: true } })
  }

  // Primera vez: al cargar (después del intro si está). Luego, cada vez que el encabezado vuelve a verse.
  gsap.delayedCall(introDelay() + 0.1, () => tl.restart())
  ScrollTrigger.create({ trigger: hero, start: "top top", end: "bottom top", onLeave: () => tl.pause(0), onEnterBack: () => tl.restart() })
}

/* ---------- Hero del Home: el plato gira y los stickers flotan al bajar ---------- */
function homeHero(main) {
  const hero = main.querySelector("[data-home-hero]")
  if (!hero) return
  const scrub = { trigger: hero, start: "top top", end: "bottom top", scrub: true }

  const plate = hero.querySelector("[data-plate]")
  if (plate && claim([plate]).length) gsap.to(plate, { rotation: 35, ease: "none", scrollTrigger: scrub })

  const sticker = hero.querySelector(".price-sticker")
  if (sticker && claim([sticker]).length) {
    gsap.to(sticker, { rotation: "+=70", scale: 1.08, ease: "none", scrollTrigger: scrub })
  }

  const imgs = claim($$("img[src*='/ilustraciones/']", hero), "illu")
  imgs.forEach((img, i) => {
    gsap.to(img, { y: [-90, -50, -130][i % 3], rotation: [-14, 12, 18][i % 3], ease: "none", scrollTrigger: scrub })
  })
  if (imgs.length) {
    // Los stickers del plato brincan al cargar y cada vez que regresas al hero.
    const pop = gsap.from(imgs, { opacity: 0, scale: 0.3, duration: 0.9, stagger: 0.12, ease: "back.out(2)", paused: true })
    gsap.delayedCall(introDelay() + 0.3, () => pop.restart())
    ScrollTrigger.create({ trigger: hero, start: "top top", end: "bottom top", onLeave: () => pop.pause(0), onEnterBack: () => pop.restart() })
  }
}

/* ---------- Títulos: palabras que suben desde una máscara ---------- */
function headings(main) {
  claim($$("h2.t-display", main)).forEach(h => {
    const split = SplitText.create(h, { type: "words", mask: "words" })
    replay(h, () => gsap.from(split.words, { yPercent: 110, rotation: 4, duration: 0.9, stagger: 0.06, ease: "power4.out" }))
  })

  // Frases grandes (blockquote): cada palabra se enciende conforme bajas (ida y vuelta).
  claim($$("blockquote", main)).forEach(q => {
    const split = SplitText.create(q, { type: "words" })
    gsap.from(split.words, {
      opacity: 0.15,
      y: 14,
      stagger: 0.08,
      ease: "none",
      scrollTrigger: { trigger: q, start: "top 85%", end: "bottom 45%", scrub: 0.6 },
    })
  })
}

/* ---------- Eyebrows y párrafos de introducción ---------- */
function eyebrowsAndText(main) {
  claim($$(".eyebrow", main).filter(el => !inHero(el))).forEach(el => {
    replay(
      el,
      () => gsap.from(el, { opacity: 0, letterSpacing: "0.45em", duration: 0.9, ease: "power3.out", clearProps: "letterSpacing,opacity" }),
      "top 90%"
    )
  })

  const intros = $$(":is(h2, .t-display) ~ p, :is(h2, .t-display) + div > p:first-child", main).filter(el => !inHero(el))
  claim(intros).forEach(el => {
    replay(el, () => gsap.from(el, { opacity: 0, y: 26, duration: 0.8, delay: 0.15, ease: "power2.out", clearProps: release }), "top 90%")
  })
}

/* ---------- Tarjetas: caen como stickers, una tras otra (por grupo) ---------- */
function cards(main) {
  // En orden del documento: si una tarjeta está dentro de otra, solo se anima la de afuera.
  const items = []
  $$("li.sticker-tilt, article, [data-slide] > *, .teg-reviews, .rounded-card:not(img):not(.ph):not(video):not(picture)", main).forEach(el => {
    if (inHero(el) || el.parentElement.closest("[data-m='card']")) return
    items.push(...claim([el], "card"))
  })
  byParent(items).forEach((group, parent) => {
    // En carruseles, el grupo es la pista completa (cada tarjeta vive en su propio slide).
    const trigger = parent.closest("[data-carousel-track]") || parent
    const targets = parent.matches("[data-slide]") ? items.filter(el => trigger.contains(el)) : group
    if (targets[0] !== group[0]) return // ya se armó con su pista
    replay(
      trigger,
      () =>
        gsap.from(targets, {
          opacity: 0,
          y: 70,
          rotation: -4,
          scale: 0.94,
          duration: 0.85,
          stagger: 0.12,
          ease: "back.out(1.5)",
          clearProps: release,
          onStart: freezeOnStart(targets),
        }),
      "top 90%"
    )
  })
}

/* ---------- Filas del menú impreso: entran y los puntos guía se dibujan ---------- */
function menuRows(main) {
  const rows = claim($$("li:has(.leader)", main), "row")
  byParent(rows).forEach((group, list) => {
    const leaders = group.map(r => r.querySelector(".leader")).filter(Boolean)
    replay(
      list,
      () =>
        gsap
          .timeline()
          .from(group, { opacity: 0, x: -40, duration: 0.6, stagger: 0.07, ease: "power3.out", clearProps: release })
          .from(leaders, { scaleX: 0, transformOrigin: "left center", duration: 0.9, stagger: 0.07, ease: "power2.inOut", clearProps: "transform" }, 0.2),
      "top 90%"
    )
  })
}

/* ---------- Números en círculo y stickers de precio: giran al entrar ---------- */
function badges(main) {
  const items = claim(
    $$("span.rounded-full:is(.bg-maiz, .bg-salsa), .price-sticker", main).filter(el => !inHero(el) && el.textContent.trim().length < 12),
    "badge"
  )
  items.forEach(el => {
    replay(el, () => gsap.from(el, { scale: 0, rotation: -120, duration: 0.8, delay: 0.25, ease: "back.out(2.2)" }), "top 94%")
  })
}

/* ---------- Fotos: se destapan de abajo hacia arriba y flotan con parallax ---------- */
function photos(main) {
  const items = claim(
    $$("img.object-cover, .ph, video", main).filter(el => !inHero(el) && !el.closest("[data-m='card'], [data-slide], article")),
    "photo"
  )
  items.forEach(el => {
    // Las fotos a todo lo ancho no se agrandan: al 112% se saldrían de la ventana.
    const fullBleed = el.getBoundingClientRect().width >= document.documentElement.clientWidth - 40
    replay(el, () =>
      gsap.from(el, { clipPath: "inset(100% 0% 0% 0%)", scale: fullBleed ? 1 : 1.12, duration: 1.2, ease: "power4.out", clearProps: "clipPath" })
    )
    gsap.fromTo(el, { y: 30 }, { y: -30, ease: "none", scrollTrigger: { trigger: el, start: "top bottom", end: "bottom top", scrub: true } })
  })
}

/* ---------- Ilustraciones: brincan al entrar, se mecen (CSS) y van a otra velocidad que la página ---------- */
function illustrations(main) {
  claim($$("img[src*='/ilustraciones/']", main).filter(el => !el.closest("[data-home-hero]")), "illu").forEach((img, i) => {
    // GSAP mueve transform cuadro por cuadro; la transición CSS queda solo para el hover (rotate).
    gsap.set(img, { transition: "rotate 0.2s ease" })
    replay(
      img,
      () =>
        gsap.from(img, {
          opacity: 0,
          scale: 0.3,
          rotation: i % 2 ? 35 : -35,
          duration: 0.9,
          ease: "back.out(2)",
          delay: inHero(img) ? introDelay() + 0.4 : 0,
        }),
      "top 94%"
    )
    // Parallax solo para las decorativas que flotan sueltas (position: absolute). Las que van en el
    // flujo, encima de un título o precio, se quedan en su lugar: si se movieran, taparían el texto.
    if (getComputedStyle(img).position !== "absolute") return
    const travel = 30 + (i % 3) * 18
    gsap.fromTo(img, { y: travel }, { y: -travel, ease: "none", scrollTrigger: { trigger: img, start: "top bottom", end: "bottom top", scrub: true } })
  })
}

/* ---------- Botones: aparecen con un pequeño rebote ---------- */
function buttons(main) {
  claim($$(".btn", main).filter(el => !inHero(el) && !el.closest("[data-m='card'], #teg-taco-builder"))).forEach(btn => {
    replay(
      btn,
      () =>
        gsap.from(btn, {
          opacity: 0,
          y: 26,
          scale: 0.9,
          duration: 0.7,
          delay: 0.2,
          ease: "back.out(2)",
          clearProps: release,
          onStart: freezeOnStart(btn),
        }),
      "top 95%"
    )
  })
}

/* ---------- Grupos marcados con data-m-stagger (placa de confianza, etc.) ---------- */
function stagger(root) {
  $$("[data-m-stagger]", root).forEach(group => {
    const kids = claim([...group.children])
    if (!kids.length) return
    replay(
      group,
      () => gsap.from(kids, { opacity: 0, y: 30, scale: 0.9, duration: 0.7, stagger: 0.1, ease: "back.out(1.7)", clearProps: release }),
      "top 94%"
    )
  })
}

/* ---------- Cenefas y puntos de fondo: se desplazan siempre que haces scroll ---------- */
function decor(root) {
  $$(".awning, .papel, .talavera", root).forEach((el, i) => {
    if (el.dataset.mDecor) return
    el.dataset.mDecor = "1"
    gsap.fromTo(
      el,
      { "--drift": "0px" },
      {
        "--drift": i % 2 ? "-160px" : "160px",
        ease: "none",
        scrollTrigger: { trigger: el, start: "top bottom", end: "bottom top", scrub: true },
      }
    )
  })
  $$(".print-red, .print-green, .print-ochre", root).forEach(el => {
    if (el.dataset.mDecor) return
    el.dataset.mDecor = "1"
    gsap.fromTo(el, { "--print-y": "30%" }, { "--print-y": "70%", ease: "none", scrollTrigger: { trigger: el, start: "top bottom", end: "bottom top", scrub: true } })
  })
  $$(".dots-bg", root).forEach(el => {
    if (el.dataset.mDecor) return
    el.dataset.mDecor = "1"
    gsap.fromTo(el, { "--dots-y": "0px" }, { "--dots-y": "-180px", ease: "none", scrollTrigger: { trigger: el, start: "top bottom", end: "bottom top", scrub: true } })
  })
}

/* ---------- Footer (React): logo, frase y links ---------- */
function onFooterReady(cb) {
  const ready = () => document.querySelector("#teg-footer footer")
  if (ready()) return cb(ready())
  window.addEventListener("teg:footer-ready", () => ready() && cb(ready()), { once: true })
}

function footer(el) {
  decor(el.parentElement)
  const logo = el.querySelector("img")
  const slogan = logo?.nextElementSibling
  const links = $$("nav li", el)
  replay(
    el,
    () => {
      const tl = gsap.timeline()
      if (logo) tl.from(logo, { opacity: 0, scale: 0.5, rotation: -12, duration: 0.9, ease: "back.out(2)" })
      if (slogan) tl.from(slogan, { opacity: 0, y: 20, duration: 0.5, ease: "power2.out" }, "-=0.4")
      if (links.length) tl.from(links, { opacity: 0, y: 16, duration: 0.4, stagger: 0.04, ease: "power2.out", clearProps: release }, "-=0.2")
      return tl
    },
    "top 90%"
  )
}
