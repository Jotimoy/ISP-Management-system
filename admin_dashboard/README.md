# Admin Dashboard (dev)

Quick notes to run and test the admin UI locally.

Prereqs
- Node.js + npm
- PHP dev server running the API at `http://127.0.0.1:8000` (project public entrypoint)

Run (dev)
```bash
cd admin_dashboard
npm install
npm run dev
```

Build
```bash
npm run build
# serve `dist/` via static server or copy to your htdocs
```

API base
- The client defaults to `http://127.0.0.1:8000/?r=api`.
- To override in the browser during dev, set `window.ADMIN_API_BASE` before the app loads.

Smoke tests
```bash
cd admin_dashboard
chmod +x scripts/smoke-test.sh
API=http://127.0.0.1:8000/?r=api ./scripts/smoke-test.sh
```

Note: the smoke-test assumes demo admin credentials `admin@example.com` / `admin123` and that the API sets an auth cookie.
