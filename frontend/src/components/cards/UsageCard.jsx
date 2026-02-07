import React, { useState } from 'react'
import { ArrowDown, ArrowUp } from 'lucide-react'

export default function UsageCard({ usage }){
  const percent = Math.min(100, Math.round((usage.usedGB / usage.quotaGB) * 100))
  const [running, setRunning] = useState(false)

  function runTest(){
    setRunning(true)
    setTimeout(()=> setRunning(false), 3000)
  }

  return (
    <section className="card">
      <h3 className="text-sm font-semibold">Usage & Speed</h3>
      <div className="mt-3">
        <div className="flex items-center justify-between">
          <div className="text-sm text-gray-600">Monthly: <span className="font-medium">{usage.usedGB} / {usage.quotaGB} GB</span></div>
          <div className="text-sm text-gray-500">{percent}%</div>
        </div>
        <div className="w-full bg-gray-100 h-3 rounded-full mt-2 overflow-hidden relative">
          <div className="h-3 bg-primary" style={{ width: `${percent}%` }}></div>
          <div className="absolute right-2 top-0 text-xs text-white font-semibold" style={{ transform: 'translateY(-50%)', top: '50%' }}>{percent}%</div>
        </div>

        <div className="mt-4 flex items-center justify-between">
          <div className="flex gap-4">
            <div className="text-sm text-gray-600 flex items-center gap-1"><ArrowDown className="w-4 h-4 text-primary"/> <span className="font-medium">{usage.download} Mbps</span></div>
            <div className="text-sm text-gray-600 flex items-center gap-1"><ArrowUp className="w-4 h-4 text-primary"/> <span className="font-medium">{usage.upload} Mbps</span></div>
          </div>
          <div>
            <button onClick={runTest} disabled={running} className={`px-3 py-2 rounded-md ${running? 'bg-gray-100 text-gray-500' : 'bg-white border'}`}>{running? 'Testing...' : 'Run Speed Test'}</button>
          </div>
        </div>
      </div>
    </section>
  )
}
