# TripPlanner — Backend (Phase 1 REST API)

Laravel + Sanctum REST API implementing the full Phase 1 specification from
`TP_Actual_SERVER_MODULE_LKS_JABAR_2026.pdf` (LKS Tingkat Provinsi Jawa Barat 2026 —
Server Side Module).

## Tech Stack

- PHP 8.2+, Laravel 11
- Laravel Sanctum (token authentication)
- MySQL / MariaDB
- PHPUnit (Feature tests)

## Setup

```bash
# 1. Install dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Edit .env with your database credentials
#    DB_DATABASE=tripplanner
#    DB_USERNAME=root
#    DB_PASSWORD=

# 4. Run migrations
php artisan migrate

# 5. Seed demo data (mandatory: 6 block templates required by the spec;
#    optional: 3 demo users + 3 demo itineraries with filled-in blocks)
php artisan db:seed

# 6. Link the public storage disk (serves seeded sample images)
php artisan storage:link

# 7. Serve the API
php artisan serve
# API available at http://localhost:8000/api
```

## Demo accounts (after `db:seed`)

| Email                     | Password   |
|----------------------------|-----------|
| john.doe@gmail.com        | password  |
| richard.roe@gmail.com     | password  |
| jane.poe@gmail.com        | password  |

Each demo user owns one fully filled-in itinerary (Japan Summer Trip, Bali
Summer Escape, Paris Winter Getaway) composed of all 6 block templates, so
`GET /api/itineraries/{slug}` can be tested immediately after seeding.

## Running tests

```bash
php artisan test
```

Covers: registration/login/logout, itinerary CRUD + ownership authorization,
template listing, and full block lifecycle (add / update fields / reorder /
remove), including cross-itinerary and cross-template guard rails.

## API Documentation

All endpoints, request/response shapes, and status codes match the PDF
specification exactly. A Postman collection is included in
`SERVER MODULE MEDIA/postman-collection/` for manual verification.

Base URL: `/api`

| Section | Method | Endpoint |
|---|---|---|
| Auth | POST | `/register` |
| Auth | POST | `/login` |
| Auth | POST | `/logout` *(auth)* |
| Itinerary | GET | `/itineraries` *(auth)* |
| Itinerary | POST | `/itineraries` *(auth)* |
| Itinerary | GET | `/itineraries/{slug}` *(auth)* |
| Itinerary | PUT | `/itineraries/{slug}` *(auth)* |
| Itinerary | DELETE | `/itineraries/{slug}` *(auth)* |
| Template | GET | `/templates` *(auth)* |
| Template | GET | `/templates/{slug}` *(auth)* |
| Block | POST | `/itineraries/{slug}/blocks` *(auth)* |
| Block | PUT | `/itineraries/{slug}/blocks/{blockId}/fields` *(auth)* |
| Block | PUT | `/itineraries/{slug}/blocks/reorder` *(auth)* |
| Block | DELETE | `/itineraries/{slug}/blocks/{blockId}` *(auth)* |

## Design notes / assumptions

- **`template_fields.name` doubles as the slug.** The ER diagram (PDF p.25)
  and the provided `db-dump.sql` define `template_fields` with only `id`,
  `name`, `type`, `template_id` — no separate `slug` column — yet every
  documented JSON response shows fields with both a human-readable `name`
  (e.g. "Destination") and a machine `slug` (e.g. "destination"). The two
  source-of-truth references (ER diagram + dump) were treated as
  authoritative for the schema; the field's raw key (e.g. `cover_image`) is
  stored in the `name` column and a human label is derived on the fly
  (`TemplateField::getLabelAttribute()`), exposed as `name` in API
  responses, while the raw key is exposed as `slug`.
- **Block field listings always include every field of the block's
  template**, even if no value has been saved yet (`value: null`), matching
  the documented `D1a` response.
- **Adding a block shifts existing blocks at/after the requested position**
  down by one, and **removing a block renumbers the remaining blocks**
  contiguously — keeping `position` gap-free without changing the documented
  request/response contract.
- **Reordering blocks (D3)** requires the submitted `blocks` array to be
  exactly the full, existing set of block ids for that itinerary (no
  partial reorders, no foreign block ids) — validated as `422 Invalid field`
  since the spec defines no other status code for that case.
- **`/api/images/{folder}/{file}`** is a small, undocumented convenience
  route (outside the Phase 1 contract) that serves the bundled sample
  images so seeded image field values resolve to real files for manual
  testing — it mirrors the URL convention already used in the reference
  `db-dump.sql`.
