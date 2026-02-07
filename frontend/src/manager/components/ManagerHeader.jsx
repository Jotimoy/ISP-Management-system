import React, { useState } from 'react'
import DateRangeSelector from './DateRangeSelector'

const dateRanges = ['Today', '7 days', 'Month']

export default function ManagerHeader({ user = { name: 'Manager' } }){
  const [range, setRange] = useState(dateRanges[1])

  return (
    <header className="bg-white border-b">
      <div className="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
        <div className="flex items-center gap-4">
          <div className="text-xl font-semibold">Fiber@Home</div>
          <DateRangeSelector ranges={dateRanges} value={range} onChange={setRange} />
        </div>

        <div className="flex items-center gap-4">
          <a href="#/manager/approvals" className="text-sm text-red-600">Approvals (3)</a>
          <div className="text-sm text-gray-700">{user.name}</div>
        </div>
      </div>
    </header>
  )
}
