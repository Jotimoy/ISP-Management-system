import React from 'react'
import HeaderPublic from './components/HeaderPublic'
import FooterPublic from './components/FooterPublic'
import MobileBottomBar from './components/MobileBottomBar'
import PackageCard from './components/PackageCard'

const packages = [
  { id: 'P1', name: 'Fiber 50 Mbps', price: 29.99, features: ['50 Mbps', 'Unlimited'] },
  { id: 'P2', name: 'Fiber 100 Mbps', price: 49.99, features: ['100 Mbps', 'Unlimited'] },
  { id: 'P3', name: 'Fiber 200 Mbps', price: 79.99, features: ['200 Mbps', 'Unlimited'] }
]

export default function Packages(){
  return (
    <div className="min-h-screen bg-white">
      <HeaderPublic />
      <main className="max-w-6xl mx-auto px-4 py-8">
        <h2 className="text-2xl font-semibold">Our Packages</h2>
        <p className="text-sm text-gray-600 mt-2">Simple plans, clear pricing — choose what fits your home.</p>

        <div className="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
          {packages.map(p => <PackageCard key={p.id} pkg={p} />)}
        </div>
      </main>
      <FooterPublic />
      <MobileBottomBar />
    </div>
  )
}
