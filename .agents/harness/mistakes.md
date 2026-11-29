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