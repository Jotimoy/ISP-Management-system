import React from 'react'

export default function RevenueChart({ data = [] }){
  // simple sparkline using inline SVG
  const max = Math.max(...data, 1)
  const points = data.map((v,i)=> `${(i/(data.length-1))*100},${100 - (v/max*100)}`).join(' ')
  const last = data.length ? data[data.length-1] : 0
  const prev = data.length > 1 ? data[data.length-2] : last
  const pctChange = prev ? ((last - prev) / prev) * 100 : 0
  const pctLabel = `${pctChange > 0 ? '+' : ''}${pctChange.toFixed(1)}%`
  const pctClass = pctChange > 0 ? 'text-green-600' : pctChange < 0 ? 'text-red-600' : 'text-gray-600'

  return (
    <div className="rounded-lg bg-white p-4 border">
      <div className="flex items-center justify-between">
        <div>
          <div className="text-sm text-gray-500">Revenue Trend</div>
          <div className="text-lg font-semibold">${last.toLocaleString()}</div>
        </div>
        <div className={`text-sm ${pctClass}`}>{pctLabel} vs prev</div>
      </div>
      <div className="mt-3">
        <svg viewBox="0 0 100 100" className="w-full h-20">
          <polyline fill="none" stroke="#06b6d4" strokeWidth="2" points={points} />
        </svg>
      </div>
    </div>
  )
}
