import React, { useEffect, useState } from 'react'
import { createRoot } from 'react-dom/client'
import App from './App'
import './index.css'

function HashWrapper(){
  const [hash, setHash] = useState(typeof window !== 'undefined' ? window.location.hash : '')
  useEffect(()=>{
    const onHash = () => setHash(window.location.hash)
    window.addEventListener('hashchange', onHash)
    return () => window.removeEventListener('hashchange', onHash)
  }, [])
  // render App; updating `hash` forces a re-render when the hash changes
  return <App />
}

createRoot(document.getElementById('root')).render(
  <React.StrictMode>
    <HashWrapper />
  </React.StrictMode>
)

// Delegate clicks on hash-links to SPA navigation
if (typeof window !== 'undefined' && typeof document !== 'undefined') {
  document.addEventListener('click', (ev) => {
    try {
      const a = ev.target.closest && ev.target.closest('a[href]')
      if (!a) return
      const href = a.getAttribute('href') || ''
      // Only handle internal SPA hash routes like '#/...' to avoid interfering with other links
      if (href.startsWith('#/')) {
        ev.preventDefault()
        if (window.location.hash !== href) window.location.hash = href
      }
    } catch (e) {
      // ignore
    }
  })
}
