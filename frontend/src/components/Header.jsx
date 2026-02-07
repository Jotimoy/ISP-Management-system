import React, { useState, useRef, useEffect } from 'react'
import { Bell, ChevronDown } from 'lucide-react'
import Modal from './Modal'
import { getUser, logout } from '../auth/auth'

// Header with notification badge and user menu
export default function Header({ user }) {
  const [open, setOpen] = useState(false)
  const [confirmOpen, setConfirmOpen] = useState(false)
  const [localUser, setLocalUser] = useState(user || null)
  const ref = useRef()
  useEffect(()=>{
    function onDoc(e){ if(ref.current && !ref.current.contains(e.target)) setOpen(false) }
    document.addEventListener('click', onDoc)
    // if no user prop provided, attempt to fetch current user
    let mounted = true
    if(!user){
      getUser().then(u=>{ if(mounted) setLocalUser(u) }).catch(()=>{})
    }
    return ()=>{ document.removeEventListener('click', onDoc); mounted=false }
  },[])

  return (
    <header className="w-full bg-white border-b">
      <div className="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
        <div className="flex items-center gap-3">
          <div className="text-primary font-semibold text-lg">Fiber@Home</div>
        </div>
        <div className="flex items-center gap-3">
          <button aria-label="notifications" className="relative p-2 rounded-md hover:bg-gray-100">
            <Bell className="w-5 h-5 text-gray-600" />
            <span className="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full px-1.5">2</span>
          </button>

          <div className="relative" ref={ref}>
            <button onClick={()=>setOpen(s=>!s)} aria-haspopup="true" aria-expanded={open} className="flex items-center gap-2 px-3 py-1 rounded-md hover:bg-gray-100">
              <span className="text-sm text-gray-700">{localUser? localUser.name : (user && user.name) || 'Guest'}</span>
              <ChevronDown className="w-4 h-4 text-gray-500" />
            </button>
            {open && (
              <div className="absolute right-0 mt-2 w-48 bg-white border rounded-md shadow-sm">
                <a href="#/customer" className="block px-3 py-2 text-sm hover:bg-gray-50">My Account</a>
                {localUser ? (
                  <button onClick={()=>{ setConfirmOpen(true); setOpen(false) }} className="w-full text-left px-3 py-2 text-sm hover:bg-gray-50">Logout</button>
                ) : (
                  <a href="#/login" className="block px-3 py-2 text-sm hover:bg-gray-50">Login</a>
                )}
              </div>
            )}
          </div>
          <Modal open={confirmOpen} title="Confirm Logout" onClose={()=>setConfirmOpen(false)}>
            <div className="text-sm text-gray-700">Are you sure you want to log out?</div>
            <div className="mt-4 flex justify-end gap-2">
              <button onClick={()=>setConfirmOpen(false)} className="px-3 py-1 border rounded">Cancel</button>
              <button onClick={()=>{ logout(); setConfirmOpen(false); window.location.hash = '#/'; window.location.reload() }} className="px-3 py-1 bg-red-600 text-white rounded">Logout</button>
            </div>
          </Modal>
        </div>
      </div>
    </header>
  )
}
