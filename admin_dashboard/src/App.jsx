import React from 'react'
import { Routes, Route, Navigate } from 'react-router-dom'
import AdminLayout from './layouts/AdminLayout'
import ProtectedRoute from './ui/ProtectedRoute'
import DashboardPage from './pages/DashboardPage'
import CustomersPage from './pages/CustomersPage'
import ConnectionsPage from './pages/ConnectionsPage'
import BillingPage from './pages/BillingPage'
import TicketsPage from './pages/TicketsPage'
import NetworkPage from './pages/NetworkPage'
import ReportsPage from './pages/ReportsPage'
import StaffPage from './pages/StaffPage'
import ManagerPage from './pages/ManagerPage'
import SettingsPage from './pages/SettingsPage'
import LoginPage from './pages/LoginPage'
import CustomerDetailPage from './pages/CustomerDetailPage'

export default function App(){
  return (
    <Routes>
      <Route path="/login" element={<LoginPage />} />
      <Route path="/" element={<Navigate to="/admin" replace />} />
      <Route path="/admin/*" element={<ProtectedRoute><AdminLayout /></ProtectedRoute>}>
        <Route index element={<DashboardPage />} />
        <Route path="customers" element={<CustomersPage />} />
        <Route path="customers/:id" element={<CustomerDetailPage />} />
        <Route path="customers/:id/edit" element={<CustomerDetailPage />} />
        <Route path="connections" element={<ConnectionsPage />} />
        <Route path="billing" element={<BillingPage />} />
        <Route path="tickets" element={<TicketsPage />} />
        <Route path="network" element={<NetworkPage />} />
        <Route path="manager" element={<ManagerPage />} />
        <Route path="reports" element={<ReportsPage />} />
        <Route path="staff" element={<StaffPage />} />
        <Route path="settings" element={<SettingsPage />} />
      </Route>
    </Routes>
  )
}
