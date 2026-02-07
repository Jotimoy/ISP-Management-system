import React from 'react'
import ManagerHeader from './components/ManagerHeader'
import ManagerSidebar from './components/ManagerSidebar'
import KPICard from './components/KPICard'
import RevenueChart from './components/RevenueChart'
import ComplaintsCard from './components/ComplaintsCard'
import TeamPerformance from './components/TeamPerformance'
import PendingApprovals from './components/PendingApprovals'
// minimal defaults; will be populated from API
import api from '../api/api'
import { useEffect, useState } from 'react'

export default function ManagerDashboard(){
  const [kpis, setKpis] = useState({ totalCustomers:0, active:0, suspended:0, newThisPeriod:0, churn:0 })
  const [revenue, setRevenue] = useState({ trend: [], collected:0, totalDue:0, overdue:0, efficiency:0 })
  const [complaints, setComplaints] = useState({ open:0 })
  const [teamPerformance, setTeamPerformance] = useState([])
  const [pendingApprovals, setPendingApprovals] = useState([])

  useEffect(()=>{
    let mounted = true
    async function load(){
      try{
        const res = await api.get('/manager/overview')
        if(!mounted) return
        const d = res.data || {}
        if(d.kpis) setKpis(d.kpis)
        if(d.revenue) setRevenue(d.revenue)
        if(d.complaints) setComplaints(d.complaints)
        if(d.teamPerformance) setTeamPerformance(d.teamPerformance || [])
        if(d.pendingApprovals) setPendingApprovals(d.pendingApprovals || [])
      }catch(err){
        console.error('Manager overview load error', err)
      }
    }
    load()
    return ()=>{ mounted = false }
  }, [])

  return (
    <div className="min-h-screen bg-gray-50">
      <ManagerHeader user={{ name: 'Manager' }} />
      <div className="max-w-7xl mx-auto px-4 py-6 flex gap-6">
        <ManagerSidebar />
        <main className="flex-1">
          <div className="grid grid-cols-1 gap-4">
            <div className="grid grid-cols-4 gap-4">
              <KPICard label="Total customers" value={kpis.totalCustomers} />
              <KPICard label="Active / Suspended" value={`${kpis.active} / ${kpis.suspended}`} />
              <KPICard label="New this period" value={kpis.newThisPeriod} />
              <KPICard label="Churn" value={kpis.churn} />
            </div>

            <div className="grid grid-cols-3 gap-4">
              <div className="col-span-2">
                <RevenueChart data={revenue.trend} />
                <div className="mt-3 grid grid-cols-4 gap-2">
                  <div className="rounded bg-white p-3 border">
                    <div className="text-sm text-gray-500">Collected</div>
                    <div className="font-semibold">${revenue.collected.toLocaleString()}</div>
                  </div>
                  <div className="rounded bg-white p-3 border">
                    <div className="text-sm text-gray-500">Total due</div>
                    <div className="font-semibold">${revenue.totalDue.toLocaleString()}</div>
                  </div>
                  <div className="rounded bg-white p-3 border">
                    <div className="text-sm text-gray-500">Overdue</div>
                    <div className="font-semibold text-red-600">${revenue.overdue.toLocaleString()}</div>
                  </div>
                  <div className="rounded bg-white p-3 border">
                    <div className="text-sm text-gray-500">Collection %</div>
                    <div className="font-semibold">{revenue.efficiency}%</div>
                  </div>
                </div>
              </div>

              <div className="col-span-1 space-y-4">
                <ComplaintsCard data={complaints} />
                <div className="rounded-lg bg-white p-4 border">
                  <div className="text-sm text-gray-500">Network Impact</div>
                  <div className="mt-2 text-lg font-semibold">{/* simplified summary */}{/* active incidents */} { /* show small list */ }
                    {revenue ? 'Active: ' : ''}{/* placeholder to keep layout stable */}
                  </div>
                  <div className="mt-2 text-sm text-gray-600">Active incidents: 2 • Avg downtime: 52 mins</div>
                </div>
              </div>
            </div>

            <div className="grid grid-cols-3 gap-4">
              <div className="col-span-2">
                <TeamPerformance rows={teamPerformance} />
              </div>
              <div className="col-span-1">
                <PendingApprovals items={pendingApprovals} />
              </div>
            </div>
          </div>
        </main>
      </div>
    </div>
  )
}
