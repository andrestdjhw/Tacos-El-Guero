import React, { useEffect, useRef, useState } from "react"
import { TEG, link, externalProps, track, hoursToday, hoursShort, isOpenNow, nextOpen } from "../lib/teg"
import { CloseIcon, Flor } from "./Icons"

/**
 * Chatbot con guion fijo y botones rápidos (BRIEF 5.1). No usa IA:
 * responde solo con el copy aprobado.
 */

const menu = TEG.menu || {}

function answers() {
  const ext = externalProps()
  return {
    order: {
      label: "Order ahead",
      text: "Here's our online ordering. Pick up at 231 Broadway.",
      action: { label: "Order Ahead", href: link("order", "chatbot"), event: "order_click", ext }
    },
    hours: {
      label: "Hours",
      text: hoursToday()
        ? `Today we're open ${hoursToday()}. Full hours: ${hoursShort()}.`
        : `We're closed today. We open ${nextOpen()}. Full hours: ${hoursShort()}.`
    },
    directions: {
      label: "Directions",
      text: "We're at 231 Broadway, downtown Wisconsin Dells.",
      action: { label: "Get Directions", href: link("maps"), event: "directions_click", ext }
    },
    good: {
      label: "What's good?",
      text: `First time? Get the Quesabirria con Consomé (${menu.quesabirria}) and one taco of something new, like suadero or lengua (${menu.taco}). Dip everything.`
    },
    // TODO: [CONFIRMAR pedidos grandes]: el botón solo aparece con confirmed.groups.
    big: TEG.confirmed?.groups
      ? {
          label: "Big order",
          text: `Call us at ${TEG.phone} or send the details on our Groups page.`,
          action: { label: "Groups", href: `${TEG.home}groups/` }
        }
      : null
  }
}

const KEYWORDS = [
  ["order", /order|pickup|pick up|online|toast/i],
  ["hours", /hour|open|close|time|today/i],
  ["directions", /where|direction|address|park|map|locat|broadway/i],
  ["good", /good|recommend|best|first|popular|try/i],
  ["big", /big|group|catering|party|team|large/i]
]

export default function Chatbot() {
  const [open, setOpen] = useState(false)

  // La tarjeta flotante del header se esconde mientras el chat está abierto.
  useEffect(() => {
    document.dispatchEvent(new CustomEvent("teg:chat", { detail: { open } }))
  }, [open])
  const [messages, setMessages] = useState([])
  const [input, setInput] = useState("")
  const listRef = useRef(null)
  const options = answers()

  useEffect(() => {
    if (!open || messages.length) return
    const greeting = { from: "bot", text: "Hola. Hungry? I can help you order, find us, or answer a quick question." }
    const closed = isOpenNow()
      ? []
      : [{ from: "bot", text: `We're closed right now. We open ${nextOpen()}. You can still schedule an order ahead.` }]
    setMessages([greeting, ...closed])
  }, [open, messages.length])

  useEffect(() => {
    listRef.current?.scrollTo({ top: listRef.current.scrollHeight, behavior: "smooth" })
  }, [messages])

  useEffect(() => {
    if (!open) return
    const onKey = e => e.key === "Escape" && setOpen(false)
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [open])

  function reply(key, userText) {
    const answer = options[key]
    const botMessage = answer
      ? { from: "bot", text: answer.text, action: answer.action }
      : { from: "bot", text: `I'm just the taco bot. For anything else, call ${TEG.phone}.` }
    setMessages(prev => [...prev, { from: "user", text: userText }, botMessage])
  }

  function onSubmit(e) {
    e.preventDefault()
    const text = input.trim()
    if (!text) return
    const match = KEYWORDS.find(([key, re]) => options[key] && re.test(text))
    reply(match ? match[0] : null, text)
    setInput("")
  }

  const quick = Object.entries(options).filter(([, value]) => value)

  return (
    <>
      <button
        type="button"
        onClick={() => setOpen(o => !o)}
        aria-expanded={open}
        aria-controls="teg-chat"
        aria-label={open ? "Close chat" : "Chat with Tacos El Güero"}
        className="fixed bottom-[78px] right-4 z-40 flex size-[54px] items-center justify-center rounded-full border-[3px] border-comal bg-maiz text-salsa shadow-[4px_4px_0_var(--color-comal)] transition-transform hover:rotate-12 lg:bottom-[26px] lg:right-[26px] lg:size-16"
      >
        {open ? <CloseIcon className="size-6 text-comal" /> : <Flor className="size-7" />}
      </button>

      {open && (
        <div
          id="teg-chat"
          role="dialog"
          aria-label="Taco bot"
          className="fixed inset-x-3 bottom-[142px] z-40 flex max-h-[min(560px,calc(100vh-180px))] flex-col overflow-hidden rounded-2xl border-[3px] border-comal bg-masa shadow-[8px_8px_0_var(--color-comal)] sm:left-auto sm:w-[370px] lg:bottom-[104px] lg:right-[26px]"
        >
          <div className="flex items-center gap-3 bg-serrano px-4 py-3 text-masa">
            <span className="flex size-9 items-center justify-center rounded-full bg-maiz text-salsa">
              <Flor className="size-5" />
            </span>
            <div>
              <p className="font-display text-xl font-extrabold uppercase leading-none">Taco bot</p>
              <p className="text-xs opacity-80">Tacos El Güero · 231 Broadway</p>
            </div>
          </div>

          <div ref={listRef} className="flex-1 space-y-3 overflow-y-auto p-4" aria-live="polite">
            {messages.map((m, i) => (
              <div key={i} className={m.from === "user" ? "flex justify-end" : ""}>
                <div
                  className={`max-w-[85%] rounded-xl px-3.5 py-2.5 text-[15px] leading-snug ${
                    m.from === "user" ? "rounded-br-sm bg-serrano text-masa" : "rounded-bl-sm border-2 border-comal/15 bg-white"
                  }`}
                >
                  {m.text}
                  {m.action && (
                    <a
                      href={m.action.href}
                      {...(m.action.ext || {})}
                      onClick={() => m.action.event && track(m.action.event, { button_location: "chatbot" })}
                      className="btn btn-salsa btn-sm mt-2.5 flex w-full text-[15px]"
                    >
                      {m.action.label}
                    </a>
                  )}
                </div>
              </div>
            ))}
          </div>

          <div className="flex flex-wrap gap-1.5 border-t-2 border-comal/10 px-4 pt-3">
            {quick.map(([key, value]) => (
              <button
                key={key}
                type="button"
                onClick={() => reply(key, value.label)}
                className="rounded-full border-2 border-comal bg-white px-3 py-1 font-display text-[15px] font-bold uppercase tracking-[0.04em] hover:bg-maiz"
              >
                {value.label}
              </button>
            ))}
          </div>

          <form onSubmit={onSubmit} className="flex gap-2 p-4 pt-3">
            <label htmlFor="teg-chat-input" className="sr-only">Ask a question</label>
            <input
              id="teg-chat-input"
              value={input}
              onChange={e => setInput(e.target.value)}
              className="min-w-0 flex-1 rounded-md border-2 border-comal bg-white px-3 py-2 text-[15px]"
              autoComplete="off"
            />
            <button type="submit" className="btn btn-serrano btn-sm px-4 text-[15px]">Send</button>
          </form>
        </div>
      )}
    </>
  )
}
