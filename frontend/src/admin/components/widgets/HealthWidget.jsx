import React from 'react'

export default function HealthWidget({ data }){
  return (
    <div className="card">
      <div className="flex items-center justify-between">
        <div>
          <div className="text-sm text-gray-500">System Health</div>
          <div className="text-lg font-semibold">Uptime: {data.uptime}</div>
        </div>
        <div className="text-sm text-right">
          <div>CPU <span className="font-medium">{data.cpu}%</span></div>
          <div className="mt-1">Memory <span className="font-medium">{data.memory}%</span></div>
        </div>
      </div>
      <div className="mt-3 text-sm text-gray-500">Alerts: <span className="font-medium text-red-600">{data.alerts}</span></div>
    </div>
  )
}
