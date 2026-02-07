import React from 'react'

export default function PendingApprovals({ items = [] }){
  const handle = (id, action) => {
    const ok = window.confirm(`${action} ${id}? This is a drill-down confirmation.`)
    if(ok){
      // no destructive action in prototype; show a small nav or toast in real app
      alert(`${action}ed ${id}`)
    }
  }

  return (
    <div className="rounded-lg bg-white p-4 border">
      <div className="flex items-center justify-between">
        <div className="text-sm text-gray-500">Pending Approvals</div>
        <div className="text-sm text-gray-700">{items.length} items</div>
      </div>
      <div className="mt-3 space-y-2">
        {items.map(it=> (
          <div key={it.id} className="flex items-center justify-between p-2 border rounded">
            <div className="text-sm">
              <div className="font-medium">{it.type} — {it.id}</div>
              <div className="text-xs text-gray-500">{it.requester} • {it.date}</div>
            </div>
            <div className="flex items-center gap-2">
              <button onClick={() => handle(it.id, 'Approve')} className="px-3 py-1 bg-green-600 text-white rounded text-sm">Approve</button>
              <button onClick={() => handle(it.id, 'Reject')} className="px-3 py-1 border rounded text-sm">Reject</button>
            </div>
          </div>
        ))}
      </div>
    </div>
  )
}
