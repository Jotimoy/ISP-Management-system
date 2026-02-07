import React from 'react'
import { Grid, Users, Server, CreditCard, LifeBuoy, Wifi, BarChart2, ShieldCheck, Settings } from 'lucide-react'

const Link = ({ icon: Icon, label, href = '#', active }) => (
  <a href={href} className={`flex items-center gap-3 px-3 py-2 rounded ${active? 'bg-gray-100 font-semibold': 'hover:bg-gray-50'}`}>
    <Icon className="w-4 h-4" />
    <span className="text-sm">{label}</span>
  </a>
)

export default function AdminSidebar(){
  return (
    <aside className="w-72 border-r bg-white p-4 hidden lg:block">
      <nav className="space-y-1">
        <Link icon={Grid} label="Dashboard" href="#/admin" active />
        <Link icon={Users} label="Customers" href="#/admin/customers" />
        <Link icon={Server} label="Connections" href="#/admin/connections" />
        <Link icon={CreditCard} label="Billing & Accounts" href="#/admin/billing" />
        <Link icon={LifeBuoy} label="Complaints / Tickets" href="#/admin/tickets" />
        <Link icon={Wifi} label="Network Status" href="#/admin/network" />
        <Link icon={BarChart2} label="Reports" href="#/admin/reports" />
        <Link icon={ShieldCheck} label="Staff & Roles" href="#/admin/staff" />
        <Link icon={Settings} label="Settings" href="#/admin/settings" />
      </nav>
    </aside>
  )
}
