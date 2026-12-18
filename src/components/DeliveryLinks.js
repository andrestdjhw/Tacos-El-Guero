import React from "react"
import { TEG, deliveryServices, externalProps, track } from "../lib/teg"
import { DoorDashIcon, UberEatsIcon } from "./Icons"

export const DELIVERY_ICONS = {
  doordash: { Icon: DoorDashIcon, color: "text-[#FF3008]" },
  ubereats: { Icon: UberEatsIcon, color: "text-[#06C167]" },
}

/** Botones "Order Delivery" (DoorDash / Uber Eats) del modal de pedido y del menú móvil. */
export default function DeliveryLinks({ location, className = "", labelClass = "text-serrano" }) {
  const services = deliveryServices()
  if (!services.length) return null
  const ext = externalProps()

  return (
    <div className={className}>
      <p className={`eyebrow mb-2 text-center ${labelClass}`}>Order Delivery</p>
      <ul className="grid grid-cols-2 gap-3">
        {services.map(({ key, label }) => {
          const { Icon, color } = DELIVERY_ICONS[key]
          return (
            <li key={key}>
              <a
                href={TEG.links[key]}
                {...ext}
                onClick={() => track("delivery_click", { service: key, button_location: location })}
                className="flex h-12 items-center justify-center gap-2 rounded-full border-[3px] border-comal bg-white px-3 font-display text-[17px] font-bold uppercase tracking-[0.06em] text-comal shadow-[3px_3px_0_var(--color-comal)] transition-transform hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-dashed focus-visible:outline-salsa"
              >
                <Icon className={`size-6 shrink-0 ${color}`} />
                {label}
              </a>
            </li>
          )
        })}
      </ul>
    </div>
  )
}
