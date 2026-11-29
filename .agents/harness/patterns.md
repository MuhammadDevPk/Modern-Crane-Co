# Coding Patterns & Standards

## 1. PHP 8.3 & Laravel 13
- Always start PHP files with `declare(strict_types=1);`.
- Use named class constants for all engineering constants (`SIDE_CLEARANCE_M = 0.235`, `GIRDER_SPAN_RATIO = 16.0`, etc.). Never bury magic numbers in formulas.
- Use explicit `$fillable` and `casts()` method on `CraneDesign` (`float` casts for numeric columns).
- Put cross-field validation inside `StoreCraneDesignRequest::after()` (Laravel's modern hook), returning clean field-level messages.
- Keep `CraneDesignController` thin: inject `CraneDrawingService`, delegate math, return `JsonResponse` with explicit HTTP status codes (`200`, `201`, `422`, `404`).
- Write PHPDoc array shapes (e.g., `@return array{specs: array<string, mixed>, views: ...}`) or `readonly` DTO classes so **Larastan (`composer types:check`)** passes with zero warnings.

### Good vs. Bad (Laravel Validation)
```php
// GOOD: Cross-field rule in FormRequest::after()
public function after(): array
{
    return [
        function (Validator $validator): void {
            if ($this->float('capacity_tonnes') > 10.0 && $this->float('span_meters') > 18.0) {$validator->errors()->add(
                    'span_meters',
                    'Loads above 10 t across spans over 18 m exceed single-girder limits.'
                );
            }
        },
    ];
}

// BAD: Validating manually inside the controller or only in Vue

```

## 2. Vue 3.5, TypeScript & Inertia v3

* Always use `<script setup lang="ts">` with explicit `defineProps<Props>()` and `defineEmits<{ ... }>()`.
* **300-Line Component Ceiling:** Every `.vue` file MUST remain **at or below 300 lines**. Whenever a page or drawing component exceeds 300 lines, decompose it into focused sub-components (e.g., separate views, form sections, and individual orthographic SVG panels).
* **Reusable Components (DRY UI):** Extract repeated UI blocks (form input fields, badges, saved-design cards, SVG `<marker>` defs, dimension lines) into reusable components under `resources/js/components/` instead of duplicating markup across files.
* Mirror backend API responses in `resources/js/types/crane.ts`. Never use `any`.
* Use native `fetch` via `resources/js/lib/api.ts` (since `axios` is not installed). Always send `Accept: application/json` and `Content-Type: application/json`, and parse `422` `{ errors }` into reactive field errors.
* **UI Styling (Tailwind v4):** High-contrast Light Mode engineering aesthetic (`bg-white`, `bg-slate-50`, `border-slate-300`, `text-slate-900`, crisp monospace numbers `font-mono tabular-nums`, minimal accent color like `#1d4ed8` or `#b91c1c` for dimension lines/actions). Include clean `@media print` classes so Print/Save PDF hides the sidebar and prints only the drawing sheet + Technical Data table.

## 3. SVG Engineering Drawing Patterns

* **Backend computes coordinates; Vue renders primitives.** Do not calculate scale factors inside Vue templates.
* **Proportional Scaling:** Compute a uniform scale factor (`pxPerMeter`) per view from the view's drawable inner box so both minimum (`6m span, 3m lift`) and maximum (`22m span, 12m lift`) cranes fit comfortably with dedicated margin bands for dimension lines—zero clipped geometry, zero overlapping text.
* **CAD Visual Language:** Predominantly black/dark-slate strokes (`#0f172a`, `#334155`), light technical fills (`#f1f5f9`, `#e2e8f0`), crisp `<marker>` arrowheads, dashed centerlines (`stroke-dasharray="6 4"`), and white text halos or offset labels so text never collides with lines.
* **SVG Download:** Serialize the `<svg ref="svgRef">` element with `new XMLSerializer().serializeToString(svgEl)` (ensuring `xmlns="http://www.w3.org/2000/svg"` is present) and trigger a `Blob` download named after the slugified design title.

## 4. Pest 5 TDD Patterns

* Use `RefreshDatabase` in Feature tests.
* Every backend feature must have:
1. **Unit tests (`tests/Unit/CraneDrawingServiceTest.php`):** Verify derived formulas, estimate flags, minimum clamps (`wheelbase >= 1.5`, `girder_depth >= 0.45`), and that all computed SVG coordinates stay strictly within their `viewBox` bounds at extreme inputs (`6m/3m/1t` and `22m/12m/10t` and `18m/12m/15t`).
2. **Feature tests (`tests/Feature/CraneDesignApiTest.php`):** Verify `POST /api/drawings/generate`, `POST /api/designs`, `GET /api/designs`, `GET /api/designs/{id}`, `PUT /api/designs/{id}`, out-of-range `422` errors, cross-field `422` rejection (`12t` @ `20m`), and `404` on missing IDs.