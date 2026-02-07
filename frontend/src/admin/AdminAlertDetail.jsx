import React, { useEffect, useState } from 'react'

const alerts = [
  { id: 'A1', source: 'NetMon', timestamp: '2026-02-01', title: 'Node outage', message: 'A network node experienced packet loss.' },
  { id: 'A2', source: 'Billing', timestamp: '2026-02-03', title: 'Invoice failed', message: 'Automatic charging failed for some accounts.' }
]

function findAlert(id){
  return alerts.find(a => String(a.id) === String(id))
}

export default function AdminAlertDetail(){
  const [alert, setAlert] = useState(null)

  useEffect(() => {
    const load = () => {
      const parts = window.location.hash.split('/')
      const id = parts[parts.length-1]
      setAlert(findAlert(id))
    }
    load()
    window.addEventListener('hashchange', load)
    return () => window.removeEventListener('hashchange', load)
  }, [])

  if(!alert) return (
    <div className="rounded-lg bg-white p-6 border">
      <div className="text-sm text-gray-500">Alert not found</div>
      <div className="mt-3"><a className="text-blue-600" href="#/admin">Back to dashboard</a></div>
    </div>
  )

  return (
    <div className="rounded-lg bg-white p-6 border">
      <div className="flex items-start justify-between">
        <div>
          <div className="text-xs text-gray-500">{alert.source} • {alert.timestamp}</div>
          <h3 className="text-xl font-semibold mt-2">{alert.title}</h3>
          <div className="mt-2 text-sm text-gray-700">{alert.message}</div>
        </div>
        <div className="text-right">
          <div className="inline-block px-3 py-1 rounded-full bg-gray-100 text-sm text-gray-700">{alert.id}</div>
        </div>
      </div>

      <div className="mt-5 space-x-2">
        <a className="inline-block bg-blue-600 text-white px-4 py-2 rounded" href="#">Acknowledge</a>
        <a className="inline-block border px-4 py-2 rounded" href="#">Create Incident</a>
        <a className="inline-block text-gray-600 px-4 py-2 rounded" href="#/admin">Back</a>
      </div>
    </div>
  )
}
