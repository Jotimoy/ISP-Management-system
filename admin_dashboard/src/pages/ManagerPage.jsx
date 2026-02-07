import React from 'react'
import Card from '../ui/Card'

export default function ManagerPage(){
  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Manager Dashboard</h1>
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <Card title="Team Overview">Active staff: 12</Card>
        <Card title="Tasks">Open tasks: 5</Card>
        <Card title="Payments">Pending approvals: 3</Card>
        <Card title="Reports">Recent reports available</Card>
      </div>
    </div>
  )
}
