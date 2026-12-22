# ProjectVault file map

The local rollback branch is `backup/pre-restructure-20261222` at `01a066d`.

## Moves

| Previous file | Current file |
|---|---|
| `api/create-admin.php` | `backend/utilities/create-admin.php` |
| `api/create-customer.php` | `backend/utilities/create-customer.php` |
| `api/import-school.php` | `backend/migrations/import-school.php` |
| `api/index.php` | `backend/api/index.php` |
| `api/maya-client.php` | `backend/services/maya-client.php` |
| `api/maya-webhook.php` | `backend/api/payments/maya-webhook.php` |
| `api/maya.php` | `backend/api/payments/maya.php` |
| `api/migrate-payments.php` | `backend/migrations/migrate-payments.php` |
| `api/migrate-requests.php` | `backend/migrations/migrate-requests.php` |
| `api/migrate-roles.php` | `backend/migrations/migrate-roles.php` |
| `api/migrate-school.php` | `backend/migrations/migrate-school.php` |
| `api/migrate-workspace.php` | `backend/migrations/migrate-workspace.php` |
| `api/payments.php` | `backend/api/payments/payments.php` |
| `api/requests.php` | `backend/api/requests/requests.php` |
| `api/school.php` | `backend/services/school.php` |
| `api/security.php` | `backend/services/security.php` |
| `api/workspace.php` | `backend/api/workspace/workspace.php` |
| `database/migrate-roles.sql` | `database/migrations/migrate-roles.sql` |
| `database/payments.sql` | `database/migrations/payments.sql` |
| `database/requests.sql` | `database/migrations/requests.sql` |
| `database/schema.sql` | `database/schema/schema.sql` |
| `database/school-rates.json` | `database/data/school-rates.json` |
| `database/school.json` | `database/data/school.json` |
| `database/school.sql` | `database/migrations/school.sql` |
| `database/workspace.sql` | `database/migrations/workspace.sql` |
| `scripts/check-auth-design.mjs` | `scripts/checks/check-auth-design.mjs` |
| `scripts/check-responsive.mjs` | `scripts/checks/check-responsive.mjs` |
| `scripts/maya-tunnel.mjs` | `scripts/utilities/maya-tunnel.mjs` |
| `scripts/test-admin-metrics.mjs` | `scripts/tests/test-admin-metrics.mjs` |
| `scripts/test-auth.php` | `scripts/tests/test-auth.php` |
| `scripts/test-authenticated-encryption.php` | `scripts/tests/test-authenticated-encryption.php` |
| `scripts/test-currency.mjs` | `scripts/tests/test-currency.mjs` |
| `scripts/test-customer-rentals.mjs` | `scripts/tests/test-customer-rentals.mjs` |
| `scripts/test-delete-equipment.php` | `scripts/tests/test-delete-equipment.php` |
| `scripts/test-payments.mjs` | `scripts/tests/test-payments.mjs` |
| `scripts/test-rental-requests.php` | `scripts/tests/test-rental-requests.php` |
| `scripts/test-workspace.php` | `scripts/tests/test-workspace.php` |
| `src/AdminOverview.jsx` | `frontend/src/pages/admin/AdminOverview.jsx` |
| `src/Auth.jsx` | `frontend/src/pages/auth/Auth.jsx` |
| `src/AuthLayout.jsx` | `frontend/src/components/layout/AuthLayout.jsx` |
| `src/CustomerDashboard.jsx` | `frontend/src/pages/customer/CustomerDashboard.jsx` |
| `src/DeleteEquipment.jsx` | `frontend/src/components/common/DeleteEquipment.jsx` |
| `src/EquipmentImage.jsx` | `frontend/src/components/common/EquipmentImage.jsx` |
| `src/EquipmentPhoto.jsx` | `frontend/src/components/common/EquipmentPhoto.jsx` |
| `src/Payments.jsx` | `frontend/src/pages/payments/Payments.jsx` |
| `src/ProfilePhoto.jsx` | `frontend/src/components/common/ProfilePhoto.jsx` |
| `src/Register.jsx` | `frontend/src/pages/auth/Register.jsx` |
| `src/RentalRequests.jsx` | `frontend/src/pages/requests/RentalRequests.jsx` |
| `src/ReportChart.jsx` | `frontend/src/components/ui/ReportChart.jsx` |
| `src/School.jsx` | `frontend/src/pages/school/School.jsx` |
| `src/Sidebar.jsx` | `frontend/src/components/layout/Sidebar.jsx` |
| `src/SignIn.jsx` | `frontend/src/pages/auth/SignIn.jsx` |
| `src/ThemeToggle.jsx` | `frontend/src/components/ui/ThemeToggle.jsx` |
| `src/Workspace.jsx` | `frontend/src/pages/workspace/Workspace.jsx` |
| `src/admin-metrics.js` | `frontend/src/utils/admin-metrics.js` |
| `src/admin.css` | `frontend/src/styles/dashboard/admin.css` |
| `src/auth.css` | `frontend/src/styles/auth/auth.css` |
| `src/currency.js` | `frontend/src/utils/currency.js` |
| `src/customer-rentals.js` | `frontend/src/utils/customer-rentals.js` |
| `src/customer-theme.css` | `frontend/src/styles/dashboard/customer-theme.css` |
| `src/customer.css` | `frontend/src/styles/dashboard/customer.css` |
| `src/dashboard-font/OFL.txt` | `frontend/src/assets/fonts/OFL.txt` |
| `src/dashboard-font/font.css` | `frontend/src/assets/fonts/font.css` |
| `src/dashboard.css` | `frontend/src/styles/dashboard/dashboard.css` |
| `src/images/PV_logo.png` | `frontend/src/assets/images/PV_logo.png` |
| `src/images/equipment.png` | `frontend/src/assets/images/equipment.png` |
| `src/layout.css` | `frontend/src/styles/shared/layout.css` |
| `src/login-design.css` | `frontend/src/styles/auth/login-design.css` |
| `src/logout.css` | `frontend/src/styles/auth/logout.css` |
| `src/main.jsx` | `frontend/src/main.jsx`, `frontend/src/App.jsx`, `frontend/src/pages/admin/AdminDashboard.jsx` |
| `src/requests.css` | `frontend/src/styles/dashboard/requests.css` |
| `src/responsive.css` | `frontend/src/styles/shared/responsive.css` |
| `src/style.css` | `frontend/src/styles/shared/style.css` |
| `src/theme.css` | `frontend/src/styles/shared/theme.css` |
| `src/useLiveRefresh.js` | `frontend/src/hooks/useLiveRefresh.js` |
| `src/workspace.css` | `frontend/src/styles/dashboard/workspace.css` |

## Import and include changes

| Current file | Previous reference | Current reference |
|---|---|---|
| `backend/utilities/create-admin.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/utilities/create-customer.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/import-school.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/import-school.php` | `../database/school.json` | `../../database/data/school.json` |
| `backend/migrations/import-school.php` | `../database/school-rates.json` | `../../database/data/school-rates.json` |
| `backend/api/index.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/api/index.php` | `security.php` | `../services/security.php` |
| `backend/api/index.php` | `school.php` | `../services/school.php` |
| `backend/api/index.php` | `payments.php` | `payments/payments.php` |
| `backend/api/index.php` | `workspace.php` | `workspace/workspace.php` |
| `backend/api/index.php` | `requests.php` | `requests/requests.php` |
| `backend/api/admin/inventory.php` | `../uploads` | `../../../uploads` |
| `backend/api/payments/maya-webhook.php` | `maya-client.php` | `../../services/maya-client.php` |
| `backend/api/payments/maya-webhook.php` | `config.local.php` | `../../../api/config.local.php` |
| `backend/api/payments/maya.php` | `maya-client.php` | `../../services/maya-client.php` |
| `backend/migrations/migrate-payments.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/migrate-payments.php` | `../database/payments.sql` | `../../database/migrations/payments.sql` |
| `backend/migrations/migrate-requests.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/migrate-requests.php` | `../database/requests.sql` | `../../database/migrations/requests.sql` |
| `backend/migrations/migrate-roles.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/migrate-school.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/migrate-school.php` | `../database/school.sql` | `../../database/migrations/school.sql` |
| `backend/migrations/migrate-workspace.php` | `config.local.php` | `../../api/config.local.php` |
| `backend/migrations/migrate-workspace.php` | `../database/workspace.sql` | `../../database/migrations/workspace.sql` |
| `backend/services/school.php` | `../database/school.json` | `../../database/data/school.json` |
| `scripts/checks/check-responsive.mjs` | `../src/customer-rentals.js` | `../../frontend/src/utils/customer-rentals.js` |
| `scripts/utilities/maya-tunnel.mjs` | `../api/maya-webhook.php` | `../../api/maya-webhook.php` |
| `scripts/utilities/maya-tunnel.mjs` | `../.env` | `../../.env` |
| `scripts/tests/test-admin-metrics.mjs` | `../src/admin-metrics.js` | `../../frontend/src/utils/admin-metrics.js` |
| `scripts/tests/test-currency.mjs` | `../src/currency.js` | `../../frontend/src/utils/currency.js` |
| `scripts/tests/test-customer-rentals.mjs` | `../src/customer-rentals.js` | `../../frontend/src/utils/customer-rentals.js` |
| `frontend/src/pages/admin/AdminOverview.jsx` | `./admin-metrics` | `../../utils/admin-metrics.js` |
| `frontend/src/pages/admin/AdminOverview.jsx` | `./customer-rentals` | `../../utils/customer-rentals.js` |
| `frontend/src/pages/admin/AdminOverview.jsx` | `./ReportChart` | `../../components/ui/ReportChart.jsx` |
| `frontend/src/App.jsx` | `./auth.css` | `./styles/auth/auth.css` |
| `frontend/src/pages/auth/Auth.jsx` | `./CustomerDashboard.jsx` | `../customer/CustomerDashboard.jsx` |
| `frontend/src/App.jsx` | `./login-design.css` | `./styles/auth/login-design.css` |
| `frontend/src/App.jsx` | `./logout.css` | `./styles/auth/logout.css` |
| `frontend/src/components/layout/AuthLayout.jsx` | `./ThemeToggle` | `../ui/ThemeToggle.jsx` |
| `frontend/src/components/layout/AuthLayout.jsx` | `./images/PV_logo.png` | `../../assets/images/PV_logo.png` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./customer-rentals` | `../../utils/customer-rentals.js` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./ThemeToggle` | `../../components/ui/ThemeToggle.jsx` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./Payments` | `../payments/Payments.jsx` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./currency` | `../../utils/currency.js` |
| `frontend/src/App.jsx` | `./customer.css` | `./styles/dashboard/customer.css` |
| `frontend/src/App.jsx` | `./customer-theme.css` | `./styles/dashboard/customer-theme.css` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./useLiveRefresh` | `../../hooks/useLiveRefresh.js` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./School` | `../school/School.jsx` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./Sidebar` | `../../components/layout/Sidebar.jsx` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./Workspace` | `../workspace/Workspace.jsx` |
| `frontend/src/pages/customer/CustomerDashboard.jsx` | `./RentalRequests` | `../requests/RentalRequests.jsx` |
| `frontend/src/components/common/EquipmentImage.jsx` | `./images/equipment.png` | `../../assets/images/equipment.png` |
| `frontend/src/components/common/EquipmentImage.jsx` | `../database/school.json` | `../../../../database/data/school.json` |
| `frontend/src/components/common/EquipmentPhoto.jsx` | `./EquipmentImage` | `./EquipmentImage.jsx` |
| `frontend/src/pages/payments/Payments.jsx` | `./customer-rentals` | `../../utils/customer-rentals.js` |
| `frontend/src/pages/payments/Payments.jsx` | `./RentalRequests` | `../requests/RentalRequests.jsx` |
| `frontend/src/pages/payments/Payments.jsx` | `./currency` | `../../utils/currency.js` |
| `frontend/src/pages/auth/Register.jsx` | `./AuthLayout` | `../../components/layout/AuthLayout.jsx` |
| `frontend/src/pages/requests/RentalRequests.jsx` | `./currency` | `../../utils/currency.js` |
| `frontend/src/pages/requests/RentalRequests.jsx` | `./EquipmentImage` | `../../components/common/EquipmentImage.jsx` |
| `frontend/src/pages/requests/RentalRequests.jsx` | `./School` | `../school/School.jsx` |
| `frontend/src/pages/requests/RentalRequests.jsx` | `./customer-rentals` | `../../utils/customer-rentals.js` |
| `frontend/src/App.jsx` | `./requests.css` | `./styles/dashboard/requests.css` |
| `frontend/src/pages/school/School.jsx` | `./currency` | `../../utils/currency.js` |
| `frontend/src/pages/school/School.jsx` | `../database/school.json` | `../../../../database/data/school.json` |
| `frontend/src/pages/school/School.jsx` | `../database/school-rates.json` | `../../../../database/data/school-rates.json` |
| `frontend/src/pages/school/School.jsx` | `./EquipmentPhoto` | `../../components/common/EquipmentPhoto.jsx` |
| `frontend/src/components/layout/Sidebar.jsx` | `./customer-rentals` | `../../utils/customer-rentals.js` |
| `frontend/src/components/layout/Sidebar.jsx` | `./ProfilePhoto` | `../common/ProfilePhoto.jsx` |
| `frontend/src/components/layout/Sidebar.jsx` | `./images/PV_logo.png` | `../../assets/images/PV_logo.png` |
| `frontend/src/pages/auth/SignIn.jsx` | `./AuthLayout` | `../../components/layout/AuthLayout.jsx` |
| `frontend/src/pages/workspace/Workspace.jsx` | `./ProfilePhoto` | `../../components/common/ProfilePhoto.jsx` |
| `frontend/src/pages/workspace/Workspace.jsx` | `./RentalRequests` | `../requests/RentalRequests.jsx` |
| `frontend/src/pages/workspace/Workspace.jsx` | `./Sidebar` | `../../components/layout/Sidebar.jsx` |
| `frontend/src/pages/workspace/Workspace.jsx` | `./School` | `../school/School.jsx` |
| `frontend/src/pages/workspace/Workspace.jsx` | `./customer-rentals` | `../../utils/customer-rentals.js` |
| `frontend/src/pages/workspace/Workspace.jsx` | `../database/school.json` | `../../../../database/data/school.json` |
| `frontend/src/styles/dashboard/dashboard.css` | `./dashboard-font/font.css` | `../../assets/fonts/font.css` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./ProfilePhoto` | `../../components/common/ProfilePhoto.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./ThemeToggle` | `../../components/ui/ThemeToggle.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./Payments` | `../payments/Payments.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./currency` | `../../utils/currency.js` |
| `frontend/src/App.jsx` | `./style.css` | `./styles/shared/style.css` |
| `frontend/src/App.jsx` | `./Auth.jsx` | `./pages/auth/Auth.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./AdminOverview.jsx` | `./AdminOverview.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./customer-rentals.js` | `../../utils/customer-rentals.js` |
| `frontend/src/App.jsx` | `./admin.css` | `./styles/dashboard/admin.css` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./useLiveRefresh` | `../../hooks/useLiveRefresh.js` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./EquipmentPhoto` | `../../components/common/EquipmentPhoto.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./DeleteEquipment` | `../../components/common/DeleteEquipment.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./EquipmentImage` | `../../components/common/EquipmentImage.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./School` | `../school/School.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./RentalRequests` | `../requests/RentalRequests.jsx` |
| `frontend/src/App.jsx` | `./responsive.css` | `./styles/shared/responsive.css` |
| `frontend/src/App.jsx` | `./dashboard.css` | `./styles/dashboard/dashboard.css` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./Sidebar` | `../../components/layout/Sidebar.jsx` |
| `frontend/src/pages/admin/AdminDashboard.jsx` | `./Workspace` | `../workspace/Workspace.jsx` |
| `frontend/src/App.jsx` | `./workspace.css` | `./styles/dashboard/workspace.css` |
| `frontend/src/App.jsx` | `./layout.css` | `./styles/shared/layout.css` |
| `frontend/src/App.jsx` | `./theme.css` | `./styles/shared/theme.css` |

## Shared endpoint imports

These modules use the named export `api` from `frontend/src/services/api.js` for the original request URL.

- `frontend/src/pages/admin/AdminDashboard.jsx`
- `frontend/src/components/common/DeleteEquipment.jsx`
- `frontend/src/components/common/EquipmentPhoto.jsx`
- `frontend/src/components/common/ProfilePhoto.jsx`
- `frontend/src/pages/auth/Auth.jsx`
- `frontend/src/pages/auth/Register.jsx`
- `frontend/src/pages/auth/SignIn.jsx`
- `frontend/src/pages/customer/CustomerDashboard.jsx`
- `frontend/src/pages/payments/Payments.jsx`
- `frontend/src/pages/requests/RentalRequests.jsx`
- `frontend/src/pages/workspace/Workspace.jsx`

## Split and consolidated files

- The public files `api/index.php` and `api/maya-webhook.php` delegate to the backend. Their URLs, action names and session behavior are unchanged.
- The original API entry point now dispatches through `backend/api/index.php`. The extracted files are `backend/config/database.php`, `backend/middleware/{http,origin,authenticated,admin}.php`, `backend/api/auth/session.php`, `backend/api/customers/rentals.php`, and `backend/api/admin/{inventory,actions}.php`. The shared origin check runs before dispatch.
- `backend/.htaccess` denies direct web access. The separate deny rules in `database/` and `scripts/` are intentionally identical because each protects its own directory. Upload rules remain in place.
- `index.html` loads `/frontend/src/main.jsx`, which mounts `App.jsx`. App loads the styles in their original cascade order and composes the authentication gate and admin dashboard. The public asset URLs and Vite production base are unchanged.
- `backend/services/maya-client.php` resolves the root environment file two directories up. The PHP tests load the ignored config from `../../api/config.local.php`. The authentication test cleans up its fixtures under `../../uploads/`. The encryption test imports `../../backend/services/security.php`.
- The payment suite uses `database/schema/schema.sql`, copies the backend, public entry points and `database/data/` into a temporary installation, and stubs only its temporary Maya client. The payment browser base can be selected with `RESPONSIVE_BASE_URL`.
- npm check and tunnel commands point to the new script paths. Vite denies direct reads of PHP, SQL, environment and Git files. The root README contains the setup, migration and test commands.
- No tracked application files were discarded. The ignored local file `.gitignore copy` appears to be a superseded draft and was left alone. No duplicate application implementation was found. CSS overrides were retained to preserve responsive layouts.

## Verification on 2026-12-22

The production build passed. The CSS and both bundled image hashes matched the prior build. The Vite development login loaded its logo. Environment, PHP config, backend and schema resource checks returned HTTP 403 from Vite.

The browser suite checked 293 layouts and dialogs. After consolidating the API address and stylesheet imports, a second pass checked 84 layouts at 375 and 1440 pixels, plus authentication at eight widths. The metrics, currency, rental calendar and authenticated encryption tests passed.

The PHP tests used a temporary project copy, a loopback PHP server and an isolated MariaDB instance. Only the test host and database configuration were substituted. The schema and five upgrade scripts ran, and importing the school data twice kept the same 86 units across 14 categories. Authentication, requests, workspace and deletion tests passed 113 assertions. An anonymous session request returned 401.

The payment tests covered sandbox checkout creation, mobile handoff, pending verification, authorization, duplicate notifications, manual payments, reports and receipts. Success confirmation used a provider fixture. Public webhook delivery and deployment via Apache were not exercised. Verify Apache directory protection and the public callback on the target server.

## Rollback

Use `git worktree add --detach ../ProjectVault-before backup/pre-restructure-20261222` to inspect the original tree separately. The backup branch is local and includes tracked files only. Keep the current ignored configuration, uploads and database separate. Save any work in progress before switching branches. Rebuild the chosen version with `npm run build` before serving its generated assets.
