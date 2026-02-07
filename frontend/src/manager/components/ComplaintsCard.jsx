import React from 'react'

export default function ComplaintsCard({ data }){
  return (
    <div className="rounded-lg bg-white p-4 border">
      <div className="flex items-center justify-between">
        <div>
          <div className="text-sm text-gray-500">Complaints & SLA</div>
          <div className="text-2xl font-semibold">{data.open} open</div>
        </div>
        <div className="text-sm text-gray-600">SLA breaches: <span className="font-medium text-red-600">{data.slaBreaches}</span></div>
      </div>
      <div className="mt-3 text-sm text-gray-600">Avg resolution: {data.avgResolutionMins} mins • Escalated: {data.escalated}</div>
    </div>
  )
}
