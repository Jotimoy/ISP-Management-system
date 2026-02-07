import React from 'react'
import { Home, CreditCard, Users, MessageCircle, BarChart2, CheckSquare } from 'lucide-react'

const Link = ({ label, href, active }) => (
  <a href={href} className={`flex items-center gap-3 px-3 py-2 rounded ${active? 'bg-gray-100 font-semibold' : 'hover:bg-gray-50'}`}>
    <span className="text-sm">{label}</span>
  </a>
)

export default function ManagerSidebar(){
  return (
    <aside className="w-72 border-r bg-white p-4 hidden lg:block">
      <nav className="space-y-1">
        <Link label="Dashboard" href="#/manager" active />
        <Link label="Revenue & Billing" href="#/manager/revenue" />
        <Link label="Customers Overview" href="#/manager/customers" />
        <Link label="Complaints & SLA" href="#/manager/complaints" />
        <Link label="Team Performance" href="#/manager/team" />
        <Link label="Reports" href="#/manager/reports" />
        <Link label="Approvals" href="#/manager/approvals" />
      </nav>
    </aside>
  )
}
