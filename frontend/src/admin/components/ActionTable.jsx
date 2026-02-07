import React from 'react'

export default function ActionTable({ items }){
  return (
    <div className="card">
      <div className="flex items-center justify-between">
        <div className="text-sm font-semibold">Action Required</div>
        <div>
          <button className="text-sm px-2 py-1 border rounded">Bulk action</button>
        </div>
      </div>
      <div className="mt-3 overflow-auto">
        <table className="w-full text-sm">
          <thead className="text-left text-xs text-gray-500">
            <tr>
              <th className="pb-2">ID</th>
              <th className="pb-2">Type</th>
              <th className="pb-2">Action</th>
              <th className="pb-2">Priority</th>
              <th className="pb-2">Assigned</th>
              <th className="pb-2"> </th>
            </tr>
          </thead>
          <tbody>
            {items.map(it=> (
              <tr key={it.id} className="border-t">
                <td className="py-2">{it.id}</td>
                <td className="py-2">{it.type}</td>
                <td className="py-2">{it.action}</td>
                <td className="py-2">{it.priority}</td>
                <td className="py-2">{it.assigned}</td>
                <td className="py-2 text-right"><button className="px-2 py-1 text-sm border rounded">Take</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
