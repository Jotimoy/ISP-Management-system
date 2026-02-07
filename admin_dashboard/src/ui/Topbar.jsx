import React, {useEffect, useState} from 'react'
import {me, logout} from '../api/auth'

export default function Topbar(){
  const [user, setUser] = useState(null)

  useEffect(()=>{
    let mounted = true
    async function load(){
      const u = await me()
      if (mounted) setUser(u)
    }
    load()
    return ()=> mounted = false
  }, [])

  return (
    <header className="bg-white border-b">
      <div className="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <div className="flex items-center gap-4">
          <input placeholder="Search..." className="border rounded px-3 py-2 text-sm w-80" />
          <button className="px-3 py-2 bg-cyan-600 text-white rounded text-sm">Quick Action</button>
        </div>
        <div className="flex items-center gap-3">
          <button className="p-2 rounded hover:bg-gray-100">🔔</button>
          {user ? (
            <div className="flex items-center gap-3">
              <div className="text-sm">{user.name || user.email || 'Admin'}</div>
              <button onClick={logout} className="px-3 py-1 bg-gray-100 rounded text-sm">Logout</button>
            </div>
          ) : (
            <a href="#/login" className="px-3 py-1 bg-blue-600 text-white rounded text-sm">Sign in</a>
          )}
        </div>
      </div>
    </header>
  )
}
