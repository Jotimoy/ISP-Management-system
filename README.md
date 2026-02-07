ISPManagement (DEV)
===================

Quick dev commands

Start PHP built-in server:

```bash
./run-dev.sh
```

Run demo seeder (will insert sample packages, users, bills, payments):

```bash
php database/seeds/seed_demo_more.php
```

Permissions UI

Visit: `/?r=admin/permissions` (must be logged in as an admin)
# Smart ISP Management System

Quick setup (XAMPP, macOS):

1. Install composer dependencies:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/ISPManagement
composer install
```

2. Create MySQL database `isp_management` and import schema:

```bash
mysql -u root -p isp_management < database/schema.sql
```

3. Adjust DB settings in `config/database.php` if needed.

4. Seed demo data:

```bash
php database/seeds/seed_demo.php
```

5. Point Apache DocumentRoot to `public/` or open:

`http://localhost/ISPManagement/public/`

Demo admin: `admin@example.com` / `admin123`

Development shortcuts
---------------------

Start PHP built-in server (dev):

```bash
# from repo root
php -S 127.0.0.1:8000 -t public
```

Run quick smoke tests (curl-based):

```bash
chmod +x ./scripts/smoke-test.sh
./scripts/smoke-test.sh
```
