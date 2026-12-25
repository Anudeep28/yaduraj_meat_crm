# Research & Reference Projects — Meat Lifecycle / Traceability

Goal: find existing open-source projects we can *learn from* (and, where the
license permits, reuse code from) to build a meat lifecycle/traceability app for
a single client, deployed via Docker on Ubuntu with PostgreSQL.

## License-safe summary (TL;DR)

| Repo | Stack | License | Can we reuse code? | Value to us |
| --- | --- | --- | --- | --- |
| [Mansy-s-Productions/Meat-Traceability-System](https://github.com/Mansy-s-Productions/Meat-Traceability-System) | Laravel + Filament 4 | MIT (stated in README; no `LICENSE` file present) | **Yes** (preserve MIT attribution) | **Best structural reference** — same domain flow, clean module list |
| [zenvosoft/meat-processing-traceability-app](https://github.com/zenvosoft/meat-processing-traceability-app) | Go (stdlib web) | **None** | **No — do not copy** | Best *domain model* reference (learn, don't copy) |
| [ShuaibSahib2017/meatorderpro-showcase](https://github.com/ShuaibSahib2017/meatorderpro-showcase) | Docs only (no code) | **None** | N/A (no code) | Feature/UX inspiration, AWS ops narrative |
| [josequispe8bit-ctrl/MATADERO-AURORAR-DEL-SUR](https://github.com/josequispe8bit-ctrl/MATADERO-AURORAR-DEL-SUR) | TypeScript full-stack | MIT (stated; no `LICENSE` file) | Probably (confirm) | Full meat-plant management (clients, slaughter, payments, stock) |
| [NickCh11/Traceability-Blockchain](https://github.com/NickCh11/Traceability-Blockchain) | Python | — | Verify | Blockchain traceability (only if client wants it) |
| [CasperLoft/dsy1-chopshop](https://github.com/CasperLoft/dsy1-chopshop) | Go + Postgres + RabbitMQ + gRPC | — | Verify | Slaughterhouse event flow + recall queries |
| [Esodi/meattrace_backend](https://github.com/Esodi/meattrace_backend) | Django REST | — | Verify | Simple REST API for meat trace |

## 1. Mansy-s-Productions / Meat-Traceability-System (Laravel + Filament 4)

**Best code reference.** MIT-licensed per its README, and its lifecycle matches
the client's need exactly:

> Import → Cutting → Manufacturing → Distribution (to shops) → Sale

- **Modules / models:** `Batch` (import), `CutBatch` (slices/minced/cubes),
  `ManufacturingBatch` (burger/sausage/kofta), `Distribution` (deliveries to
  stores with vehicle tracking), `Sale` (final sale), `Store`, `Supplier`,
  `BatchLog` (audit trail).
- **Filament Resources** with trace pages, relation managers, and dashboard
  widgets (`BatchStatusChart`, `RecentActivity`, `TraceabilityOverview`).
- **Requirements:** PHP 8.2+, Composer, MySQL/PostgreSQL/SQLite, Node.
- **License note:** README says MIT, but the repo has no `LICENSE` file and the
  GitHub API reports `license: null`. Before copying code, obtain the author's
  confirmation or add the MIT notice in good faith — and keep the MIT
  attribution in our source `NOTICE` file. For *learning* architecture, this is
  safe regardless.

## 2. zenvosoft / meat-processing-traceability-app (Go)

**Best domain-model reference — but has NO license, so do not copy code.**

- Clean domain-driven Go layout: `internal/domain` (intake, lots, slaughter,
  runs, shipping, trace, barcode, master data, reports), `handlers`,
  `platform` (auth, audit, store, web), plus server-rendered HTML templates.
- Covers: ear tags, intake, lots, slaughter, carcass release, cutting runs,
  labels with origin, shipments, and full forward/backward trace.
- **Legal:** no `LICENSE` file, `license: null`. Default = "all rights
  reserved". We may *read* it to understand the domain model, terminology, and
  trace flow, but must not copy its code into our proprietary app.

## 3. ShuaibSahib2017 / meatorderpro-showcase

- Contains **only a `README.md`** (7.7 KB) — a portfolio write-up of an
  AWS-based "MeatOrderPro" system (processing, ordering, production, delivery,
  support; WooCommerce integration).
- **No code, no license.** Useful only as feature/UX inspiration and for
  understanding the business workflow (orders → production → delivery).

## 4. Other useful references (from web search)

- **MATADERO-AURORAR-DEL-SUR** — TypeScript full-stack meat-plant management:
  clients, daily slaughter records, payment collections, inventory, charts,
  exportable reports. README says MIT.
- **dsy1-chopshop** — slaughterhouse simulation with per-station PostgreSQL,
  RabbitMQ events, and a gRPC `TraceabilityService` for recall queries. Good
  inspiration for recall/trace architecture and event sourcing.
- **meattrace_backend** (Esodi) — minimal Django REST API for meat trace.

## Licensing implications for a proprietary client deployment

1. Our app will be licensed to the client under a **proprietary license**
   (`LICENSE.md`). That means we must keep our own source proprietary.
2. We may **only** copy third-party code that is **permissively licensed**
   (MIT / BSD / Apache-2.0), and we must **preserve attribution** in a
   `NOTICE` / `THIRD_PARTY_NOTICES` file.
3. We must **not** copy code from repos with **no license** (zenvosoft,
   meatorderpro) — "no license" means default all-rights-reserved.
4. We must **not** copy from **copyleft** (GPL/AGPL/LGPL, CC-BY-SA) repos, as
   that could force us to open-source our proprietary app.
5. Frameworks/libraries we pull in via Composer/npm/PyPI (Laravel, Filament,
   PostgreSQL driver, etc.) are fine as long as their licenses are permissive
   or have a commercial-friendly exception. We will generate a full
   dependency license report at build time.

## Recommended reference strategy

- **Architecture/domain model:** study `zenvosoft/meat-processing-traceability-app`
  (read only) — it has the cleanest lifecycle vocabulary (intake → lot →
  slaughter → cutting run → shipment → trace).
- **Feature/UI structure:** study `Mansy-s-Productions/Meat-Traceability-System`
  (MIT) — reuse its module breakdown and Filament resource patterns.
- **Build our own code** in the chosen stack (see plan), reusing only
  MIT/Apache/BSD components with attribution.
