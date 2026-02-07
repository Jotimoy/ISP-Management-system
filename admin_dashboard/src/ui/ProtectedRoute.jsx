import React, {useEffect, useState} from 'react'
import {Navigate} from 'react-router-dom'
import {me} from '../api/auth'

export default function ProtectedRoute({children}){
  const [status, setStatus] = useState({loading:true, authed:false})

  useEffect(()=>{
    let mounted = true
    async function load(){
      try {
        const u = await me()
        if (!mounted) return
        setStatus({loading:false, authed: !!u})
      } catch(e){ if (mounted) setStatus({loading:false, authed:false}) }
    }
    load()
    return ()=> mounted = false
  }, [])

  if (status.loading) return <div className="p-6">Checking auth...</div>
  if (!status.authed) return <Navigate to="/login" replace />
  return children
}
