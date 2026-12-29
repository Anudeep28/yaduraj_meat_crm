# English Meat Shop — User Manuals

Role-based guides for using the **English Meat Shop — Livestock & Meat Traceability
Platform**. Last updated: **29 December 2026**.

| Manual | Audience | What it covers |
| --- | --- | --- |
| **[Administrator Manual](admin-manual.md)** | Administrator (full access: all shops + plant + administration) | Signing in, interface tour, dashboard, users & roles, master data, the complete livestock flow (Animal Lots, Deadstock, Cut Batches, kg produced & yield, plant Animal Stock, Ship distributions), inventory control, sales & orders, reports/exports, expiry management, notifications/emails/schedules, traceability, administration, routine checklists, troubleshooting |
| **[Store Manager Manual](store-manager-manual.md)** | Store / shop manager (one assigned shop) | Dashboard, recording daily sales (FEFO hint + expiry discount prompt), daily register & printing, stock levels, restock requests, stock count, stock adjustments, expiry tracker & alerts, reorder levels, sales targets, shop performance, orders & customers, trace & temperature logs, notifications, troubleshooting |

## How to read the manuals

- Start with the manual for your role. The administrator manual is the reference for setup
  and oversight; share the store manager manual with your shop teams.
- Menu paths are written as **Sales → Daily Sales → New daily sale** (sidebar group →
  item → button).
- **Inline help:** throughout the app, hover or tap the small circular **i** icon beside a
  button, filter, column heading or form field (or focus it with the keyboard) to see a
  tooltip explaining what it does or what to enter. Workflow action buttons also show a
  tooltip on hover.
- Screens are role-scoped: managers only see their assigned shop; admin/plant see all shops
  and the Plant/Warehouse.
- For installation, server configuration, backups and security see the
  [project README](../../README.md).
- Third-party open-source components and their licences are in
  [THIRD_PARTY_NOTICES.md](../../THIRD_PARTY_NOTICES.md); the app licence is
  [LICENSE.md](../../LICENSE.md).

## Documentation map

| File | Purpose |
| --- | --- |
| [`README.md`](../../README.md) | Project overview, features, quick start, configuration, production notes |
| [`admin-manual.md`](admin-manual.md) | Administrator guide |
| [`store-manager-manual.md`](store-manager-manual.md) | Store manager guide |
| [`../research-and-references.md`](../research-and-references.md) | Research / reference notes from the original build |
| [`../../LICENSE.md`](../../LICENSE.md) | Proprietary software licence (English Meat Shop) |
| [`../../THIRD_PARTY_NOTICES.md`](../../THIRD_PARTY_NOTICES.md) | Third-party open-source notices |

## Keeping the manuals up to date

These manuals are **part of the product and are versioned with the app**. They must be
updated **in the same commit** as any change that affects how the app is used — including
any change to:

- menus/navigation, page names, fields, buttons or row actions;
- workflows (sales, stock, expiry, restock, orders, targets, counts);
- permissions/roles or shop scoping;
- statuses, labels, calculations or report/export values;
- scheduled jobs, notifications, emails or their recipients;
- setup/configuration that users need to know about.

### Checklist for every app change

- [ ] Update the affected section(s) in `admin-manual.md` and/or `store-manager-manual.md`.
- [ ] Update the **Quick reference** / statuses tables if a status, type, tier or window changed.
- [ ] Add a row to the **Change log** below (date, short description, manuals updated).
- [ ] Update the feature table / usage walkthrough in the root `README.md` if the change is user-visible.
- [ ] Update `THIRD_PARTY_NOTICES.md` if dependencies or licences changed.
- [ ] Keep the **Last updated** date at the top and bottom of each manual current.

### Change log

| Date | Change | Manuals updated |
| --- | --- | --- |
| 2026-12-26 | **Initial manuals created.** Admin manual: full setup, roles, lifecycle, inventory, sales/orders, reports & exports, expiry management, alerts/schedules, traceability, checklists, troubleshooting, status reference. Store manager manual: dashboard, daily sales with FEFO hint & expiry discount prompt, register, stock, restock requests, stock count, adjustments, expiry tracker, reorder levels, targets, performance, orders & customers, quality logs, checklists, troubleshooting. | Admin, Store Manager |
| 2026-12-27 | **Inline help added.** An "i" icon with a hover/tap tooltip now sits beside buttons, filters, column headings and form fields; workflow action buttons also show a tooltip on hover. Manuals now explain inline help, and the Trace page button is documented as **Search**. | Admin, Store Manager |
| 2026-12-27 | **Fix:** inline-help tooltips now keep working after changing pages (SPA navigation). The tooltip popup is recreated after the page body is replaced, and closes cleanly on navigation. No workflow change. | Admin, Store Manager (change log) |
| 2026-12-28 | **Fix:** custom-page dropdowns (Shop selectors on Stock Levels, Shop Performance, Daily Register and Stock Count) now show a single chevron instead of a repeating row of arrows. No workflow change. | Admin, Store Manager (change log) |
| 2026-12-29 | **Livestock update (client requirements).** "Lifecycle" renamed **Livestock**; "Lots" renamed **Animal Lots**. Suppliers removed — the company is its own supplier, so supplier fields, menu, permissions and demo supplier are gone. Animal Lots now capture **number of animals**, **animals to be cut**, **cuts/parts to prepare** (leg piece, head, shoulder, loin, belly/ribs, trotters, offal, mince/trim…), optional **live weight** and status default **In Cutting** (Received removed with received-at). Cut Batches now capture **animals cut**, **cut/part produced** and **Quantity produced (kg)**; lots show **Produced (kg)**, live animals and **yield %**. New **Livestock → Deadstock** records animals that die before cutting (reduces live animals). New **Livestock → Animal Stock** page + dashboard **Live animals** stat show plant animal stock (received − cut − deadstock), still-to-cut, kg produced and yield by species/lot; updates from animal lots, cuts and deadstock. Distributions now always ship **from the company plant** (fixed From) and the create action is **Ship**. Trace origin is own plant; labels/expiry/trace wording updated. | Admin, Store Manager |
| 2026-12-29 | **Animal Lot clarity update.** Added **Purpose** (For cutting / For breeding / For rearing / Other) so a new Animal Lot is clearly an intake of live animals. Replaced the multi-select parts with a quantified **cutting plan** repeater — Cut / part, **Animals used**, **Pieces / qty**, **Weight (kg)** — with auto-calculated **Animals to be cut** (highest animals used) and **Planned meat (kg)** (sum of weights); removed the manual “Animals to be cut” field. Removed **In Cutting** status (new default **Live at Plant**; first Cut Batch moves the lot to Cut). Added **Record cutting** row action that pre-fills the lot; Cut Batch & Deadstock only offer lots with live animals, and every lot dropdown now shows **code · species · live count** (e.g. `LOT-DEMO-01 · Pork (pig) · 4 live`). Animal Stock / lots show purpose and planned kg. | Admin, Store Manager |
| 2026-12-29 | **Cutting rows moved to Cut Batches.** An Animal Lot is now only live-animal intake — species, purpose, number of animals, live weight, status (slaughter date, expiry date, cutting plan and the manual/auto "animals to be cut" were removed; animals are alive). **Cut Batches** now hold the cutting record: Animals cut, **Cuts / butchering rows** (Butchering type / cut · Pieces / qty · Weight (kg); one row by default, **Add cut row** for more) and auto **Total produced (kg)**; the single cut-type/quantity inputs were removed. **Cut date / time** and **Expiry date** are recorded on the Cut Batch. **To cut / Still to cut** = live animals of lots whose purpose is *For cutting*; yield = produced kg ÷ live weight of the animals actually cut. Lot dropdowns show code · species · live count · purpose. Expiry Tracker/alerts now cover cut batches & manufacturing batches (not animal lots). Demo cut converted to 5 butchering rows = 600 kg (68.2% yield). | Admin, Store Manager |
| 2026-12-29 | **Cut Batch validation:** **Pieces / qty** per butchering row cannot exceed **Animals cut** (e.g. 2 animals cut → max 2 per row). The field helper shows the live max, the input is capped, and the server rejects higher values. Existing rows were clamped (demo leg-piece row 10 → 5 pcs) and examples in the manuals updated. | Admin, Store Manager |
| 2026-12-29 | **Animal Lot status removed.** No Status dropdown on Create/Edit Animal Lot — the lot's **State** is derived automatically from records: **Live at Plant** (no cuts yet) → **Partly Cut** → **Fully Cut** as Cut Batches are recorded; **Recalled** is set automatically when a Recall is raised. Retired *In Manufacturing* and *Completed* (nothing depended on them; manufacturing belongs to Cut Batches / Manufacturing Batches). Active-lot count now = lots with live animals; Animal Lots list & Animal Stock show the derived State; status filter removed. | Admin, Store Manager |
| 2026-12-29 | **Cut Batch pieces limits by cut type.** **Pieces / qty** is now required per row; the **total pieces of a cut type across all rows cannot exceed Animals cut**. A fully-used cut type disappears from the other rows' Butchering type dropdown (and comes back if you reduce the earlier rows). Over-limit typing is clamped live with a warning toast; the server validates it. Changing Animals cut warns if recorded pieces exceed the new count. Demo mince row now has 5 pcs; docs/FAQ/quick reference updated. | Admin, Store Manager |
| 2026-12-29 | **Fix — New Manufacturing Batch 500.** `cut_batches.cut_rows` was converted from `json` to `jsonb`. The **Source cut batches** multi-select runs `select distinct cut_batches.*`, which PostgreSQL rejects for a `json` column (“could not identify an equality operator for type json”). Manufacturing batch create/edit works again; no data changed. | Admin |
| 2026-12-29 | **UI refresh — premium look.** Bundled **Fraunces** (display serif) + **Manrope** (body) fonts locally; refined burgundy/brass palette; serif page titles with a brass underline and small-caps breadcrumbs; elevated cards and accent-topped stat cards; gradient primary buttons, softer inputs, uppercase table headers, rounded badges; refined sidebar/topbar; a new **split-screen sign-in** with brand panel and welcome line; custom-page styles aligned (Animal Stock etc.); Animal Lots row actions compacted to **Record cutting** + **More** menu (Trace, Label, Record deadstock, Edit) and kept sticky while wide tables scroll; desktop sidebar 18rem; “To cut (plan)” header corrected to “To cut”. No workflow changes. | Admin, Store Manager |
| 2026-12-29 | **Typography refinement.** Replaced Fraunces/Manrope with **Instrument Serif** (a single-weight editorial serif, used only for page titles, brand and KPI figures) + **Instrument Sans** (all UI text). Removed the heavy, tracked-uppercase look: section headings are sans 600, table headers and stat labels are sentence case, field labels/badges/buttons use lighter 500–600 weights, breadcrumbs are normal case, stat numbers down from 800 to 600. No workflow changes. | Admin, Store Manager |
| 2026-12-29 | **Readability pass.** Working screens now use **Inter** (variable, normal + italic) throughout — decorative serif removed. Labels raised to 12–13px and set in sentence case (table headers, stat labels, sidebar groups, field labels, badges, breadcrumbs; custom-page labels and small helper text too); body stays 16px. **Tabular numerals** applied app-wide for weights, prices and totals. Numeric and currency table columns are **right-aligned** across the Filament tables (Animal Lots, Cut Batches, Manufacturing Batches, Daily Sales, Orders, Products, Reorder Levels, Restock Requests, Sales Targets, Stock Adjustments, Stock Movements, Temperature Logs, Customers, Stores, Distributions). | Admin, Store Manager |
| 2026-12-29 | **Shop-floor / touch-first design.** On phones and tablets (≤1199px) Filament tables become labelled cards (all fields stay visible — Product, Expiry, Qty, dates, etc.); custom-page tables switch to cards on tablets too. Minimum 44px touch targets for buttons, inputs, links, pagination, sidebar items, icon buttons and the avatar; full-width page header actions on phones; sticky Create/Save bar on long forms; row actions become full-width tap buttons in cards. Fixed custom page titles (Stock Levels, Expiry Tracker, Stock Count, Daily Register, Shop Performance, Trace, Notifications). | Admin, Store Manager |
| 2026-12-29 | **Fix — Stock value / Restock value KPI overflow.** On tablet/phone the rupee amounts could spill outside their KPI cards. KPI columns now have a wider 200px minimum on smaller screens, and `.emsp-kpi-value` scales with its card via a container query (clamp 1.05–1.55rem) with a safe wrap fallback. Verified Stock/Restock values fit at 1440, 1024, 768 and 390px. | Admin, Store Manager |
| 2026-12-29 | **Consistent colour semantics.** Burgundy = primary actions and brand accents; gold = sparse emphasis only (never small text on light backgrounds — labels darkened for contrast). Green = healthy stock or completed work; amber = low stock or approaching expiry; red = expired, out of stock, recall or urgent safety; blue = temperature / cold-chain only. Updated badge colours across resources and custom pages (Partly Cut neutral, Fully Cut green, open/investigating recalls red, expiry ≤7 days amber, in-progress orders/distributions neutral, temperature location/in-range temperatures blue with a warning icon for out-of-range). All colours are paired with a text label; added a brand badge for “Top”. | Admin, Store Manager |

---

*When you change how the app is used, update these manuals too — future users and the
client rely on them being accurate.*
