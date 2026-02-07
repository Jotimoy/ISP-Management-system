import React from 'react'
import { Wifi, Zap } from 'lucide-react'

export default function StatusCard({ connection }){
  const online = connection.status === 'connected'
  return (
    <section className="card flex flex-col md:flex-row items-start md:items-center gap-4">
      <div className="flex items-center gap-3">
        <div className={`status-dot ${online? 'bg-green-500 status-pulse' : 'bg-red-500'}`} aria-hidden></div>
        <div>
          <h3 className="text-xs text-gray-500">Internet Status</h3>
          <div className="flex items-center gap-2">
            <div className={`text-2xl font-bold ${online? 'text-green-600' : 'text-red-600'}`}>{online? 'Connected' : 'Disconnected'}</div>
            <div className="flex items-center text-sm text-gray-500"><Wifi className="w-4 h-4 mr-1"/> {connection.packageName}</div>
          </div>
        </div>
      </div>

      <div className="flex-1">
        <div className="flex flex-wrap items-center gap-2">
          <span className="inline-flex items-center gap-1 bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full"><Zap className="w-3 h-3"/> {connection.speed || '100 Mbps'}</span>
          <span className="text-sm text-gray-600">IP: <span className="font-medium">{connection.ip}</span></span>
        </div>
        <div className="text-sm text-gray-500 mt-2">Expiry: <span className="font-medium">{connection.expiry}</span></div>
      </div>
    </section>
  )
}
