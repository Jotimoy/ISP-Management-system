import React, { useState } from 'react'
import { sendReset } from '../auth/auth'
import MobileBottomBar from '../public/components/MobileBottomBar'

export default function ForgotPassword(){
  const [id, setId] = useState('')
  const [loading, setLoading] = useState(false)
  const [sent, setSent] = useState(false)

  const submit = async (e) => {
    e.preventDefault()
    setLoading(true)
    await sendReset(id)
    setLoading(false)
    setSent(true)
  }

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center">
      <div className="w-full max-w-md bg-white p-6 rounded shadow">
        <div className="text-center mb-3">
          <div className="text-sm text-cyan-600 font-semibold">Fiber@Home Broadband</div>
          <div className="text-xs text-gray-600">Reliable Internet Service Provider</div>
        </div>
        <h2 className="text-xl font-semibold">Reset Password</h2>
        <p className="text-sm text-gray-600 mt-1">Enter your phone number or email. We will send reset instructions if an account exists.</p>

        <form className="mt-4" onSubmit={submit}>
          <input value={id} onChange={e=>setId(e.target.value)} placeholder="Phone or Email" className="w-full p-3 border rounded" />
          <div className="mt-4">
            <button type="submit" className="w-full px-4 py-3 bg-cyan-600 text-white rounded">{loading? 'Sending...':'Send Reset Link'}</button>
          </div>
        </form>

        {sent && <div className="mt-3 text-sm text-gray-700">If an account exists, instructions have been sent. Please check your messages.</div>}
      </div>
      <MobileBottomBar />
    </div>
  )
}
