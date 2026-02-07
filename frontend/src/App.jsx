import React from 'react'
import Dashboard from './Dashboard'
import Profile from './customer/Profile'
import AdminDashboard from './admin/AdminDashboard'
import ManagerDashboard from './manager/ManagerDashboard'
import HomePublic from './public/Home'
import Packages from './public/Packages'
import Coverage from './public/Coverage'
import Support from './public/Support'
import Login from './auth/Login'
import Register from './auth/Register'
import ForgotPassword from './auth/ForgotPassword'
import api from './api/api'

export default function App(){
  // global auth fail handler
  api.onAuthFail = ()=>{ window.location.hash = '#/login' }
  // simple hash-based switch: public pages first, then admin/manager
  const hash = (typeof window !== 'undefined' && window.location.hash) || ''
  if(hash === '' || hash === '#/' || hash === '#/home') return <HomePublic />
  if(hash.startsWith('#/packages')) return <Packages />
  if(hash.startsWith('#/coverage')) return <Coverage />
  if(hash.startsWith('#/support')) return <Support />
  if(hash.startsWith('#/login')) return <Login />
  if(hash.startsWith('#/register')) return <Register />
  if(hash.startsWith('#/forgot')) return <ForgotPassword />
  if(hash.startsWith('#/customer/profile')) return <Profile />
  if(hash.startsWith('#/customer')) return <Dashboard />
  if(hash.startsWith('#/admin')) return <AdminDashboard />
  if(hash.startsWith('#/manager')) return <ManagerDashboard />
  return <Dashboard />
}
