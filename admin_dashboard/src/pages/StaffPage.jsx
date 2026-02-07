import React, {useEffect, useState} from 'react'
import Card from '../ui/Card'
import api from '../api/api'

const mockStaff = [
  {id:1,name:'Alice',role:'admin',email:'alice@example.com'},
  {id:2,name:'Bob',role:'manager',email:'bob@example.com'},
  {id:3,name:'Charlie',role:'support',email:'charlie@example.com'},
]

export default function StaffPage(){
  const [staff, setStaff] = useState(mockStaff)
  const [loading, setLoading] = useState(false)
  const [error, setError] = useState(null)
  const [unavailable, setUnavailable] = useState(false)
  const [useMock, setUseMock] = useState(false)

  useEffect(()=>{
    let mounted = true
    async function fetchStaff(){
      setLoading(true)
      setError(null)
      try {
        // try admin namespace first, then fallback to public 'staff'
        let res = await api.get('admin/staff')
        if (!res || (res.ok === false && res.status === 404)) {
          res = await api.get('staff')
        }

        // handle backend returning ok:false (not implemented)
        if (res && res.ok === false) {
          setUnavailable(true)
        }

        if (res && res.ok !== false) {
          // try common keys
          const list = res.staff || res.users || res.data || res.items || res
          if (mounted && Array.isArray(list)) setStaff(list)
        } else {
          setError('No staff data')
        }
      } catch (e) {
        setError(String(e))
      } finally {
        if (mounted) setLoading(false)
      }
    }
    fetchStaff()
    return ()=> mounted = false
  }, [])

  return (
    <div>
      <h1 className="text-2xl font-semibold mb-4">Staff</h1>
      <div className="space-y-4">
        <Card title="Team Members">
          {loading ? <div>Loading...</div> : (
            <table className="min-w-full text-sm">
              <thead>
                <tr className="text-left">
                  <th className="py-2">Name</th>
                  <th className="py-2">Role</th>
                  <th className="py-2">Email</th>
                </tr>
              </thead>
              <tbody>
                {staff.map((s, idx)=> (
                  <tr key={s.id || idx}>
                    <td className="py-2">{s.name}</td>
                    <td className="py-2">{s.role || s.role_name || s.title}</td>
                    <td className="py-2">{s.email || s.username || ''}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
          {error && <div className="text-red-600 mt-2">{error}</div>}
          {unavailable && (
            <div className="mt-3 text-sm text-gray-600">
              Admin endpoints not available. <button onClick={()=>{setUseMock(true); setStaff(mockStaff); setUnavailable(false);}} className="underline text-blue-600">Load mock staff</button>
            </div>
          )}
        </Card>
        <Card title="Permissions">Role-based permission matrix (mock)</Card>
      </div>
    </div>
  )
}
