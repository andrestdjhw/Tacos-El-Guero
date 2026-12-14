import React, { useEffect, useRef, useState } from "react"
import emailjs from "@emailjs/browser"
import { TEG, track } from "../lib/teg"
import { Flor } from "./Icons"

/**
 * Formulario de contacto (BRIEF 4.12): EmailJS + reCAPTCHA v3.
 * Mensajes de 5.2. Al enviar, dispara form_submit y lleva a /thank-you/.
 */

const MESSAGES = {
  success: "Gracias. Your message is on its way. We'll get back to you soon.",
  error: `Something went wrong. Please try again, or call us at ${TEG.phone}.`,
  required: "Please fill this in.",
  email: "That email doesn't look right."
}

const FIELDS = [
  { name: "name", label: "Name", type: "text", required: true, autoComplete: "name" },
  { name: "email", label: "Email", type: "email", required: true, autoComplete: "email" },
  { name: "phone", label: "Phone (optional)", type: "tel", required: false, autoComplete: "tel" },
  { name: "message", label: "Message", type: "textarea", required: true }
]

const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/

export default function ContactForm({ formId = "contact" }) {
  const forms = TEG.forms || {}
  const [values, setValues] = useState({ name: "", email: "", phone: "", message: "", company: "" })
  const [errors, setErrors] = useState({})
  const [status, setStatus] = useState("idle") // idle | sending | success | error
  const fieldRefs = useRef({})

  useLoadRecaptcha(forms.recaptchaSiteKey)

  function validate() {
    const next = {}
    FIELDS.forEach(field => {
      const value = values[field.name].trim()
      if (field.required && !value) next[field.name] = MESSAGES.required
      else if (field.type === "email" && value && !EMAIL_RE.test(value)) next[field.name] = MESSAGES.email
    })
    return next
  }

  async function onSubmit(e) {
    e.preventDefault()
    const found = validate()
    setErrors(found)
    const firstError = FIELDS.find(f => found[f.name])
    if (firstError) {
      fieldRefs.current[firstError.name]?.focus()
      return
    }
    // Honeypot: los bots llenan el campo oculto.
    if (values.company) {
      setStatus("success")
      return
    }

    setStatus("sending")
    try {
      await verifyRecaptcha(forms, formId)
      await sendEmails(forms, {
        name: values.name.trim(),
        email: values.email.trim(),
        phone: values.phone.trim() || "—",
        message: values.message.trim(),
        page: window.location.href
      })
      track("form_submit", { form_name: formId })
      setStatus("success")
      if (forms.thankYouUrl) {
        window.setTimeout(() => window.location.assign(forms.thankYouUrl), 1500)
      }
    } catch (err) {
      console.error("[ContactForm]", err)
      setStatus("error")
    }
  }

  const onChange = e => {
    const { name, value } = e.target
    setValues(prev => ({ ...prev, [name]: value }))
    if (errors[name]) setErrors(prev => ({ ...prev, [name]: undefined }))
  }

  if (status === "success") {
    return (
      <div role="status" className="rounded-card border-2 border-serrano bg-white p-8 text-center">
        <Flor className="mx-auto size-10 text-salsa" />
        <p className="mt-4 font-display text-3xl font-extrabold uppercase leading-tight text-serrano">{MESSAGES.success}</p>
      </div>
    )
  }

  return (
    <form onSubmit={onSubmit} noValidate className="space-y-5">
      {FIELDS.map(field => {
        const id = `${formId}-${field.name}`
        const error = errors[field.name]
        const common = {
          id,
          name: field.name,
          value: values[field.name],
          onChange,
          ref: el => (fieldRefs.current[field.name] = el),
          required: field.required,
          autoComplete: field.autoComplete,
          "aria-invalid": Boolean(error),
          "aria-describedby": error ? `${id}-error` : undefined,
          className: `w-full rounded-md border-2 bg-white px-4 py-3 text-[17px] transition-colors focus:border-serrano focus:outline-none ${
            error ? "border-salsa-deep" : "border-comal"
          }`
        }
        return (
          <div key={field.name}>
            <label htmlFor={id} className="mb-1.5 block font-display text-lg font-bold uppercase tracking-[0.06em]">
              {field.label}
            </label>
            {field.type === "textarea" ? <textarea rows={5} {...common} /> : <input type={field.type} {...common} />}
            {error && (
              <p id={`${id}-error`} className="mt-1.5 text-[15px] font-medium text-salsa-deep">
                {error}
              </p>
            )}
          </div>
        )
      })}

      {/* Honeypot: oculto para personas y lectores de pantalla. */}
      <div aria-hidden="true" className="absolute -left-[9999px] h-px w-px overflow-hidden">
        <label htmlFor={`${formId}-company`}>Company</label>
        <input id={`${formId}-company`} name="company" tabIndex={-1} autoComplete="off" value={values.company} onChange={onChange} />
      </div>

      {status === "error" && (
        <p role="alert" className="rounded-md border-2 border-salsa-deep bg-salsa/10 px-4 py-3 font-medium text-salsa-deep">
          {MESSAGES.error}
        </p>
      )}

      <button type="submit" className="btn btn-salsa w-full sm:w-auto" disabled={status === "sending"} aria-busy={status === "sending"}>
        {status === "sending" ? "Sending…" : "Send message"} <Flor />
      </button>

      {forms.recaptchaSiteKey && (
        <p className="text-xs text-tinta">
          This site is protected by reCAPTCHA and the Google{" "}
          <a className="underline" href="https://policies.google.com/privacy" target="_blank" rel="noopener">Privacy Policy</a> and{" "}
          <a className="underline" href="https://policies.google.com/terms" target="_blank" rel="noopener">Terms of Service</a> apply.
        </p>
      )}
    </form>
  )
}

/* ---------- reCAPTCHA v3 ---------- */

function useLoadRecaptcha(siteKey) {
  useEffect(() => {
    if (!siteKey || document.querySelector("script[data-teg-recaptcha]")) return
    const script = document.createElement("script")
    script.src = `https://www.google.com/recaptcha/api.js?render=${encodeURIComponent(siteKey)}`
    script.async = true
    script.dataset.tegRecaptcha = "true"
    document.head.appendChild(script)
  }, [siteKey])
}

async function verifyRecaptcha(forms, action) {
  let token = ""
  if (forms.recaptchaSiteKey) {
    if (!window.grecaptcha) throw new Error("reCAPTCHA not loaded")
    token = await new Promise((resolve, reject) => {
      window.grecaptcha.ready(() => {
        window.grecaptcha.execute(forms.recaptchaSiteKey, { action }).then(resolve, reject)
      })
    })
  }
  const res = await fetch(forms.verifyUrl, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ token, action })
  })
  const data = await res.json().catch(() => ({}))
  if (!res.ok || !data.ok) throw new Error("reCAPTCHA verification failed")
}

/* ---------- EmailJS (BRIEF 5.3) ---------- */

async function sendEmails(forms, params) {
  const { publicKey, serviceId, templateBusiness, templateAutoreply } = forms.emailjs || {}
  if (!publicKey || !serviceId || !templateBusiness) {
    throw new Error("EmailJS is not configured (inc/config.php → forms)")
  }
  await emailjs.send(serviceId, templateBusiness, params, { publicKey })
  if (templateAutoreply) {
    // La auto-respuesta no debe tumbar el envío si falla.
    emailjs.send(serviceId, templateAutoreply, params, { publicKey }).catch(err => console.warn("[ContactForm] autoreply", err))
  }
}
