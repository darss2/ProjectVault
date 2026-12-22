# ProjectVault

ProjectVault manages school equipment, loan requests, reservations, returns and payments. Staff manage inventory, users and reports. Borrowers browse equipment, request loans and review their own records. React runs in Vite, with PHP sessions and a MariaDB database.

## Layout

```text
api/                     Public PHP entry points and ignored local config
backend/
  api/                   Router, admin, auth, customers, payments, requests, workspace
  config/                PDO connection
  middleware/            HTTP responses, origin checks, session and role guards
  services/              Encryption, school catalog and Maya client
  migrations/            CLI schema upgrades and school importer
  utilities/             Account creation
database/
  schema/                Fresh installation
  migrations/            SQL for upgrades
  data/                  Shared school catalog and suggested rates
frontend/src/
  main.jsx               React entry point
  App.jsx                Portal composition and stylesheet order
  assets/                Images, fonts and license
  components/            Common components, layout and UI
  pages/                 Admin, auth, customer, payments, requests, school, workspace
  hooks/                 Background refresh
  services/              API address
  styles/                Auth, dashboard and shared styles
  utils/                 Rental dates, metrics and currency
scripts/                 checks/, tests/ and utilities/
uploads/                 Runtime equipment images and Apache restrictions
docs/                    File map and validation notes
```

See [the file and import map](docs/restructure.md) for the old paths and rollback instructions.

## Local setup

Use Node 22.12+ with npm, PHP 8.2+ with PDO MySQL, OpenSSL, mbstring, fileinfo and cURL, Apache 2.4 with directory overrides enabled, and MariaDB 10.11. Run commands from the repository root. The default installation path is `C:\xampp\htdocs\ProjectVault`. Start Apache and MySQL from XAMPP.

### Database and PHP

For a **new database**, import [schema.sql](database/schema/schema.sql) into MariaDB using phpMyAdmin or the MariaDB console. It selects a database named `projectvault`. Existing installations should keep their database and config. The folder change alone needs no SQL upgrade.

For a new installation create the ignored file `api/config.local.php` with your own connection details.

```php
<?php
return [
    'host' => '127.0.0.1',
    'database' => 'projectvault',
    'user' => 'projectvault',
    'password' => 'replace-with-local-password',
    'encryption_key' => 'replace-with-64-hex-characters',
];
```

Generate a key once for a new database with `php -r "echo bin2hex(random_bytes(32));"`. Back up the key separately and securely. Existing encrypted records require their original key. Never commit local configuration or credentials.

```sh
php backend/utilities/create-admin.php
php backend/migrations/import-school.php
```

The importer is optional. It skips existing units. The account utilities display typed passwords in the terminal. Run them privately. Borrowers can register through the UI or staff can run `php backend/utilities/create-customer.php`.

### Upgrading older installations

For the student and faculty registration update, run `php backend/migrations/migrate-workspace.php` before deploying the new PHP endpoints. Existing accounts keep their permissions and show “Borrower” when no type is recorded. New self-registrations require a student or faculty selection. Both use the customer role.

Back up the database and uploads first. Run the applicable upgrades in order. Each CLI script loads its own SQL or performs its own checks.

```sh
php backend/migrations/migrate-roles.php
php backend/migrations/migrate-requests.php
php backend/migrations/migrate-school.php
php backend/migrations/migrate-workspace.php
php backend/migrations/migrate-payments.php
```

### Frontend

```sh
npm ci
npm run dev
```

Open [the development site](http://localhost:5173/ProjectVault/dist/). Vite proxies `/ProjectVault/api` and `/ProjectVault/uploads` to local Apache. The frontend uses hash navigation, including `#/login/admin` and `#/login/customer`. Run the development server only on a trusted network.

## API and payment configuration

The browser calls `/ProjectVault/api/index.php?action=...`. This entry point delegates to `backend/api/index.php`. Registration, login and logout run before the authenticated session guard. The workspace, payments and request modules check permissions before handling actions. The admin guard protects the remaining inventory and loan actions. School catalog and loan validation rules live in `backend/services/school.php`.

Cash and transfer verification work independently of Maya. For sandbox checkout, create a root `.env` using these variables.

| Variable | Value |
|---|---|
| MAYA_BASE_URL | `https://pg-sandbox.paymaya.com` |
| MAYA_PUBLIC_KEY | Sandbox checkout public key |
| MAYA_SECRET_KEY | Matching server-side sandbox key for transaction details |
| MAYA_SANDBOX_RETURN_URL | Trusted app URL ending in `/ProjectVault/dist/` with no query or fragment. Required for LAN or hosted access. |
| NGROK_AUTHTOKEN | Optional listener process environment variable for the sandbox tunnel |

For localhost the return URL normally uses the browser origin. Update the LAN address when it changes. Keep credentials out of client bundles. The server checks the payment with Maya when the customer returns. A successful test clears the customer's demo balance and provides a test receipt. Staff revenue and actual payment records remain separate.

The public webhook path is `/ProjectVault/api/maya-webhook.php` for direct HTTPS deployments with source IP filtering. For local sandbox testing, use a dedicated sandbox key pair, set the ngrok token in the terminal and run `npm run maya:tunnel`. Register the printed HTTPS callback in Maya Manager for PAYMENT_SUCCESS, PAYMENT_FAILED, PAYMENT_CANCELLED and PAYMENT_EXPIRED. Keep the listener running. Use `npm run maya:tunnel -- --local` for loopback testing. The receiver verifies pending references with Maya. Do not register shared sandbox credentials or expose the whole XAMPP installation.

## Build and deployment

Run `npm run build`. Serve [dist](http://localhost/ProjectVault/dist/) alongside the PHP entry points. Deploy `dist/`, `api/`, `backend/`, `database/data/` and the existing `uploads/` with their applicable access rules. Keep the root and database directory protections. Provision the local config and environment independently. Preserve upload permissions and existing images. Disable public access to source, secrets, Git metadata and internal modules. Verify these restrictions in the actual web server before opening access. Use HTTPS for hosted deployments.

## Tests

Run the following commands from the project root.

```sh
node scripts/tests/test-admin-metrics.mjs
node scripts/tests/test-currency.mjs
node scripts/tests/test-customer-rentals.mjs
php scripts/tests/test-authenticated-encryption.php
```

The browser checks expect a production build. Start `npx vite preview --host 127.0.0.1 --port 5180 --strictPort` and run the following in another terminal. Set `RESPONSIVE_BASE_URL` to a different built site URL if needed. On Windows the checks default to installed Google Chrome. The layout checks support `CHROME_PATH`.

```sh
npm run test:auth-ui
npm run test:responsive
```

Run database tests on a **disposable installation**. PHP integration tests write fixtures using the configured database and call the Apache API at `http://localhost/ProjectVault/api/index.php`. The PHP config and the server must use the same test database. The payment test creates and drops a temporary database and needs database creation privileges. It defaults to the Apache build unless `RESPONSIVE_BASE_URL` is set. Set `TEST_MAYA_SANDBOX=1` to include an external sandbox checkout and a simulated success.

```sh
php scripts/tests/test-auth.php
php scripts/tests/test-delete-equipment.php
php scripts/tests/test-rental-requests.php
php scripts/tests/test-workspace.php
node scripts/tests/test-payments.mjs
```
