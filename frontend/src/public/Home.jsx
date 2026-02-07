import React from 'react'
import HeaderPublic from './components/HeaderPublic'
import FooterPublic from './components/FooterPublic'
import MobileBottomBar from './components/MobileBottomBar'

const trustBadge = { text: 'Trusted by thousands of homes' }
const features = [
  { icon: '⚡', title: 'Fast speeds' },
  { icon: '🔒', title: 'Secure connection' },
  { icon: '📞', title: '24/7 Support' },
  { icon: '💸', title: 'Affordable plans' }
]

export default function Home(){
  return (
    <div className="min-h-screen bg-white">
      <HeaderPublic />
      <main className="max-w-6xl mx-auto px-4 py-8">
        <section className="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
          <div>
            <div className="text-sm text-gray-500">{trustBadge.text}</div>
            <div className="mt-2">
              <div className="text-sm text-cyan-600 font-semibold">Fiber@Home Broadband</div>
              <div className="text-xs text-gray-600">Reliable Internet Service Provider</div>
            </div>

            <h1 className="text-3xl md:text-4xl font-bold mt-3">Fast & Reliable Internet for Your Home</h1>
            <p className="text-gray-600 mt-3">Up to 100 Mbps • 24/7 Support • Affordable Plans</p>

            <div className="mt-6 flex flex-col sm:flex-row gap-3">
              <a href="#/packages" onClick={(e)=>{ e.preventDefault(); window.location.hash = '#/packages' }} className="w-full sm:w-auto text-center px-5 py-3 rounded bg-cyan-600 text-white text-lg">View Packages</a>
              <a href="#/coverage" onClick={(e)=>{ e.preventDefault(); window.location.hash = '#/coverage' }} className="w-full sm:w-auto text-center px-5 py-3 rounded border text-gray-700">Check Coverage</a>
              <a href="tel:+880123456789" className="w-full sm:w-auto text-center px-5 py-3 rounded bg-white border text-cyan-600">Call Now</a>
            </div>

            <div className="mt-3 text-sm">
              <a href="#/login" className="text-gray-600">Customer Login</a>
            </div>
          </div>

          <div>
            <div className="bg-gray-50 p-6 rounded-lg">
              <h3 className="font-semibold">Why choose Fiber@Home</h3>
              <div className="mt-3 grid grid-cols-2 gap-3">
                {features.map((f,i)=> (
                  <div key={i} className="flex items-center gap-3">
                    <div className="text-2xl">{f.icon}</div>
                    <div className="text-sm">{f.title}</div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </section>
      </main>
      <FooterPublic />
      <MobileBottomBar />
    </div>
  )
}
