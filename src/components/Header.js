import React, { useCallback, useEffect, useRef, useState } from "react"
import { TEG, link, externalProps, track, hoursToday } from "../lib/teg"
import { CloseIcon, Flor, MenuIcon, SocialLinks } from "./Icons"
import OrderModal from "./OrderModal"

/**
 * Barra superior + navbar fija con el logo al centro (BRIEF 4.0, mockup v3a).
 * El contenedor (#teg-header) es sticky con top negativo en escritorio:
 * la barra superior se va con el scroll y la navbar se queda.
 */
export default function Header() {
  const [scrolled, setScrolled] = useState(false)
  const [menuOpen, setMenuOpen] = useState(false)
  const [orderOpen, setOrderOpen] = useState(false)
  const orderButton = useRef(null)

  const closeMenu = useCallback(() => setMenuOpen(false), [])
  const closeOrder = useCallback(() => {
    setOrderOpen(false)
    orderButton.current?.focus()
  }, [])
  const menuToOrder = useCallback(() => {
    setMenuOpen(false)
    setOrderOpen(true)
  }, [])

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 40)
    onScroll()
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => window.removeEventListener("scroll", onScroll)
  }, [])

  // Cualquier botón con data-open-order (p. ej. en plantillas) abre el modal.
  useEffect(() => {
    const onClick = e => {
      if (e.target.closest("[data-open-order]")) {
        e.preventDefault()
        setOrderOpen(true)
      }
    }
    document.addEventListener("click", onClick)
    return () => document.removeEventListener("click", onClick)
  }, [])

  const { left = [], right = [] } = TEG.nav || {}

  return (
    <>
      <TopBar />

      <nav aria-label="Main" className="bg-serrano text-masa">
        <div
          className={`mx-auto grid max-w-[1240px] grid-cols-[auto_1fr] items-center px-5 transition-[height] duration-200 lg:grid-cols-[1fr_auto_1fr] lg:px-10 ${
            scrolled ? "h-[64px] lg:h-[72px]" : "h-[70px] lg:h-[104px]"
          }`}
        >
          <NavList items={left} className="hidden lg:flex" />

          <a href={TEG.home} className="relative z-10 block lg:mx-12" aria-label="Tacos El Güero, home">
            {/* TODO: [PENDIENTE logo en vector] cambiar por el SVG del branding (versión crema). */}
            <img
              src={TEG.logo?.masa}
              alt="Tacos El Güero"
              width="993"
              height="596"
              className={`relative w-auto drop-shadow-[0_4px_0_rgba(0,0,0,0.25)] transition-all duration-200 ${
                scrolled ? "top-1 h-[46px] lg:top-2 lg:h-14" : "top-3 h-[54px] lg:top-5 lg:h-[84px]"
              }`}
            />
          </a>

          <div className="flex items-center justify-end gap-3 lg:gap-8">
            <NavList items={right} className="hidden lg:flex" />
            <button
              ref={orderButton}
              type="button"
              className="btn btn-salsa btn-sm px-3.5 text-[15px] lg:px-5 lg:text-[17px]"
              onClick={() => setOrderOpen(true)}
              aria-haspopup="dialog"
            >
              Order Ahead
            </button>
            <button
              type="button"
              className="-mr-1 p-1 lg:hidden"
              aria-label="Open menu"
              aria-expanded={menuOpen}
              aria-controls="teg-mobile-menu"
              onClick={() => setMenuOpen(true)}
            >
              <MenuIcon />
            </button>
          </div>
        </div>
      </nav>
      <div className="awning" aria-hidden="true" />

      {menuOpen && <MobileMenu onClose={closeMenu} onOrder={menuToOrder} />}
      {orderOpen && <OrderModal onClose={closeOrder} />}
    </>
  )
}

function NavList({ items, className = "" }) {
  return (
    <ul className={`gap-8 font-display text-[19px] font-bold uppercase tracking-[0.08em] ${className}`}>
      {items.map(item => (
        <li key={item.url}>
          <a href={item.url} className="transition-colors hover:text-maiz">
            {item.label}
          </a>
        </li>
      ))}
    </ul>
  )
}

function TopBar() {
  const today = hoursToday()
  return (
    <div className="hidden h-[38px] bg-comal font-display text-sm font-semibold uppercase tracking-[0.1em] text-masa lg:block">
      <div className="mx-auto flex h-full max-w-[1240px] items-center justify-center gap-9 px-10">
        {today && (
          <span className="inline-flex items-center gap-1.5">
            <span className="size-2 rounded-full bg-serrano-light" aria-hidden="true" />
            Open today · {today}
          </span>
        )}
        <a href={link("maps")} {...externalProps()} className="hover:text-maiz" onClick={() => track("directions_click", { button_location: "top_bar" })}>
          231 Broadway, Wisconsin Dells
        </a>
        <a href={`tel:${TEG.phoneTel}`} className="hover:text-maiz" onClick={() => track("phone_click", { button_location: "top_bar" })}>
          {TEG.phone}
        </a>
        {TEG.confirmed?.spanish && <span>Se habla español</span>}
        <SocialLinks social={TEG.social} />
      </div>
    </div>
  )
}

function MobileMenu({ onClose, onOrder }) {
  const { left = [], right = [], more = [] } = TEG.nav || {}
  const closeRef = useRef(null)

  useEffect(() => {
    closeRef.current?.focus()
    const onKey = e => e.key === "Escape" && onClose()
    document.addEventListener("keydown", onKey)
    document.body.style.overflow = "hidden"
    return () => {
      document.removeEventListener("keydown", onKey)
      document.body.style.overflow = ""
    }
  }, [onClose])

  return (
    <div id="teg-mobile-menu" role="dialog" aria-modal="true" aria-label="Menu" className="fixed inset-0 z-50 overflow-y-auto bg-serrano text-masa lg:hidden">
      <div className="flex h-[70px] items-center justify-between px-5">
        <img src={TEG.logo?.masa} alt="" className="relative top-3 h-[54px] w-auto" />
        <button ref={closeRef} type="button" onClick={onClose} aria-label="Close menu" className="p-1">
          <CloseIcon className="size-7" />
        </button>
      </div>
      <div className="px-5 pb-28 pt-10">
        <ul className="space-y-1 font-display text-[40px] font-extrabold uppercase leading-tight">
          {[...left, ...right].map(item => (
            <li key={item.url}>
              <a href={item.url} className="hover:text-maiz">{item.label}</a>
            </li>
          ))}
        </ul>
        <p className="eyebrow mt-8 text-maiz">More</p>
        <ul className="mt-2 grid grid-cols-2 gap-y-2 font-display text-xl font-bold uppercase tracking-[0.06em]">
          {more.filter(Boolean).map(item => (
            <li key={item.url}>
              <a href={item.url} className="hover:text-maiz">{item.label}</a>
            </li>
          ))}
        </ul>
        <div className="mt-10 space-y-3 border-t-2 border-masa/25 pt-6">
          <button type="button" className="btn btn-salsa w-full" onClick={onOrder}>
            Order Ahead <Flor />
          </button>
          <a className="btn btn-line w-full" href={`tel:${TEG.phoneTel}`} onClick={() => track("phone_click", { button_location: "mobile_menu" })}>
            Call Us · {TEG.phone}
          </a>
          <p className="pt-2 text-center text-[15px]">{TEG.address}</p>
          {TEG.confirmed?.spanish && <p className="text-center text-[15px]">Se habla español</p>}
          <SocialLinks social={TEG.social} className="justify-center pt-2" iconClass="size-6" />
        </div>
      </div>
    </div>
  )
}
