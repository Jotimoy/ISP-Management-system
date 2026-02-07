import React from 'react'

export default function TicketsWidget({ data }){
  return (
    <div className="card">
      <div className="flex items-center justify-between">
        <div>
          <div className="text-sm text-gray-500">Complaints & SLA</div>
          <div className="text-lg font-semibold">Open: {data.open}</div>
        </div>
        <div className="text-sm text-right">
          <div>In Progress: <span className="font-medium">{data.inProgress}</span></div>
          <div className="mt-1">SLA Breaches: <span className="text-red-600 font-medium">{data.slaBreaches}</span></div>
        </div>
      </div>
    </div>
  )
}
