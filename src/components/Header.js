import React, { useCallback, useEffect, useRef, useState } from "react"
import { TEG, link, externalProps, track, hoursToday } from "../lib/teg"
import { ClockIcon, CloseIcon, FacebookIcon, Flor, InstagramIcon, MenuIcon, PhoneIcon, PinIcon, SocialLinks, TikTokIcon } from "./Icons"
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
            {/* Logo principal en Masa Madre (assets/img/brand). TODO: [PENDIENTE logo en vector] usar el SVG si llega. */}
            <img
              src={TEG.logo?.masa}
              alt="Tacos El Güero"
              width="720"
              height="401"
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

      <TopBarFloat visible={scrolled} />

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

/**
 * Lo mismo que la barra superior, compacto: una columna de íconos arriba del
 * botón del chatbot; cada uno despliega su texto hacia la izquierda al pasar
 * el mouse o con el teclado. Solo escritorio (la barra superior no existe en
 * móvil). Aparece cuando la barra se va con el scroll y se esconde mientras el
 * chat está abierto.
 */
function TopBarFloat({ visible }) {
  const [chatOpen, setChatOpen] = useState(false)
  const today = hoursToday()

  useEffect(() => {
    const onChat = e => setChatOpen(Boolean(e.detail?.open))
    document.addEventListener("teg:chat", onChat)
    return () => document.removeEventListener("teg:chat", onChat)
  }, [])

  const show = visible && !chatOpen
  const social = [
    { key: "facebook", label: "Facebook", Icon: FacebookIcon },
    { key: "instagram", label: "Instagram", Icon: InstagramIcon },
    { key: "tiktok", label: "TikTok", Icon: TikTokIcon },
  ].filter(item => TEG.social?.[item.key])

  return (
    <aside
      aria-label="Hours and location"
      aria-hidden={!show}
      inert={show ? undefined : ""}
      className={`fixed bottom-[104px] right-[34px] z-40 hidden flex-col items-end gap-2.5 font-display text-sm font-semibold uppercase tracking-[0.1em] transition duration-200 lg:flex ${
        show ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-3 opacity-0"
      }`}
    >
      {today && (
        <FloatItem as="p" tabIndex={0} icon={<ClockIcon className="size-5 text-serrano-light" />} label={`Open today · ${today}`} />
      )}
      <FloatItem
        href={link("maps")}
        {...externalProps()}
        onClick={() => track("directions_click", { button_location: "top_bar_float" })}
        icon={<PinIcon className="size-5 text-maiz" />}
        label="231 Broadway, Wisconsin Dells"
      />
      <FloatItem
        href={`tel:${TEG.phoneTel}`}
        onClick={() => track("phone_click", { button_location: "top_bar_float" })}
        icon={<PhoneIcon className="size-5 text-maiz" />}
        label={TEG.phone}
      />
      {social.map(({ key, label, Icon }) => (
        <FloatItem
          key={key}
          href={TEG.social[key]}
          target="_blank"
          rel="noopener"
          icon={<Icon className="size-[18px]" />}
          label={label}
          srLabel={`Tacos El Güero on ${label}`}
        />
      ))}
    </aside>
  )
}

/** Ícono redondo que despliega su texto hacia la izquierda (hover / foco). */
function FloatItem({ as: Tag = "a", icon, label, srLabel, ...props }) {
  return (
    <Tag
      {...props}
      aria-label={srLabel}
      className="group flex h-12 flex-row-reverse items-center rounded-full border-[3px] border-comal bg-comal text-masa shadow-[3px_3px_0_var(--color-salsa)] outline-offset-4 transition-colors hover:text-maiz focus-visible:outline-2 focus-visible:outline-dashed focus-visible:outline-maiz"
    >
      <span className="flex size-[42px] shrink-0 items-center justify-center" aria-hidden="true">
        {icon}
      </span>
      <span className="max-w-0 overflow-hidden whitespace-nowrap opacity-0 transition-all duration-200 group-hover:max-w-[320px] group-hover:pl-4 group-hover:opacity-100 group-focus-visible:max-w-[320px] group-focus-visible:pl-4 group-focus-visible:opacity-100">
        {label}
      </span>
    </Tag>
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
    <div id="teg-mobile-menu" role="dialog" aria-modal="true" aria-label="Menu" className="fixed inset-x-0 bottom-0 top-[var(--teg-admin-bar)] z-50 overflow-y-auto bg-serrano text-masa lg:hidden">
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
