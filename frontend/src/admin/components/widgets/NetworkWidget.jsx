import React from 'react'

export default function NetworkWidget({ data }){
  return (
    <div className="card">
      <div className="flex items-center justify-between">
        <div>
          <div className="text-sm text-gray-500">Network (NOC)</div>
          <div className="text-lg font-semibold">Nodes up: {data.nodesUp}</div>
        </div>
        <div className="text-sm text-right">
          <div>Nodes down: <span className="text-red-600 font-medium">{data.nodesDown}</span></div>
          <div className="mt-1">Last incident: <span className="font-medium">{data.lastIncident}</span></div>
        </div>
      </div>
    </div>
  )
}
