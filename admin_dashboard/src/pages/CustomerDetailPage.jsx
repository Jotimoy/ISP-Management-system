import React from 'react'
import { useParams, useNavigate } from 'react-router-dom'
import Card from '../ui/Card'

export default function CustomerDetailPage(){
  const { id } = useParams()
  const navigate = useNavigate()

  // minimal mock detail
  const customer = { id, name: 'Demo Customer', phone: '01760000000', package: 'Fiber 100', status: 'Active', address: 'Dhaka, Bangladesh' }

  return (
    <div>
      <div className="flex items-center justify-between">
        <h1 className="text-2xl font-semibold">Customer #{id}</h1>
        <div>
          <button onClick={()=>navigate(-1)} className="px-3 py-1 border rounded mr-2">Back</button>
          <button onClick={()=>navigate(`/admin/customers/${id}/edit`)} className="px-3 py-1 bg-cyan-600 text-white rounded">Edit</button>
        </div>
      </div>
      <Card>
        <div className="space-y-2">
          <div><strong>Name:</strong> {customer.name}</div>
          <div><strong>Phone:</strong> {customer.phone}</div>
          <div><strong>Package:</strong> {customer.package}</div>
          <div><strong>Status:</strong> {customer.status}</div>
          <div><strong>Address:</strong> {customer.address}</div>
        </div>
      </Card>
    </div>
  )
}
