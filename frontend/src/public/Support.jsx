import React from 'react'
import HeaderPublic from './components/HeaderPublic'
import FooterPublic from './components/FooterPublic'
import MobileBottomBar from './components/MobileBottomBar'

export default function Support(){
  return (
    <div className="min-h-screen bg-white">
      <HeaderPublic />
      <main className="max-w-6xl mx-auto px-4 py-8">
        <h2 className="text-2xl font-semibold">Support & Contact</h2>
        <div className="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
          <div className="rounded bg-white p-4 border">
            <div className="font-medium">Call Us</div>
            <div className="text-gray-700 mt-2"><a href="tel:+880123456789" className="text-cyan-600">+880 1234 56789</a></div>
            <div className="text-sm text-gray-600 mt-2">Prefer WhatsApp? <a href="https://wa.me/880123456789" className="text-cyan-600">Message us</a></div>
          </div>
          <div className="rounded bg-white p-4 border">
            <div className="font-medium">Office</div>
            <div className="text-gray-700 mt-2">House 12, Road 3, Dhaka</div>
            <div className="text-sm text-gray-600 mt-2">Support hours: 9am — 9pm</div>
          </div>
        </div>
      </main>
      <FooterPublic />
      <MobileBottomBar />
    </div>
  )
}
