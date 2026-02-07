import React, {useEffect, useState} from 'react'
import Card from '../ui/Card'
import api from '../api/api'

export default function SettingsPage(){
  const [settings, setSettings] = useState({company_name:'', contact:''})
  const [loading, setLoading] = useState(false)
  const [message, setMessage] = useState(null)
  const [unavailable, setUnavailable] = useState(false)
  const [useMock, setUseMock] = useState(false)

  useEffect(()=>{
    let mounted = true
    async function load(){
      setLoading(true)
      try {
        // try admin/settings then settings
        let res = await api.get('admin/settings')
        if (!res || (res.ok === false && res.status === 404)) res = await api.get('settings')
        if (!res || res.ok === false) {
          setUnavailable(true)
        } else {
          const data = res.settings || res.data || res
          if (mounted && typeof data === 'object') setSettings(prev=>({...prev, ...data}))
        }
      } catch(e) {
        console.error('settings load', e)
      } finally { if (mounted) setLoading(false) }
    }
    load()
    return ()=> mounted = false
  }, [])

  async function save(){
    setLoading(true)
    setMessage(null)
    try {
      const res = await api.post('admin/settings', settings)
      if (!res || res.ok === false) {
        setUnavailable(true)
        setMessage('Save failed (endpoint missing)')
      } else {
        setMessage('Saved')
      }
    } catch(e){
      setMessage(String(e))
    } finally { setLoading(false) }
  }

  function loadMock(){
    setUnavailable(false)
    setUseMock(true)
    setSettings({company_name:'Demo Co', contact:'+880100000'})
  }

  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Settings</h1>
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        <Card title="Company Info">
          <div className="space-y-2">
            <label className="block text-sm">Company name</label>
            <input className="w-full p-2 border rounded" value={settings.company_name||''} onChange={e=>setSettings({...settings, company_name: e.target.value})} disabled={unavailable && !useMock} />
            <label className="block text-sm">Contact</label>
            <input className="w-full p-2 border rounded" value={settings.contact||''} onChange={e=>setSettings({...settings, contact: e.target.value})} disabled={unavailable && !useMock} />
            <div className="pt-2">
              <button onClick={save} className="px-3 py-1 bg-blue-600 text-white rounded" disabled={loading}>Save</button>
              {message && <span className="ml-3">{message}</span>}
            </div>
          </div>
        </Card>
        {unavailable && (
          <div className="col-span-full text-sm text-gray-600">Admin settings endpoint not available. <button onClick={loadMock} className="underline text-blue-600">Load mock settings</button></div>
        )}
        <Card title="Packages & Pricing">Manage packages (UI only)</Card>
        <Card title="SMS Gateway">Configure SMS gateway</Card>
        <Card title="Payment Gateway">Configure payment provider</Card>
      </div>
    </div>
  )
}
