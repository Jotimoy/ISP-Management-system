Deployment Checklist

This is a minimal checklist to deploy Fiber@Home to staging/production.

1. Build frontend

```bash
# from repo root
npm --prefix frontend ci
npm --prefix frontend run build
# copy to webroot (example)
cp -r frontend/dist /var/www/html/ISPManagement/frontend_dist
```

2. Configure backend

- Set database credentials in `config/database.php` or environment variables.
- Run composer install: `composer install --no-dev --optimize-autoloader`.
- Import DB schema and run migrations.
- Seed production demo data carefully (if needed).

3. PHP server / Apache

- Point DocumentRoot to the `public/` folder or configure virtual host.
- Ensure `public/` is web-accessible and other files are not.
- Set correct permissions for storage and logs.

4. Environment & secrets

- Replace dev JWT secret in `app/Services/JWTService.php` with a secure random secret.
- Use HTTPS and set cookie `secure` flag for `FIBER_AT_HOME_TOKEN`.

5. Monitoring

- Configure logs, error reporting, and basic monitoring.
- Configure scheduled jobs (cron) for billing reminders and cleanup.

6. Smoke test (after deploy)

- Run the smoke tests locally or via CI `scripts/smoke-test.sh` to validate endpoints.

---
Notes: This is a short checklist for quick deployments; adapt according to infrastructure.
