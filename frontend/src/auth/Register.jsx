import React, { useState } from 'react'
import { register } from '../auth/auth'
import api from '../api/api'

function passwordStrength(p){
  if(!p) return ''
  if(p.length < 6) return 'Weak'
  if(/[A-Z]/.test(p) && /[0-9]/.test(p)) return 'Strong'
  return 'Medium'
}

export default function Register(){
  const [name, setName] = useState('')
  const [phone, setPhone] = useState('')
  const [email, setEmail] = useState('')
  const [password, setPassword] = useState('')
  const [confirm, setConfirm] = useState('')
  const [terms, setTerms] = useState(false)
  const [error, setError] = useState('')
  const [loading, setLoading] = useState(false)
  const [success, setSuccess] = useState(null)

  const submit = async (e) => {
    e.preventDefault()
    setError('')
    if(password !== confirm) return setError('Passwords do not match')
    if(!terms) return setError('Please accept terms')
    setLoading(true)
    try{
      await register({ name, phone, email, password })
      setSuccess('Account created — you are logged in')
      // fetch user to determine role and redirect
      const me = await api.get('/me')
      const role = me?.data?.user?.role_name || ''
      if(role === 'admin') window.location.hash = '#/admin'
      else if(role === 'manager') window.location.hash = '#/manager'
      else window.location.hash = '#/customer'
    }catch(err){ setError(err.message || 'Registration failed') }
    finally{ setLoading(false) }
  }

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center">
      <div className="w-full max-w-md bg-white p-6 rounded shadow">
        <div className="text-center mb-3">
          <div className="text-sm text-cyan-600 font-semibold">Fiber@Home Broadband</div>
          <div className="text-xs text-gray-600">Reliable Internet Service Provider</div>
        </div>
        <h2 className="text-xl font-semibold">Create Your Account</h2>
        <p className="text-sm text-gray-600 mt-1">Sign up in under a minute</p>

        <form className="mt-4" onSubmit={submit}>
          <input value={name} onChange={e=>setName(e.target.value)} placeholder="Full name" className="w-full p-3 border rounded" />
          <input value={phone} onChange={e=>setPhone(e.target.value)} placeholder="Phone number" className="w-full p-3 border rounded mt-2" />
          <input value={email} onChange={e=>setEmail(e.target.value)} placeholder="Email (optional)" className="w-full p-3 border rounded mt-2" />
          <input value={password} onChange={e=>setPassword(e.target.value)} placeholder="Password" type="password" className="w-full p-3 border rounded mt-2" />
          <div className="text-sm text-gray-600 mt-1">Password strength: <span className="font-medium">{passwordStrength(password)}</span></div>
          <input value={confirm} onChange={e=>setConfirm(e.target.value)} placeholder="Confirm password" type="password" className="w-full p-3 border rounded mt-2" />

          <div className="mt-3 flex items-center gap-2">
            <input id="t" type="checkbox" checked={terms} onChange={e=>setTerms(e.target.checked)} />
            <label htmlFor="t" className="text-sm text-gray-600">I agree to the Terms & Privacy</label>
          </div>

          {error && <div className="mt-3 text-sm text-red-600">{error}</div>}
          {success && <div className="mt-3 text-sm text-green-600">{success}</div>}

          <div className="mt-4">
            <button type="submit" className="w-full px-4 py-3 bg-cyan-600 text-white rounded">{loading? 'Creating...':'Create Account'}</button>
          </div>

          <div className="mt-3 text-sm text-center">
            <a href="#/login" className="text-cyan-600">Already have an account? Login</a>
          </div>
            <div className="mt-4 border-t pt-3">
              <div className="flex flex-col sm:flex-row gap-2">
                <a href="#/packages" className="flex-1 text-center px-4 py-2 rounded bg-cyan-600 text-white">View Packages</a>
                <a href="#/coverage" className="flex-1 text-center px-4 py-2 rounded border">Check Coverage</a>
                <a href="tel:+880123456789" className="flex-1 text-center px-4 py-2 rounded bg-white border text-cyan-600">Call Now</a>
              </div>
            </div>
        </form>
      </div>
    </div>
  )
}
