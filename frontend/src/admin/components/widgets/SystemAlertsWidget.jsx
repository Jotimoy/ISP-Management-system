import React from 'react'
import { AlertTriangle, Bell } from 'lucide-react'

function SeverityBadge({ sev }){
  const map = {
    critical: 'bg-red-100 text-red-800',
    warning: 'bg-yellow-100 text-yellow-800',
    info: 'bg-blue-100 text-blue-800'
  }
  return <span className={`inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ${map[sev] || 'bg-gray-100 text-gray-800'}`}>{sev}</span>
}

export default function SystemAlertsWidget({ alerts = [] }){
  const count = alerts.length

  const goTo = (id) => {
    // simple hash navigation used across the admin prototype
    window.location.hash = `#/admin/alerts/${id}`
  }

  return (
    <div className="rounded-lg shadow-sm bg-white p-4 border">
      <div className="flex items-center justify-between">
        <div className="flex items-center gap-3">
          <div className="p-2 bg-red-50 rounded-md text-red-600">
            <Bell className="w-5 h-5" />
          </div>
          <div>
            <div className="text-sm text-gray-500">System Alerts</div>
            <div className="text-2xl font-semibold text-gray-800">{count} active</div>
          </div>
        </div>
        <div>
          <a className="text-sm text-blue-600 hover:underline" href="#/admin/alerts">View all</a>
        </div>
      </div>

      <div className="mt-4 space-y-2">
        {alerts.slice(0,4).map(a => (
          <button key={a.id} onClick={() => goTo(a.id)} className="w-full text-left p-3 rounded hover:bg-gray-50 flex items-start gap-3 border border-transparent hover:border-gray-100">
            <div className="mt-0.5">
              <AlertTriangle className={`w-5 h-5 ${a.severity==='critical'? 'text-red-600': a.severity==='warning'? 'text-yellow-600': 'text-blue-600'}`} />
            </div>
            <div className="flex-1">
              <div className="flex items-center justify-between">
                <div className="font-medium text-sm text-gray-800">{a.title}</div>
                <SeverityBadge sev={a.severity} />
              </div>
              <div className="text-xs text-gray-500 mt-1">{a.source} • {a.timestamp}</div>
            </div>
          </button>
        ))}
        {alerts.length===0 && <div className="text-sm text-gray-500">No active alerts</div>}
      </div>
    </div>
  )
}
