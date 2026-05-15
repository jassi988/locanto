# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Deep Escorts** — a Locanto-style classified ad platform built with Laravel 12. Users post ads with images, personal info, location, and services. Admins moderate (approve/reject/promote/renew/expire). The app is branded "Deep Escorts" with an orange (#f05a00) theme and a panda mascot.

## Commands

```bash
# Serve locally
php artisan serve

# Run migrations
php artisan migrate

# Fresh migrate + seed
php artisan migrate:fresh --seed

# Vite dev server (frontend assets)
npm run dev

# Build frontend for production
npm run build

# Run tests
php artisan test
vendor/bin/phpunit --filter=TestName   # single test

# Expire ads (scheduled command)
php artisan ads:expire

# Clear caches
php artisan config:clear && php artisan cache:clear && php artisan view:clear

# Laravel Pint (code style)
vendor/bin/pint
vendor/bin/pint --test   # check only, no changes
```

## Architecture

### Authentication Flow
Registration and login accept **either email or phone** in the same `email` field. The controllers detect which via regex (`/^\+?\d[\d\s\-]{7,14}\d$/`). For phone users, the value is stored in the `phone` column; for email users, in `email`. Both columns are nullable and unique. Google OAuth via Socialite is functional. Facebook OAuth has a UI button but no backend.

An `OtpService` and `OtpMail` exist for email OTP verification but are **not yet wired** into the registration flow (see TODO in `RegisterController::submit`).

### Ad Lifecycle & Status Machine
Ads follow this status flow:
```
draft → (publish) → pending (if require_approval) → active → paused ↔ active
                  → active  (if !require_approval)     ↓
                                                     expired
active → promoted (admin action)
pending → rejected (admin action, stores rejection_reason)
any active state → expired (via ads:expire command or admin force-expire)
```

The `Ad::publish()` method checks `AdSetting::require_approval` to decide whether to go to `pending` or `active`, sets `published_at` and `expires_at` (default 42 days), and generates a slug.

### AdSetting Singleton Pattern
`AdSetting` uses a singleton-row pattern: `AdSetting::get()` calls `firstOrCreate(['id' => 1], defaults)`. This is used throughout controllers to retrieve global config (default_active_days, min/max images, max_ads_per_user, promotion_days, promotion_price, require_approval). Always use `AdSetting::get()`, never `AdSetting::first()`.

### Location Hierarchy
Three-tier cascading: **State → District → City**. The ad creation form loads all states with nested districts/cities via eager loading, passes them as JSON to the frontend, and uses Tom Select dropdowns that cascade. Users can create new cities on-the-fly via a modal — the controller's `resolveCity()` method handles `city_id` values starting with `new_` by creating the city record.

### Services Architecture
Services are organized as **ServiceCategory → Service** (many-to-many with Ads via `ad_services` pivot). The create form renders services as toggleable pill buttons grouped by category, with a search filter. Selected service IDs are synced via hidden inputs on form submit.

### Image Upload
Images are stored in `storage/app/public/ads/original/` with 300×300 thumbnails in `ads/thumbs/`. The first image is automatically set as cover (`is_cover = true`). The frontend uses a custom JS image grid with DataTransfer API to attach files on submit. Intervention Image v4 handles thumbnail generation. Image cleanup (Storage::delete) runs on ad update/delete.

### Form Requests
`StoreAdRequest` validates all fields including dynamic min/max image counts from AdSetting. `UpdateAdRequest` extends it, making images optional and adding `existing_images[]` for retained image IDs.

### Controller Organization
- `App\Http\Controllers\Auth\*` — Register, Login, Logout, Google OAuth
- `App\Http\Controllers\Ad\AdController` — User CRUD, pause/resume, public show, contact tracking
- `App\Http\Controllers\Admin\AdAdminController` — Admin moderation, settings, admin ad creation
- Three empty stubs exist: `AdImageController`, `AdReportController`, `AdServiceController`

### Route Structure
Routes are in `routes/web.php` only (no API routes). Admin routes use prefix `admin` and name prefix `admin.`. Static admin routes (`/ads`, `/ads/create`, `/ads/settings`) are defined **before** dynamic `{ad}` routes to avoid wildcard conflicts.

### Frontend Conventions
Views use **vanilla CSS in `@push('styles')`** blocks — no Tailwind classes despite Tailwind being installed. The base layout (`layouts/app.blade.php`) defines CSS variables and shared component styles (`.inp`, `.btn-orange`, `.social-btn`, `.divider`, etc.). JavaScript is inline in `@push('scripts')` blocks.

## Known Issues (as of April 2025)

1. **Admin routes have no role check** — `AdAdminController` constructor middleware is commented out. Any authenticated user can access `/admin/*` routes.
2. **`approved_by` column is NOT nullable** in the ads migration, but new ads don't set this field, causing insert failures.
3. **`ads/edit.blade.php` is empty** — the edit form has no content.
4. **ExpireAdsJob is an empty stub** — the expire logic is only in the Artisan command `ExpireAds`, and the scheduler is not configured.
5. **Report submission route missing** — `show.blade.php` posts to `{ad}/report` but this route doesn't exist.
6. **No database seeders** — States, districts, cities, and service categories must be manually populated.
7. **Custom middleware stubs are pass-through** — `AuthenticateUser` and `RedirectIfAuthenticated` do nothing.
