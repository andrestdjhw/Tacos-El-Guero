import React from "react"

/**
 * Ícono redondo flotante que despliega su texto al pasar el mouse o con el teclado.
 * side="right" (columna de la derecha) abre el texto hacia la izquierda; side="left", hacia la derecha.
 */
export default function FloatItem({ as: Tag = "a", icon, label, srLabel, side = "right", ...props }) {
  const left = side === "left"
  return (
    <Tag
      {...props}
      aria-label={srLabel}
      className={`group flex h-12 items-center rounded-full border-[3px] border-comal bg-comal text-masa outline-offset-4 transition-colors hover:text-maiz focus-visible:outline-2 focus-visible:outline-dashed focus-visible:outline-maiz ${
        left ? "flex-row shadow-[-3px_3px_0_var(--color-salsa)]" : "flex-row-reverse shadow-[3px_3px_0_var(--color-salsa)]"
      }`}
    >
      <span className="flex size-[42px] shrink-0 items-center justify-center" aria-hidden="true">
        {icon}
      </span>
      <span
        className={`max-w-0 overflow-hidden whitespace-nowrap opacity-0 transition-all duration-200 group-hover:max-w-[320px] group-hover:opacity-100 group-focus-visible:max-w-[320px] group-focus-visible:opacity-100 ${
          left ? "group-hover:pr-4 group-focus-visible:pr-4" : "group-hover:pl-4 group-focus-visible:pl-4"
        }`}
      >
        {label}
      </span>
    </Tag>
  )
}
