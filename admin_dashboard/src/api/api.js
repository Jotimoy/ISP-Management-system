// Lightweight API client using fetch; sends credentials for cookie-based JWT
const DEFAULT_BASE = 'http://127.0.0.1:8000/?r=api'
const API_BASE = window.ADMIN_API_BASE || DEFAULT_BASE

async function request(method, path, body) {
  const url = `${API_BASE}/${path}`
  const opts = {
    method,
    credentials: 'include',
    headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json'
    }
  }
  if (body !== undefined) opts.body = JSON.stringify(body)

  const res = await fetch(url, opts)
  if (res.status === 401) {
    // unauthenticated: redirect to admin login (hash route)
    try { window.location.hash = '#/login' } catch(e){}
    throw new Error('unauthorized')
  }

  const text = await res.text()
  try { return JSON.parse(text || '{}') } catch (e) { return { ok: false, raw: text } }
}

export default {
  get: (path) => request('GET', path),
  post: (path, body) => request('POST', path, body),
  put: (path, body) => request('PUT', path, body),
  del: (path) => request('DELETE', path)
}
