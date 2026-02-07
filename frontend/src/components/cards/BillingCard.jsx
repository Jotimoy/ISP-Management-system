import React, { useState } from 'react'
import Modal from '../Modal'
import Toast from '../Toast'

export default function BillingCard({ billing }){
  const [open, setOpen] = useState(false)
  const [toast, setToast] = useState(null)

  function pay(){
    setOpen(false)
    setToast({ id: Date.now(), type: 'success', title: 'Payment initiated', message: 'Redirecting to payment gateway...' })
    // mock delay
    setTimeout(()=> setToast(null), 3000)
  }

  // normalize billing fields and compute days left
  const currentBill = Number(billing?.currentBill ?? billing?.amount ?? 0)
  const dueAmount = Number(billing?.dueAmount ?? billing?.amount ?? 0)
  const lastPayment = billing?.lastPayment || '—'
  const dueDate = billing?.dueDate || '2026-03-15'
  const daysLeft = Math.max(0, Math.round((new Date(dueDate) - new Date()) / (1000*60*60*24)))

  return (
    <section className="card">
      <h3 className="text-sm font-semibold">Billing Summary</h3>
      <div className="mt-3">
        <div className="flex items-baseline gap-4">
          <div>
            <div className="text-3xl font-bold text-gray-900">${currentBill.toFixed(2)}</div>
            <div className="text-sm text-gray-600">Due: <span className="font-semibold text-orange-600">${dueAmount.toFixed(2)}</span></div>
            <div className="text-sm text-gray-500">Last payment: {lastPayment}</div>
          </div>
          <div className="ml-auto text-right">
            <div className="text-sm text-gray-500">Payment deadline</div>
            <div className="text-lg font-semibold text-gray-900">{daysLeft} days left</div>
          </div>
        </div>
        <div className="mt-4">
          <button onClick={()=>setOpen(true)} className="w-full md:w-auto px-5 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg text-sm">Pay Now</button>
        </div>
      </div>

      <Modal open={open} title="Confirm Payment" onClose={()=>setOpen(false)}>
        <p className="text-sm text-gray-700">You are about to pay <strong>${dueAmount.toFixed(2)}</strong>. Do you want to continue?</p>
        <div className="mt-4 flex justify-end gap-2">
          <button onClick={()=>setOpen(false)} className="px-4 py-2 rounded-md border">Cancel</button>
          <button onClick={pay} className="px-4 py-2 bg-primary text-white rounded-md">Confirm</button>
        </div>
      </Modal>

      <div className="toast-root" aria-live="polite">
        <Toast toast={toast} onClose={()=>setToast(null)} />
      </div>
    </section>
  )
}
