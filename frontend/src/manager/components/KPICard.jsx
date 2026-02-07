import React from 'react'

export default function KPICard({ label, value, delta }){
  const trendClass = delta ? (delta > 0 ? 'text-green-600' : 'text-red-600') : 'text-gray-500'
  const deltaLabel = typeof delta === 'number' ? `${delta > 0 ? '+' : ''}${delta}%` : ''
  return (
    <div className="rounded-lg bg-white p-4 border flex items-center justify-between">
      <div>
        <div className="text-sm text-gray-500">{label}</div>
        <div className="text-2xl font-semibold text-gray-800">{value}</div>
      </div>
      <div className={`text-sm ${trendClass}`}>{deltaLabel}</div>
    </div>
  )
}
