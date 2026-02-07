import React, { useEffect } from 'react'

export default function Toast({ toast, onClose }){
  useEffect(()=>{
    if(!toast) return
    const t = setTimeout(()=> onClose && onClose(toast.id), 3500)
    return ()=> clearTimeout(t)
  },[toast])
  if(!toast) return null
  const colors = {
    success: 'bg-green-50 border-green-200 text-green-800',
    error: 'bg-red-50 border-red-200 text-red-800',
    info: 'bg-white border-gray-200 text-gray-800'
  }
  return (
    <div className={`border p-3 rounded-lg shadow-sm max-w-sm ${colors[toast.type||'info']}`} role="status" aria-live="polite">
      <div className="text-sm font-medium">{toast.title}</div>
      {toast.message && <div className="text-xs text-gray-600 mt-1">{toast.message}</div>}
    </div>
  )
}
