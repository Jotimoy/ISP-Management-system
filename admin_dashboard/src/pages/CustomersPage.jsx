import React, { useState, useMemo } from 'react'
import { Link } from 'react-router-dom'
import Card from '../ui/Card'

const MOCK = Array.from({length:24}).map((_,i)=>({
  id: 1000+i,
  name: ['Sara Khan','Joti','Munna','Rafi'][i%4],
  phone: '0176' + String(90000000 + i).slice(-8),
  package: ['Fiber 50','Fiber 100','Fiber 200'][i%3],
  status: ['Active','Suspended','Due'][i%3],
  due: (i%3===2)? (Math.round(Math.random()*200)+10): 0
}))

function Badge({ children, status }){
  const cls = status==='Active'? 'bg-green-100 text-green-700': status==='Suspended'? 'bg-yellow-100 text-yellow-700':'bg-red-100 text-red-700'
  return <span className={`${cls} px-2 py-1 rounded text-xs`}>{children}</span>
}

export default function CustomersPage(){
  const [q, setQ] = useState('')
  const [filter, setFilter] = useState('All')
  const data = useMemo(()=> MOCK.filter(m=> (m.name.toLowerCase().includes(q.toLowerCase()) || String(m.id).includes(q) || m.phone.includes(q)) && (filter==='All' || m.status===filter)),[q,filter])
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Customers</h1>
      <Card>
        <div className="flex items-center gap-3">
          <input value={q} onChange={e=>setQ(e.target.value)} placeholder="Search name, phone, id" className="border rounded px-3 py-2 w-64" />
          <select value={filter} onChange={e=>setFilter(e.target.value)} className="border rounded px-2 py-2">
            <option>All</option>
            <option>Active</option>
            <option>Suspended</option>
            <option>Due</option>
          </select>
        </div>
        <div className="mt-4 overflow-x-auto">
          <table className="min-w-full text-left">
            <thead>
              <tr className="text-sm text-gray-500 border-b">
                <th className="p-2">Name</th>
                <th className="p-2">Phone</th>
                <th className="p-2">Package</th>
                <th className="p-2">Status</th>
                <th className="p-2">Due</th>
                <th className="p-2">Actions</th>
              </tr>
            </thead>
            <tbody>
              {data.map(c=> (
                <tr key={c.id} className="border-b hover:bg-gray-50">
                  <td className="p-2">{c.name}</td>
                  <td className="p-2">{c.phone}</td>
                  <td className="p-2">{c.package}</td>
                  <td className="p-2"><Badge status={c.status}>{c.status}</Badge></td>
                  <td className="p-2">{c.due? `৳${c.due}` : '—'}</td>
                  <td className="p-2"><Link className="text-cyan-600" to={`/admin/customers/${c.id}`}>View</Link> <Link className="text-gray-600 ml-2" to={`/admin/customers/${c.id}/edit`}>Edit</Link></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Card>
    </div>
  )
}
