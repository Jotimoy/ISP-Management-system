import React, { useEffect, useState } from 'react'
import Header from './components/Header'
import Sidebar from './components/Sidebar'
import BottomNav from './components/BottomNav'
import StatusCard from './components/cards/StatusCard'
import BillingCard from './components/cards/BillingCard'
import UsageCard from './components/cards/UsageCard'
import ComplaintCard from './components/cards/ComplaintCard'
import api from './api/api'

export default function Dashboard(){
  const [user, setUser] = useState(null)
  const [bills, setBills] = useState([])
  const [tickets, setTickets] = useState([])
  const [loading, setLoading] = useState(true)

  useEffect(()=>{
    let mounted = true
    async function load(){
      try{
        const res = await api.get('/customer/overview')
        if(!mounted) return
        setUser(res.data.user)
        setBills(res.data.bills || [])
        setTickets(res.data.tickets || [])
      }catch(e){
        console.error('Overview load error', e)
      }finally{ if(mounted) setLoading(false) }
    }
    load()
    return ()=>{ mounted=false }
  },[])

  const sampleConnection = { status: 'Active', plan: 'Fiber 50 Mbps', address: user?.address || '' }
  const billingSummary = bills[0] || { amount: 0, status: 'No bills' }
  const usage = { month: 'Feb', usedGB: 120 }
  const recentTicket = tickets[0] || null

  return (
    <div className="min-h-screen bg-gray-50">
      <Header user={user} />
      <div className="max-w-6xl mx-auto px-4 pt-4 pb-32 md:pb-8 flex gap-4">
        <Sidebar />
        <main className="flex-1">
          <div className="mb-4">
            <h1 className="text-2xl font-semibold">Welcome back, {user? user.name : 'Customer'}</h1>
            <p className="text-sm text-gray-500 mt-1">Here's a quick overview of your connection, bills and support.</p>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <StatusCard connection={sampleConnection} />
            <BillingCard billing={{...billingSummary, dueDate: '2026-03-15'}} />
            <UsageCard usage={usage} />
            <ComplaintCard ticket={recentTicket || { title: 'No recent tickets', status: '—' }} />
          </div>
        </main>
      </div>
      <BottomNav />
    </div>
  )
}
