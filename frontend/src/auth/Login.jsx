import React, { useState } from 'react'
import { login } from '../auth/auth'
import api from '../api/api'
import MobileBottomBar from '../public/components/MobileBottomBar'

export default function Login(){
  const [id, setId] = useState('')
  const [password, setPassword] = useState('')
  const [show, setShow] = useState(false)
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState('')

  const submit = async (e) => {
    e.preventDefault()
    setError('')
    setLoading(true)
    try{
      await login(id, password)
      // fetch current user to determine role and redirect
      const me = await api.get('/me')
      const role = me?.data?.user?.role_name || ''
      if(role === 'admin') window.location.hash = '#/admin'
      else if(role === 'manager') window.location.hash = '#/manager'
      else window.location.hash = '#/customer'
    }catch(err){
      setError(err.message || 'Login failed')
    }finally{ setLoading(false) }
  }

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center">
      <div className="w-full max-w-md bg-white p-6 rounded shadow">
        <div className="text-center mb-3">
          <div className="text-sm text-cyan-600 font-semibold">Fiber@Home Broadband</div>
          <div className="text-xs text-gray-600">Reliable Internet Service Provider</div>
        </div>
        <h2 className="text-xl font-semibold">Customer Login</h2>
        <p className="text-sm text-gray-600 mt-1">Login with your phone or email</p>
        <form className="mt-4" onSubmit={submit}>
          <input value={id} onChange={e=>setId(e.target.value)} placeholder="Phone or Email" className="w-full p-3 border rounded" />
          <div className="mt-2 relative">
            <input value={password} onChange={e=>setPassword(e.target.value)} placeholder="Password" type={show? 'text':'password'} className="w-full p-3 border rounded" />
            <button type="button" onClick={()=>setShow(s=>!s)} className="absolute right-2 top-2 text-sm text-gray-600">{show? 'Hide':'Show'}</button>
          </div>

          {error && <div className="mt-3 text-sm text-red-600">{error}</div>}

          <div className="mt-4">
            <button type="submit" className="w-full px-4 py-3 bg-cyan-600 text-white rounded">{loading? 'Logging in...':'Login'}</button>
          </div>

          <div className="mt-3 flex flex-col sm:flex-row items-center justify-between text-sm gap-2">
            <a href="#" onClick={e=>{e.preventDefault(); window.location.hash='#/forgot'}} className="text-cyan-600">Forgot Password</a>
            <a href="#" onClick={e=>{e.preventDefault(); window.location.hash='#/register'}} className="text-gray-600">New user? Register</a>
          </div>

          <div className="mt-4 border-t pt-3">
            <div className="flex flex-col sm:flex-row gap-2">
              <a href="#" onClick={e=>{e.preventDefault(); window.location.hash='#/packages'}} className="flex-1 text-center px-4 py-2 rounded bg-cyan-600 text-white">View Packages</a>
              <a href="#" onClick={e=>{e.preventDefault(); window.location.hash='#/coverage'}} className="flex-1 text-center px-4 py-2 rounded border">Check Coverage</a>
              <a href="tel:+880123456789" className="flex-1 text-center px-4 py-2 rounded bg-white border text-cyan-600">Call Now</a>
            </div>
          </div>
        </form>
      </div>
      <MobileBottomBar />
    </div>
  )
}
