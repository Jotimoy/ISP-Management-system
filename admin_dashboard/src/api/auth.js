import api from './api'

export async function login(email, password){
  const res = await api.post('login', {email, password})
  // backend should set cookie; return res for UI
  return res
}

export async function logout(){
  try { await api.post('logout') } catch(e){}
  try { window.location.hash = '#/login' } catch(e){}
}

export async function me(){
  try {
    const res = await api.get('me')
    if (res && res.ok) return res.user || res.data || res
  } catch(e){}
  return null
}

export default { login, logout, me }
