import api from '../api/api';

export async function getUser(){
  try{
    const res = await api.get('/me');
    return res.data.user || null;
  }catch(e){ return null }
}

export async function login(identifier, password){
  const res = await api.post('/login', { identifier, password });
  return res.data.user;
}

export async function register({ name, phone, email, password }){
  const res = await api.post('/register', { name, phone, email, password });
  return res.data.user;
}

export async function sendReset(identifier){
  await api.post('/forgot-password', { identifier });
  return true;
}

export async function logout(){
  await api.post('/logout');
}
