import React, { useEffect } from "react"
import { TEG, link, externalProps, track, formatRange } from "../lib/teg"
import { Flor, SocialLinks } from "./Icons"

/** Footer (BRIEF 4.0): fondo Chile Serrano, toldo y cenefa de talavera arriba. */
export default function Footer() {
  const ext = externalProps()
  const year = new Date().getFullYear()

  // Avisa a las animaciones (src/lib/motion.js) que el footer ya está en la página.
  useEffect(() => {
    window.dispatchEvent(new Event("teg:footer-ready"))
  }, [])

  return (
    <>
      <div className="awning rotate-180" aria-hidden="true" />
      <footer className="print-green bg-serrano text-center text-masa">
        <div className="talavera" aria-hidden="true" />
        <div className="mx-auto max-w-(--teg-container) px-5 pb-8 pt-12 lg:px-10">
          {/* Logo principal en Masa Madre (assets/img/brand). TODO: [PENDIENTE logo en vector] usar el SVG si llega. */}
          <img src={TEG.logo?.masa} alt="Tacos El Güero" width="720" height="401" loading="lazy" className="mx-auto h-[120px] w-auto lg:h-[140px]" />
          <p className="mb-7 mt-3 font-display text-[28px] font-extrabold uppercase text-maiz">Homemade tortillas. Real tacos.</p>

          <nav aria-label="Footer">
            <ul className="flex flex-wrap justify-center gap-x-7 gap-y-2.5 font-display text-[17px] font-bold uppercase tracking-[0.08em]">
              {(TEG.nav?.footer || []).map(item => (
                <li key={item.label}>
                  <a href={item.url} className="hover:text-maiz">{item.label}</a>
                </li>
              ))}
            </ul>
          </nav>

          <div className="my-7 space-y-1 text-[15px]">
            <p>
              <a href={link("maps")} {...ext} className="hover:text-maiz" onClick={() => track("directions_click", { button_location: "footer" })}>
                {TEG.address}
              </a>
              {" · "}
              <a href={`tel:${TEG.phoneTel}`} className="hover:text-maiz" onClick={() => track("phone_click", { button_location: "footer" })}>
                {TEG.phone}
              </a>
            </p>
            <p className="opacity-90">
              {(TEG.hours || []).map(row => `${row.label} ${formatRange(row)}`).join(" · ")}
            </p>
          </div>

          <div className="flex flex-col justify-center gap-3 sm:flex-row">
            <a className="btn btn-salsa" href={link("order", "footer")} {...ext} onClick={() => track("order_click", { button_location: "footer" })}>
              Order Ahead <Flor />
            </a>
            <a className="btn btn-line" href={link("maps")} {...ext} onClick={() => track("directions_click", { button_location: "footer" })}>
              Get Directions
            </a>
          </div>

          <SocialLinks social={TEG.social} className="mt-7 justify-center" iconClass="size-6" />

          <div className="mt-8 flex flex-col gap-1.5 border-t border-masa/20 pt-5 text-[13px] opacity-85 lg:flex-row lg:justify-between">
            <p>
              © {year} Tacos El Güero · <a href={`${TEG.home}privacy-policy/`} className="hover:text-maiz">Privacy</a> ·{" "}
              <a href={`${TEG.home}terms/`} className="hover:text-maiz">Terms</a> ·{" "}
              <button type="button" className="hover:text-maiz" onClick={() => window.dispatchEvent(new Event("teg:cookie-settings"))}>
                Cookie Settings
              </button>
            </p>
            <p>
              Crafted by{" "}
              <a href={TEG.links?.agency} target="_blank" rel="noopener" className="font-semibold text-maiz hover:underline">
                828 Marketing Solutions
              </a>
            </p>
          </div>
        </div>
      </footer>

      <MobileBar />
    </>
  )
}

/** Barra fija en móvil (BRIEF 4.0): Order Ahead · Directions, mismo ancho. */
function MobileBar() {
  return (
    <div className="fixed inset-x-0 bottom-0 z-30 grid grid-cols-2 font-display text-[19px] font-bold uppercase tracking-[0.06em] lg:hidden">
      <a
        href={link("order", "sticky_mobile")}
        className="bg-salsa py-[18px] text-center text-white"
        onClick={() => track("order_click", { button_location: "sticky_mobile" })}
      >
        Order Ahead
      </a>
      <a
        href={link("maps")}
        className="bg-serrano py-[18px] text-center text-masa"
        onClick={() => track("directions_click", { button_location: "sticky_mobile" })}
      >
        Directions
      </a>
    </div>
  )
}
