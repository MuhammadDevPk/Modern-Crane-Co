# Project Architecture — Parametric Overhead Crane Drawing Generator

## Tech Stack (Locked)
- **Backend:** PHP ^8.3, Laravel ^13.17, SQLite (`database/database.sqlite`), Inertia ^3.0, Wayfinder ^0.1
- **Frontend:** Vue ^3.5, TypeScript ^5.2, Inertia Vue ^3.0, Tailwind CSS ^4.1, Vite Plus (`vp`)
- **Quality:** Pest ^5.3, Larastan ^3.9, Laravel Pint ^1.27
- **Drawing Engine:** Backend-calculated SVG coordinates rendered declaratively by Vue 3 `<svg>` + browser `.svg` download and `@media print` PDF export.

## Target File Map (Keep Lean)
```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── CraneWorkspaceController.php     # Inertia page entry points
│   │   └── Api/CraneDesignController.php    # JSON CRUD + drawing preview API
│   └── Requests/
│       └── StoreCraneDesignRequest.php      # Server-side + cross-field validation
├── Models/
│   └── CraneDesign.php                      # Eloquent model (SQLite)
└── Services/
    └── CraneDrawingService.php              # Parametric math + 3-view SVG coordinate generator

database/migrations/
└── xxxx_create_crane_designs_table.php

resources/js/
├── types/crane.ts                           # Shared TS contracts matching API JSON
├── lib/api.ts                               # Typed native fetch wrapper (handles JSON + 422)
├── components/
│   ├── CraneForm.vue                        # Inputs, validation errors, Save/Generate actions
│   ├── CraneDrawingSvg.vue                  # Pure renderer for 3 orthographic SVG views
│   ├── DimensionLine.vue                    # Reusable SVG dimension arrow + mm label
│   ├── TechnicalDataTable.vue               # Specs & explicitly flagged estimates
│   └── SavedDesignsList.vue                 # List, reopen, edit saved designs
└── pages/
    └── Workspace.vue                        # Split-screen generator + saved designs access

```

## Domain Scope & Engineering Rules

* **Crane Type:** Single-Girder Top-Running EOT Crane ONLY.
* **Critical Geometry Fact:** On a single-girder EOT crane, the trolley and electric hoist hang **underneath** the bottom flange of the main girder (never on top).
* **6 Drawn Component Groups:** Main girder, end carriages, wheels, trolley, electric hoist, wire rope & lifting hook.

### User Inputs & Server Validation (`StoreCraneDesignRequest`)

| Field | Type & Rule | Unit |
| --- | --- | --- |
| `title` | `required|string|max:255` | text |
| `capacity_tonnes` | `required|numeric|min:1|max:15` | tonnes (`t`) |
| `span_meters` | `required|numeric|min:6|max:22` | meters (`m`) |
| `lifting_height_meters` | `required|numeric|min:3|max:12` | meters (`m`) |

* **Cross-Field Validation Rule:** Reject if `capacity_tonnes > 10` AND `span_meters > 18` with `422` explaining that this combination exceeds preliminary single-girder limits and requires a double-girder crane.

### Derived Dimensions (`CraneDrawingService`)

All user inputs are stored in **meters / tonnes**; SVG dimension labels are rendered in **millimeters (`mm`)** (matching standard engineering sheets).

| Parameter | Formula / Constant | Source | Estimate? |
| --- | --- | --- | --- |
| `side_clearance_m` | `0.235` per side | Reference drawing (`Min.235`) | No (reference constant) |
| `roof_clearance_m` | `0.20` | Reference drawing (`200`) | No (reference constant) |
| `hook_gap_m` | `0.62` | Reference drawing (`620`) | Yes (model-dependent) |
| `wheelbase_m` | `max(1.5, round(span / 6.5, 2))` | Reference ratio (`25m / 3.8m`) & anti-skew rule | Yes (preliminary rule) |
| `girder_depth_m` | `max(0.45, round(span / 16, 2))` | Steel box-girder deflection rule of thumb | Yes (preliminary estimate) |
| `column_height_m` | `lifting_height + 0.62 + girder_depth + 0.20` | Vertical clearance stack from reference sheet | Yes (preliminary estimate) |
| `warehouse_width_m` | `span + (2 * 0.235)` | Span + left/right side clearances | Yes (minimum bay width) |

## API Contract

* `POST /api/drawings/generate` — Validates inputs, returns `{ specs, geometry }` without saving.
* `GET /api/designs` — Lists saved designs ordered by `updated_at desc`.
* `POST /api/designs` — Validates, persists design, returns `201` with `{ design, drawing }`.
* `GET /api/designs/{craneDesign}` — Returns `{ design, drawing }`.
* `PUT /api/designs/{craneDesign}` — Validates, updates design, returns `200` with `{ design, drawing }`.

## Drawing Contract (3 Views)

`CraneDrawingService` outputs pre-scaled SVG coordinates for fixed `viewBox` panels so Vue stays dumb and geometry is unit-testable in PHP:

1. **Front / Span Elevation:** Columns, `Floor ±0`, main girder, hanging trolley/hoist underneath, wire rope & hook, dimensions for Span (`mm`), Lifting Height (`mm`), Column Height (`mm`), and clearances.
2. **Longitudinal / Side Elevation:** End-on girder profile, end carriage beam, 2 wheels on runway rail, and Wheelbase (`mm`).
3. **Top / Plan View:** Main girder spanning between left and right end carriages with 4 wheel markers, Span (`mm`), and Wheelbase (`mm`).