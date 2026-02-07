import React from 'react'
import { Home, Wifi, CreditCard, BarChart2, LifeBuoy, User } from 'lucide-react'

const Item = ({ icon: Icon, label, href = '#', active }) => (
  <a href={href} className={`flex items-center gap-3 px-3 py-2 rounded-md ${active ? 'bg-primary/10 text-primary' : 'text-gray-700 hover:bg-gray-100'}`} aria-current={active? 'page':undefined}>
    <Icon className="w-5 h-5" aria-hidden />
    <span className="text-sm">{label}</span>
  </a>
)

export default function Sidebar() {
  return (
    <aside className="hidden md:block w-60 p-4">
      <nav className="space-y-3" aria-label="Main navigation">
        <div className="mb-2 text-xs text-gray-500 uppercase">Menu</div>
        <Item icon={Home} label="Dashboard" href="#/customer" active />
        <Item icon={Wifi} label="My Connection" href="#/customer/connection" />
        <Item icon={CreditCard} label="Billing & Payments" href="#/customer/bills" />
        <Item icon={BarChart2} label="Usage / Speed Test" href="#/customer/usage" />
        <Item icon={LifeBuoy} label="Complaints / Support" href="#/customer/complaints" />
        <Item icon={User} label="Profile" href="#/customer/profile" />
      </nav>
    </aside>
  )
}
