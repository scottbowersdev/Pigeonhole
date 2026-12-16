
# Pigeonhole

A Laravel application to manage your monthly salary.




## Features

- Control your salary from month to month
- Create and manage recurring monthly costs
- View data on your spending
- Create and manage wishlist items

## Shared UI

Blade components live in `resources/views/components` (lowercase).

- `<x-button>` supports `primary`, `secondary`, `ghost`, and `danger` variants,
  optional `href` for links, and `icon`. Its default type is `button`; use
  `type="submit"` for form actions. `<x-form.button>` defaults to submit.
- `<x-icon name="plus" />` uses a shared outline style.
  `<x-icon-button icon="close" label="Close" />` supplies an accessible name.
- `<x-badge>`, `<x-search-field>`, and `<x-action-menu>` standardise list controls.
  Action menus use native disclosures with keyboard and outside-click dismissal.
- `<x-expense-list>` uses a single set of rows: stacked on mobile, a table from
  1024px. Buttons have 44px minimum touch targets.
  Below 1024px, unpaid monthly outgoings also support touch-only swipe right:
  drag past 35% of the card width (minimum 96px, maximum 160px), then release
  when the cue says "Release to mark paid". Short/left/vertical swipes,
  cancelled gestures, multi-touch and swipes starting on controls do nothing.
  Existing payment buttons remain available, including without JavaScript.
  Payment forms submit an explicit paid state so repeated or stale submissions
  cannot accidentally toggle a paid item back to unpaid.
  Payment updates refresh the month while keeping the same outgoing at its
  previous position in the viewport, retaining the current search and keyboard
  focus. This works for swipes and payment buttons, including marking unpaid.
  Restoration is one-time, month-specific, and expires after five minutes;
  unrelated navigation is not scrolled.
- Delete forms use `data-confirm="..."` with the shared confirmation dialog.
  Mobile navigation includes a More sheet; desktop uses a sidebar.
- Shared page headers stay visible while scrolling, with compact labelled Add
  actions on mobile. The month heading opens a keyboard-accessible picker of
  the user's existing months (including past months); wider screens also show
  previous/next available month controls. The picker works without JavaScript.
  Header, surfaces, primary actions, links and navigation share semantic
  light/dark colour tokens. Dark primary buttons use dark text on pale indigo.
- Add/Edit actions for monthly outgoings, wishlist items, recurring outgoings,
  and categories open a centred desktop dialog or a full-screen mobile form.
  Each uses the same form at its standalone URL, including without JavaScript.
  Profile remains a page. Shared form chrome uses `<x-editor-form>`.
  Dialogs support inline validation, unsaved-change confirmation, focus return,
  and browser Back/Forward. Saving reloads the current list page, retaining
  pagination, so lists, totals, category summaries, and charts stay consistent.
  Recurring saves still apply only to future months; category selection can be
  added, changed, or cleared. Per-month category overrides remain when the
  recurring category is unchanged. Failed loads offer a full-page
  fallback; unconfirmed saves retain edits and warn before retrying.

Shared styles are in `resources/css/app.css`; interactions are in
`resources/js/app.js`. Test at 320px, 390px, 768px, and desktop widths in both themes.

Run `php artisan test` for backend/view checks (an isolated in-memory SQLite
database is used), and `npm run build` after UI changes.

