# Form Builder — Frontend UI Assignment

A drag-and-drop **Form Builder** built inside the provided Laravel project. Drag
field types from the right-hand palette onto the canvas, configure each field,
reorder by dragging, duplicate/delete, preview the live form, and export the
form as a JSON schema.

> Built within the supplied Laravel app per the assignment — no separate
> frontend framework, no extra build pipeline.

---

## Setup

No build step is required. The app runs with `php artisan serve` out of the box.

```bash
composer install        # or: composer upgrade
php artisan serve
```

Then open <http://127.0.0.1:8000>. The form builder is the home route (`/`).

**Requirements:** PHP 8.0+ (tested on PHP 8.4). Internet access is needed on
first load because Tailwind CSS and SortableJS are loaded via CDN (see below).

---

## Tech choices & rationale

### Drag-and-drop: [SortableJS](https://sortablejs.github.io/Sortable/)

| Why | Detail |
| --- | --- |
| Zero-dependency, framework-agnostic | Works with plain DOM — no Vue/React needed, fits a Blade project. |
| First-class reordering | Handles the "drag the move-handle to reorder" requirement natively (`handle`, `animation`, ghost classes) with correct edge cases (auto-scroll, touch). |
| Tiny (~45 KB) and CDN-friendly | No `npm install` / `npm run dev`, keeping the "runs with `php artisan serve`, no extra config" promise. |

**Split responsibility (deliberate):**

- **Palette → canvas** (adding a field) uses the **native HTML5 Drag & Drop API**.
  The drop creates a *new* model entry — it should not move a DOM node — so
  native DnD is the cleaner fit and also gives the blue drag-over canvas
  highlight for free.
- **Reordering within the canvas** uses **SortableJS** with a dedicated drag
  handle. On drop, the field-order array is re-sorted to match the DOM, then
  state is persisted.

### Styling: Tailwind CSS (Play CDN)

Tailwind is loaded via the Play CDN (`cdn.tailwindcss.com`). This satisfies the
"Tailwind CSS, no inline style soup" requirement **without** adding a Node build
step, so the grader only needs `php artisan serve`. In a production app this
would be compiled via the Tailwind CLI/PostCSS; the CDN is the right trade-off
for a build-free assignment deliverable.

---

## Architecture

Single source of truth, used by Blade **and** JS:

```
config/form_builder.php          → field registry: every type, its group, icon,
                                    and which option controls ("caps") it supports
```

`caps` drives, in one place, which Field Options controls appear per field type
(placeholder / min-max / options / default), exactly matching the spec's
per-type rules.

```
resources/views/
├── layouts/form-builder.blade.php          Clean layout (Tailwind + SortableJS)
├── form.blade.php                          Page: header, tabs, canvas, palette, footer
└── components/
    ├── ui/                                 Reusable primitives — no raw inputs anywhere
    │   ├── input / textarea / select / checkbox / button / icon
    └── form-builder/
        ├── palette.blade.php               Draggable tiles (generated from registry)
        ├── field-options.blade.php         Config panel (controls gated by data-cap)
        └── canvas-templates.blade.php      <template> card + field previews, cloned by JS

public/js/form-builder.js                   State, DnD, config, serialization, bonuses
```

**Key principle:** field markup is *never* assembled as HTML strings in
JavaScript. Every card and preview widget is authored as a Blade `<template>`
and **cloned** at runtime — so all form-field elements come from Blade
components, as required.

---

## Features

**Required**
- Form title (max 200, live counter) + submission URL label
- Form Editor / Settings tabs (Editor functional)
- Dashed drop canvas with empty state
- Add Fields / Field Options sub-tabs; palette in a 2-column grid
- All 18 field types, draggable; the documented set is fully droppable + configurable
- Placed-field card with **drag handle, edit, duplicate, delete** actions
- Drag-to-reorder via the handle
- Edit → opens Field Options, **live** preview updates
- Per-type config: Label, Placeholder, Min/Max chars, Options (add/remove),
  Required, CSS Class, Default value, Remove Element
- **Next** logs + displays the form JSON schema
- Responsive down to 1024 px

**Bonus (implemented)**
- ↶ / ↷ **Undo / Redo** (Ctrl+Z / Ctrl+Y)
- 👁 **Form Preview Mode** — renders the built form as a live, interactive HTML form
- **LocalStorage persistence** — state survives a refresh
- **Inline delete confirmation**
- **Drag-over visual feedback** — canvas highlights blue on drag-over

---

## Sample JSON output

What the **Next** button produces (and logs to the console) for a small form:

```json
{
  "title": "Contact Us",
  "submissionUrl": "http://127.0.0.1:8000/forms/submit",
  "fields": [
    {
      "id": "fld_lz9k2a_0",
      "type": "text",
      "label": "Full Name",
      "required": true,
      "placeholder": "Jane Doe",
      "maxLength": 80
    },
    {
      "id": "fld_lz9k3b_1",
      "type": "email",
      "label": "Email Address",
      "required": true,
      "placeholder": "you@example.com"
    },
    {
      "id": "fld_lz9k4c_2",
      "type": "dropdown",
      "label": "Subject",
      "required": false,
      "options": ["Sales", "Support", "Billing"]
    },
    {
      "id": "fld_lz9k5d_3",
      "type": "checkbox",
      "label": "Interests",
      "required": false,
      "options": ["Product news", "Offers"]
    },
    {
      "id": "fld_lz9k6e_4",
      "type": "date",
      "label": "Preferred Contact Date",
      "required": false
    }
  ]
}
```

The serializer emits only the keys relevant to each field type (driven by the
registry `caps`), so the schema stays clean.

---

## Assumptions

- **Settings tab** is intentionally non-functional (spec: only Form Editor needs
  to work) — it shows a placeholder.
- The builder replaces the original Bootstrap/AdminLTE admin chrome with a
  focused, self-contained Tailwind page; the LMS sidebar/footer were irrelevant
  to a form-builder tool and conflicted with the "no style soup" requirement.
- Canvas field previews are **disabled** (they represent the form being *built*,
  not filled). The **Preview** modal renders the enabled, interactive version.
- `State` / `City` options are illustrative samples; no API is wired (spec: no
  API calls / no backend).
- Tailwind & SortableJS load from CDN to honour "runs with `php artisan serve`,
  no extra config steps."
