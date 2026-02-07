import React from 'react'
export default function Card({ title, value, children, tone='gray' }){
  const toneClass = tone === 'green'? 'border-green-200': tone==='red'? 'border-red-200': tone==='amber'? 'border-amber-200':'border-gray-200'
  return (
    <section className={`bg-white border ${toneClass} p-4 rounded shadow-sm`}>
      <div className="flex items-baseline justify-between">
        <div>
          <div className="text-sm text-gray-500">{title}</div>
          <div className="text-2xl font-semibold">{value}</div>
        </div>
      </div>
      {children && <div className="mt-3 text-sm text-gray-600">{children}</div>}
    </section>
  )
}
