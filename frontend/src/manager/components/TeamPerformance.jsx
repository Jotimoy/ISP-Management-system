import React from 'react'

export default function TeamPerformance({ rows = [] }){
  return (
    <div className="rounded-lg bg-white p-4 border">
      <div className="text-sm text-gray-500">Team Performance</div>
      <div className="mt-3 space-y-2">
        {rows.map(r => (
          <div key={r.agent} className="flex items-center justify-between">
            <div className="text-sm">{r.agent}</div>
            <div className="text-sm text-gray-600">Closed: <span className="font-medium">{r.closed}</span> • AHT: {r.aht}m</div>
          </div>
        ))}
      </div>
    </div>
  )
}
