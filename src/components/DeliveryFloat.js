import React, { useEffect, useState } from "react"
import { TEG, deliveryServices, track } from "../lib/teg"
import FloatItem from "./FloatItem"
import { DELIVERY_ICONS } from "./DeliveryLinks"

/**
 * Íconos flotantes de delivery en la esquina inferior izquierda (solo escritorio),
 * con el mismo estilo que la columna de la derecha: cada ícono despliega su texto
 * hacia la derecha. Aparecen al bajar y se esconden mientras el aviso de cookies
 * ocupa esa esquina. Sin links en inc/config.php no se muestran.
 */
export default function DeliveryFloat({ visible }) {
  const [cookieOpen, setCookieOpen] = useState(() => Boolean(window.tegCookieOpen))

  useEffect(() => {
    const onCookie = e => setCookieOpen(Boolean(e.detail?.open))
    window.addEventListener("teg:cookie-banner", onCookie)
    return () => window.removeEventListener("teg:cookie-banner", onCookie)
  }, [])

  const services = deliveryServices()
  if (!services.length) return null

  const show = visible && !cookieOpen

  return (
    <aside
      aria-label="Delivery"
      aria-hidden={!show}
      inert={show ? undefined : ""}
      className={`fixed bottom-[34px] left-[34px] z-40 hidden flex-col items-start gap-2.5 font-display text-sm font-semibold uppercase tracking-[0.1em] transition duration-200 lg:flex ${
        show ? "translate-y-0 opacity-100" : "pointer-events-none translate-y-3 opacity-0"
      }`}
    >
      {services.map(({ key, label }) => {
        const { Icon, color } = DELIVERY_ICONS[key]
        return (
          <FloatItem
            key={key}
            side="left"
            href={TEG.links[key]}
            target="_blank"
            rel="noopener"
            onClick={() => track("delivery_click", { service: key, button_location: "delivery_float" })}
            icon={<Icon className={`size-6 ${color}`} />}
            label={`Delivery · ${label}`}
            srLabel={`Order delivery on ${label} (opens in a new tab)`}
          />
        )
      })}
    </aside>
  )
}
