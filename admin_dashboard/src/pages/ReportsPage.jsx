import React from 'react'
import Card from '../ui/Card'

export default function ReportsPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Reports</h1>
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
        <Card title="Revenue Report">Date range selector + chart placeholder</Card>
        <Card title="Complaints Report">Filters + table placeholder</Card>
        <Card title="New Customers">Chart + export button</Card>
      </div>
    </div>
  )
}
