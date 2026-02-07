import React from 'react'
import { Home, Wifi, CreditCard, BarChart2, LifeBuoy } from 'lucide-react'

export default function BottomNav(){
  return (
    <nav className="fixed bottom-0 left-0 right-0 bg-white border-t md:hidden">
      <div className="max-w-5xl mx-auto px-4 py-2 flex justify-between">
        <button className="flex flex-col items-center text-xs text-gray-600"><Home className="w-5 h-5"/>Dashboard</button>
        <button className="flex flex-col items-center text-xs text-gray-600"><Wifi className="w-5 h-5"/>Conn</button>
        <button className="flex flex-col items-center text-xs text-gray-600"><CreditCard className="w-5 h-5"/>Bills</button>
        <button className="flex flex-col items-center text-xs text-gray-600"><BarChart2 className="w-5 h-5"/>Usage</button>
        <button className="flex flex-col items-center text-xs text-gray-600"><LifeBuoy className="w-5 h-5"/>Help</button>
      </div>
    </nav>
  )
}
