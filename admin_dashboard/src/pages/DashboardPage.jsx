import React from 'react'
import Card from '../ui/Card'

const SummaryGrid = ()=> (
  <div className="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
    <Card title="System Alerts" value={3} tone="red">3 critical issues</Card>
    <Card title="System Health" value={"99.9%"} tone="green">Uptime</Card>
    <Card title="Billing Summary" value={'৳12,340'} tone="amber">Total due</Card>
    <Card title="Network Status" value={5} tone="green">Nodes down: 0</Card>
  </div>
)

export default function DashboardPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Admin Dashboard</h1>
      <SummaryGrid />
      <div className="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <Card title="Recent Tickets">No critical tickets</Card>
        <Card title="Revenue (30d)">৳ 123,456</Card>
        <Card title="Active Connections">12,340</Card>
      </div>
    </div>
  )
}
