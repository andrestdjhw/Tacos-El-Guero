import React, { useEffect, useRef, useState } from "react"
import { TEG } from "../lib/teg"
import { CloseIcon } from "./Icons"

/**
 * Aviso de cookies (BRIEF 5.4) con Google Consent Mode v2 (inc/tracking.php).
 * La elección se guarda en localStorage y se puede cambiar desde
 * "Cookie Settings" en el footer (evento "teg:cookie-settings").
 */

const KEY = "teg_consent"
const VERSION = 1

function readConsent() {
  try {
    const value = JSON.parse(localStorage.getItem(KEY))
    return value && value.version === VERSION ? value : null
  } catch {
    return null
  }
}

function saveConsent(analytics, ads) {
  const value = { analytics, ads, version: VERSION, date: new Date().toISOString() }
  try {
    localStorage.setItem(KEY, JSON.stringify(value))
  } catch {
    // Navegación privada sin storage: se aplica solo en esta visita.
  }
  window.tegApplyConsent?.(value)
  return value
}

export default function CookieConsent() {
  const [consent, setConsent] = useState(readConsent)
  const [view, setView] = useState(() => (readConsent() ? "hidden" : "banner")) // hidden | banner | settings
  const [analytics, setAnalytics] = useState(consent?.analytics ?? true)
  const [ads, setAds] = useState(consent?.ads ?? true)
  const panelRef = useRef(null)

  useEffect(() => {
    const open = () => {
      const current = readConsent()
      setAnalytics(current?.analytics ?? true)
      setAds(current?.ads ?? true)
      setView("settings")
    }
    window.addEventListener("teg:cookie-settings", open)
    return () => window.removeEventListener("teg:cookie-settings", open)
  }, [])

  useEffect(() => {
    if (view === "settings") panelRef.current?.querySelector("input")?.focus()
  }, [view])

  // Avisa si el aviso está abierto (el flotante de delivery comparte la esquina inferior izquierda).
  useEffect(() => {
    window.tegCookieOpen = view !== "hidden"
    window.dispatchEvent(new CustomEvent("teg:cookie-banner", { detail: { open: view !== "hidden" } }))
  }, [view])

  const choose = (a, d) => {
    setConsent(saveConsent(a, d))
    setView("hidden")
  }

  if (view === "hidden") return null

  return (
    <div
      ref={panelRef}
      role="dialog"
      aria-live="polite"
      aria-label="Cookies"
      className="fixed inset-x-3 bottom-[74px] z-[45] rounded-2xl border-[3px] border-comal bg-masa p-5 text-comal shadow-[8px_8px_0_var(--color-comal)] sm:left-5 sm:right-auto sm:max-w-[440px] lg:bottom-6 lg:left-6"
    >
      {view === "banner" ? (
        <>
          <p className="text-[15.5px] leading-snug">
            We use cookies to see what's working on our site and to show you relevant ads.
          </p>
          <div className="mt-4 flex flex-wrap gap-2.5">
            <button type="button" className="btn btn-salsa btn-sm" onClick={() => choose(true, true)}>Accept</button>
            <button type="button" className="btn btn-line btn-sm" onClick={() => choose(false, false)}>Decline</button>
            <button type="button" className="inline-flex items-center px-3 py-2.5 font-display text-[17px] font-bold uppercase tracking-[0.06em] text-salsa-deep underline-offset-4 hover:underline" onClick={() => setView("settings")}>
              Settings
            </button>
          </div>
        </>
      ) : (
        <>
          {/* TODO: [revisar con 828] textos del panel de ajustes (derivados del aviso de 5.4). */}
          <div className="flex items-start justify-between gap-4">
            <p className="font-display text-2xl font-extrabold uppercase leading-none text-serrano">Cookie Settings</p>
            {consent && (
              <button type="button" onClick={() => setView("hidden")} aria-label="Close" className="-mr-1 -mt-1 rounded-full p-1 hover:bg-comal/10">
                <CloseIcon className="size-5" />
              </button>
            )}
          </div>
          <div className="mt-4 space-y-3">
            <Toggle id="teg-consent-analytics" label="Analytics" text="To see what's working on our site." checked={analytics} onChange={setAnalytics} />
            <Toggle id="teg-consent-ads" label="Ads" text="To show you relevant ads." checked={ads} onChange={setAds} />
          </div>
          <div className="mt-5 flex flex-wrap gap-2.5">
            <button type="button" className="btn btn-salsa btn-sm" onClick={() => choose(analytics, ads)}>Save</button>
            <button type="button" className="btn btn-line btn-sm" onClick={() => choose(true, true)}>Accept</button>
            <button type="button" className="btn btn-line btn-sm" onClick={() => choose(false, false)}>Decline</button>
          </div>
          <p className="mt-4 text-[13px] text-tinta">
            <a className="underline underline-offset-2 hover:text-salsa-deep" href={`${TEG.home}privacy-policy/`}>Privacy Policy</a>
          </p>
        </>
      )}
    </div>
  )
}

function Toggle({ id, label, text, checked, onChange }) {
  return (
    <label htmlFor={id} className="flex cursor-pointer items-center justify-between gap-4 rounded-lg border-2 border-comal/15 bg-white px-4 py-3">
      <span>
        <span className="block font-display text-lg font-bold uppercase leading-none">{label}</span>
        <span className="mt-1 block text-[14px] text-tinta">{text}</span>
      </span>
      <span className="relative inline-flex shrink-0">
        <input id={id} type="checkbox" role="switch" className="peer sr-only" checked={checked} onChange={e => onChange(e.target.checked)} />
        <span className="h-7 w-12 rounded-full border-2 border-comal bg-comal/15 transition-colors peer-checked:bg-serrano peer-focus-visible:outline-3 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-maiz" />
        <span className="absolute left-1 top-1 size-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5" />
      </span>
    </label>
  )
}
