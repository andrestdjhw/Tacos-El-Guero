import React, { useEffect, useRef } from "react"
import { TEG, link, externalProps, track } from "../lib/teg"
import { CloseIcon, Flor } from "./Icons"

/**
 * Modal de pedido (BRIEF 4.0). Solo se abre al dar clic en "Order Ahead"
 * del header, nunca al cargar la página.
 */
export default function OrderModal({ onClose }) {
  const dialogRef = useRef(null)
  const firstRef = useRef(null)

  useEffect(() => {
    firstRef.current?.focus()
    const onKey = e => {
      if (e.key === "Escape") onClose()
      if (e.key === "Tab") trapFocus(e, dialogRef.current)
    }
    document.addEventListener("keydown", onKey)
    const previous = document.body.style.overflow
    document.body.style.overflow = "hidden"
    return () => {
      document.removeEventListener("keydown", onKey)
      document.body.style.overflow = previous
    }
  }, [onClose])

  const ext = externalProps()
  const onOrder = () => track("order_click", { button_location: "modal" })

  return (
    <div className="fixed inset-0 z-[60] flex items-end justify-center bg-comal/70 p-4 sm:items-center" onClick={e => e.target === e.currentTarget && onClose()}>
      <div
        ref={dialogRef}
        role="dialog"
        aria-modal="true"
        aria-labelledby="teg-order-title"
        className="relative w-full max-w-[460px] rounded-2xl border-[3px] border-comal bg-masa p-7 text-comal shadow-[10px_10px_0_var(--color-comal)] sm:p-9"
      >
        <button type="button" onClick={onClose} aria-label="Close" className="absolute right-4 top-4 rounded-full p-1.5 hover:bg-comal/10">
          <CloseIcon />
        </button>

        <h2 id="teg-order-title" className="t-display pr-8 text-[44px] text-serrano">
          Order ahead. <span className="text-salsa">Skip the line.</span>
        </h2>
        <p className="mt-2">Pick up at 231 Broadway, Wisconsin Dells.</p>

        <div className="mt-6 flex flex-col gap-3">
          <a ref={firstRef} className="btn btn-salsa" href={link("order", "modal")} {...ext} onClick={onOrder}>
            Order for Pickup <Flor />
          </a>
          {TEG.confirmed?.delivery && (
            <a className="btn btn-serrano" href={link("order", "modal_delivery")} {...ext} onClick={onOrder}>
              Order Delivery
            </a>
          )}
          <a
            className="btn btn-line"
            href={link("gift_cards", "modal")}
            {...ext}
            onClick={() => track("giftcard_click", { button_location: "modal" })}
          >
            Buy a Gift Card
          </a>
        </div>

        <p className="mt-5 text-center">
          <a
            className="font-display text-lg font-bold uppercase tracking-[0.06em] text-salsa-deep underline-offset-4 hover:underline"
            href={link("loyalty", "modal")}
            {...ext}
            onClick={() => track("rewards_click", { button_location: "modal" })}
          >
            Join Rewards
          </a>
        </p>
        <p className="mt-4 border-t border-dashed border-comal/30 pt-4 text-center text-[13px] text-tinta">
          Ordering is powered by Toast. Earn rewards with every order.
        </p>
      </div>
    </div>
  )
}

function trapFocus(e, container) {
  if (!container) return
  const focusable = container.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])')
  if (!focusable.length) return
  const first = focusable[0]
  const last = focusable[focusable.length - 1]
  if (e.shiftKey && document.activeElement === first) {
    e.preventDefault()
    last.focus()
  } else if (!e.shiftKey && document.activeElement === last) {
    e.preventDefault()
    first.focus()
  }
}
