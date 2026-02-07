import React from 'react'

export default function PackageCard({ pkg }){
  const benefits = pkg?.benefits || pkg?.features || []
  const speed = pkg?.speed || (()=>{
    // try to derive a human-friendly speed label from known fields
    if (pkg?.name) return pkg.name.replace(/.*?(\d+\s?Mbps).*?/i, '$1')
    if (benefits.length) return benefits[0]
    return ''
  })()

  return (
    <div className="rounded-lg bg-white p-4 border shadow-sm">
      <div className="flex items-baseline justify-between">
        <div>
          <div className="text-sm text-gray-500">{pkg?.name}</div>
          <div className="text-3xl font-bold text-gray-900">{speed}</div>
        </div>
        <div className="text-right">
          <div className="text-sm text-gray-500">/month</div>
          <div className="text-2xl font-semibold text-cyan-600">৳{pkg?.price}</div>
        </div>
      </div>
      <div className="mt-3 text-sm text-gray-600">
        <ul className="list-disc ml-5">
          {benefits.map((b,i)=> <li key={i}>{b}</li>)}
        </ul>
      </div>
      <div className="mt-4 flex gap-2">
        <a href={`tel:+880123456789`} className="flex-1 text-center px-4 py-2 rounded bg-cyan-600 text-white">Call to Subscribe</a>
        <a href="#/coverage" className="flex-1 text-center px-4 py-2 rounded border">Check Coverage</a>
      </div>
    </div>
  )
}
