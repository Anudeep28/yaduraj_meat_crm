# English Meat Shop — Administrator Manual

**Meat Lifecycle & Traceability Platform**
Audience: **Administrator** (full access) · Last updated: **27 December 2026**

> Companion guide: [Store Manager Manual](store-manager-manual.md) · [Manuals index & maintenance rules](README.md) · [Project README](../../README.md)

---

## Contents

1. [About the Administrator role](#1-about-the-administrator-role)
2. [Signing in and out](#2-signing-in-and-out)
3. [Tour of the interface](#3-tour-of-the-interface)
4. [The admin dashboard](#4-the-admin-dashboard)
5. [Users, roles and security](#5-users-roles-and-security)
6. [Master data setup](#6-master-data-setup)
7. [The meat lifecycle, step by step](#7-the-meat-lifecycle-step-by-step)
8. [Inventory control](#8-inventory-control)
9. [Sales, orders and targets](#9-sales-orders-and-targets)
10. [Reports and analytics](#10-reports-and-analytics)
11. [Expiry management](#11-expiry-management)
12. [Notifications, emails and schedules](#12-notifications-emails-and-schedules)
13. [Traceability, labels, recalls and temperature](#13-traceability-labels-recalls-and-temperature)
14. [Administration and maintenance](#14-administration-and-maintenance)
15. [Routine checklists](#15-routine-checklists)
16. [Troubleshooting and FAQ](#16-troubleshooting-and-faq)
17. [Quick reference: statuses and rules](#17-quick-reference-statuses-and-rules)

---

## 1. About the Administrator role

The **admin** login has full access: every shop, the plant/warehouse, every module,
user management and audit logs. Use it for setup, oversight and corrections. Day-to-day
selling should be done by shop managers from their own logins.

| Role | Scope | Main tasks |
| --- | --- | --- |
| **Administrator** | All shops + Plant/Warehouse + all modules | Setup, users, supply chain, stock, expiry, targets, reports, alerts |
| **Plant manager** | Plant + all shops' supply chain | Suppliers, products, lots, cutting, manufacturing, distributions, recalls, restock requests, adjustments, reorder levels, targets; can view customer/order/sales data |
| **Shop manager** | **One assigned shop only** | Daily sales, stock levels, restock requests, stock count/adjustments, reorder levels, targets, orders, customers, performance, temperature logs |
| **Staff** | One assigned shop (if set) | Create orders, daily sales and temperature logs |

> The store manager's day-to-day instructions are in the
> [Store Manager Manual](store-manager-manual.md) — share it with your shop teams.

---

## 2. Signing in and out

1. Open the app in a browser:
   - Production: `https://<your-domain>/admin`
   - Local/Docker demo: `http://localhost:8080/admin`
2. Enter your **email** and **password**, then **Sign in**.
3. To sign out, open the account menu at the top-right and choose **Sign out**.

Notes:

- The app uses **SPA navigation** — page changes are fast and do not reload the whole browser.
- There is **no self-service "forgot password"** page. An administrator resets a password in
  **Administration → Users → Edit** (leave the password blank to keep the current one).
  If the only admin is locked out, the developer can reset it on the server.
- **Change the default admin password** (`ChangeMeNow!`) immediately after first login.
  Never use the demo credentials (`SEED_DEMO=true`) on a live production server.

---

## 3. Tour of the interface

- **Left sidebar** — grouped navigation (see map below). Groups and items you cannot access
  are not shown.
- **Inline help (i)** — a small circular **i** icon beside a button, filter, column heading or
  form field explains what it does and what to enter. **Hover or tap it** (or focus it with
  the keyboard) to show the tooltip; press **Esc** or move away to close it. Form fields also
  show the i icon next to their label. Table row-action buttons (Confirm, Invoice, Mark paid,
  Deliver, Create distribution, Trace, Label, Complete, …) show a tooltip when you hover over
  the button itself.
- **Top bar** — **global search** (magnifying-glass icon), **notification bell** with an
  unread count (refreshes every 30 s), and the account menu.
- **Tables** — every list supports column search/sort where applicable, filters, row actions
  (e.g. **Edit**, **Deliver**, **Confirm**) and bulk actions. Row actions live at the right
  edge of each row.
- **Forms** — required fields must be filled; codes such as `LOT…`, `CUT…`, `MFG…`, `DST…`,
  `ORD…`, `RCL…` are generated automatically. Buttons: **Create/Save**, **Cancel**;
  **Delete** is on the edit page (or as a bulk action).
- **Widgets/charts** load a moment after the page — that is normal.
- **Exports** — CSV buttons on Stock Levels, Daily Register and Shop Performance; the
  **Excel report** button on Shop Performance downloads a single 8-sheet `.xlsx` workbook.

### Menu map (Administrator)

| Sidebar group | Menu item | Purpose |
| --- | --- | --- |
| **Sales** | Orders | Business/retail orders: confirm, invoice, mark paid |
| | Daily Sales | Counter sales entries; batch/FEFO tracking |
| | Daily Register | Printable day register with Batch + Expiry columns |
| | Sales Targets | Monthly ₹ target per shop |
| **Inventory** | Stock Levels | Current stock per shop/plant, valuation, nearest expiry, restock quantity |
| | Stock Movements | The stock ledger (every in/out/adjust with batch + expiry) |
| | Stock Adjustments | Wastage, spoilage, damage, returns, count corrections |
| | Restock Requests | Shop restock requests → create distribution → received |
| | Reorder Levels | Per-shop reorder threshold overrides |
| | Stock Count | Physical count sheet → post count adjustments |
| | Expiry Tracker | Expiring stock layers + lots/batches near expiry |
| **Reports** | Shop Performance | Sales, wastage, P&L, targets, customers, product mix, exports |
| **Lifecycle** | Lots | Intake from suppliers |
| | Cut Batches | Cutting a lot into cuts |
| | Manufacturing Batches | Production batches (adds stock, auto-expiry) |
| | Distributions | Plant → shop transfers; **Deliver** posts stock |
| **Traceability** | Trace | Trace any code up/down the chain |
| **Quality & Safety** | Temperature Logs | Cold-chain readings |
| | Recalls | Recall records; completing a recall |
| **Master Data** | Suppliers | Meat suppliers |
| | Customers | Business/retail customers |
| | Stores | Shops + plant/warehouse records |
| | Products | Products, prices, reorder levels, shelf life |
| **Administration** | Users | Create users, assign roles & shop, reset passwords |
| | Audit Logs | Read-only activity trail |
| *(top level)* | Notifications | Full notification history with read/dismiss |
| *(hidden)* | QR label page | Opened by the **Label** action on lots, cut batches and manufacturing batches |

---

## 4. The admin dashboard

**Stat cards (top row)**

| Card | Meaning |
| --- | --- |
| **Month target** | This month's sales vs the sum of all shop targets, and % achieved |
| **Active lots** | Lots currently in intake / cutting / manufacturing |
| **Products** | Active products |
| **Stores** | Active stores |
| **Open recalls** | Recalls not yet completed/cancelled (red) |
| **Restock alerts** | Number of low/out stock rows across shops — click to open **Stock Levels** filtered to low/out |

**Charts and panels**

- **Sales trend — last 14 days** — daily sales value (₹), scoped to all shops for admin.
- **Sales by shop — this month** — doughnut of sales share per shop.
- **Stock health** — products by status: Healthy / Low / Out of stock.
- **Sales by product — this month** — bar chart of sales value per product.
- **Product sales trend — last 14 days** — daily sales value per product.
- **Target pace — this month** — cumulative actual sales vs the pace needed to reach the sum of targets.
- **Expiring within 7 days** — lots, cut batches and manufacturing batches expiring within a week, with links to the records and **Open expiry tracker**.

Managers see a shop-scoped dashboard instead (see the Store Manager Manual).

---

## 5. Users, roles and security

**Administration → Users**

- **New user**: enter **Name**, **Email**, **Password**, choose **Roles** and (for shop
  managers/staff) **Assigned shop**. Save.
- **Reset a password**: edit the user, type a new **Password** (leave blank to keep the
  current one), save.
- **Change role / shop**: edit the user and change **Roles** / **Assigned shop**.
- A shop can have **more than one manager**; each manager sees only their assigned shop.
- One login per person is recommended so the **Audit Logs** reflect who did what.

**Security essentials**

- Change the seeded admin password (`ChangeMeNow!`) and demo manager password (`Manager@123`).
- Keep `SEED_DEMO=false` on production; demo data includes sample logins and sales.
- Never commit `.env` (it holds `APP_KEY` and database/admin passwords — it is git-ignored).
- The licence is **proprietary** — keep the GitHub repository **private** if the source must
  stay confidential, and never put real client data in demo/seed environments.
- Back up the database regularly (see [README → Production notes](../../README.md#production-notes)).

---

## 6. Master data setup

Set up in this order on a new installation: **Stores → Products → Suppliers → Customers → Users**.

### Stores — *Master Data → Stores*

Fields: **Name**, **Code** (auto `STO…`), **Manager name**, **Phone**, **Address**,
**Is active**. The seeded *Plant / Warehouse* store (code `PLANT`) is the plant; shops are
the other active stores.

### Products — *Master Data → Products*

| Field | Notes |
| --- | --- |
| **Name**, **SKU** | SKU is unique; used in trace, labels and exports |
| **Category** | Primal cut / Minced / Burger / Sausage / Kofta / Other |
| **Unit** | Kilogram (default), Piece, Pack |
| **Default price** | List price per kg — used for order defaults, stock value, wastage value and the expiry-discount suggestion |
| **Reorder level (min stock)** | Default low-stock threshold; **shop-specific overrides** can be set in *Reorder Levels* |
| **Shelf life (days)** | Drives automatic expiry for new manufacturing batches (demo: Mince 3, Sausage 5, Belly 7, Burger 30) |
| **Is active** | Inactive products are excluded from stock rows |

### Suppliers — *Master Data → Suppliers*

Fields: **Name**, **Code** (auto), **Contact person**, **Email**, **Phone**, **Address**,
**Country**, **Is active**.

### Customers — *Master Data → Customers*

Fields: **Name**, **Code** (auto), **Type** (Business / Retail), **Contact person**, **Email**,
**Phone**, **Tax / GST ID**, **Address**, **Is active**. Customers are used in **Orders**
and appear in *Top customers* on Shop Performance (daily sales use the free-text
**Customer name** field).

---

## 7. The meat lifecycle, step by step

```
Supplier → Lot (intake) → Cut batch → Manufacturing batch → Product stock (Plant)
                                                               │
                            Distribution (Plant → Shop) ──────┤
                            Order / Daily Sale (Shop → customer)
```

1. **Intake — Lot** (*Lifecycle → Lots → New lot*): supplier, species, quantity (kg),
   received date, slaughter date, **expiry date** (optional), status, notes. Save.
2. **Cutting — Cut Batch** (*Lifecycle → Cut Batches → New cut batch*): choose the source
   **Lot**, cut type, quantity (kg), cut date, **expiry date**, notes.
   - Cut batches are an intermediate stage; they do not change product stock.
3. **Manufacturing — Manufacturing Batch** (*Lifecycle → Manufacturing Batches → New*):
   code (auto), **Product**, **Quantity**, **Unit**, optional source **cut batches**,
   **Produced at**, **Expiry date**, notes.
   - **Leave Expiry blank** to auto-calculate it: `produced_at + product shelf life (days)`.
     You can override it by picking a date.
   - **Saving a manufacturing batch adds Quantity to Plant / Warehouse stock** as an
     "in" movement carrying the batch code and expiry.
   - Editing the batch (quantity/expiry/product) updates that stock movement; deleting the
     batch removes it. **Use care**: once the stock has been distributed or sold, changing
     it changes the plant balance.
4. **Distribution — Plant → Shop** (*Lifecycle → Distributions → New distribution*):
   **From store** (leave empty = Plant/Warehouse), **To store**, vehicle, driver,
   temperature, dispatched/received times, notes; in **Items** add product, quantity, unit,
   and — where known — the **Lot / Cut batch / Manufacturing batch**. Then press **Deliver**
   on the row.
   - **Deliver** posts stock **out** of the source and **in** to the destination shop, and
     copies the batch/lot expiry to those movements. Status becomes *Delivered*.
   - If the delivery fulfils a **restock request**, that request becomes **Received** and the
     requesting manager is notified.
   - You can also deliver from one shop to another by setting **From store**.
5. **Selling**
   - **Daily Sales** (*Sales → Daily Sales*): counter sales — see details in §9 and the
     [Store Manager Manual](store-manager-manual.md#4-recording-a-daily-sale).
   - **Orders** (*Sales → Orders*): business/wholesale orders — confirm deducts shop stock.
6. **Trace, labels, reports** — use **Traceability → Trace**, the **Label** row actions, and
   **Reports → Shop Performance**.

---

## 8. Inventory control

### 8.1 Stock Levels — *Inventory → Stock Levels*

- **Shop filter** (admin): all shops, one shop, or **Plant / Warehouse**; tick **Only low /
  out of stock** to focus; **Apply**. **Export CSV** downloads the current view.
- **KPIs**: Viewing (scope), Healthy, Low, Out of stock, **Stock value** (at list price),
  **Restock value needed** (to reach reorder levels), **Expiring ≤ 7 days** (products whose
  nearest expiry is within 7 days, including already expired).
- **Table**: Shop (admin), Product, SKU, In stock / reorder level (bar + reorder),
  **Status** (OK / Low / Out), **Nearest expiry** (oldest remaining stock layer;
  `Expired` / `≤3d` / `≤7d` / OK colours), **To restock**, and for shop managers a
  **Request restock** button.
- **Expiry tracker** button opens *Inventory → Expiry Tracker*.

### 8.2 Stock Movements — *Inventory → Stock Movements*

The stock ledger — read-only (movements are created by the app's workflows).

- **Type**: `in` (supply), `out` (sales, orders, deliveries) and `adjust` (adjustments).
- Columns include store (blank = Plant/Warehouse), product, type, quantity, **Expiry**,
  lot, manufacturing batch, who and when. Filter by **Type**.
- Sale movements are split per batch/lot and carry the batch + expiry they consumed.

### 8.3 Stock Adjustments — *Inventory → Stock Adjustments*

Use for losses/corrections: **Wastage, Spoilage, Damage, Stock count (increase),
Stock count (decrease), Return to stock**.

- **New adjustment**: store (admin; leave empty for Plant/Warehouse), product, type,
  quantity (kg), date/time, notes (e.g. "2 kg spoiled in chiller").
- The stock ledger updates immediately: wastage/spoilage/damage/count-decrease **reduce**
  stock; count-increase/return **add** stock.
- Editing or deleting an adjustment updates/removes its ledger row.
- The list has a **Type** filter.
- For a full physical count use **Stock Count** (it creates count adjustments for you).

### 8.4 Stock Count — *Inventory → Stock Count*

1. Choose the **Shop** (admin can also pick **Plant / Warehouse**; managers are fixed to
   their shop).
2. Optional: **Print count sheet** — prints the product list with system stock, blank
   count boxes and *Counted by / Verified by* lines.
3. Type the **Physical count (kg)** for the products you counted. The **Difference** column
   previews `physical − system`.
4. Press **Post count adjustments**. Only rows with a count entered are adjusted; differences
   are posted as `count_increase` / `count_decrease` stock adjustments (and appear in
   Stock Adjustments / Stock Movements).
5. **Recent stock counts** lists the last 10 count adjustments for the scope.

### 8.5 Reorder Levels — *Inventory → Reorder Levels*

- Sets a **shop-specific reorder threshold** that **overrides** the product's reorder level
  for that shop only. Stock below the threshold is flagged **Low**; at zero it is **Out**.
- Steps: **New shop reorder level** → Shop (managers fixed), Product, **Reorder level (kg)** → Save.
  - Creating an existing shop + product pair **updates** the level.
  - Delete the override (edit page → Delete, or bulk delete) to fall back to the product's
    default reorder level.
- Effective thresholds drive the Stock Levels bars, "To restock" quantity, the restock
  alert counts and the daily digest.

### 8.6 Restock Requests — *Inventory → Restock Requests*

- Shop managers create requests from **Stock Levels → Request restock** (pre-filled with the
  product and suggested quantity) or from **Restock Requests → New**.
- Fields: Shop, Product, **Quantity requested (kg)**, Notes.
- **Statuses**: `Requested` → `Distribution created` (admin/plant pressed **Create
  distribution**) → `Received` (the distribution was delivered) · or `Cancelled`.
- **Admin/plant actions**: **Create distribution** (available while *Requested*) creates a
  draft Plant → shop Distribution containing the product and links it to the request —
  then open *Lifecycle → Distributions* and press **Deliver** on it. **Cancel** is available
  while *Requested* or *Distribution created*.
- When delivered, the request becomes **Received** and the requesting manager gets a
  **"Restock received"** notification.
- Requests do **not** move stock until the distribution is delivered.

### 8.7 Expiry Tracker — *Inventory → Expiry Tracker*

- **KPIs**: Expired, Expiring ≤ 3 days, Expiring ≤ 7 days, Scope.
- **Stock by expiry** — remaining stock layers (oldest-expiry consumed first) expiring
  within **30 days** or already expired. Columns: Location, Product, Batch / lot,
  Remaining, Expiry, Days left (coloured badge).
- **Lots & batches nearing expiry** (admin/plant only) — lots, cut batches and manufacturing
  batches expiring within **14 days**, with links to the records.
- Managers see only their shop's stock layers (no batch register).

---

## 9. Sales, orders and targets

### 9.1 Daily Sales — *Sales → Daily Sales*

Used for counter/retail sales. Create with **New daily sale**:

| Field | Notes |
| --- | --- |
| **Shop** | Shown to admins only (managers are fixed to their shop) |
| **Sale date** | Defaults to today |
| **Product** | After choosing shop + product, a **FEFO hint** appears: the oldest-expiry stock layers to sell first (batch, remaining kg, expiry, days left) |
| **Quantity sold (kg)** | Required |
| **Rate (₹ per kg)** | Amount = quantity × rate, computed automatically |
| **Payment mode** | Cash / UPI / Card / Credit |
| **Customer name** | Optional, free text (used for *Top customers*) |
| **Notes** | Optional |

**Expiry discount prompt** — if the oldest stock for the chosen shop + product expires within
7 days, an amber panel appears with the batch, remaining kg, expiry, days left, and a
suggested discount:

| Days to expiry | Suggested discount |
| --- | --- |
| ≤ 1 day (incl. expired) | 30% |
| ≤ 3 days | 20% |
| ≤ 5 days | 15% |
| ≤ 7 days | 10% |

The suggested rate is `default price × (1 − discount)`. Press **Apply expiry discount** to
fill the Rate field (or type your own price). The Rate helper line also mentions the
suggestion.

**What saving does**

- The amount is calculated; the sale is tagged to the shop and **deducts stock**.
- The outbound ledger is **split per batch/lot** (oldest expiry first): one out movement per
  batch consumed, carrying the batch reference and **expiry**. The **Batch / expiry (FEFO)**
  column on the list shows the result (e.g. `LOT-DEMO-01 · 28 Dec 2026`, or
  `Mixed (MFG-DEMO-01, LOT-DEMO-01)` if the sale spanned batches).
- If a sale is larger than the known batch layers, the remainder is recorded as an
  unallocated out row so stock totals stay correct.
- **Editing** a sale re-splits the ledger; **deleting** it removes its movements and restores
  the stock.

### 9.2 Daily Register — *Sales → Daily Register*

- Choose a **Date** (default today) and, for admins, a **Shop** (or all shops) → **Show register**.
- Table columns: Shop (admin), Product, **Batch**, **Expiry**, Qty (kg), Rate (₹/kg),
  Amount (₹), Payment, Customer; **Total** row; *Prepared by / Verified by* lines.
- **Print register** prints just the register (sidebar/topbar/filters are hidden).
- **Export CSV** downloads the same data with the batch/expiry columns.

### 9.3 Sales Targets — *Sales → Sales Targets*

- Set a **monthly target (₹) per shop**: choose Shop, **Month** (list covers ±6 months),
  **Monthly target**. Creating an existing shop + month updates it.
- Used by: Shop Performance targets panel, the **Target pace** dashboard chart, the admin
  **Month target** stat and the Excel *Sales Targets* sheet.

### 9.4 Orders — *Sales → Orders*

For business/wholesale or retail orders (with customer, pricing and invoice status):

- **New order**: **Order number** (auto `ORD…`), Shop, Customer, Type
  (Business / Retail), Status, Ordered at, Invoice number (set when invoiced), Notes.
  In **Items** add Product, Quantity, Unit, Unit price, and optionally Lot / Cut batch /
  Manufacturing batch.
- Row actions:
  - **Confirm** (on *Draft*) — deducts the ordered quantity from the shop's stock; status → *Confirmed*.
  - **Invoice** (on *Confirmed* / *Invoiced*) — records the invoice number & date → *Invoiced*.
  - **Mark paid** (on *Invoiced*) — → *Paid*.
- Order stock movements use the batch/lot you selected on the item (expiry copied from it).
  For quick counter sales without order paperwork use **Daily Sales** instead.

---

## 10. Reports and analytics

### 10.1 Shop Performance — *Reports → Shop Performance*

Choose **From / To** (defaults: start of this month → today) and (admin) a **Shop** or all
shops → **Apply**. Buttons: **Export CSV** (daily sales for the period) and **Excel report**.

**KPI cards**: Total sold (kg) · Total sales (₹) · Avg rate (₹/kg, weighted) · Top shop ·
Wastage (kg) · Wastage value (₹ at list price) · Net after wastage (₹) · Wastage % of sales.

**Sections (in order)**

1. **Per-shop P&L summary** — per shop: Sales, Wastage (kg), Wastage (₹), **Net after
   wastage**, Wastage %, **Stock value** (current stock × list price), Low items.
2. **Monthly sales targets** (shown when targets exist for the month of the period end) —
   Shop, Month, Target, Actual (month), Achievement % + bar, **Projected month-end**
   (run rate = actual ÷ days elapsed × days in month), **Needed/day** to reach target
   (with days left), and a status badge: *Achieved* (≥100%), *Near target* (≥80%), *Below
   target*.
3. **Shop performance** — kg sold, sales (with bar), average rate, entries per shop.
4. **Product breakdown** — kg, sales, average rate per product.
5. **Top customers** — named customers only: entries, kg, sales, average rate and **share of
   sales** (of all sales in the period); top 10.

Wastage = wastage + spoilage + damage + count-decrease adjustments in the period.

### 10.2 Exports

- **CSV**: daily sales (period/scope), daily register (date/shop), stock levels (shop + only-low).
  Sale CSVs include `Batch (FEFO)` and `Expiry`.
- **Excel report** (`english-meat-shop-report-<from>-to-<to>.xlsx`) has **8 sheets**:

| Sheet | Content |
| --- | --- |
| **Summary** | Period, scope, total kg/sales, average rate, wastage kg/value, net after wastage |
| **Daily Sales** | Date, shop, product, SKU, **batch (FEFO), expiry**, qty, rate, amount, payment, customer |
| **Shop Performance** | Per shop: kg, sales, avg rate, entries, wastage kg/₹, net, wastage %, stock value, low items |
| **Stock Levels** | Shop, product, SKU, unit, in stock, reorder level, status, **nearest expiry**, to restock |
| **Wastage** | Date, shop, product, type, kg, value, notes |
| **Customers** | Customer, entries, kg, sales, avg rate, share of sales |
| **Sales Targets** | Month, shop, target, actual, achievement, status, days elapsed, projected month-end, projected %, needed/day |
| **Expiring Stock** | Location, product, batch/lot, remaining, expiry, days left, status (Expired / Use first / Expiring soon / OK) |

### 10.3 Dashboard charts

See [§4](#4-the-admin-dashboard). Charts are role-scoped; managers see their own shop.

---

## 11. Expiry management

- **Shelf life per product**: set **Shelf life (days)** on each product.
- **Auto-expiry**: a new **Manufacturing Batch** with a blank expiry gets
  `produced_at + shelf life`. You can override the date manually. Lots and cut batches have
  their own manually entered expiry dates.
- **Expiry travels with stock**: manufacturing stock-in, distribution deliveries and order
  confirmations copy the batch/lot expiry to stock movements. Sales are split per batch with
  expiry (FEFO — oldest expiry sold first).
- **Stock layers & FEFO**: outbound is applied oldest-expiry-first; the remaining quantity
  per batch/lot is what you see in **Expiry Tracker → Stock by expiry** and in
  **Stock Levels → Nearest expiry**.
- **Discount prompt at sale time**: when the chosen product's oldest stock expires within
  7 days, the Daily Sale form shows the prompt with a suggested discount (§9.1) and an
  **Apply expiry discount** button.
- **Monitoring**:
  - Stock Levels KPIs **Expiring ≤ 7 days** + **Nearest expiry** column.
  - **Inventory → Expiry Tracker** (stock layers within 30 days or expired; lots & batches
    within 14 days).
  - Admin dashboard **Expiring within 7 days** widget.
  - **Daily stock digest** (08:00) includes expiring stock layers for admin/plant.
  - **Weekly expiry email** (Monday 07:30) + in-panel alert to each shop manager.
  - QR labels print the item and its expiry date.

---

## 12. Notifications, emails and schedules

### 12.1 In-app notifications

- **Bell** (top-right): unread count; opens the latest notifications; refreshes every 30 s.
- **Notifications** (sidebar, top-level): full history (latest 100) with **Mark as read**,
  **Dismiss**, **Mark all as read**.

| Trigger | Recipients |
| --- | --- |
| New restock request created | Admin + Plant managers |
| Restock delivered (linked request becomes Received) | Requesting shop manager |
| Weekly expiry alert | Each shop manager (their own shop) |
| Daily stock digest | Admin + Plant managers |

### 12.2 Emails

Emails are sent (in addition to in-app notifications) for: **new restock request**
(admin/plant), **daily stock digest** (admin/plant — low stock **and** expiring stock) and
**weekly expiry alert** (shop managers). "Restock received" is in-panel only.

- Default mailer is **`log`** — emails go to the container log (`docker compose logs app`).
  To send real email set `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_ENCRYPTION`,
  `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` in `.env`, then `./deploy.sh`.
- Email sending is best-effort — a mail failure never blocks the action.

### 12.3 Schedules (run by the `scheduler` container)

| When | Command | What it does |
| --- | --- | --- |
| **01:00 daily** | `meatlife:check-expiry` | Expiry sweep (reports lots/batches expiring within 7 days) |
| **08:00 daily** | `meatlife:low-stock-digest` | **Daily stock digest**: low stock per shop + stock layers expiring ≤ 7 days → in-app + email to admin/plant |
| **Monday 07:30** | `meatlife:weekly-expiry-alert` | **Weekly expiry alert** → in-app + email to each shop manager for their shop |

Run any manually:

```bash
docker compose exec app php artisan meatlife:low-stock-digest
docker compose exec app php artisan meatlife:weekly-expiry-alert
docker compose exec app php artisan meatlife:check-expiry
```

Check the scheduler is running: `docker compose ps` → `scheduler` should be **Up**.

---

## 13. Traceability, labels, recalls and temperature

- **Trace** (*Traceability → Trace*): enter a lot code, cut-batch code, manufacturing-batch
  code, order number or SKU (e.g. `LOT-DEMO-01`, `MFG-DEMO-01`, `ORD-DEMO-01`, `PORK-MINCE`)
  and press **Search**. Shows the upstream (supplier → lot → cut → batch → distribution) and
  downstream (orders/shop stock) journey.
- **Labels**: on a **Lots / Cut Batches / Manufacturing Batches** list, press **Label** on
  the row. The label page shows the QR code, type, code, item name and **expiry date**;
  **Print label** prints it. Scanning the QR can be used with the Trace page.
- **Recalls** (*Quality & Safety → Recalls*): create a recall with **Affected lot**,
  **Affected product**, **Reason** (required), status and dates.
  - Creating a recall with a **lot** sets that lot's status to **Recalled** (it is then
    excluded from the expiring-soon lists).
  - Press **Complete** on the row when resolved (status → Completed) or edit the record.
- **Temperature Logs** (*Quality & Safety → Temperature Logs*): record **Location**
  (Cold Room, Plant Chiller, Vehicle / Transport, Store Chiller), **Temperature (°C)**,
  **Logged at**, notes. Used by shop managers and plant staff for cold-chain records.

---

## 14. Administration and maintenance

- **Users** (§5) and **Audit Logs** (*Administration → Audit Logs*) — a read-only trail of
  key create/update actions with user and time.
- **Scheduled jobs / email**: §12. Environment variables are documented in the
  [README configuration table](../../README.md#configuration-env).
- **Backups**: back up the PostgreSQL volume regularly — see
  [README → Production notes](../../README.md#production-notes).
- **Updating the app**: on the server, `git pull` then `./deploy.sh` (migrations run
  automatically on start). New releases may add migrations, commands or scheduled jobs;
  check the README change notes/manuals for changes in how the app is used.
- **Running the stack**: `docker compose up -d --build`; services are `app`, `web`, `db`
  and `scheduler`. Health check: `http://<server>/up` → 200.
- **Manual maintenance**: these manuals are maintained with the app — see
  [Manuals index & maintenance rules](README.md).

---

## 15. Routine checklists

**Daily (admin/plant)**

- [ ] Open the dashboard: check **Restock alerts**, **Open recalls**, **Month target**.
- [ ] Check **Expiring within 7 days** (or *Inventory → Expiry Tracker*); act on expired /
  expiring stock (sell first, discount, transfer).
- [ ] Review **Restock Requests**: create distributions for shop requests; deliver them.
- [ ] Check **Temperature Logs** are being recorded.
- [ ] Skim **Notifications** and emails.

**Weekly**

- [ ] Review **Shop Performance** for each shop: sales, wastage %, net, target achievement.
- [ ] Review **Top customers** & product mix.
- [ ] Check **Reorder Levels** still make sense for each shop.
- [ ] Check the **Weekly expiry email** reaches managers (Monday 07:30).

**Monthly**

- [ ] Set next month's **Sales Targets** per shop (and review this month's).
- [ ] Review **Stock Counts** / physical counts; check wastage & count adjustments.
- [ ] Check user list & shop assignments; deactivate/remove leavers.
- [ ] Review the **Excel report** (8 sheets) with owners.
- [ ] Verify backups and the scheduler container are working.

---

## 16. Troubleshooting and FAQ

| Problem | What to do |
| --- | --- |
| **A page shows "Server Error" / 500** | Hard-refresh (`Ctrl+F5`). Check logs: `docker compose logs app --tail 100`. If it persists, restart: `docker compose restart app web`. |
| **Bell doesn't update** | It refreshes every 30 s; refresh the page. Check the `scheduler`/app containers are healthy. |
| **No emails arriving** | Default `MAIL_MAILER=log` writes to the container log — run `docker compose logs app` to see them. Configure SMTP env vars and run `./deploy.sh` for real delivery. |
| **Scheduled digest/expiry email not sent** | Ensure the `scheduler` container is Up (`docker compose ps`). Run the command manually (see §12.3) to test. |
| **A product isn't flagged Low** | Reorder level (product or shop override) must be > 0 and stock must be below it. Check *Reorder Levels* for a shop-specific override. |
| **Nearest expiry shows "—"** | No stock layer for that product/shop has an expiry. Set expiry on the manufacturing batch/lot (and shelf life on the product for auto-expiry). |
| **Stock didn't reduce after a sale** | Confirm the sale was saved; opening *Stock Movements*, sale out rows carry the batch. Editing a sale re-splits the ledger; deleting restores stock. |
| **Stock count didn't change stock** | Only rows with an entered count differing from system stock are posted. Check **Recent stock counts** and *Stock Adjustments*. |
| **Forgot my password** | An admin resets it in *Administration → Users → Edit*. If the only admin is locked out, contact the developer to reset it on the server. |
| **Demo data in production** | `SEED_DEMO=true` loads demo shops/products/sales. Set `SEED_DEMO=false` for production; change all default passwords. |
| **Repo is public but licence is proprietary** | Make the repository **private** in GitHub → Settings → General → Danger Zone → Change visibility. |

---

## 17. Quick reference: statuses and rules

- **Order statuses**: Draft → Confirmed → Invoiced → Paid (also Delivered, Cancelled).
- **Restock request statuses**: Requested → Distribution created → Received; or Cancelled.
- **Stock movement types**: `in`, `out`, `adjust`.
- **Stock adjustment types**: Wastage, Spoilage, Damage, Stock count (increase), Stock count
  (decrease), Return to stock.
- **Recall statuses**: Open, Investigating, Completed, Cancelled.
- **Lot statuses**: Received, In cutting, Cut, In manufacturing, Completed, Recalled.
- **Expiry discount tiers**: ≤1 day **30%**, ≤3 days **20%**, ≤5 days **15%**, ≤7 days **10%**.
- **Expiry windows**: Stock Levels "Expiring ≤ 7 days"; Expiry Tracker shows stock layers
  within **30 days** (incl. expired) and lots/batches within **14 days**; weekly expiry email
  and dashboard widget cover **7 days**.
- **FEFO**: stock is consumed/allocated **oldest expiry first**; stock layers without an
  expiry sort last.

---

*Maintained with the app — see [Manuals index & maintenance rules](README.md). Last updated:
27 December 2026.*
