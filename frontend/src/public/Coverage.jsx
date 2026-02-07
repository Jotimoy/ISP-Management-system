import React, { useState, useRef, useEffect } from 'react'
import HeaderPublic from './components/HeaderPublic'
import FooterPublic from './components/FooterPublic'
import MobileBottomBar from './components/MobileBottomBar'

const coverageAreas = [
  { id: 'C1', area: 'Gulshan', lat: 23.7925, lng: 90.4074, status: 'available', note: 'High availability' },
  { id: 'C2', area: 'Dhanmondi', lat: 23.7465, lng: 90.3744, status: 'limited', note: 'Pending fiber build' },
  { id: 'C3', area: 'Bashundhara', lat: 23.7808, lng: 90.4203, status: 'coming', note: 'Planned rollout Q2' }
]

function StatusBadge({ status }){
  const map = {
    available: 'bg-green-50 text-green-700',
    limited: 'bg-yellow-50 text-yellow-800',
    coming: 'bg-gray-100 text-gray-700'
  }
  const label = status === 'available' ? 'Available' : status === 'limited' ? 'Limited' : 'Coming soon'
  return <span className={`px-2 py-1 rounded text-xs font-medium ${map[status] || 'bg-gray-100'}`}>{label}</span>
}

function loadGoogleMaps(key){
  return new Promise((resolve, reject) => {
    if(!key) return reject(new Error('No Google Maps API key'))
    if(window.google && window.google.maps) return resolve(window.google.maps)
    const id = 'gmap-script'
    if(document.getElementById(id)){
      document.getElementById(id).addEventListener('load', ()=> resolve(window.google && window.google.maps))
      return
    }
    const s = document.createElement('script')
    s.id = id
    s.src = `https://maps.googleapis.com/maps/api/js?key=${key}`
    s.async = true
    s.defer = true
    s.onload = () => resolve(window.google && window.google.maps)
    s.onerror = () => reject(new Error('Failed to load Google Maps'))
    document.head.appendChild(s)
  })
}

export default function Coverage(){
  const [selected, setSelected] = useState(null)
  const [showMap, setShowMap] = useState(true)
  const [mapError, setMapError] = useState(null)
  const mapRef = useRef(null)
  const mapInstance = useRef(null)
  const markersRef = useRef({})
  const infoWindowRef = useRef(null)
  const listRef = useRef(null)

  useEffect(()=>{
    if(window.innerWidth < 640) setShowMap(false)
  }, [])

  useEffect(()=>{
    const key = import.meta.env.VITE_GOOGLE_MAPS_KEY
    loadGoogleMaps(key).then((maps) => {
      // center on Dhaka
      mapInstance.current = new maps.Map(mapRef.current, { center: { lat: 23.7806, lng: 90.2794 }, zoom: 12 })
      infoWindowRef.current = new maps.InfoWindow()

      coverageAreas.forEach(area => {
        const color = area.status === 'available' ? '#16a34a' : area.status === 'limited' ? '#f97316' : '#6b7280'
        const marker = new maps.Marker({
          position: { lat: area.lat, lng: area.lng },
          map: mapInstance.current,
          title: area.area,
          icon: {
            path: maps.SymbolPath.CIRCLE,
            scale: 8,
            fillColor: color,
            fillOpacity: 1,
            strokeColor: '#fff',
            strokeWeight: 1
          }
        })

        marker.addListener('click', ()=>{
          setSelected(area.id)
          const content = `<div style="min-width:160px"><strong>${area.area}</strong><div style="font-size:12px;color:#444;margin-top:4px">${area.status === 'available' ? 'Available' : area.status === 'limited' ? 'Limited' : 'Coming soon'}</div><div style="font-size:12px;color:#666;margin-top:6px">${area.note}</div><div style="margin-top:8px"><a href=\"tel:+880123456789\" style=\"display:inline-block;padding:6px 10px;background:#06b6d4;color:#fff;border-radius:4px;text-decoration:none;font-size:13px\">Call to Confirm</a></div></div>`
          infoWindowRef.current.setContent(content)
          infoWindowRef.current.open(mapInstance.current, marker)
          // scroll list into view
          const el = document.getElementById(`area-${area.id}`)
          if(el && listRef.current) el.scrollIntoView({ behavior: 'smooth', block: 'center' })
        })
        markersRef.current[area.id] = marker
      })

    }).catch(err => {
      console.warn('Google Maps failed to load:', err)
      setMapError(err.message)
    })
  }, [])

  const selectArea = (area) => {
    setSelected(area.id)
    const maps = window.google && window.google.maps
    if(maps && mapInstance.current){
      const marker = markersRef.current[area.id]
      if(marker){
        mapInstance.current.panTo({ lat: area.lat, lng: area.lng })
        mapInstance.current.setZoom(14)
        if(infoWindowRef.current){
          const content = `<div style="min-width:160px"><strong>${area.area}</strong><div style="font-size:12px;color:#444;margin-top:4px">${area.status === 'available' ? 'Available' : area.status === 'limited' ? 'Limited' : 'Coming soon'}</div><div style="font-size:12px;color:#666;margin-top:6px">${area.note}</div><div style="margin-top:8px"><a href=\"tel:+880123456789\" style=\"display:inline-block;padding:6px 10px;background:#06b6d4;color:#fff;border-radius:4px;text-decoration:none;font-size:13px\">Call to Confirm</a></div></div>`
          infoWindowRef.current.setContent(content)
          infoWindowRef.current.open(mapInstance.current, marker)
        }
      }
    } else {
      // map not available: scroll list into view only
      const el = document.getElementById(`area-${area.id}`)
      if(el && listRef.current) el.scrollIntoView({ behavior: 'smooth', block: 'center' })
    }
  }

  return (
    <div className="min-h-screen bg-white">
      <HeaderPublic />
      <main className="max-w-6xl mx-auto px-4 py-6">
        <div className="flex items-center justify-between">
          <div>
            <h2 className="text-2xl font-semibold">Check Coverage</h2>
            <p className="text-sm text-gray-600 mt-1">Choose an area to confirm service availability.</p>
          </div>
          <div className="hidden md:block text-sm">
            <a href="tel:+880123456789" className="px-4 py-2 bg-cyan-600 text-white rounded">Call Now</a>
          </div>
        </div>

        <div className="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4">
          <div className="md:col-span-1">
            <div className="mb-3">
              <input placeholder="Search area (e.g. Gulshan)" className="w-full p-3 border rounded" onKeyDown={(e)=>{ if(e.key==='Enter'){ e.preventDefault(); const q = e.target.value; const found = coverageAreas.find(a=> a.area.toLowerCase().includes(q.toLowerCase())); if(found) selectArea(found) } }} />
            </div>

            <div ref={listRef} className="space-y-2 max-h-[60vh] overflow-auto">
              {coverageAreas.map(a => (
                <div id={`area-${a.id}`} key={a.id} className={`p-3 rounded border flex items-center justify-between ${selected===a.id? 'ring-2 ring-cyan-200': ''}`}> 
                  <div>
                    <div className="flex items-center gap-2">
                      <div className="font-medium">{a.area}</div>
                      <div><StatusBadge status={a.status} /></div>
                    </div>
                    <div className="text-sm text-gray-600">{a.note}</div>
                  </div>
                  <div className="flex flex-col items-end gap-2">
                    <a href={`tel:+880123456789`} className="text-sm text-cyan-600">Call to Confirm</a>
                    <button onClick={()=>selectArea(a)} className="text-sm px-3 py-1 border rounded">Check</button>
                  </div>
                </div>
              ))}
            </div>
          </div>

          <div className="md:col-span-2">
            <div className="flex items-center justify-between">
              <div className="text-sm text-gray-600">Map of service areas</div>
              <button onClick={()=>setShowMap(s=>!s)} className="text-sm md:hidden text-cyan-600">{showMap? 'Hide map':'Show map'}</button>
            </div>

            {showMap ? (
              <div className="mt-3 rounded-lg border bg-gray-50 relative overflow-hidden" style={{ minHeight: 300 }}>
                {mapError ? (
                  <div className="p-6 text-sm text-gray-600">Map failed to load ({mapError}). You can still use the list or call us to confirm coverage.</div>
                ) : (
                  <div ref={mapRef} id="gmap" style={{ width: '100%', height: 380 }}></div>
                )}
                <div className="absolute bottom-3 left-3 bg-white px-3 py-2 rounded shadow-sm text-sm flex gap-3">
                  <div className="flex items-center gap-2"><span className="w-3 h-3 rounded-full bg-green-600 block"/> Available</div>
                  <div className="flex items-center gap-2"><span className="w-3 h-3 rounded-full bg-orange-500 block"/> Limited</div>
                  <div className="flex items-center gap-2"><span className="w-3 h-3 rounded-full bg-gray-500 block"/> Coming soon</div>
                </div>
              </div>
            ) : (
              <div className="mt-3 p-6 rounded bg-gray-50 border text-center text-sm text-gray-600">Map hidden — tap "Show map" to view service areas</div>
            )}
          </div>
        </div>

        <div className="mt-6 p-4 rounded bg-cyan-50 border flex flex-col md:flex-row items-center justify-between gap-3">
          <div className="text-sm text-gray-700">Coverage expanding every month — call us to confirm.</div>
          <div className="flex gap-2">
            <a href="tel:+880123456789" className="px-4 py-2 bg-cyan-600 text-white rounded">Call Now</a>
            <a href="https://wa.me/880123456789" className="px-4 py-2 border rounded">WhatsApp</a>
          </div>
        </div>
      </main>
      <FooterPublic />
      <MobileBottomBar />
    </div>
  )
}
