import React from "react"
import ReactDOM from "react-dom/client"
import Header from "./components/Header"
import Footer from "./components/Footer"
import Chatbot from "./components/Chatbot"
import TacoBuilder from "./components/TacoBuilder"
import ContactForm from "./components/ContactForm"
import CookieConsent from "./components/CookieConsent"
import { track, hoursToday, todayIndex } from "./lib/teg"
import { initMotion } from "./lib/motion"

/** Monta un componente de React en el elemento indicado, si existe en la página. */
function mount(selector, render) {
  const container = document.querySelector(selector)
  if (container) {
    ReactDOM.createRoot(container).render(render(container))
  }
}

mount("#teg-header", () => <Header />)
mount("#teg-footer", () => <Footer />)
mount("#teg-chatbot", () => <Chatbot />)
mount("#teg-cookies", () => <CookieConsent />)
mount("#teg-taco-builder", el => (
  <TacoBuilder
    location={el.dataset.location}
    buttonLabel={el.dataset.button || undefined}
    compact={el.dataset.compact === "true"}
    photo={el.dataset.photo ? document.querySelector(el.dataset.photo) : null}
  />
))

mount("#teg-contact-form", el => <ContactForm formId={el.dataset.form} />)

/* ---------- Links de las plantillas PHP ---------- */

// Eventos de GA4: <a data-track="order_click" data-location="home_hero" data-item="...">
document.addEventListener("click", e => {
  const el = e.target.closest("[data-track]")
  if (!el) return
  const params = { button_location: el.dataset.location || "" }
  if (el.dataset.item) params.item_name = el.dataset.item
  track(el.dataset.track, params)
})

// En móvil los links externos abren en la misma pestaña (BRIEF 4.0).
if (window.matchMedia("(max-width: 767px)").matches) {
  document.querySelectorAll("a[data-external]").forEach(a => {
    a.removeAttribute("target")
  })
}

// Horario de hoy calculado en el navegador (la página puede venir de caché).
// Los días cerrados se oculta la pastilla "Open today".
const today = hoursToday()
document.querySelectorAll("[data-hours-today]").forEach(el => {
  el.textContent = today
})
document.querySelectorAll("[data-open-today]").forEach(el => {
  el.toggleAttribute("data-closed", !today)
})

// Horario por día (Visit): resalta el día de hoy.
// Videos en bucle: quietos (póster) si el usuario pidió menos movimiento; si no, solo corren
// mientras están a la vista (ahorra batería y CPU con varios videos en la misma página).
if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
  document.querySelectorAll("video[data-teg-video]").forEach(video => {
    video.removeAttribute("autoplay")
    video.pause()
  })
} else if ("IntersectionObserver" in window) {
  const videoObserver = new IntersectionObserver(entries => {
    entries.forEach(({ target, isIntersecting }) => {
      if (isIntersecting) target.play().catch(() => {})
      else target.pause()
    })
  })
  document.querySelectorAll("video[data-teg-video]").forEach(video => videoObserver.observe(video))
}

document.querySelectorAll("[data-day]").forEach(el => {
  if (Number(el.dataset.day) === todayIndex()) el.dataset.today = "true"
})

// Carruseles de tarjetas (Menu): flechas que avanzan una tarjeta y se apagan en los extremos.
document.querySelectorAll("[data-carousel-track]").forEach(track => {
  const controls = document.querySelector(`[data-carousel-controls="${track.id}"]`)
  if (!controls) return
  const prev = controls.querySelector("[data-carousel-prev]")
  const next = controls.querySelector("[data-carousel-next]")
  const smooth = window.matchMedia("(prefers-reduced-motion: reduce)").matches ? "auto" : "smooth"
  const step = () => {
    const slide = track.querySelector("[data-slide]")
    const gap = parseFloat(getComputedStyle(track).columnGap) || 0
    return slide ? slide.getBoundingClientRect().width + gap : track.clientWidth
  }
  const update = () => {
    const max = track.scrollWidth - track.clientWidth - 2
    controls.hidden = max <= 0
    prev.disabled = track.scrollLeft <= 2
    next.disabled = track.scrollLeft >= max
  }
  prev.addEventListener("click", () => track.scrollBy({ left: -step(), behavior: smooth }))
  next.addEventListener("click", () => track.scrollBy({ left: step(), behavior: smooth }))
  track.addEventListener("scroll", update, { passive: true })
  window.addEventListener("resize", update)
  update()
})

// Chips de categorías (Menu): marca la sección visible.
const spy = document.querySelector("[data-scrollspy]")
if (spy && "IntersectionObserver" in window) {
  const links = [...spy.querySelectorAll('a[href^="#"]')]
  const setActive = id => {
    links.forEach(a => {
      const active = a.getAttribute("href") === `#${id}`
      a.dataset.active = String(active)
      if (active) {
        a.setAttribute("aria-current", "true")
        a.scrollIntoView({ block: "nearest", inline: "nearest" })
      } else {
        a.removeAttribute("aria-current")
      }
    })
  }
  const ids = new Set(links.map(a => a.getAttribute("href").slice(1)))
  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting && ids.has(entry.target.id)) setActive(entry.target.id)
      })
    },
    { rootMargin: "-40% 0px -55% 0px" }
  )
  document.querySelectorAll("[data-spy-section]").forEach(section => observer.observe(section))
}

// Estampados de fondo (.print-*): la imagen se pide cuando la sección está a 800px de la vista.
const printObserver =
  "IntersectionObserver" in window &&
  new IntersectionObserver(
    entries =>
      entries.forEach(({ target, isIntersecting }) => {
        if (!isIntersecting) return
        target.dataset.printOn = ""
        printObserver.unobserve(target)
      }),
    { rootMargin: "800px 0px" }
  )
const watchPrints = (root = document) =>
  root.querySelectorAll(".print-red, .print-green, .print-ochre").forEach(el => (printObserver ? printObserver.observe(el) : (el.dataset.printOn = "")))
watchPrints()
window.addEventListener("teg:footer-ready", () => watchPrints(document.getElementById("teg-footer")))

// Animaciones al hacer scroll (GSAP). Se apagan con prefers-reduced-motion.
initMotion()
