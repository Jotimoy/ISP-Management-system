import React from 'react'

export default function FooterPublic(){
  return (
    <footer className="bg-gray-50 border-t mt-8">
      <div className="max-w-6xl mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <div className="font-semibold">About Fiber@Home</div>
          <div className="text-sm text-gray-600 mt-2">Fast, local broadband across Bangladesh.</div>
        </div>
        <div>
          <div className="font-semibold">Coverage Areas</div>
          <div className="text-sm text-gray-600 mt-2">Dhaka, Chattogram, Sylhet, and expanding.</div>
        </div>
        <div>
          <div className="font-semibold">Contact</div>
          <div className="text-sm text-gray-600 mt-2">Call: <a href="tel:+880123456789" className="text-cyan-600">+880 1234 56789</a></div>
        </div>
      </div>
    </footer>
  )
}
