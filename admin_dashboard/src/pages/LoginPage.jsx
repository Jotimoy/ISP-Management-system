import React, {useState} from 'react'
import Card from '../ui/Card'
import {login} from '../api/auth'

export default function LoginPage(){
  const [email, setEmail] = useState('admin@example.com')
  const [password, setPassword] = useState('admin123')
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState(null)

  async function submit(e){
    e.preventDefault()
    setLoading(true); setError(null)
    try {
      const res = await login(email, password)
      if (res && res.ok) {
        window.location.hash = '#/admin'
      } else {
        setError(res && res.message ? res.message : 'Login failed')
      }
    } catch(err){ setError(String(err)) }
    finally { setLoading(false) }
  }

  return (
    <div className="max-w-md mx-auto mt-12">
      <Card title="Admin Login">
        <form onSubmit={submit} className="space-y-3">
          <div>
            <label className="block text-sm">Email</label>
            <input className="w-full p-2 border rounded" value={email} onChange={e=>setEmail(e.target.value)} />
          </div>
          <div>
            <label className="block text-sm">Password</label>
            <input type="password" className="w-full p-2 border rounded" value={password} onChange={e=>setPassword(e.target.value)} />
          </div>
          {error && <div className="text-red-600">{error}</div>}
          <div>
            <button className="px-3 py-1 bg-blue-600 text-white rounded" disabled={loading}>{loading? '...' : 'Login'}</button>
          </div>
        </form>
      </Card>
    </div>
  )
}
