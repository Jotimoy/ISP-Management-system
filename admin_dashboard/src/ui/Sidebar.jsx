import React from 'react'
import { Link } from 'react-router-dom'

const NavItem = ({ to, children }) => (
  <Link to={to} className="flex items-center gap-3 px-3 py-2 rounded hover:bg-gray-100">
    {children}
  </Link>
)

export default function Sidebar(){
  return (
    <aside className="w-64 bg-white border-r hidden lg:block">
      <div className="p-4 font-semibold text-lg text-cyan-600">Fiber@Home</div>
      <nav className="p-3 space-y-1">
        <NavItem to="/admin">Dashboard</NavItem>
        <NavItem to="/admin/customers">Customers</NavItem>
        <NavItem to="/admin/connections">Connections</NavItem>
        <NavItem to="/admin/billing">Billing</NavItem>
        <NavItem to="/admin/tickets">Tickets</NavItem>
        <NavItem to="/admin/network">Network</NavItem>
        <NavItem to="/admin/manager">Manager</NavItem>
        <NavItem to="/admin/reports">Reports</NavItem>
        <NavItem to="/admin/staff">Staff</NavItem>
        <NavItem to="/admin/settings">Settings</NavItem>
      </nav>
    </aside>
  )
}
