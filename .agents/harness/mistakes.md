# Agent Mistakes & Regression Log

> **Rule:** Read this file before starting every task. Whenever you hit a bug, failed check, or wrong assumption, append a short entry under "Logged Mistakes" with the root cause and prevention rule.

## Pre-Seeded Stack & Domain Traps (Avoid These)
1. **Importing `axios`:** `axios` is NOT in `package.json`. Always use native `fetch` in `resources/js/lib/api.ts`.
2. **Wrong Hoist Placement:** On a single-girder EOT crane, the trolley and hoist hang **underneath** the girder—never draw them sitting on top of the girder.
3. **Touching `DECISIONS.md`:** Never create, modify, or summarize into `DECISIONS.md` (human-only deliverable).
4. **SVG Y-Axis Inversion:** SVG `y=0` is at the **top**, while real-world crane elevations measure height upward from `Floor ±0` at the **bottom**. Always convert via `svgY = floorY - (meters * scale)`.
5. **Larastan Strictness:** Untyped arrays or missing return types fail `composer types:check`. Always type service methods cleanly and run `composer ci:check`.
6. **Hardcoded/Static SVG Sizes:** Never draw fixed-width shapes and only swap text labels. Changing span or lifting height must visibly resize the rendered geometry using `pxPerMeter`.
7. **Overlapping Dimension Labels on Small Spans:** Always test `6 m` span / `3 m` lifting height alongside `22 m` span / `12 m` lifting height so dimension text never collides with columns or the hoist.

## Logged Mistakes
<!-- Append new entries using this format:
### [YYYY-MM-DD] Short Title
- **What went wrong:**
- **How it was caught:**
- **Rule to prevent recurrence:**
-->

### [2026-11-29] Fixed-Pixel Hoist Height Exceeded Hook Clearance at Low Scale
- **What went wrong:** In `CraneDrawingService::buildFrontElevation()`, clamping `trolleyHeightPx`, `hoistHeightPx`, and `hookHeightPx` with fixed pixel minimums (`8px + 12px + 12px`) exceeded `0.62 m * scale` (`17.25 px`) on `22m / 12m` cranes, pushing `wire_rope.y2` below `hook.tip_y`.
- **How it was caught:** Staff engineer arithmetic trace on `10t / 22m / 12m` and `1t / 22m / 3m` extremes.
- **Rule to prevent recurrence:** Partition `hookClearancePx` proportionally (`20%` trolley, `35%` hoist, `20%` wire rope, `25%` hook) so vertical sum always equals `1.0 * hookClearancePx` and test vertical monotonicity across all min/max combinations.

### [2026-11-29] Dimension Line & Hook Collisions in Side/Front Elevations
- **What went wrong:** In `side_elevation`, the fixed `wheelbase` dimension at `SIDE_RAIL_Y + 46` intersected the hanging hook (`hookTipY`); in `front_elevation`, `girder_depth` and `lifting_height` shared the same `x` axis and `side_clearance` text crossed `total_column_height`.
- **How it was caught:** Coordinate calculation review across all 4 corner extremes (`6m/22m` span x `3m/12m` lift).
- **Rule to prevent recurrence:** Position `side_elevation` `wheelbase` dynamically below `max(railY + 46, hookTipY + 26)`, separate adjacent vertical dimension columns horizontally, and assert non-overlap + margin bounds in unit tests.

### [2026-11-29] Missing Tailwind Classes & Oversized Vue Component
- **What went wrong:** New `.vue` files created while `vp dev` was already running lacked explicit `@source '../js'` coverage in `resources/css/app.css`, leaving newly introduced utility classes unstyled; `Workspace.vue` also exceeded 300 lines.
- **How it was caught:** User visual inspection comparing Image 2 against Image 1, plus `wc -l` check.
- **Rule to prevent recurrence:** Declare `@source '../js';` in `resources/css/app.css`, decompose any `.vue` file approaching 300 lines into reusable sub-components/composables, and verify `wc -l resources/js/**/*.vue` stays `<= 300`.