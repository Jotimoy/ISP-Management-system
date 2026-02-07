import React, { useEffect, useState } from 'react'
import Header from '../components/Header'
import Sidebar from '../components/Sidebar'
import BottomNav from '../components/BottomNav'
import api from '../api/api'

export default function Profile(){
  const [user, setUser] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(()=>{
    let mounted = true
    api.get('/me').then(r=>{ if(mounted) setUser(r.data.user) }).catch(()=>{}).finally(()=>{ if(mounted) setLoading(false) })
    return ()=> mounted = false
  },[])

  return (
    <div className="min-h-screen bg-gray-50">
      <Header user={user} />
      <div className="max-w-6xl mx-auto px-4 pt-4 pb-32 md:pb-8 flex gap-4">
        <Sidebar />
        <main className="flex-1 bg-white p-6 rounded shadow">
          <h2 className="text-xl font-semibold">My Profile</h2>
          {loading && <div className="text-sm text-gray-500 mt-2">Loading...</div>}
          {!loading && !user && <div className="text-sm text-red-600 mt-2">Not signed in.</div>}
          {user && (
            <div className="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <div className="text-sm text-gray-500">Full name</div>
                <div className="font-medium">{user.name}</div>
              </div>
              <div>
                <div className="text-sm text-gray-500">Email</div>
                <div className="font-medium">{user.email || '—'}</div>
              </div>
              <div>
                <div className="text-sm text-gray-500">Phone</div>
                <div className="font-medium">{user.phone || '—'}</div>
              </div>
              <div>
                <div className="text-sm text-gray-500">Role</div>
                <div className="font-medium">{user.role_name || user.role_id || 'Customer'}</div>
              </div>
            </div>
          )}
        </main>
      </div>
    </div>
  )
}
