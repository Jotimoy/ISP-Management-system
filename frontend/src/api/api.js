import axios from 'axios';

const computeBase = () => {
  if (typeof window !== 'undefined') {
    const host = window.location.hostname
    const path = window.location.pathname || ''
    // If the SPA is served from the static `frontend_dist` folder under Apache,
    // many local setups use the PHP dev server at 127.0.0.1:8000 for the API.
    // Prefer the dev server in that case so API calls reach the running PHP server.
    if (path.includes('/frontend_dist') || path.includes('/ISPManagement/frontend_dist')) return `http://${host}:8000/?r=api`
    // When developing directly on the same host use the dev server on the same hostname
    if (host === '127.0.0.1' || host === 'localhost') return `http://${host}:8000/?r=api`
  }
  return '/ISPManagement/public/?r=api'
}

const api = axios.create({
  baseURL: computeBase(),
  withCredentials: true,
  headers: { 'Content-Type': 'application/json' }
});

api.onAuthFail = null;

api.interceptors.response.use(
  r => r,
  err => {
    if (err.response && (err.response.status === 401 || err.response.status === 403)){
      if (typeof api.onAuthFail === 'function') api.onAuthFail(err);
    }
    return Promise.reject(err);
  }
);

export default api;
