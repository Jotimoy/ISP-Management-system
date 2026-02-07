import React from 'react'
import Card from '../ui/Card'

const ZONES = Array.from({length:6}).map((_,i)=>({ zone:`Zone ${i+1}`, up: Math.floor(Math.random()*50)+50, down: Math.floor(Math.random()*5) }))

export default function NetworkPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Network Status (NOC)</h1>
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        {ZONES.map(z=> (
          <Card key={z.zone} title={z.zone}>
            <div className="text-sm">Nodes Up: <span className="font-semibold">{z.up}</span></div>
            <div className="text-sm">Nodes Down: <span className="font-semibold text-red-600">{z.down}</span></div>
          </Card>
        ))}
      </div>
    </div>
  )
}
