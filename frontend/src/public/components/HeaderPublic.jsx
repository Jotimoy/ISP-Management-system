import React from 'react'

export default function HeaderPublic(){
  return (
    <header className="bg-white border-b">
      <div className="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <div className="flex items-center gap-4">
          <div className="text-xl font-bold text-cyan-600">Fiber@Home</div>
        </div>
        <nav className="hidden md:flex items-center gap-4 text-sm">
          <a href="#/" className="hover:underline">Home</a>
          <a href="#/packages" onClick={(e)=>{ e.preventDefault(); window.location.hash = '#/packages' }} className="hover:underline">Packages</a>
          <a href="#/coverage" className="hover:underline">Coverage</a>
          <a href="#/support" className="hover:underline">Support</a>
          <a href="#/login" className="text-gray-500">Customer Login</a>
        </nav>
      </div>
    </header>
  )
}
