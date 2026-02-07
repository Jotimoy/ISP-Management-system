import React from 'react'
import { Search, Bell } from 'lucide-react'

export default function AdminHeader({ user }){
  return (
    <header className="bg-white border-b">
      <div className="max-w-7xl mx-auto px-4 py-3 flex items-center gap-4">
        <div className="font-semibold text-lg">Fiber@Home — Admin</div>
        <div className="flex-1">
          <div className="relative max-w-md">
            <Search className="absolute left-3 top-2 text-gray-400 w-4 h-4" />
            <input aria-label="global search" className="pl-9 pr-3 py-2 w-full border rounded-md text-sm" placeholder="Search customer, ticket, invoice..." />
          </div>
        </div>
        <div className="flex items-center gap-3">
          <button className="px-3 py-1 bg-gray-100 rounded-md text-sm">Quick Action</button>
          <button className="relative p-2 rounded-md hover:bg-gray-100" aria-label="notifications"><Bell className="w-5 h-5" /> <span className="absolute -top-1 -right-1 bg-red-600 text-white rounded-full text-xs px-1">3</span></button>
          <div className="text-sm">{user.name}</div>
        </div>
      </div>
    </header>
  )
}
