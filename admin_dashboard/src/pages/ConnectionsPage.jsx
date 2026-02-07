import React from 'react'
import Card from '../ui/Card'

const MOCK = Array.from({length:12}).map((_,i)=>({
  id: `ONU-${1000+i}`,
  mac: `00:1B:44:11:3A:${(10+i).toString(16).toUpperCase()}`,
  zone: `Zone ${i%4+1}`,
  profile: ['50 Mbps','100 Mbps','200 Mbps'][i%3],
  status: i%6===0? 'Offline':'Online'
}))

export default function ConnectionsPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Connections</h1>
      <Card>
        <div className="overflow-x-auto">
          <table className="min-w-full text-left">
            <thead><tr className="text-sm text-gray-500 border-b"><th className="p-2">ONU / MAC</th><th className="p-2">Zone / POP</th><th className="p-2">Speed</th><th className="p-2">Status</th><th className="p-2">Actions</th></tr></thead>
            <tbody>
              {MOCK.map(r=> (
                <tr key={r.id} className={`${r.status==='Offline'?'bg-red-50':''} border-b hover:bg-gray-50`}>
                  <td className="p-2">{r.id}<div className="text-xs text-gray-500">{r.mac}</div></td>
                  <td className="p-2">{r.zone}</td>
                  <td className="p-2">{r.profile}</td>
                  <td className="p-2">{r.status==='Online'? <span className="text-sm text-green-700 bg-green-100 px-2 py-1 rounded">Online</span> : <span className="text-sm text-red-700 bg-red-100 px-2 py-1 rounded">Offline</span>}</td>
                  <td className="p-2"><button className="text-cyan-600">Toggle</button> <button className="ml-2 text-gray-600">Change</button></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  )
}
