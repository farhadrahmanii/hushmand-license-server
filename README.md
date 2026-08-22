# Hushmand License Server

Vendor-only Laravel app. **Private repo.** Never clone this onto a customer ERP VPS.

The Ed25519 **private** key lives only here (`LICENSE_SIGNING_SECRET`).

## Setup

```bash
cp .env.example .env
php artisan key:generate
php artisan license:keys:generate   # first install only — never on a live portal that already has a secret
php artisan license:keys:public     # print the public key for the current secret (ERP .env)
php artisan migrate
php artisan license:catalog:seed
php artisan license:admin:ensure
php artisan serve --port=8001
```

Set `LICENSE_ADMIN_EMAIL` and `LICENSE_ADMIN_PASSWORD` in `.env` before `license:admin:ensure`.

Open **http://127.0.0.1:8001/login**, sign in, click **Issue license**, copy the `HS-` key.

The customer pastes that key in ERP → **License** (not the public or signing key).

CLI still works: `php artisan license:issue --customer="Hushmand" --email=ops@hushmand.tech --plan=enterprise`

API:

- `GET /api/v1/health`
- `POST /api/v1/activate`
- `POST /api/v1/revalidate`
- `POST /api/v1/deactivate`

ERP `LICENSE_SERVER_URL` / `LICENSE_ISSUER` must match this origin (https in production).
