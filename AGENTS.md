# Kelasonline - AI Agent Guide

## Tech Stack
- **Framework**: CodeIgniter 3 (CI3)
- **DB**: MySQL (mysqli driver)
- **Frontend**: Bootstrap

## High-Signal Context

### Naming Conventions
- **Controllers**: PascalCase in `application/controllers/`.
- **Models**: Mixed naming in `application/models/`:
  - `M_auth.php` (Class `M_auth`)
  - `Chatbot_model.php` (Class `Chatbot_model`)
  - Class name must exactly match filename.

### Database & Schema
- Primary DB: `elearning`
- Base Schema: `db/elearning_v6.sql`
- Recent Migrations: `db/migration_add_chatbot_archives.sql`, `db/migration_add_voucher_system.sql`.
- **Gotcha**: Controllers often run `$this->db->query("SET SQL_MODE=''")` for compatibility.

### Authentication & Authorization
- **Helper**: `application/helpers/custom_helper.php` defines `check_not_login()`.
- **Library**: `application/libraries/Permission.php` (autoloaded as `permission`).
- **Helper**: `permission_helper.php` (autoloaded).
- **Routes**: `login`, `register`, `logout` are mapped in `routes.php`.

### Layout Pattern (Backend)
- Backend controllers use a custom loader:
  ```php
  $this->loadContent('view_file', $data);
  ```
- This helper method is usually in the controller or a base class and loads `backend/partials/head`, `navbar`, `sidebar`.

### Autoloaded Resources
- **Libraries**: `database`, `session`, `form_validation`, `permission`, `auditlog`.
- **Helpers**: `url`, `file`, `custom`, `permission`.

### Config
- `csrf_protection`: **Disabled** in `config.php`.
- `index_page`: Empty (omitted from URL).
- `base_url`: `http://localhost/kelasonline/`.

## Developer Workflow
- No active PHPUnit test suite in `tests/` despite `composer.json` scripts.
- Logs: `log_threshold = 0` (Disabled). Use `log_message('error', ...)` if enabling.
- Entrypoint: `index.php` in root.
