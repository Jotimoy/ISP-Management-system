import React from 'react'
import Card from '../ui/Card'

const MOCK = Array.from({length:8}).map((_,i)=>({
  id: `T-${2000+i}`,
  customer: ['Sara','Joti','Munna'][i%3],
  type: ['Connectivity','Billing','Installation'][i%3],
  priority: ['Low','Medium','High'][i%3],
  status: ['Open','In Progress','Resolved'][i%3]
}))

export default function TicketsPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Complaints & Tickets</h1>
      <Card>
        <div className="grid gap-3">
          {MOCK.map(t=> (
            <div key={t.id} className="p-3 border rounded bg-white flex items-center justify-between">
              <div>
                <div className="font-medium">{t.id} — {t.customer}</div>
                <div className="text-sm text-gray-500">{t.type} • Priority: {t.priority}</div>
              </div>
              <div className="text-sm">{t.status}</div>
            </div>
          ))}
        </div>
      </Card>
    </div>
  )
}
