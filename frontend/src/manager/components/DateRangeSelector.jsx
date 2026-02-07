import React from 'react'

export default function DateRangeSelector({ ranges = [], value, onChange }){
  return (
    <div className="flex items-center gap-2">
      {ranges.map(r => (
        <button key={r} onClick={() => onChange(r)} className={`px-3 py-1 rounded ${r===value? 'bg-blue-600 text-white':'bg-white border hover:bg-gray-50'}`}>
          {r}
        </button>
      ))}
    </div>
  )
}
