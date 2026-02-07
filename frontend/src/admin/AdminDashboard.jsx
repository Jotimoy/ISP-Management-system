import React from 'react'
import AdminHeader from './components/AdminHeader'
import AdminSidebar from './components/AdminSidebar'
import HealthWidget from './components/widgets/HealthWidget'
import BillingWidget from './components/widgets/BillingWidget'
import TicketsWidget from './components/widgets/TicketsWidget'
import NetworkWidget from './components/widgets/NetworkWidget'
import ActionTable from './components/ActionTable'
import SystemAlertsWidget from './components/widgets/SystemAlertsWidget'
import AdminAlertDetail from './AdminAlertDetail'
import api from '../api/api'
import { useEffect, useState } from 'react'

export default function AdminDashboard(){
  const [selectedAlertId, setSelectedAlertId] = useState(null)
  const [billingData, setBillingData] = useState({ totalDue: 0, overdue: 0, invoicesToday: 0 })
  const [alerts, setAlerts] = useState([])
  const [systemHealthData, setSystemHealthData] = useState({ uptime: '99.9%', latency: 'n/a' })
  const [ticketsData, setTicketsData] = useState({ open: 0 })
  const [networkStatusData, setNetworkStatusData] = useState({ activeConnections: 0 })
  const [actionItems, setActionItems] = useState([])

  useEffect(()=>{
    let mounted = true
    async function load(){
      try{
        const res = await api.get('/admin/overview')
        if(!mounted) return
        const s = res.data.stats || {}
        setBillingData({ totalDue: s.totalDue||0, overdue: s.overdue||0, invoicesToday: s.invoicesToday||0 })
        setTicketsData({ open: s.openTickets || 0 })
        setNetworkStatusData({ activeConnections: s.active || 0 })
        // minimal health summary derived from activity
        const totalCustomers = s.totalCustomers || 0
        const active = s.active || 0
        const activePct = totalCustomers ? Math.round((active/totalCustomers)*100) : 0
        setSystemHealthData({ uptime: `${99.9 - (100-activePct)/100}%`, latency: `${Math.max(10, 100-activePct)}ms` })
        // lightweight placeholders for alerts/actions to keep UI working
        setAlerts([])
        setActionItems([])
      }catch(err){
        console.error('Admin overview load error', err)
      }
    }
    load()
    return ()=>{ mounted = false }
  }, [])

  useEffect(() => {
    const handler = () => {
      const hash = window.location.hash || ''
      if(hash.startsWith('#/admin/alerts/')){
        const parts = hash.split('/')
        setSelectedAlertId(parts[parts.length-1])
      } else {
        setSelectedAlertId(null)
      }
    }
    handler()
    window.addEventListener('hashchange', handler)
    return () => window.removeEventListener('hashchange', handler)
  }, [])

  return (
    <div className="min-h-screen bg-gray-50">
      <AdminHeader user={{ name: 'Admin' }} />
      <div className="max-w-7xl mx-auto px-4 py-6 flex gap-6">
        <AdminSidebar />
        <main className="flex-1">
          {selectedAlertId ? (
            <div className="grid grid-cols-1 gap-4">
              <AdminAlertDetail />
            </div>
          ) : (
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-4">
              <div className="col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <SystemAlertsWidget alerts={alerts} />
                    <HealthWidget data={systemHealthData} />
                    <BillingWidget data={billingData} />
                    <TicketsWidget data={ticketsData} />
                    <NetworkWidget data={networkStatusData} />
              </div>
              <div className="col-span-1">
                    <ActionTable items={actionItems} />
              </div>
            </div>
          )}
          <div className="mt-6">
            <div className="text-sm text-gray-500">Note: This admin UI is a prototype with mock data. Audit trail and RBAC hooks can be integrated to backend endpoints.</div>
          </div>
        </main>
      </div>
    </div>
  )
}
