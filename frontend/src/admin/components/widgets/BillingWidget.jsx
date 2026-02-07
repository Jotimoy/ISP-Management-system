import React from 'react'

export default function BillingWidget({ data }){
  return (
    <div className="card">
      <div className="flex items-center justify-between">
        <div>
          <div className="text-sm text-gray-500">Billing Summary</div>
          <div className="text-lg font-semibold">Total Due: ${data.totalDue.toLocaleString()}</div>
        </div>
        <div className="text-right text-sm">
          <div>Overdue: <span className="text-red-600 font-medium">${data.overdue.toLocaleString()}</span></div>
          <div className="mt-1">Invoices today: <span className="font-medium">{data.invoicesToday}</span></div>
        </div>
      </div>
    </div>
  )
}
