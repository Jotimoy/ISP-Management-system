import React from 'react'
import Card from '../ui/Card'

export default function BillingPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Billing & Accounts</h1>
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        <Card title="Today Collection" value={'৳12,345'} />
        <Card title="Monthly Revenue" value={'৳234,567'} />
        <Card title="Total Due" value={'৳45,678'} tone="amber" />
      </div>

      <div className="mt-6">
        <Card title="Invoices">
          <div className="text-sm text-gray-600">Invoice list placeholder. Tabs (Invoices / Payments / Due) UI can be added here.</div>
        </Card>
      </div>
    </div>
  )
}
