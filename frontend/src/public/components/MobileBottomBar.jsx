import React from 'react'

export default function MobileBottomBar(){
  return (
    <div className="fixed bottom-0 left-0 right-0 bg-white border-t p-2 md:hidden">
      <div className="max-w-6xl mx-auto px-4 flex justify-between gap-2">
        <a href="tel:+880123456789" className="flex-1 text-center bg-cyan-600 text-white py-3 rounded">Call Now</a>
        <a href="https://wa.me/880123456789" className="flex-1 text-center border py-3 rounded">WhatsApp</a>
      </div>
    </div>
  )
}
