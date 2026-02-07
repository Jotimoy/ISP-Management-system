import React from 'react'

export default function ComplaintCard({ ticket }){
  const statusMap = {
    open: { color: 'bg-red-100 text-red-700', label: 'Open' },
    in_progress: { color: 'bg-yellow-100 text-yellow-800', label: 'In Progress' },
    solved: { color: 'bg-green-100 text-green-700', label: 'Solved' }
  }
  const s = statusMap[ticket.status] || statusMap.open
  return (
    <section className="card">
      <h3 className="text-sm font-semibold">Complaint Status</h3>
      <div className="mt-3">
        <div className="flex items-start justify-between">
          <div className="flex-1">
            <div className="text-sm text-gray-600">Last Ticket: <span className="font-medium">{ticket.id}</span></div>
            <div className="mt-2">
              <span className={`inline-block px-2 py-1 text-xs rounded-full ${s.color}`}>{s.label}</span>
            </div>
            <div className="text-sm text-gray-500 mt-2 truncate">{ticket.summary}</div>
            <div className="text-xs text-gray-400 mt-1">Last update: {ticket.updatedAt || '2 days ago'}</div>
          </div>
          <div className="flex flex-col items-end gap-2 ml-4">
            <button className="px-3 py-2 bg-white border rounded-md text-sm">View Details</button>
            <button className="px-3 py-2 bg-primary text-white rounded-md text-sm">New Complaint</button>
          </div>
        </div>
      </div>
    </section>
  )
}
