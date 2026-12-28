# English Meat Shop — Store Manager Manual

**Livestock & Meat Traceability Platform**
Audience: **Shop / Store Manager** (assigned to one shop) · Last updated: **29 December 2026**

> Administrator guide: [Administrator Manual](admin-manual.md) · [Manuals index & maintenance rules](README.md) · [Project README](../../README.md)

---

## Contents

1. [About your role and what you can see](#1-about-your-role-and-what-you-can-see)
2. [Signing in](#2-signing-in)
3. [Your dashboard](#3-your-dashboard)
4. [Recording a daily sale](#4-recording-a-daily-sale)
5. [Daily Register and printing](#5-daily-register-and-printing)
6. [Stock Levels](#6-stock-levels)
7. [Restock requests](#7-restock-requests)
8. [Stock Count](#8-stock-count)
9. [Stock Adjustments](#9-stock-adjustments)
10. [Expiry Tracker and expiry alerts](#10-expiry-tracker-and-expiry-alerts)
11. [Reorder Levels](#11-reorder-levels)
12. [Sales Targets](#12-sales-targets)
13. [Shop Performance](#13-shop-performance)
14. [Orders and customers](#14-orders-and-customers)
15. [Trace, temperature logs, recalls, deliveries, store details](#15-trace-temperature-logs-recalls-deliveries-store-details)
16. [Notifications and global search](#16-notifications-and-global-search)
17. [Routine checklists](#17-routine-checklists)
18. [Troubleshooting and FAQ](#18-troubleshooting-and-faq)
19. [Quick reference](#19-quick-reference)

---

## 1. About your role and what you can see

You are a **Store Manager** assigned to one shop. Everything you see and do is
**scoped to that shop** — sales, stock, stock counts, requests, targets, customers,
performance and reports. Other shops' data is not shown. Your shop name is shown as
**"Managing: &lt;your shop&gt;"** on the dashboard.

**What you can do**

- Record **Daily Sales**, view/print the **Daily Register**, set **Sales Targets**
- See **Stock Levels**, record **Stock Adjustments** and **Stock Counts**
- **Request restock** and track **Restock Requests**
- Set shop-specific **Reorder Levels**
- View the **Expiry Tracker** and manage expiring stock
- Create/track **Orders**, manage **Customers**
- View **Shop Performance** (own shop) and export it
- Record **Temperature Logs**, view **Recalls** and **Trace**, view incoming **Distributions**
- **Notifications** and role-scoped **global search**

**What you cannot change** (ask your administrator / plant team): products, animal lots,
deadstock, plant animal stock, cutting and manufacturing batches, distributions, users,
reorder defaults for products, or another shop's records.

> The plant's **Livestock** records — *Animal Stock, Animal Lots, Deadstock, Cut Batches,
> Manufacturing Batches* — are managed by the admin / plant team. You can view incoming
> deliveries under **Livestock → Distributions** (read-only) and trace their codes.

---

## 2. Signing in

1. Open the app: `https://<your-domain>/admin` (local demo: `http://localhost:8080/admin`).
2. Enter the **email** and **password** your administrator gave you → **Sign in**.
3. The dashboard opens with **"Managing: &lt;your shop&gt;"**.

- Forgot your password? Ask your administrator — they can reset it in
  *Administration → Users*.
- Change the demo password (`Manager@123`) before real use.
- Sign out from the account menu at the top-right.
- Navigation is **SPA** (page changes are fast, no full reload).
- **Inline help (i)** — a small circular **i** icon beside a button, filter, column heading or
  form field explains what it does and what to enter. **Hover or tap it** (or focus it with
  the keyboard) to show the tooltip; press **Esc** or move away to close it. Form fields also
  show the i icon next to their label. Table row-action buttons (Confirm, Invoice, Mark paid,
  Deliver, Trace, Label, Complete, …) show a tooltip when you hover over the button itself.

**Your menu** (what managers see):

| Group | Items |
| --- | --- |
| Sales | Orders, Daily Sales, Daily Register, Sales Targets |
| Inventory | Stock Levels, Stock Movements, Stock Adjustments, Restock Requests, Reorder Levels, Stock Count, Expiry Tracker |
| Reports | Shop Performance |
| Livestock | Distributions *(incoming deliveries to your shop — read-only)* |
| Traceability | Trace |
| Quality & Safety | Temperature Logs, Recalls |
| Master Data | Customers, Stores *(your shop — read-only)* |
| Top level | Notifications |

---

## 3. Your dashboard

- **Quick actions hero** — *Managing: &lt;your shop&gt;* with buttons:
  **+ Record a sale**, **Stock levels**, **Performance**, **Orders**.
- **KPI cards**: **Today's sales** (₹ and kg), **This month** (₹ and kg),
  **Avg rate (month)** (₹/kg, weighted), **Record a sale** (shortcut), **Restock needed**
  (count of low/out items at your shop).
- **Charts** (your shop only): **Sales trend — last 14 days**, **Recent sales**, **Stock
  health**, **Sales by product — this month**, **Product sales trend — last 14 days**,
  **Target pace — this month** (actual cumulative vs the pace needed to hit your target).
- Widgets load a moment after the page opens — that is normal.
- Admin-only widgets (all-shop sales, "Expiring within 7 days" batch table, the admin
  stats and global Month target) are not shown to managers; use **Stock Levels** and
  **Expiry Tracker** for expiry.

---

## 4. Recording a daily sale

**Sales → Daily Sales → New daily sale** (or **+ Record a sale** on the dashboard).

| Field | What to do |
| --- | --- |
| **Shop** | Fixed to your shop (not editable) |
| **Sale date** | Defaults to today; change if you are entering an earlier day |
| **Product** | Choose the product; **wait a moment** — the FEFO hint and expiry prompt update |
| **Quantity sold (kg)** | Enter the weight sold |
| **Rate (₹ per kg)** | Price per kg — the amount is calculated automatically |
| **Payment mode** | Cash / UPI / Card / Credit |
| **Customer name** | Optional — type a name to track it in *Top customers* |
| **Notes** | Optional |

### 4.1 FEFO hint — sell the oldest stock first

After you choose the product, a line appears under the Product field:

> **FEFO — sell oldest first:** `LOT-DEMO-01 — 125.000 kg · exp 28 Dec 2026 (4d)`

It lists up to the 3 oldest-expiry batches still in stock at your shop (batch, remaining
kg, expiry, days left). **Sell from the batch with the earliest expiry first.**

### 4.2 Expiry discount prompt — when stock is expiring soon

If the oldest stock for the chosen product expires **within 7 days**, an amber panel
appears:

> **Expiring stock — consider a discount**
> `LOT-DEMO-01 · 125.000 kg · expires 28 Dec 2026 (4 day(s) left).`
> Suggested: **15% off → ₹238.00/kg** (list ₹280.00).
> Use **Apply expiry discount** to set this rate — sell oldest stock first.

| Days to expiry | Suggested discount |
| --- | --- |
| ≤ 1 day (including already expired) | **30%** |
| ≤ 3 days | **20%** |
| ≤ 5 days | **15%** |
| ≤ 7 days | **10%** |

- Press **Apply expiry discount** — the **Rate** field is filled with the suggested price.
- You can instead type your own rate (the helper line under Rate also shows the suggestion).
- The suggestion is based on the product's list price; use your judgement for
  clearance/quality decisions.
- No prompt appears if the oldest stock expires more than 7 days out (or has no expiry).

### 4.3 Saving the sale — what happens

- The **amount** is calculated (`quantity × rate`).
- The sale is tagged to **your shop** and **deducts stock** immediately.
- The outbound stock is split across the exact batches it consumed, **oldest expiry first**:
  one ledger line per batch, carrying the batch/lot code and expiry.
- In **Daily Sales** the **Batch / expiry (FEFO)** column shows what was sold — e.g.
  `LOT-DEMO-01 · 28 Dec 2026`, or `Mixed (MFG-DEMO-01, LOT-DEMO-01)` when one sale spans
  batches.
- The sale appears in **Daily Register** with **Batch** and **Expiry** columns.

### 4.4 Editing or deleting a sale

- **Edit** (row action → Edit): change quantity/product/rate; saving **re-splits** the
  batch ledger and adjusts stock.
- **Delete** (edit page, or bulk delete): removes the sale and its ledger movements and
  **restores the stock**.
- Prefer **editing** a wrong entry over deleting and re-entering, so the audit trail stays clear.
- Stock can go negative if you record more than is available — check **Stock Levels** and
  correct with a stock count/adjustment if needed.

**Example** — FC Road sells 25 kg Pork Sausage at ₹320/kg to *Priya S.*, cash, today:
choose *Pork Sausage* → FEFO hint may show `LOT-DEMO-01 … (4d)` and the 15% discount prompt
→ leave rate at ₹320 (or apply ₹272 if you choose the discount) → quantity 25 → Save.
Stock of Pork Sausage drops by 25 kg; the sale's batch is shown as `LOT-DEMO-01 · 28 Dec 2026`.

---

## 5. Daily Register and printing

**Sales → Daily Register**

1. Pick a **Date** (default today). Admins also see a **Shop** selector; for you it is your shop.
2. Press **Show register**.
3. The register lists: Product · **Batch** · **Expiry** · Qty (kg) · Rate (₹/kg) · Amount (₹) ·
   Payment · Customer, with a **Total** row and **Prepared by / Verified by** signature lines.
4. **Print register** prints just the register sheet (menus, filters and buttons are hidden).
5. **Export CSV** downloads the register including the Batch (FEFO) and Expiry columns.

Use it at closing time: print, sign, attach to the day's cash/UPI summary.

---

## 6. Stock Levels

**Inventory → Stock Levels**

- **KPIs**: Viewing (your shop), Healthy, Low stock, Out of stock, **Stock value** (at list
  price), **Restock value needed** (to reach reorder levels), **Expiring ≤ 7 days**
  (products whose oldest stock expires within 7 days, incl. expired).
- **Product table**: Product, SKU, **In stock / reorder level** (bar + reorder), **Status**
  (OK / Low / Out), **Nearest expiry** (oldest remaining stock batch: `Expired` / `≤3d` /
  `≤7d` / OK colours), **To restock**, and a **Request restock** button on low/out items.
- **Only low / out of stock** checkbox + **Apply** to focus on what needs action.
- **Export CSV** downloads your shop's stock rows.
- **Expiry tracker** opens the full expiry view for your shop.

**Nearest expiry** is the earliest expiry among the batches still in stock at your shop
(oldest stock is treated as sold first). If no batch has an expiry, it shows "—".

---

## 7. Restock requests

**Create a request**

1. On **Inventory → Stock Levels**, find a **Low / Out** product and press **Request restock**
   — the form opens with the product and the suggested quantity already filled in.
   (Or use **Inventory → Restock Requests → New** and choose the product/quantity yourself.)
2. Check the **Quantity requested (kg)**, add a note if helpful, and **Create**. Your shop is fixed.

**Track it** in **Inventory → Restock Requests**

| Status | Meaning |
| --- | --- |
| **Requested** | Waiting for the plant/admin to act |
| **Distribution created** | The plant/admin has created a draft Distribution for this request |
| **Received** | The delivery was marked **Delivered** — stock is now in your shop |
| **Cancelled** | Request was cancelled |

- You can **Cancel** a request while it is *Requested* or *Distribution created*.
- **What happens next**: the admin/plant team sees your request (and gets a notification +
  email), presses **Create distribution**, then delivers it from *Livestock → Distributions*.
  When delivered, your request becomes **Received** and you get a **"Restock received"**
  notification in the bell.
- A request does **not** change stock until the delivery is marked delivered. Use
  **Stock Levels** / **Stock Movements** to confirm the stock arrived.

---

## 8. Stock Count

Use Stock Count for a **physical count of your shop** — the app posts the differences for you.

1. Open **Inventory → Stock Count**. Your shop is fixed.
2. Optional: press **Print count sheet** — prints the product list with system stock, blank
   boxes for the physical count, and *Counted by / Verified by* lines. Count on the floor.
3. Type the **Physical count (kg)** for each product you counted. The **Difference** column
   previews `physical − system` (green = extra, red = shortage).
4. Press **Post count adjustments**. Only rows with a count entered are adjusted; rows left
   blank are ignored.
5. Differences create **count_increase / count_decrease** stock adjustments — they appear in
   *Stock Adjustments*, *Stock Movements* and the **Recent stock counts** list (last 10
   posted counts: date/time, product, +/− kg, by whom).

Tips: use it at closing for high-value items or weekly for the whole shop; reconcile cash
and stock on the same day; don't count while stock is being moved.

---

## 9. Stock Adjustments

**Inventory → Stock Adjustments** — for losses and corrections outside a normal sale.

| Type | Effect on stock |
| --- | --- |
| **Wastage** | − Quantity (spoiled/unsold meat, trimmings, etc.) |
| **Spoilage** | − Quantity |
| **Damage** | − Quantity |
| **Stock count (increase)** | + Quantity |
| **Stock count (decrease)** | − Quantity |
| **Return to stock** | + Quantity |

- **New stock adjustment**: Shop is fixed (your shop); choose **Product**, **Type**,
  **Quantity (kg)**, **Adjusted at** (date/time) and **Notes** (reason, e.g. "2 kg spoiled
  in chiller") → Create.
- The stock ledger updates immediately and Low/Out status, restock suggestions and stock
  value follow.
- Editing or deleting an adjustment updates/removes its ledger effect.
- The list has a **Type** filter; no store selector needed for you.
- For a whole-shop physical count prefer **Stock Count** — it creates the adjustments in
  one go.

---

## 10. Expiry Tracker and expiry alerts

**Inventory → Expiry Tracker** (your shop)

- **KPIs**: **Expired**, **Expiring ≤ 3 days**, **Expiring ≤ 7 days**, Scope.
- **Stock by expiry** — every remaining stock batch at your shop expiring within **30 days**
  or already expired: Product, **Batch / lot**, Remaining (kg), Expiry, **Days left**
  (badge: `Expired`, `Today`, or "Nd"). Oldest expiry first.
- Use it to decide: **sell first (FEFO)** → **apply expiry discount at sale time** →
  **transfer/return** to plant (ask admin/plant).

**Alerts you receive**

- **Weekly expiry email** — every **Monday 07:30** (and an in-panel **"Expiry alert —
  &lt;your shop&gt;"** notification): lists each batch/layer at your shop expiring within
  7 days with product, kg, batch, expiry and days left.
- **Notifications** page / bell keeps the history.

**At sale time**: the FEFO hint shows the oldest batch; the amber **expiry discount prompt**
appears automatically for stock expiring within 7 days (§4.2).

---

## 11. Reorder Levels

**Inventory → Reorder Levels** — set a **shop-specific low-stock threshold** for your shop
(overrides the product's default reorder level).

1. **New shop reorder level**: Shop is fixed; choose **Product** and **Reorder level (kg)** →
   Create. (If a row already exists for that product, saving updates it.)
2. Stock below the level is flagged **Low**; at zero it is **Out**. The "To restock" quantity,
   Restock alerts and the daily digest use this threshold.
3. Edit a row to change the level; delete it (edit page → Delete) to fall back to the
   product default.

Set higher levels for fast-moving items and lower levels for slow movers (e.g. a slower
shop may keep a lower mince threshold).

---

## 12. Sales Targets

**Sales → Sales Targets** — set your shop's **monthly target**.

- **New sales target**: Shop fixed; choose **Month** (list covers ±6 months); enter
  **Monthly target (₹)** → Create. Existing shop + month is updated if it already exists.
- Where it shows up: **Reports → Shop Performance → Monthly sales targets** (target, actual,
  achievement %, projected month-end, needed/day, status), the **Target pace — this month**
  chart on your dashboard, and the Excel report's *Sales Targets* sheet.
- **Projected month-end** = run rate (actual ÷ days elapsed × days in the month);
  **Needed/day** = what you must sell per remaining day to reach the target.

---

## 13. Shop Performance

**Reports → Shop Performance** — your shop only.

- Choose **From / To** (defaults: start of this month → today) → **Apply**.
- Buttons: **Export CSV** (daily sales for the period) and **Excel report** (8 sheets).
- **KPI cards**: Total sold (kg), Total sales (₹), Avg rate (₹/kg), Top shop, Wastage (kg),
  Wastage value (₹), **Net after wastage**, **Wastage % of sales**.
- **Sections**: Per-shop P&L summary (sales, wastage, net, wastage %, stock value, low
  items) · Monthly sales targets (with projection) · Shop performance · Product breakdown ·
  Top customers.
- **Top customers** uses the **Customer name** typed on daily sales (only named sales);
  "share of sales" is of all sales in the period.
- Wastage = wastage + spoilage + damage + count-decrease adjustments in the period.
- **Excel report** sheets: Summary, Daily Sales, Shop Performance, Stock Levels, Wastage,
  Customers, Sales Targets, Expiring Stock.

---

## 14. Orders and customers

### Orders — *Sales → Orders*

Use for customer/business orders (invoice & payment tracking). For walk-in/counter sales
use **Daily Sales**.

1. **New order**: **Order number** auto-fills; Shop fixed; choose **Customer**, **Type**
   (Business / Retail), **Ordered at**, notes. Under **Items** press *Add item* and fill
   Product, **Quantity**, **Unit**, **Unit price**, and — if you know it — the **Lot / Cut
   batch / Manufacturing batch** (this links the batch & expiry to the stock movement).
2. Save the order (**Draft**).
3. Row actions:
   - **Confirm** — deducts the quantity from your shop's stock and sets status *Confirmed*.
   - **Invoice** — records the invoice number/date → *Invoiced*.
   - **Mark paid** — → *Paid*.
4. Statuses: Draft, Confirmed, Invoiced, Paid, Delivered, Cancelled.

> Confirming an order **deducts stock** — double-check the items and quantities before
> confirming. If you only need a quick sale record, use **Daily Sales**.

### Customers — *Master Data → Customers*

Add or edit customers: **Name**, **Code** (auto), **Type** (Business/Retail), **Contact
person**, **Email**, **Phone**, **Tax / GST ID**, **Address**, **Is active**. Customers
are available in Orders and drive *Top customers* when their name is used on daily sales.

### Incoming deliveries — *Livestock → Distributions*

You can view deliveries **to your shop** (read-only): code, **From (company plant)** — always
the company's own plant, **To store**, vehicle, driver, temperature, items and status. Stock
is added to your shop when the plant marks the delivery **Delivered**; your restock request
then becomes **Received**.

---

## 15. Trace, temperature logs, recalls, deliveries, store details

- **Traceability → Trace**: enter a code (animal lot, cut batch, manufacturing batch, order
  number or SKU — e.g. `LOT-DEMO-01`, `PORK-MINCE`) then press **Search**; the app shows the
  up/downstream journey. The origin is the company's own plant (own livestock) — there is no
  supplier stage. Useful when a customer asks where meat came from.
- **Quality & Safety → Temperature Logs**: record **Location** (Cold Room, Plant Chiller,
  Vehicle / Transport, Store Chiller), **Temperature (°C)**, **Logged at**, notes. Edit or
  delete your entries from the list. Record chiller temperatures at least at opening and
  closing.
- **Quality & Safety → Recalls**: view recall records (animal lot/product, reason, status).
  An open recall on an animal lot means that lot is flagged; follow the instructions from
  your admin/plant team. You can press **Complete** once resolved.
- **Master Data → Stores**: view your shop's details (name, code, manager, phone, address).
- **Trace / Labels**: QR labels are printed by admin/plant from animal lots, cut batches and
  manufacturing batches (each label shows the item and expiry). You can use the codes on
  those labels in **Trace**.

---

## 16. Notifications and global search

**Notifications**

- **Bell** (top-right) shows the unread count and opens recent notifications; it refreshes
  every 30 s.
- **Notifications** (sidebar) lists the latest 100 with **Mark as read**, **Dismiss** and
  **Mark all as read**.

As a manager you receive:

- **"Restock received"** — when a restock request you raised is delivered.
- **"Expiry alert — &lt;your shop&gt;"** — weekly (Monday 07:30) with your shop's layers
  expiring within 7 days (also emailed).
- (Restock-request alerts and the daily stock digest go to the admin/plant team.)

**Global search**

- Use the search icon in the top bar. It searches records you have access to — e.g.
  customers, orders, distributions and your shop. Results are limited to your shop's data;
  product/lot/manufacturing searches are admin/plant-level.

---

## 17. Routine checklists

**Opening**

- [ ] Check **Stock Levels**: Low/Out items, nearest expiry, stock value.
- [ ] Check **Expiry Tracker** for anything expiring in the next few days → plan to sell
  first / discount.
- [ ] Check **Restock Requests** — any "Received"? compare stock.

**During the day**

- [ ] Record every sale in **Daily Sales** as it happens (use the FEFO hint; apply the
  expiry discount when prompted).
- [ ] Record chiller temperatures in **Temperature Logs**.
- [ ] For customer orders, create an **Order**, confirm and invoice.

**Closing**

- [ ] Reconcile the counter: **Daily Register** → check totals → **Print register** → sign.
- [ ] Record **wastage/spoilage** in **Stock Adjustments** (or run a **Stock Count**).
- [ ] Raise **restock requests** for items flagged Low/Out.
- [ ] Check **Notifications** (e.g. restock received).

**Weekly / monthly**

- [ ] Full **Stock Count**; review differences and adjust.
- [ ] Review **Shop Performance**: sales, wastage %, net, top customers, product mix.
- [ ] Review **Reorder Levels** and **Sales Targets** for the month.
- [ ] Check the **weekly expiry email** (Monday) and clear expiring stock.

---

## 18. Troubleshooting and FAQ

| Problem | What to do |
| --- | --- |
| **I can't see another shop's data** | By design — managers are restricted to their assigned shop. Ask the admin if your shop assignment is wrong. |
| **I can't create a product / animal lot / cutting record** | Those are admin/plant-manager functions. Ask the plant team to add products, animal lots, cut batches or deadstock. |
| **I can't see Animal Stock or Deadstock** | The plant's Livestock records (Animal Stock, Animal Lots, Deadstock, Cut Batches, Manufacturing Batches) are admin/plant-manager screens. Managers can view incoming deliveries in Livestock → Distributions and use Trace. |
| **The FEFO hint or expiry discount prompt doesn't appear** | Choose the **Product** after the shop is set (wait a moment for the form to refresh). The prompt only appears when the oldest stock expires within **7 days** and has an expiry date. |
| **Low / Out status looks wrong** | Check **Reorder Levels** for a shop-specific threshold; stock must fall below the threshold. Ask admin about the product's default reorder level. |
| **My sale didn't reduce stock** | Make sure you pressed **Create/Save** and the sale appears in Daily Sales. Check **Stock Movements** (out rows with batch/expiry). |
| **Stock count posted the wrong change** | Check **Recent stock counts** / *Stock Adjustments*; edit or delete the count adjustment (Stock Adjustments → Edit/Delete) to correct, or post a corrected count. |
| **Restock request is still "Requested"** | The plant team hasn't created a distribution yet. They receive a notification/email; follow up with them. |
| **Restock request says "Distribution created" but stock hasn't changed** | Stock arrives only when the distribution is marked **Delivered**. |
| **I forgot my password** | Ask your administrator to reset it (*Administration → Users*). |
| **A page shows "Server Error" / 500** | Hard-refresh (`Ctrl+F5`). If it persists, tell your administrator/developer; they can check the app logs. |
| **I'm not receiving emails** | The app may use the `log` mailer until SMTP is configured. Ask the admin; in-panel notifications are always there. |
| **The weekly expiry email / alert didn't arrive** | They are scheduled for Monday 07:30 and only sent when your shop has stock expiring within 7 days. Ask the admin to check the scheduler. |

---

## 19. Quick reference

- **Expiry discount tiers**: ≤1 day **30%**, ≤3 days **20%**, ≤5 days **15%**, ≤7 days **10%**.
- **FEFO**: oldest expiry is sold/consumed first; the hint lists up to 3 oldest batches.
- **Restock request statuses**: Requested → Distribution created → Received; Cancelled.
- **Order statuses**: Draft → Confirmed → Invoiced → Paid (also Delivered, Cancelled).
- **Stock adjustment types**: Wastage, Spoilage, Damage, Stock count (increase), Stock count
  (decrease), Return to stock.
- **Stock movement types**: in, out, adjust.
- **Expiring windows**: weekly expiry alert/email = 7 days; Stock Levels "Expiring ≤ 7 days";
  Expiry Tracker shows stock layers within 30 days and animal lots/batches within 14 days.
- **Trace origin**: own plant (company's own livestock) → animal lot → cut batch → manufacturing
  batch → distribution → your shop. There is no supplier stage.
- **Distribution From**: always the company plant; the plant team's create action is **Ship**.
- **What your dashboard shows**: Today's sales, This month, Avg rate (month), Restock needed,
  Sales trend (14d), Recent sales, Stock health, Sales by product, Product sales trend,
  Target pace.

---

*Maintained with the app — see [Manuals index & maintenance rules](README.md). Last updated:
29 December 2026.*
