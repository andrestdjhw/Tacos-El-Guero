/**
 * Datos del sitio (los pasa functions.php en window.TEG) y utilidades compartidas.
 */
export const TEG = window.TEG || {}

/* ---------- Links ---------- */

const UTM_KEYS = ["order", "gift_cards", "loyalty"]

/** Link de Toast con UTM (BRIEF 4.0). */
export function link(key, campaign) {
  const url = TEG.links?.[key]
  if (!url) return ""
  return campaign && UTM_KEYS.includes(key) ? withUtm(url, campaign) : url
}

export function withUtm(url, campaign) {
  const u = new URL(url)
  u.searchParams.set("utm_source", "website")
  u.searchParams.set("utm_medium", "button")
  u.searchParams.set("utm_campaign", campaign)
  return u.toString()
}

/** Servicios de delivery con link en inc/config.php (links.doordash, links.ubereats). */
export function deliveryServices() {
  return [
    { key: "doordash", label: "DoorDash" },
    { key: "ubereats", label: "Uber Eats" },
  ].filter(s => TEG.links?.[s.key])
}

/** En escritorio abre en pestaña nueva; en móvil, en la misma (BRIEF 4.0). */
export function externalProps() {
  const mobile = window.matchMedia("(max-width: 767px)").matches
  return mobile ? {} : { target: "_blank", rel: "noopener" }
}

/* ---------- GA4 (BRIEF 9) ---------- */

export function track(event, params = {}) {
  window.dataLayer = window.dataLayer || []
  window.dataLayer.push({ event, ...params })
}

/* ---------- Horario ---------- */

const DAY_INDEX = { Sun: 0, Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6 }
const DAY_NAMES = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"]

/** Día y minutos actuales en la zona del local (America/Chicago). */
function localNow() {
  const parts = new Intl.DateTimeFormat("en-US", {
    timeZone: TEG.timezone || "America/Chicago",
    weekday: "short",
    hour: "numeric",
    minute: "numeric",
    hourCycle: "h23"
  }).formatToParts(new Date())
  const get = type => parts.find(p => p.type === type)?.value
  return { day: DAY_INDEX[get("weekday")], minutes: Number(get("hour")) * 60 + Number(get("minute")) }
}

const toMinutes = time => {
  const [h, m] = time.split(":").map(Number)
  return h * 60 + m
}

export function formatTime(time) {
  const [h, m] = time.split(":").map(Number)
  const h12 = h % 12 === 0 ? 12 : h % 12
  return `${h12}${m ? ":" + String(m).padStart(2, "0") : ""}${h >= 12 ? "PM" : "AM"}`
}

export function formatRange(row, sep = "–") {
  return `${formatTime(row.open)}${sep}${formatTime(row.close)}`
}

function rowFor(day) {
  return (TEG.hours || []).find(row => row.days.includes(day))
}

/** "11AM–9PM" para hoy. */
export function hoursToday() {
  const row = rowFor(localNow().day)
  return row ? formatRange(row) : ""
}

/** Día de hoy en la zona del local: 0 = domingo ... 6 = sábado. */
export function todayIndex() {
  return localNow().day
}

export function isOpenNow() {
  const { day, minutes } = localNow()
  const row = rowFor(day)
  return Boolean(row) && minutes >= toMinutes(row.open) && minutes < toMinutes(row.close)
}

/** Próxima apertura: "at 11AM" (hoy) o "Sunday at 10AM". */
export function nextOpen() {
  const { day, minutes } = localNow()
  for (let offset = 0; offset < 7; offset++) {
    const d = (day + offset) % 7
    const row = rowFor(d)
    if (!row) continue
    if (offset === 0 && minutes >= toMinutes(row.open)) continue
    const when = offset === 0 ? "today" : offset === 1 ? "tomorrow" : DAY_NAMES[d]
    return `${when} at ${formatTime(row.open)}`
  }
  return ""
}

/** Horario corto del chatbot: "Fri–Sat 10–10, Sun 10–9". */
export function hoursShort(sep = ", ") {
  const short = t => String(Number(t.split(":")[0]) % 12 || 12)
  const label = row => {
    const abbr = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"]
    const first = abbr[row.days[0]]
    const last = abbr[row.days[row.days.length - 1]]
    return row.days.length > 1 ? `${first}–${last}` : first
  }
  return (TEG.hours || []).map(row => `${label(row)} ${short(row.open)}–${short(row.close)}`).join(sep)
}
