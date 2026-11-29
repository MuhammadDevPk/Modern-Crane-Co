# Parametric Overhead Crane Drawing Generator

A single-page engineering web application for generating and managing **2D parametric 3-view orthographic SVG drawings** (Front/Span Elevation, Side/Longitudinal Elevation, and Top/Plan View) for **Single-Girder Top-Running EOT Cranes**.

---

## 1. How to Run Locally

### Prerequisites
- **PHP** `^8.3` (with `pdo_sqlite` and `sqlite3` extensions enabled)
- **Composer**
- **Node.js** and **npm**

### Quick Start (Single Command)

After cloning the repository, run one command to install PHP/JS dependencies, initialize `.env` and `database/database.sqlite`, generate the app key, run migrations, build assets, and start the dev servers (`http://localhost:8000`):

```bash
npm run launch
```

### Manual Setup (Step by Step)

```bash
# 1. Install backend and frontend dependencies
composer install
npm install

# 2. Configure environment (already pre-set for SQLite -> database/database.sqlite)
cp .env.example .env
php artisan key:generate

# 3. Ensure SQLite database file exists and run migrations
touch database/database.sqlite
php artisan migrate

# 4. Generate Wayfinder types and start the local Laravel + Vite servers
php artisan wayfinder:generate
composer dev
```

Alternatively, you can run them in separate terminals (`php artisan serve` and `npm run dev`), or build production assets with `npm run build` and serve via `php artisan serve`.

### Running Tests & Static Checks

```bash
php artisan test                    # Pest 5 unit & feature test suite
vendor/bin/phpstan analyse          # Larastan static analysis (level 7)
vendor/bin/pint --parallel --test   # Laravel Pint code style check
npm run types:check                 # Vue + TypeScript type check (vue-tsc)
npm run build                       # Vite production bundle
```

---

## 2. The Stack & Why

### Tech Stack
- **Backend:** Laravel 13 (`^13.17`), PHP `^8.3`, SQLite (`database/database.sqlite`), Inertia.js (`^3.0`), Laravel Wayfinder (`^0.1.14`)
- **Frontend:** Vue 3 (`^3.5.13`), TypeScript (`^5.2.2`), Tailwind CSS v4 (`^4.1.1`), native `fetch`, and pure declarative `<svg>` (no external CAD/chart libraries)
- **Quality & Testing:** Pest 5 (`^5.3`), Larastan (`^3.9`), Laravel Pint (`^1.27`), `oxlint`, `vue-tsc`

### Why Laravel + Vue
- **Structure out of the box:** Laravel provides a cohesive, convention-driven foundation immediately—SQLite migrations, Eloquent models, Form Request validation (`after()` cross-field hooks), JSON API routing, and Inertia v3 bridging directly to Vue 3 without needing extra API glue or boilerplate.
- **3.5 years of hands-on experience:** Having worked with Laravel and Vue for 3.5 years, sticking with a familiar stack kept development focused on domain geometry, validation rules, and clean CAD UI rather than spending hours debugging an unfamiliar framework or toolchain.

---

## 3. Known Limitations

- **Schematic Geometry Only (Not Structural Engineering):** Derived dimensions (`girder_depth_m`, `wheelbase_m`, `side_clearance_m`, `roof_clearance_m`, `hook_clearance_m`, `total_column_height_m`, `bay_width_m`) are preliminary geometric estimates and drawing proportions—they are **not** structural load, girder deflection, wheel-load, or fabrication calculations. Every derived value is explicitly flagged as an estimate with its source and confidence level (`high` / `medium` / `low`).
- **Single-Girder Top-Running EOT Scope Only:** Double-girder, under-running, jib, and gantry cranes are out of scope. Combinations with `capacity_tonnes > 10` and `span_meters > 18` are rejected with an HTTP `422` validation error.
- **Fixed Sample-Drawing Clearances:** Side clearance (`235 mm`), roof clearance (`200 mm`), and hook clearance (`620 mm`) are fixed estimates taken from the reference sheet; real clearances depend on building structure and the selected hoist model.
- **Export Formats:** Exports a combined 3-view `.svg` sheet via browser `Blob` download and supports PDF export via browser print (`@media print`). Native CAD formats (`.dwg` / `.dxf`) are not supported.
- **No Authentication / Multi-Tenancy:** Intentionally omitted per assignment scope; saved designs are stored in a shared local SQLite database.

---

## 4. Real Hours Spent

- **4 hours**
