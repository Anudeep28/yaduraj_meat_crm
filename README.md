# English Meat Shop — Livestock & Meat Traceability Platform

![English Meat Shop](public/images/logo.png)

An end-to-end livestock-to-sale traceability application for **English Meat Shop**
(Dry Feed Farm Pork), a meat company that
owns the livestock at its plant, processes it there, distributes it to its own shops,
and sells to retail and business customers. The company is its own supplier — animals
enter the plant as **Animal Lots**, are cut into parts with recorded kg produced, and
products are then manufactured, shipped and sold. Built with **Laravel + Filament** and
**PostgreSQL**, packaged for **Docker** deployment on Ubuntu.

**Repository:** [github.com/Anudeep28/yaduraj_meat_crm](https://github.com/Anudeep28/yaduraj_meat_crm)  
**Created by:** Anudeep Patil for English Meat Shop

> This is **proprietary software** licensed to a single client (English Meat Shop) for internal use.
> See [`LICENSE.md`](LICENSE.md) and [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md).
> No rights are granted to third parties — public availability of the source code is for reference only.

---

## Features

| Module | What it does |
| --- | --- |
| **Core traceability** | Own livestock at the plant → **Animal Lots** → **cutting** → **manufacturing** → **distribution** to shops → **sales**, with full forward/backward trace from any code (animal lot, cut batch, manufacturing batch, order, or SKU). |
| **Animal lots & purpose** | *Livestock → Animal Lots*: add live animals to the plant — species, **Purpose** (For cutting / For breeding / For rearing / Other), **number of animals added**, optional live weight. Only *For cutting* animals count as "to cut". No status, dates or cutting rows here: the state is automatic (**Live at Plant → Partly Cut → Fully Cut**; **Recalled** if a recall is raised). |
| **Cutting & butchering rows** | *Livestock → Cut Batches* (or **Record cutting** on an animal lot): choose the animal lot (label shows code · species · live count · purpose), enter **animals cut**, then **Add cut row** for each type of butchering — e.g. Animals cut 2 → Leg piece: 2 pcs, 12 kg; Head: 2 pcs, 3 kg. **Butchering type / cut**, **Pieces / qty** (required), **Weight (kg)**. The pieces of a cut type across all rows cannot exceed **Animals cut** — a fully-used type disappears from the other rows' dropdowns; total produced kg = sum of the row weights. Cutting reduces live animals, moves the lot to Cut; **Cut date / time** and **Expiry date** are recorded here. |
| **Plant animal stock** | *Livestock → Animal Stock* + the dashboard **Live animals** stat: animals on hand (received − cut − deadstock), still-to-cut, animals cut, deadstock, meat produced and yield — by species and by animal lot. Updates instantly as animal lots, cut batches and deadstock are recorded. |
| **Deadstock** | *Livestock → Deadstock*: record animals that died at the plant before cutting (number, approximate weight, reason — illness, accident, natural, heat stress, other — notes). Deadstock reduces the lot's live animal count. |
| **Own-supply model** | The company is its own supplier — there is no supplier master. Animals come from the company's own livestock at its plant, and distributions always ship **from the company plant**. |
| **Inventory & stock** | Per-shop stock balances from a stock-movement ledger (in/out/adjust). Reorder levels flag low/out items and suggest how much to restock. Managers see only their shop; admins see all shops and the plant. |
| **Restock alerts** | Dashboards show how many products are low/out; *Stock Levels* lists the quantity needed to restock each shop. |
| **Stock adjustments** | Record wastage, spoilage, damage, returns or stock-count corrections; they update the stock ledger automatically. |
| **Restock requests** | Shop managers request restock from the low-stock list; plant/admin creates a distribution, and the request closes as received when the delivery is marked delivered. |
| **Printable daily register** | *Sales → Daily Register*: a print-ready day register per shop with totals and sign-off lines. |
| **Dashboards & charts** | Sales trend, sales by shop, sales by product, product trend and stock-health charts, scoped to the user's role. |
| **CSV exports** | Download daily sales, the daily register and stock levels as CSV (role-scoped). |
| **Excel report** | Shop Performance → *Excel report*: one `.xlsx` workbook with **8 sheets** — Summary, Daily Sales, Shop Performance, Stock Levels, Wastage, Customers, Sales Targets and Expiring Stock. |
| **Restock notifications** | New restock requests alert admin/plant managers in the panel bell; the manager is notified when the restock is delivered. |
| **Wastage insights** | Shop Performance shows wastage kg and value alongside sales for the period. |
| **Per-shop P&L summary** | Per-shop sales, wastage, net after wastage, wastage %, current stock value and low-item count (also in the Excel report). |
| **Daily stock digest** | Scheduled daily at 08:00: a notification + email to admin/plant managers summarising low/out items per shop **and** stock layers expiring within 7 days. |
| **FEFO sell-oldest hint** | The Daily Sale form shows the oldest-expiry stock layers (batch, remaining kg, expiry) for the chosen shop + product. |
| **FEFO batch on sales** | Daily Sales, the Daily Register, CSV and Excel show the oldest-expiry batch consumed by each sale (batch/lot + expiry), allocated oldest-expiry first. |
| **Batch-split stock ledger** | Each daily sale is split across the batches it consumed — one out movement per batch/lot with its expiry — so every batch's remaining stock is tracked directly (oldest stock first; edits/deletes re-split automatically). |
| **Expiry discount prompt** | On the Daily Sale form, if the chosen shop + product has stock expiring within 7 days, a prompt suggests a discount (30% ≤1d, 20% ≤3d, 15% ≤5d, 10% ≤7d) with a suggested ₹/kg and an **Apply expiry discount** button. |
| **Weekly expiry email** | Every Monday 07:30 each shop manager gets an email + in-panel alert listing their shop's stock layers expiring within 7 days. |
| **Per-shop reorder levels** | *Inventory → Reorder Levels*: override a product's reorder level for a specific shop (e.g. a lower threshold for a slower-moving shop). |
| **Notifications page** | *Notifications* in the sidebar: history of restock, digest and delivery alerts with **Mark as read**, **Mark all as read** and **Dismiss**. |
| **Inline help ("i" tooltips)** | A small **i** icon beside buttons, filters, table columns and form fields — hover, tap or keyboard-focus it for a tooltip explaining what it does / what to enter. Tooltips keep working after page changes (SPA navigation). Workflow action buttons (Confirm, Deliver, Trace, …) also show a tooltip on hover. Form fields get their hint icons automatically from a central dictionary (`app/Support/FieldHelp.php`). |
| **Stock valuation** | Stock Levels shows current stock value at list price and the value needed to reach reorder levels. |
| **Expiry dates** | Products have a **shelf life (days)**; new manufacturing batches auto-calculate their expiry date (and add stock with that expiry). Cut Batches record the meat's expiry date; animal lots are live animals and have no expiry. Stock Levels shows the **nearest expiry** badge, **Expiry Tracker** lists expiring stock layers (oldest-first) plus cut/manufacturing batches, QR labels print the expiry date, and the Excel report includes an **Expiring Stock** sheet. |
| **Customer insights** | Shop Performance → *Top customers*: entries, kg, sales, avg rate and share of sales (also a **Customers** sheet in the Excel report). |
| **Global search** | Topbar search across products, customers, orders, animal lots, cut/manufacturing batches, distributions and stores (role-scoped). |
| **Email alerts** | Restock requests and the daily low-stock digest are also emailed to admin/plant managers, in addition to in-panel notifications. |
| **Monthly sales targets** | *Sales → Sales Targets*: set a monthly target per shop; Shop Performance shows target, actual, achievement %, run-rate projection and needed/day to hit target (also in the Excel Sales Targets sheet). |
| **Stock count mode** | *Inventory → Stock Count*: enter physical counts per product; differences post as count adjustments in one go. Print a count sheet and review recent counts on the page. |
| **Barcode / QR labels** | Printable QR labels for animal lots, cut batches, and manufacturing batches. |
| **Orders & invoicing** | Sales orders for business and retail customers, with confirm → invoice → paid flow. |
| **Shop daily sales register** | Shop managers record daily sales: product, kg sold, ₹/kg and auto-calculated amount, with date-range filtering. |
| **Shop performance** | Per-shop report: total kg sold, total sales (₹), average ₹/kg, plus a product breakdown, over any date range. |
| **Shop managers** | Every shop can have one or more manager logins; access and data are scoped to the assigned shop. |
| **Cold-chain logging** | Temperature readings by location (cold room, vehicle, chillers) with threshold highlighting. |
| **Recall management** | Initiate recalls by animal lot/product, flag affected animal lots, and complete recalls. |
| **Roles & permissions** | Admin / plant-manager / shop-manager / staff roles (spatie/laravel-permission). |
| **Dashboards & reports** | KPI stats, an expiring-soon table, and an audit trail. |

## Livestock flow

```
Own livestock at the company plant → Animal Lot → Cut batch → Manufacturing batch → Product stock
   (purpose: cutting / breeding;         (animals cut;          (product qty, adds        (plant / shop)
    number of animals; live weight)       butchering rows:       product stock)
                                          type · pieces · kg;
                                          total produced; expiry)
                                         │
        Deadstock (animal died before cutting) reduces live animals
                                         │
                     Distribution — Ship from company plant → Deliver to shop
                     Sale / Order (shop → customer)
                     ↑ trace forward & backward via Trace page
```

- **Live animals at plant** = animals received − animals cut − deadstock (per animal lot and overall).
- **Purpose** — *For cutting (meat)* animals count as animals to cut; *For breeding*, *For rearing / fattening* and *Other* lots stay live and are not counted as to-cut.
- **To cut / Still to cut** — a lot's "to cut" is its live animals when its purpose is *For cutting*; the Animal Stock **Still to cut** KPI is the total of these. There is no separate "animals to be cut" field.
- **No dates on the Animal Lot** — animals at the plant are alive, so there is no slaughter date / expiry date. The **Cut Batch** records **Cut date / time** and the **Expiry date** of the meat produced (manufacturing batches auto-calculate expiry from product shelf life).
- **Cutting rows (in Cut Batch)** — one row per butchering type: **Butchering type / cut**, **Pieces / qty**, **Weight (kg)**; one row is shown by default, press **Add cut row** for more. Example: Animals cut 2 → Leg piece: 2 pcs, 12 kg; Head: 2 pcs, 3 kg. **Pieces / qty** is required for every row, and the **total pieces of a cut type across all rows cannot exceed Animals cut** (e.g. 2 animals cut: Head 2 in one row, or Head 1 + Head 1 in two rows). A cut type whose pieces are fully used disappears from the other rows' dropdowns; typing above the remaining limit is clamped immediately with a warning toast, and the server rejects it too. **Total produced (kg)** = sum of row weights (shown live under the rows).
- **Start cutting** from the lot row (**Record cutting**) or *Livestock → Cut Batches → New*; only lots with live animals are offered. A recorded cutting moves the lot to **Cut** automatically and reduces live animals by the animals cut.
- **Meat produced (kg)** = sum of Cut Batch produced kg; **yield %** = produced kg ÷ live weight of the animals actually cut × 100 (live weight × animals cut ÷ animals in lot).
- **Lot state (automatic, no status field)**: **Live at Plant** → **Partly Cut** → **Fully Cut** as Cut Batches are recorded; **Recalled** if a recall is raised for the lot. There is no manual Status dropdown and no In Manufacturing / Completed statuses.
- **Deadstock** is recorded under *Livestock → Deadstock* or from the **Record deadstock** row action on an animal lot. Lot dropdowns show **code · species · live count · purpose** (e.g. `LOT-DEMO-01 · Pork (pig) · 4 live · For cutting`), so it is clear which species and purpose you are recording.
- **Animal lot dropdowns** — cutting and deadstock only list lots with live animals; every lot dropdown shows species + live count + purpose.

---

## Tech stack

- **PHP 8.3** (php-fpm, Alpine)
- **Laravel 11**
- **Filament 3** (admin panel)
- **PostgreSQL 16**
- **nginx 1.27**
- **spatie/laravel-permission** (RBAC), **endroid/qr-code** (QR labels)

Session and cache are backed by the **database**; the queue runs in `sync` mode so
notifications and emails are delivered immediately without a worker. The stack
runs four Docker services: **`app`**, **`web`**, **`db`**, and **`scheduler`**
(expiry checks, daily digest and weekly expiry emails).

### Project structure

```
app/
  Filament/Resources/     CRUD + workflows (products, animal lots, deadstock, cutting, batches, distributions, orders, daily sales, …)
  Filament/Pages/         Operational pages (Animal Stock, Stock Levels, Stock Count, Expiry Tracker, Daily Register, Shop Performance, Trace, Label, Notifications)
  Filament/Widgets/       Charts, KPIs, expiring-soon and quick-action widgets
  Services/               InventoryService (stock ledger, FEFO layers, batch remaining, expiry discount), TraceService
  Console/Commands/       meatlife:check-expiry, meatlife:low-stock-digest, meatlife:weekly-expiry-alert
  Mail/                   Branded alert emails (restock, daily digest, weekly expiry)
  Models/                 Eloquent models (Lot, CutBatch, Deadstock, …) + ledger hooks (sale batch-split, manufacturing stock-in)
database/
  migrations/             Schema + data migrations
  seeders/                Roles/permissions, demo data
resources/views/filament/ Custom Blade UI (theme, pages, widgets, forms, emails)
docker/                   PHP-FPM entrypoint, nginx config
docs/                     Research notes + user manuals (docs/manuals/)
deploy.sh                 One-command Ubuntu/Docker setup
```

---

## Prerequisites (Ubuntu server)

- Docker Engine + the Compose plugin (e.g. `docker compose version`)
- `openssl` (for key generation)
- Ports `80`/`8080` (configurable) open as needed

---

## Quick start

```bash
git clone https://github.com/Anudeep28/yaduraj_meat_crm.git
cd yaduraj_meat_crm

# 1) Generate .env + APP_KEY (exits so you can set a strong DB password first)
./deploy.sh

# 2) Edit .env — at minimum set DB_PASSWORD and ADMIN_PASSWORD
#    (optional: set SEED_DEMO=true to load sample shops, products and sales)

# 3) Build & start
./deploy.sh
```

Then open the panel:

```
http://<server-ip>:8080/admin
```

Default administrator (created on first boot):

- **Email:** `admin@example.com` (or your `ADMIN_EMAIL`)
- **Password:** `ChangeMeNow!` (or your `ADMIN_PASSWORD`)

**Change the admin password immediately after first login.**

### Demo shop-manager logins (when `SEED_DEMO=true`)

| Shop | Email | Password |
| --- | --- | --- |
| English Meat Shop — FC Road | `manager.fcroad@englishmeatshop.test` | `Manager@123` |
| English Meat Shop — Baner | `manager.baner@englishmeatshop.test` | `Manager@123` |

Each manager is bound to their shop and only sees/records data for that shop.

### Manual start (without deploy.sh)

```bash
cp .env.example .env
# set APP_KEY (base64:...) and DB_PASSWORD
docker compose up -d --build
docker compose logs -f app   # watch first-boot migration/seed output
```

---

## Configuration (`.env`)

| Variable | Description |
| --- | --- |
| `APP_KEY` | Application encryption key (generated by `deploy.sh`). |
| `APP_URL` | Public URL of the app (set to your domain/IP behind HTTPS). |
| `APP_PORT` | Host port nginx listens on (default `8080`). |
| `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` | PostgreSQL credentials. |
| `ADMIN_NAME` / `ADMIN_EMAIL` / `ADMIN_PASSWORD` | First-boot admin account. |
| `SEED_DEMO` | `true` to load sample data on first boot. |
| `DEMO_MANAGER_PASSWORD` | Password for the seeded demo shop managers (default `Manager@123`). |
| `APP_TIMEZONE` / `APP_LOCALE` / `APP_CURRENCY` / `APP_CURRENCY_SYMBOL` | Localisation. |
| `MAIL_MAILER` / `MAIL_HOST` / `MAIL_PORT` / `MAIL_ENCRYPTION` / `MAIL_USERNAME` / `MAIL_PASSWORD` / `MAIL_FROM_ADDRESS` | Email delivery for alerts. Default `log` writes emails to the container log; set `smtp` + credentials for real email. |

---

## Roles & permissions

| Role | Access |
| --- | --- |
| **admin** | Full access to everything, including user management. |
| **plant-manager** | Manage products, animal lots, deadstock, cutting, manufacturing, distributions, recalls, restock requests, stock adjustments, reorder levels and sales targets; view plant animal stock & stock. |
| **shop-manager** | Manage customers, orders, **daily sales** and temperature logs — scoped to their assigned shop only. |
| **staff** | Create orders, daily sales and temperature logs (scoped to their assigned shop if set). |

---

## User manuals

Role-based guides live in [`docs/manuals/`](docs/manuals/README.md):

- **[Administrator Manual](docs/manuals/admin-manual.md)** — signing in, dashboard, users & roles, master data, the complete livestock flow (Animal Lots, Deadstock, cutting yield, plant Animal Stock), inventory control, sales & orders, reports/exports, expiry management, notifications/emails/schedules, traceability, routine checklists and troubleshooting.
- **[Store Manager Manual](docs/manuals/store-manager-manual.md)** — your dashboard, recording daily sales (FEFO hint + expiry discount prompt), daily register & printing, stock levels, restock requests, stock count, adjustments, expiry tracker & alerts, reorder levels, targets, shop performance, orders & customers, checklists and FAQ.

> **Maintenance rule:** these manuals are updated in the **same commit** as any change that affects how the app is used (menus, fields, buttons, workflows, permissions, schedules, alerts, exports). See the [manuals index](docs/manuals/README.md) for the checklist and change log.

---

## Usage walkthrough

1. **Master data** — create Stores (your shops), Customers and Products. There is **no supplier master** — the company is its own supplier.
2. **Animal lot (intake)** — *Livestock → Animal Lots → New animal lot*: species, **Purpose** (For cutting / For breeding / For rearing / Other), **number of animals added**, optional **live weight (kg)** and notes. **No status, dates or cutting rows here** — the animals are alive at the plant, and the state is automatic: **Live at Plant → Partly Cut → Fully Cut** as Cut Batches are recorded (**Recalled** if a recall is raised). Saving adds the animals to the plant's live animal stock; *For cutting* animals count as "to cut".
3. **Cutting** — use **Record cutting** on the animal lot row (pre-fills the lot) or *Livestock → Cut Batches → New cut batch*: choose the animal lot (only lots with live animals; labels show code · species · live count · purpose), enter **animals cut** (cannot exceed the animals available), then fill **Cuts / butchering rows**: one row is shown by default — press **Add cut row** for each type of butchering and enter **Butchering type / cut**, **Pieces / qty** and **Weight (kg)** (e.g. Animals cut 2 → Leg piece: 2 pcs, 12 kg; Head: 2 pcs, 3 kg; the total pieces of each cut type across rows cannot exceed Animals cut, and a fully-used cut type is hidden from the other rows). **Total produced (kg)** is the sum of the row weights. Set **Cut date / time** and **Expiry date**. Saving reduces live animals, adds to the lot's produced kg, and moves a Live at Plant lot to Cut.
4. **Deadstock** — if an animal dies before cutting: *Livestock → Deadstock → Record deadstock* (or the **Record deadstock** row action on the animal lot): number of animals, optional weight, reason (illness, accident, natural, heat stress, other), date. This reduces the lot's live animal count.
5. **Plant animal stock** — *Livestock → Animal Stock* (and the dashboard **Live animals** stat) shows live animals at the plant, still to cut, animals cut, deadstock, meat produced and yield — by species and by animal lot.
6. **Manufacturing** — create **Manufacturing Batches** (selecting source cut batches). Creating a batch adds its quantity to plant stock and auto-calculates **expiry** from the product's shelf life (editable).
7. **Distribution** — *Livestock → Distributions → Ship*: **From** is fixed to the company plant; choose the destination shop and items, then **Ship** saves the distribution. Press **Deliver** to move stock from the plant into the shop.
8. **Orders** — create an **Order** at a shop, then **Confirm** (deducts stock) → **Invoice** → **Mark paid**.
9. **Daily sales** — a shop manager opens *Sales → Daily Sales* and records each day's sales: product, **kg sold**, **₹/kg** (amount is calculated automatically). Entries are auto-tagged to their shop and **deduct stock** from that shop. Print the day's register from *Sales → Daily Register*.
10. **Stock & restock** — *Inventory → Stock Levels*: managers see their shop's stock; admins can view all shops or the plant. Each product has a **Reorder level** (set in *Products*); stock below it is flagged **Low/Out** with a recommended **To restock** quantity. Stock is added by **Distribution (Deliver)** and reduced by **Order (Confirm)** and **Daily Sales**. Each row shows the **nearest expiry** (oldest stock consumed first); open *Inventory → Expiry Tracker* for expiring/expired stock layers and cut batches.
11. **Stock adjustments, counts & restock requests** — *Inventory → Stock Adjustments* records wastage/spoilage/damage/count corrections (updates stock immediately). *Inventory → Stock Count* lets you enter physical counts for a shop; differences post automatically as count adjustments. On *Stock Levels*, a manager can **Request restock** for a low item; the request appears in *Inventory → Restock Requests*, where admin/plant can **Create distribution** and then mark it delivered — the request becomes **Received** automatically.
12. **Shop performance & targets** — open *Reports → Shop Performance* to compare shops over a date range: total kg sold, total sales (₹), average ₹/kg, wastage, a per-shop P&L summary (net after wastage, stock value, low items), monthly targets vs actual, top customers and a per-product breakdown. Download *Export CSV* or the multi-sheet *Excel report*. Set monthly targets in *Sales → Sales Targets*. Admins see all shops; managers see only their own.
13. **Shop managers** — an admin opens *Administration → Users*, creates a user, picks the **Shop Manager** role and the **Assigned shop**. A shop can have multiple managers; each login only sees that shop's data.
14. **Trace** — open *Traceability → Trace*, enter any code (e.g. `LOT…`, `CUT…`, `MFG…`, order number, SKU) to see the full journey: own plant → animal lot → cutting → manufacturing → distribution → sales.
15. **Labels** — use the *Label* action on an animal lot / cut / manufacturing record to print a QR label; the label shows the item, and for cut/manufacturing batches its **expiry date** (an animal lot is live animals — species + count, no expiry).
16. **Recall** — create a **Recall** for an animal lot to flag it (animal lot state becomes *Recalled* automatically).

---

## Production notes

- **HTTPS:** put a reverse proxy (e.g. Caddy, Traefik, or your existing nginx) in
  front and set `APP_URL` to the public `https://…` URL.
- **Backups:** back up the `db_data` volume (`docker run --rm -v english-meat-shop_db_data:/data -v "$PWD":/backup alpine tar czf /backup/db.tgz -C /data .`), or use `pg_dump`.
- **Scheduled tasks:** run automatically in the `scheduler` service (`php artisan schedule:work`):
  - **01:00 daily** — `meatlife:check-expiry` (expiry sweep)
  - **08:00 daily** — `meatlife:low-stock-digest` (low stock + expiring stock email & notification to admin / plant managers)
  - **07:30 every Monday** — `meatlife:weekly-expiry-alert` (weekly expiry email + in-panel alert to each shop manager)
  Run any of them manually, e.g. `docker compose exec app php artisan meatlife:weekly-expiry-alert`.
- **Security:** never commit `.env` (it holds `APP_KEY` and DB/administrator passwords — it is git-ignored). Change the default admin password after first login, use a strong `DB_PASSWORD`, and only enable `SEED_DEMO=true` on demo/staging environments (demo credentials below are not for production). Because the licence is proprietary, keep the hosting repository **private** if the source should remain confidential.
- **Queue:** the app runs with `QUEUE_CONNECTION=sync`, so in-panel notifications are written immediately and no worker is required. If you later add queued jobs, switch to `database` and add a `php artisan queue:work` service.
- **Email alerts:** restock requests and the daily low-stock digest are emailed to admin/plant managers as well as shown in the panel. By default `MAIL_MAILER=log` (emails are written to the container log). To send real email, set `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_ENCRYPTION`, `MAIL_USERNAME`, `MAIL_PASSWORD` and `MAIL_FROM_ADDRESS` in `.env`, then `./deploy.sh`.
- **Updating:** `git pull` then `./deploy.sh` (migrations run automatically).

---

## Development / testing (optional)

The production image excludes Composer dev dependencies (PHPUnit). To run the test
suite locally, use PHP 8.2+ with the required extensions (`pdo_pgsql`, `intl`,
`zip`, `gd`) and Composer:

```bash
composer install      # includes phpunit (require-dev)
php artisan test
```

Alternatively, run the full stack with `./deploy.sh` (or `docker compose up -d --build`)
and test against `http://localhost:8080`.

### Admin theme

Admin styling lives in `resources/css/filament/admin/theme.css`. It imports Filament's
Tailwind theme and is compiled to `public/css/filament/admin/theme.css`; the compiled
file is committed, so production does not need Node.js. After changing the source or
any Blade/PHP markup that introduces Tailwind utility classes, rebuild it:

```bash
npm install
npm run build:theme
```

Do not add new page-level `<style>` blocks or theme includes in Blade views. The one
compiled stylesheet is registered for the admin panel and loaded on every page,
including SPA visits, with responsive card-table behavior at 900px and below.

## License

**Proprietary — © 2026 Anudeep Patil. All rights reserved.** This application was
built for **English Meat Shop** and is licensed to them for internal business use
under [`LICENSE.md`](LICENSE.md). It is **not** open source; no rights are granted
to third parties. Third-party open-source components and their licences are listed
in [`THIRD_PARTY_NOTICES.md`](THIRD_PARTY_NOTICES.md).

## Author

**Anudeep Patil** — [github.com/Anudeep28](https://github.com/Anudeep28)
