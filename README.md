# Campaign Handoff & Real-time Notification System — Backend (Laravel) Starter

This ZIP is a **drop-in backend module** for a fresh Laravel 10/11 project that implements **M1 (Backend)** from the spec:
- Auth with Sanctum (register/login/logout)
- Roles: `sales`, `delivery`, `admin`
- Migrations + Models
- Controllers + Routes for: campaigns, share to recipients, notifications + actions
- Admin CSV export endpoint (stub – uses built-in CSV streaming)
- Ready to extend later for WebSockets (M2)

> ⚠️ You still need to create a new Laravel project, install dependencies, and then copy/merge these files into it.
> This starter intentionally does **not** include the `vendor/` directory.

---

## Quick Setup

1) Create a new Laravel app (PHP 8.2+ recommended):
```bash
composer create-project laravel/laravel campaign-backend
cd campaign-backend
```

2) Install Sanctum and Laravel Excel (optional for Excel export; CSV works without it):
```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
# (Optional) composer require maatwebsite/excel
```

3) **Merge this ZIP** into your project root, overwriting/adding files when prompted.

4) In `.env`, set database credentials and enable Sanctum for SPA/API usage:
```
APP_URL=http://localhost
FRONTEND_URL=http://localhost:5173
SANCTUM_STATEFUL_DOMAINS=localhost,localhost:5173
SESSION_DOMAIN=localhost
```

5) Generate app key & run migrations:
```bash
php artisan key:generate
php artisan migrate
php artisan db:seed --class=RolesSeeder
```

6) Run dev server:
```bash
php artisan serve
```

---

## API Summary

- `POST /api/auth/register` — { name, email, password, role, team_id? }
- `POST /api/auth/login` — { email, password }
- `POST /api/auth/logout` — bearer token required

- `POST /api/campaigns` — Sales only. { title, description, assets_link?, priority?, due_date? }
- `GET  /api/campaigns/{id}` — authenticated
- `POST /api/campaigns/{id}/share` — Sales only. { recipients: { users: [id], teams: [id] } }

- `GET  /api/notifications` — Delivery only (lists notifications for current user)
- `POST /api/notifications/{id}/action` — Delivery only. { action: accept|reject|hold, reason?, hold_until? }

- `GET  /api/admin/exports` — Admin only. CSV stream by date/status filters.

All endpoints require Sanctum auth except register/login.

---

## Notes
- Real-time (WebSockets) is **not** included in this M1 starter; add Laravel WebSockets/Pusher in M2.
- For Excel export, wire up `maatwebsite/excel` or keep the CSV streaming provided here.
- The code uses a simple Role middleware for RBAC.
