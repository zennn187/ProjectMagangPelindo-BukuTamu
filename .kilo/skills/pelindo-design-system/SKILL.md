---
name: pelindo-design-system
description: >-
  Pelindo brand design system for the Buku Tamu Digital app (Laravel/Blade/Tailwind).
  Use when writing or reviewing Blade, CSS, JavaScript UI, or visual components.
---

# Pelindo Design System — Buku Tamu Digital

## Colors (use tokens, never hardcode)
- `bank-blue` #1814F3, `bank-navy` #343C6A, `bank-bg` #F5F7FA, `bank-light` #E6EFF5,
  `bank-gray` #718EBF, `bank-red` #FE5C73, `bank-green` #41D4A8, `bank-yellow` #FFBB38
  (defined in `tailwind.config.js`).

## Typography & Theme
- Font: **Figtree**.
- Operator dark mode tokens: canvas #0b1220, surface #111c2e, raised #17243a, muted #1c2b42, border #28384f, text #e7eef9, secondary #9aacc4.

## Rules
- Dashboard status colors: all statuses use ONE neutral consistent color (no "rainbow" status colors). Semantic colors only for notifications/actions if legacy pattern requires.
- Avoid excessive gradients/shadows/radius/animations, decorative emoji, overly rounded/glossy cards, non-helpful decorative icons.
- Respect light/dark theme, keyboard/focus states, contrast, and `prefers-reduced-motion`.
- Do not change visual identity without explicit request.
- Accessibility: keyboard affordance, focus states, screen reader considerations.
- Responsive design for desktop & touch (kiosk/Gate UX).

## Validation
- Verify with `npm run build` and Blade compile checks after UI changes; browser/visual QA NOT TESTED from source alone.
