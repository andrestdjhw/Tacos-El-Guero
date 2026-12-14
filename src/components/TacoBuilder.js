import React, { useEffect, useState } from "react"
import { TEG, withUtm, externalProps, track } from "../lib/teg"

/**
 * Selector "How many?" 1–10 (BRIEF 4.1). El total y el link salen de menu.json:
 * cada número lleva a su artículo "Order of n Tacos" de Toast.
 * photo: <img> de la plantilla PHP que cambia a la foto de Toast de la orden elegida.
 */
export default function TacoBuilder({ location = "home_taco_builder", buttonLabel = "Order these", compact = false, photo = null }) {
  const orders = TEG.menu?.tacoOrders || []
  const [count, setCount] = useState(3)
  const current = orders.find(o => o.count === count) || orders[0]

  useEffect(() => {
    if (!photo || !current?.image) return
    photo.src = current.image
    photo.alt = current.alt || current.name
  }, [photo, current])

  if (!current) return null

  return (
    <div className={compact ? "grid gap-4" : "grid items-center gap-6 text-center lg:grid-cols-[auto_1fr_auto] lg:gap-8 lg:text-left"}>
      <h3 id="teg-how-many" className={`font-display font-extrabold uppercase leading-none ${compact ? "text-xl" : "text-[34px]"}`}>
        How many?
      </h3>

      <div role="radiogroup" aria-labelledby="teg-how-many" className={`flex flex-wrap gap-2 ${compact ? "" : "justify-center lg:justify-start"}`}>
        {orders.map(order => {
          const active = order.count === count
          return (
            <button
              key={order.count}
              type="button"
              role="radio"
              aria-checked={active}
              aria-label={`${order.count} ${order.count === 1 ? "taco" : "tacos"}`}
              onClick={() => setCount(order.count)}
              className={`flex size-10 items-center justify-center rounded-full border-[2.5px] font-display text-lg font-extrabold transition-colors ${compact ? "" : "lg:size-[46px] lg:text-[22px]"} ${
                active ? "border-salsa bg-salsa text-white" : "border-comal bg-white hover:bg-maiz"
              }`}
            >
              {order.count}
            </button>
          )
        })}
      </div>

      <div className={compact ? "flex flex-wrap items-end justify-between gap-3" : "lg:text-right"} aria-live="polite">
        <div>
          <small className="block font-display text-[15px] font-bold uppercase tracking-[0.1em]">
            {current.count} {current.count === 1 ? "taco" : "tacos"}
          </small>
          <b className={`block font-display font-extrabold leading-none ${compact ? "text-[38px]" : "text-[46px]"}`}>{current.price}</b>
        </div>
        <a
          className={`btn btn-salsa ${compact ? "btn-sm" : "mt-2.5"}`}
          href={withUtm(current.url, location)}
          {...externalProps()}
          onClick={() => track("order_click", { button_location: location, item_name: current.name })}
        >
          {buttonLabel}
        </a>
      </div>
    </div>
  )
}
