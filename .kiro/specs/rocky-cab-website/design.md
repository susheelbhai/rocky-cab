# Design Document

## Overview

This design delivers the Rocky Cab public website on the existing Laravel application. It adds one new feature, `cab`, for the data that no existing feature models (cities, routes, vehicles, fare estimates, booking enquiries). Everything else reuses existing features: Webpages (home, about, contact, FAQ, legal, testimonials, gallery, hero slider), Service (cab service types), Blog (travel guides) and Dashboard `Setting` (business settings).

Project facts that shaped the design (inspected):

- All wiring is done on the project's own files: `config/features.php`, `.env.example`, `routes/web.php`, the guest-menu aggregators in `resources/data/{js,php}/`, `scripts/generate-version-switcher.js` and the `A_TestingDatabaseSeeder` / `A_ProductionDatabaseSeeder` classes.
- `config/features.php` enables common, webpages, auth, dashboard, blog, service, pricing. The design adds `cab` and turns `pricing` off.
- `Setting` (`app/Models/Dashboard/Setting.php`) already holds app name, phones, WhatsApp, email, address, social links and `google_map`. It is already shared to every page by `ShareDataMiddleware`.
- `HomePageController` builds home data with private `build*` methods and renders `webpages/user/home/index`. `PageController` already provides about, contact (with `contactSubmit` dispatching `ContactFormSubmitted`), privacy, terms and refund.
- Neither `ExportMailJob` nor `ExportQueueController` exists in the project, only `app/Exports/Webpages/Admin`.
- `SitemapController` is a core file that lists named routes and model URLs.

Design decisions and rationale:

| Decision | Rationale |
|---|---|
| New `cab` feature with five models | No existing feature models routes, vehicles or ride enquiries. One owning feature keeps feature isolation simple. |
| Reuse `Setting` for Business_Settings and add one `working_hours` column to its create migration | The model, admin screen and shared prop already exist. Adding a second settings store would duplicate them. Migrations are edited in place per database conventions. |
| `cab_cities` table; routes and enquiries reference city ids | Pickup and drop city are a growable list, so the form uses `select-source` with a search endpoint. A table with an auto-increment id avoids the union query that would have no sortable id. |
| Money stored as unsigned integer rupees; formatted by a backend `RupeeFormatter` | The frontend never formats. Integers avoid float drift. |
| Set `FEATURE_PRICING=false` to hide pricing | The feature gate already removes its routes, menu items and sitemap entries. It is reversible and needs no code deletion. |
| Cab home sections live in the cab feature and reach the Webpages home page through a "home extension" registry | A Webpages file may not import cab components. A glob-based registry (`import.meta.glob`) resolves cab sections at build time and yields nothing when the cab files are absent. |
| CTA_Bar is a theme component (`theme.cta_bar`), not a cab file | It needs only `Setting`, which is shared. It must show on every public page including non-cab ones. |
| Booking enquiry export is a direct GET download | The queued export infrastructure does not exist in this project. This deviates from requirement 8.5 and is raised as an open question. |

## Architecture

```mermaid
flowchart LR
    V[Visitor] --> W[Web routes routes/cab/user.php]
    V --> A[API routes routes/cab/user_api.php]
    W --> UC[Cab User controllers]
    A --> UC
    UC --> SV[Services: RouteSearch, FareTable, CabOptions, HomeCabData]
    SV --> M[(Models: CabCity, CabRoute, Vehicle, FareEstimate, BookingEnquiry)]
    UC -->|render| R{render_type}
    R -->|inertia| TSX[React pages v1]
    R -->|blade| BL[Blade views v1]
    R -->|json| JS[JSON]
    BC[BookingEnquiryController@store] -->|event| EV[BookingEnquirySubmitted]
    EV --> LS[SendBookingEnquirySubmittedNotification]
    LS --> N[BookingEnquirySubmittedNotificationForAdmin queued: database, broadcast, mail]
    ST[Staff] --> AD[Admin controllers routes/cab/admin.php]
    AD --> M
    HP[Webpages HomePageController] -->|config guard + app string| HC[HomeCabData]
    HP --> EXT[home extension registry]
    EXT --> TSX
```

Layering follows the project: thin controllers using `$this->render()`, `$this->respond()`, `$this->paginateOrRender()` and `$this->seo()`; services for query and shaping logic; form requests for validation; event, listener and queued notification for staff alerts.

### Folder layout (project-side files)

```
app/Models/Cab/{CabCity,CabRoute,Vehicle,FareEstimate,BookingEnquiry}.php
app/Enums/Cab/{TripType,VehicleCategory,EnquiryStatus}.php
app/Http/Controllers/Cab/User/{CabRouteController,VehicleController,FareController,BookingEnquiryController,AsyncSearchController}.php
app/Http/Controllers/Cab/Admin/{CabCityController,CabRouteController,VehicleController,FareEstimateController,BookingEnquiryController}.php
app/Http/Requests/Cab/{BookingEnquiryRequest,CabCityRequest,CabRouteRequest,VehicleRequest,FareEstimateRequest,EnquiryStatusRequest}.php
app/Services/Cab/{RouteSearch,FareTable,RupeeFormatter,PhoneNormalizer,SlugBuilder,CityOptions,VehicleOptions,HomeCabData,CabSitemapUrls,CabWhatsAppMessage}.php
app/Events/Cab/BookingEnquirySubmitted.php
app/Listeners/Cab/SendBookingEnquirySubmittedNotification.php
app/Notifications/Cab/BookingEnquirySubmittedNotificationForAdmin.php
app/Exports/Cab/Admin/BookingEnquiriesExport.php
routes/cab/{user,user_api,admin,admin_api}.php
database/migrations/Cab/*  database/factories/Cab/*
database/seeders/{Testing,Production}/Cab/*
resources/js/pages/cab/{user,admin}/...      resources/views/features/cab/{user,admin}/...
resources/data/{js,php}/menu/cab/{admin,user}.*
tests/Feature/Cab/{Admin,User}/*  tests/Browser/Cab/{Admin,User}SmokeTest.php  tests/Api/Cab/{Admin,User}SmokeTest.php
```

Cab files import only from their own feature, framework classes and shared infrastructure. Optional-feature access from core files uses `config('features.cab', false)` plus `app('App\\Services\\Cab\\...')`.

### Version-switcher units

Every new page and section is a `v1` Blade file plus a `v1` TSX file behind a switcher. `index.tsx` files are generated by `scripts/generate-version-switcher.js`; Blade switchers read `config('versionSwitcher...', 'v1')`.

New config keys in `config/versionSwitcher.php`:

```php
'theme' => [ /* existing */ 'cta_bar' => 'version1' ],
'pages' => [ /* existing */ 'fares' => 'v1' ],
'cab_home' => [          // sections injected into the home page
    'booking' => 'v1',
    'popular_routes' => 'v1',
    'fleet' => 'v1',
    'trust' => 'v1',
],
'cab_routes' => [ 'hero' => 'v1', 'layout' => 'v1', 'card' => 'v1' ],
'cab_route_detail' => [ 'layout' => 'v1', 'fares' => 'v1', 'booking' => 'v1' ],
'cab_fleet' => [ 'hero' => 'v1', 'layout' => 'v1', 'card' => 'v1' ],
'cab_fleet_detail' => [ 'layout' => 'v1', 'gallery' => 'v1', 'booking' => 'v1' ],
'pagination' => [
    'user'  => [ /* existing */ 'cab_routes' => 'load_more', 'cab_fleet' => 'classic' ],
    'admin' => [ /* existing */ 'cab_routes' => 'classic', 'cab_vehicles' => 'classic', 'cab_enquiries' => 'classic' ],
],
```

Generator registration in the project's `scripts/generate-version-switcher.js` (`GROUP_PATHS`): `cab_home` base `resources/js/pages/cab/user/home`; `cab_routes` base `resources/js/pages/cab/user/routes/index`; `cab_route_detail` base `resources/js/pages/cab/user/routes/detail`; `cab_fleet` and `cab_fleet_detail` likewise; `pages.fares` custom `resources/js/pages/cab/user/fares`; `theme.cta_bar` follows the theme layout (`themes/guest_default/app/cta-bar`). Blade twins sit under `resources/views/features/cab/user/...` and `resources/views/themes/guest_default/app/cta-bar/`.

Existing `about`, `contact`, `service`, `blog` and `faq` selections stay unchanged (requirements 6.3, 10.3). `contact.map` changes from `''` to `'v1'` so the map section renders when a location exists (requirement 11.4). The Blade map include is already guarded by data, and the TSX section returns null without a location.

### Home page composition

The Webpages home page stays the compositor. A cab-agnostic extension mechanism avoids cross-feature imports.

- Backend: `HomePageController::buildHomeData()` gains one guarded block.

```php
$cab = [];
$extensionSections = [];
if (config('features.cab', false)) {
    $payload = app('App\\Services\\Cab\\HomeCabData')->build();
    $cab = $payload['data'];
    $extensionSections = $payload['sections']; // ordered keys, e.g. ['cab.booking','cab.popular_routes','cab.fleet','cab.trust']
}
```

  `HomeCabData::build()` returns only sections that have content (requirement 2.5); the booking section is always present.
- TSX: `resources/js/lib/home-extensions.ts` (shared infrastructure) builds a map with `import.meta.glob('../pages/*/user/home/*/index.tsx')` and exposes `resolveHomeExtension(key)`. The key `cab.popular_routes` resolves to `pages/cab/user/home/popular_routes/index.tsx`. The home page renders resolved components in the `extensionSections` order after the hero. With no cab pages present the glob is empty and nothing renders.
- Blade: the home `index.blade.php` loops `$extensionSections` and renders `@includeIf('features.cab.user.home.'.Str::after($key, 'cab.').'.index')` guarded by `config('features.cab')`. These are view-name strings, not class imports.

Hero uses the existing `HeroSlider` model; stats, why-us, testimonials and FAQ highlights use existing home sections fed by Webpages data and seeded Rocky Cab content. The "FAQ highlights" and "contact call-to-action" use existing sections' controller data.

## Components and Interfaces

### Routing

All four files are self-contained with their own middleware group. Web and API routes stay in parity (same path, controller action and name suffix).

`routes/cab/user.php` (middleware `web`, `HandleInertiaRequests`):

| Method and path | Name | Action |
|---|---|---|
| GET `/routes` | `cab.routes.index` | `CabRouteController@index` (search `?q=`, pagination) |
| GET `/routes/{slug}` | `cab.routes.show` | `CabRouteController@show` |
| GET `/fleet` | `cab.fleet.index` | `VehicleController@index` (`?category=`) |
| GET `/fleet/{slug}` | `cab.fleet.show` | `VehicleController@show` |
| GET `/fares` | `cab.fares` | `FareController@index` |
| POST `/booking-enquiry` | `cab.booking.store` | `BookingEnquiryController@store`, middleware `throttle:booking-enquiry` |
| GET `/async-search/cities` | `cab.async-search.cities` | `AsyncSearchController@cities` |
| GET `/async-search/vehicles` | `cab.async-search.vehicles` | `AsyncSearchController@vehicles` |

`routes/cab/user_api.php` mirrors these under `api/v1/user/...` with `api.` names. Both API files are self-contained: each wraps its routes in its own middleware group, and `routes/api.php` is not touched.

```php
Route::middleware([ApiExceptionHandler::class, SetApiRenderType::class])->prefix('api/v1')->group(function () {
    Route::prefix('user')->name('api.')->group(function () {
        // mirrored cab routes, e.g. Route::get('/routes', [CabRouteController::class, 'index'])->name('cab.routes.index');
    });
});
```

`routes/cab/admin_api.php` uses the same outer group, with `prefix('admin/cab')` and the `api.admin.cab.` name prefix, and adds `auth:sanctum` on the inner group. `routes/cab/admin.php` (guard `auth:admin`, prefix `admin/cab`, name `admin.cab.`):

| Resource | Routes |
|---|---|
| cities | resource `cities` (index, create, store, edit, update, destroy), POST `cities/reorder` |
| routes | resource `routes` (full), POST `routes/reorder`, PUT `routes/{id}/fares` (`FareEstimateController@sync`) |
| vehicles | resource `vehicles` (full), POST `vehicles/reorder` |
| enquiries | index, show, PATCH `enquiries/{id}/status`, DELETE `enquiries/{id}`, GET `enquiries/export` |

Reorder routes are declared after the resource routes. `routes/cab/admin_api.php` mirrors admin. `routes/web.php` requires `routes/cab/user.php` and `routes/cab/admin.php` inside the `ShareDataMiddleware` group. It requires `routes/cab/user_api.php` and `routes/cab/admin_api.php` on a separate line after that group, outside `ShareDataMiddleware`, because the API files carry their own middleware. In `routes/webpages/user.php` the existing `/` route is untouched.

### Controllers and services

Controllers return `RedirectResponse|JsonResponse` from every action calling `respond()`. All lists use `latest('id')` or `orderBy('sort_order')->latest('id')`; there is no sort on `created_at`.

- `CabRouteController@index(Request)`: `RouteSearch::query($q)` ordered `sort_order`, then id descending; paginated with `withQueryString()`; renders through `paginateOrRender('cab/user/routes/index', compact('data','filters','paginationType','sections'))`. Empty result passes `emptyState` link data (requirement 4.5).
- `CabRouteController@show(string $slug)`: `CabRoute::whereIsActive(1)->whereSlug($slug)->firstOrFail()`; builds `fareRows` through `FareTable::forRoute()`, `relatedRoutes` (same pickup city, excluding itself, limit 4), `bookingSource` data with the route preselected, and `whatsappMessage` through `CabWhatsAppMessage`.
- `VehicleController@index/show`: category filter validated against `VehicleCategory`; detail passes `gallery`, `specs`, `inclusions`, `exclusions`, preselected vehicle and `whatsappMessage`.
- `FareController@index`: `FareTable::perKmRates()` and `FareTable::featuredRouteFares()` plus the disclaimer string from `config('app.fare_disclaimer')`.
- `BookingEnquiryController@store(BookingEnquiryRequest)`: normalises phone, saves, dispatches `BookingEnquirySubmitted`, returns `respond('back', 'Thank you! We will contact you shortly.')`.
- `AsyncSearchController@cities/vehicles(Request)`: returns `{ results: [{ id, label }] }`, escaped LIKE, limit 30, ordered by `id`.
- Admin controllers follow the index, form and show conventions; deletes go through the confirmed `Button` component; `reorder` follows reorder conventions; `FareEstimateController@sync` validates `fares.*.vehicle_id` and `fares.*.amount` and upserts by `(cab_route_id, vehicle_id)`.
- `BookingEnquiryController@export` (admin) streams `BookingEnquiriesExport` (`FromGenerator`, `WithHeadings`, `WithMapping`) over `cursor()` filtered with `whereDate('created_at', ...)`. This is a GET download.

Service interfaces:

```php
final class RupeeFormatter { public static function format(int $amount): string; }        // 125000 => "₹1,25,000"
final class PhoneNormalizer { public static function normalize(string $input): ?string; } // "+91 98765 43210" => "9876543210"; null if invalid
final class SlugBuilder { public static function forRoute(string $pickup, string $drop, callable $exists): string; } // unique slug
final class RouteSearch { public function query(?string $term): Builder; }               // active routes whose pickup or drop city name contains term
final class FareTable {
    public function forRoute(CabRoute $route): array;   // [{vehicle, amount_formatted, disclaimer}]
    public function perKmRates(): array;
    public function featuredRouteFares(): array;
}
final class CityOptions { public function selectSource(string $value = '', ?array $selectedOption = null): array; }
final class VehicleOptions { /* same shape */ }
final class CabWhatsAppMessage { public function make(?string $subject): string; }
final class HomeCabData { public function build(): array; }          // ['data' => [...], 'sections' => [...]]
final class CabSitemapUrls { public function urls(): iterable; }     // active routes and vehicles
```

`RouteSearch` escapes `%`, `_` and `\` in the term before `LIKE`, so a literal `%` matches only a literal `%`.

### Form and validation

`BookingEnquiryRequest` rules:

```php
'name' => ['required', 'string', 'max:100'],
'phone' => ['required', 'regex:/^(\+91)?[6-9][0-9]{9}$/'],
'pickup_city_id' => ['required', 'integer', 'exists:cab_cities,id'],
'drop_city_id' => ['required', 'integer', 'different:pickup_city_id', 'exists:cab_cities,id'],
'travel_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
'travel_time' => ['required', 'date_format:H:i'],
'trip_type' => ['required', Rule::enum(TripType::class)],
'vehicle_id' => ['nullable', 'integer', 'exists:cab_vehicles,id'],
'cab_route_id' => ['nullable', 'integer', 'exists:cab_routes,id'],
'message' => ['nullable', 'string', 'max:1000'],
```

`prepareForValidation()` strips spaces and hyphens from `phone`. Phone numbers must start with 6 to 9, the valid Indian mobile range; this narrows requirement 3.5 and is raised as an open question. Admin requests use `hasFile()` guards for images (`image|mimes:jpeg,png,webp|max:5120`) and `exists` checks for ids.

Public form (TSX `useFormHandler` + `FormContainer` + `InputDiv`; Blade `x-form.type.standard` + `x-form.element.input1`):

| Field | Input type | Options source |
|---|---|---|
| name | `text` | none |
| phone | `tel` | none |
| pickup and drop city | `select-source` | `CityOptions::selectSource()` prop, search route `cab.async-search.cities` |
| travel_date | `date-picker` | none |
| travel_time | `time-picker` | none |
| trip_type | `select` (fixed enum set, five values) | `tripTypeOptions` prop from the controller |
| vehicle | `select-source` | `VehicleOptions::selectSource()` prop, search route `cab.async-search.vehicles` |
| message | `textarea` | none |

The form is one component, `resources/js/pages/cab/user/booking/BookingForm.tsx`, with the Blade twin `features/cab/user/booking/form.blade.php`. Route and vehicle detail pages pass `defaults` (preselected route, cities, vehicle) in the props. Recaptcha is not added; the throttle covers abuse.

Rate limiter in `AppServiceProvider::boot()`:

```php
RateLimiter::for('booking-enquiry', fn (Request $r) => Limit::perMinute(5)->by($r->ip())
    ->response(fn () => back()->withErrors(['throttle' => 'Too many requests. Please try again in a minute.']) /* JSON 429 for api */));
```

The response callback returns JSON with status 429 when the request expects JSON, so the message in requirement 8.7 reaches both modes.

### Notifications

Event `BookingEnquirySubmitted($enquiry)` → listener `SendBookingEnquirySubmittedNotification` notifies `Admin::first()` with `BookingEnquirySubmittedNotificationForAdmin` (implements `ShouldQueue`; `via()` always includes `database` and `broadcast`, and `mail` only when `config('mail.send_mail') == 1` and the notifiable has an email). The listener and event are registered with the existing listener discovery used for `ContactFormSubmitted`. The contact form already notifies through `ContactFormSubmitted`, which satisfies requirement 11.5; the Rocky Cab content only needs seeded data.

### Frontend structure

```
resources/js/pages/cab/user/
  home/{booking,popular_routes,fleet,trust}/{index.tsx,v1.tsx}
  routes/index/{index.tsx,v1.tsx,hero/,layout/,card/}   routes/detail/{...}
  fleet/index/{...}  fleet/detail/{...}
  fares/{index.tsx,v1.tsx}
  booking/BookingForm.tsx
resources/js/pages/cab/admin/{cities,routes,vehicles,enquiries}/{index,create,edit,show}.tsx + components/
resources/js/themes/guest_default/app/cta-bar/{index.tsx,version1.tsx}
```

Rules applied in all of these files: one component per `.tsx`; thin page orchestrators with a `components/` folder and `types.ts`; `Container` for page width; design-token colours, `rounded-div`, `rounded-button`, `cursor-pointer`; `<p>` only for prose; dates and money received as pre-formatted strings; no hardcoded business copy.

CTA_Bar (`theme.cta_bar`): rendered by the user layouts below the footer. It reads `settings.phone` and `settings.whatsapp` from the shared props. Call button href is `tel:{phone}`; the WhatsApp button href is `https://wa.me/{digits}?text={urlencoded message}`. The message comes from the page prop `whatsappMessage` when present, otherwise from a default built in `ShareDataMiddleware` with `CabWhatsAppMessage`-equivalent logic using `config('app.whatsapp_greeting')`. Because `ShareDataMiddleware` is core and must not import cab, the default greeting is built there from config only; the cab controllers override it per page. Below 768 px the bar is `fixed bottom-0 inset-x-0 md:static`; the Blade twin uses the same classes.

### Menus

- `resources/data/{js,php}/menu/cab/user.*` export `header` items for Routes, Fleet and Fares.
- `resources/data/{js,php}/menu/cab/admin.*` export a sidebar group "Cab" with Booking Enquiries, Routes, Cities, Vehicles. Business Settings reuses the existing Webpages settings entry.
- The requested header order is Home, About, Routes, Fleet, Services, Fares, Blog, FAQ, Contact. The project's own aggregators `resources/data/js/user.ts` and `resources/data/php/user.php` are edited directly: each imports (or includes) the cab user menu file and merges its `header` items into `guestMenuItems` between Product and Blog. Both aggregators stay short, merging at load time as the menu conventions require.
- Footer quick links come from the same `guestMenuItems` through controller-shared data. Privacy, terms and cancellation links stay in the footer legal links already driven by `ImportantLink`/page routes; seed rows cover them (requirement 20.3).
- The existing pricing menu entries disappear when `FEATURE_PRICING=false` because the pricing menu files are only merged for enabled features.

### Other integration points

- `SitemapController`: add one guarded block.

```php
if (config('features.cab', false)) {
    foreach (['cab.routes.index', 'cab.fleet.index', 'cab.fares'] as $name) {
        $sitemap->add(Url::create(route($name)));
    }
    foreach (app('App\\Services\\Cab\\CabSitemapUrls')->urls() as $url) {
        $sitemap->add($url);
    }
}
```

  `CabSitemapUrls` yields only active routes and vehicles, with `updated_at` as the modification date. Gallery and FAQ stay as in the current controller; `gallery` is appended when a gallery route exists and active images exist.
- SEO: every cab controller calls `$this->seo(title:, description:, canonical:)`. Route titles use `"{pickup} to {drop} Cab Service | Rocky Cab"` built by `CabRoute::seoTitle()`. FAQ page structured data (`FAQPage`) and home/contact `LocalBusiness` JSON-LD are produced by `LocalBusinessAddress` (existing support class) extended with phone and opening hours, and passed to the layout as a `structuredData` prop. This is data built in the controller, not in the frontend.
- Business settings: add `working_hours` (string) to the settings create migration, to `Setting::$fillable`, the admin settings form (TSX and Blade), the settings Form Request (phone rule `regex:/^\+?[0-9][0-9 \-]{7,14}$/`, applied to `phone`, `phone2`, `whatsapp`) and the Setting seeders. `config/features.php` gets `'cab' => env('FEATURE_CAB', false)` and `.env.example` gets `APP_NAME="Rocky Cab"`, `FEATURE_CAB=true` and `FEATURE_PRICING=false`.
- Config: `config/app.php` gets `fare_disclaimer`, `whatsapp_greeting`, `cab_trust_points` and `cab_trip_types` fallbacks read by controllers and services.

## Data Models

All models extend `App\Models\Cab\*` → `App\Models\Model` (formatted dates inherited) or `BaseMediaModel` when they hold media. Tables follow `cab_` prefix and live in `database/migrations/Cab/`.

```mermaid
erDiagram
    cab_cities ||--o{ cab_routes : pickup
    cab_cities ||--o{ cab_routes : drop
    cab_routes ||--o{ cab_fare_estimates : has
    cab_vehicles ||--o{ cab_fare_estimates : priced
    cab_routes ||--o{ cab_booking_enquiries : optional
    cab_vehicles ||--o{ cab_booking_enquiries : optional
    cab_cities ||--o{ cab_booking_enquiries : pickup_drop
```

| Table | Columns |
|---|---|
| `cab_cities` | id, name, slug (unique), sort_order int default 0, is_active bool default 1, timestamps |
| `cab_routes` | id, pickup_city_id, drop_city_id (FKs to `cab_cities`, unique pair), slug (unique), distance_km unsigned smallint, duration_minutes unsigned smallint, starting_fare unsigned int, description longText, travel_tips longText nullable, is_featured bool, sort_order int, is_active bool, timestamps |
| `cab_vehicles` | id, name, slug (unique), category string (enum), seats unsigned tinyint, luggage_capacity unsigned tinyint, has_ac bool, rate_per_km unsigned int, features json, inclusions json, exclusions json, description longText nullable, is_featured bool, sort_order int, is_active bool, timestamps; media collections `image` (single) and `gallery` |
| `cab_fare_estimates` | id, cab_route_id, vehicle_id, amount unsigned int, unique (cab_route_id, vehicle_id), timestamps |
| `cab_booking_enquiries` | id, name, phone (10-digit normalised), pickup_city_id, drop_city_id, cab_route_id nullable, vehicle_id nullable, trip_type string, travel_date date, travel_time string(5), message text nullable, status string default `new`, timestamps |

`sort_order` sits just before `is_active` per reorder conventions. Foreign keys target only `cab_` tables, so seed rows stay inside the feature.

Enums (`app/Enums/Cab`): `TripType` (outstation, airport_transfer, one_way_drop, round_trip, event_hire), `VehicleCategory` (hatchback, sedan, suv, tempo_traveller), `EnquiryStatus` (new, contacted, confirmed, completed, cancelled). Each enum exposes `options(): array` returning `[{label, value}]` for controllers.

Model notes:

- `CabRoute`: casts `is_featured`, `is_active` boolean, `sort_order` integer; relations `pickupCity`, `dropCity`, `fareEstimates`; accessors `title` ("Patna to Gaya"), `distance_label`, `duration_label` ("2 h 30 min"), `starting_fare_formatted`, `seo_title`.
- `Vehicle`: JSON casts; `display_img`, `rate_per_km_formatted`, `category_label`.
- `BookingEnquiry`: `created_date_time` inherited; the admin list shape comes from `->through()`; `travel_date` is shaped with `Helper::customDate()`.
- Factories exist for all five models in `database/factories/Cab/`. Cross-feature relations: none. `User` and `Admin` are not referenced from cab models.

Seed data (law of two-line seeders): arrays `$cab_cities`, `$cab_routes`, `$cab_vehicles`, `$cab_fare_estimates`, `$cab_booking_enquiries` (empty) are declared in `database/seeders/{Testing,Production}/data/data.php` above the `include`. Each seeder `run()` is exactly:

```php
include __DIR__.'/../data/data.php';
CabCity::insert($cab_cities);
```

Seeders: `CabCitySeeder`, `CabRouteSeeder`, `VehicleSeeder`, `FareEstimateSeeder`, `BookingEnquirySeeder` in both environments, registered in the project's `A_TestingDatabaseSeeder` and `A_ProductionDatabaseSeeder` (full-namespace imports and calls) in dependency order: cities, vehicles, routes, fares, enquiries. Rows are hand-authored with hardcoded ids and fixed timestamps: cities Patna, Gaya, Bhagalpur, Muzaffarpur, Darbhanga, Purnia, Ranchi, Varanasi; about ten routes; four vehicles. The Rocky Cab rows for `settings`, `hero_sliders`, `testimonials`, `faqs`, `faq_categories`, `services`, `page_*` live in the existing Webpages, Service and Dashboard seed variables; they are edited in place and carry no cab foreign keys.

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

Reflection: the phone checks in 1.4 and 3.5 share one predicate and are merged. The submit-stores/not-stores check (3.2, 3.3) and the past-date check (3.4) are kept apart because the date rule has its own boundary. Fare disclaimer (7.2) and rupee format (7.3) test different functions and stay separate.

### Property 1: Phone validation and normalisation

For any input string, `PhoneNormalizer::normalize` returns a 10-digit string starting with 6 to 9 if and only if the input, after removing spaces and hyphens, matches an optional `+91` prefix followed by such a 10-digit number; otherwise it returns null. For any accepted input the output contains no `+91` prefix and normalising the output returns the same output.

**Validates: Requirements 1.4, 3.5**

### Property 2: Booking submission is stored if and only if valid

For any generated booking payload (varying missing fields, malformed phone, unknown city ids, identical pickup and drop, invalid trip type), a `BookingEnquiry` row is created if and only if every rule of `BookingEnquiryRequest` holds, and the row count is unchanged otherwise.

**Validates: Requirements 3.2, 3.3**

### Property 3: Travel date boundary

For any calendar date `d`, a booking whose only deviation is `travel_date = d` is accepted when `d` is today or later and rejected with a `travel_date` error when `d` is earlier than today.

**Validates: Requirements 3.4**

### Property 4: Route ordering

For any set of active routes with arbitrary `sort_order` values, the list returned by the routes index query is ordered by `sort_order` ascending, and routes sharing a `sort_order` appear with `id` descending.

**Validates: Requirements 4.2**

### Property 5: Route search returns exactly the matching routes

For any set of routes and any non-empty search term, `RouteSearch` returns exactly the active routes whose pickup city name or drop city name contains the term (case-insensitively), and a term made only of `%`, `_` or `\` matches only routes whose city names contain those literal characters.

**Validates: Requirements 4.4**

### Property 6: Route slugs are unique and URL-safe

For any pickup and drop city names and any set of already used slugs, `SlugBuilder::forRoute` returns a slug that is not in the used set and contains only lowercase letters, digits and hyphens.

**Validates: Requirements 4.6**

### Property 7: Vehicle category filter

For any set of vehicles and any `VehicleCategory` value, the fleet query returns only active vehicles of that category and omits no active vehicle of that category.

**Validates: Requirements 5.2**

### Property 8: Fare rows carry the disclaimer

For any route with any set of fare estimates, every row returned by `FareTable::forRoute` and `FareTable::featuredRouteFares` contains the configured disclaimer text and a formatted amount.

**Validates: Requirements 7.2**

### Property 9: Rupee formatting round trip

For any non-negative integer amount, `RupeeFormatter::format` returns a string that starts with `₹`, and removing the symbol and all commas yields the decimal representation of the original amount.

**Validates: Requirements 7.3**

### Property 10: Enquiry list order

For any set of booking enquiries, the admin index lists them with `id` strictly descending, regardless of their `created_at` values.

**Validates: Requirements 8.2**

### Property 11: Status update accepts only defined statuses

For any string `s`, a status update request stores `s` if and only if `s` is one of new, contacted, confirmed, completed or cancelled, and otherwise leaves the stored status unchanged.

**Validates: Requirements 8.4**

### Property 12: WhatsApp link construction

For any phone setting value and any optional route or vehicle name, `CabWhatsAppMessage` and the link builder produce a `https://wa.me/{digits}` URL where `{digits}` contains only the digits of the phone value, and the decoded `text` parameter contains the route or vehicle name when one is given.

**Validates: Requirements 9.3, 9.4**

### Property 13: Empty home sections are omitted

For any combination of empty and non-empty sources (featured routes, featured vehicles, testimonials, FAQs), `HomeCabData::build` lists a section key if and only if that section's source is non-empty, and always lists the booking section.

**Validates: Requirements 2.5**

### Property 14: Sitemap contains exactly the active routes and vehicles

For any mix of active and inactive routes and vehicles, the URLs from `CabSitemapUrls` equal the set of detail URLs of active routes and active vehicles.

**Validates: Requirements 16.3, 16.4**

### Property 15: Route SEO title format

For any pickup and drop city names, `CabRoute::seo_title` equals `"{pickup} to {drop} Cab Service | Rocky Cab"` with the configured application name.

**Validates: Requirements 16.5**

## Error Handling

| Situation | Behaviour |
|---|---|
| Invalid booking input | `BookingEnquiryRequest` returns field errors (422 JSON, redirect with errors on web). Nothing is stored. |
| More than 5 enquiries per minute per IP | Throttle responds with the message "Too many requests. Please try again in a minute." (HTTP 429 for JSON). |
| Unknown or inactive route or vehicle slug | `firstOrFail()` renders the standard 404 page. |
| Invalid `category` filter | Ignored and the unfiltered list is shown; validation never raises on a public listing. |
| Search with no match | Page renders an empty state with a link to the booking form. |
| City search endpoint with empty term | Returns `{ "results": [] }`. |
| Notification failure | Queued; failures go to the failed-jobs table without affecting the stored enquiry or the visitor response. |
| Missing optional data (no hero slides, no routes featured, no testimonials) | `HomeCabData` and `HomePageController` omit that section. |
| Missing `Setting` row | CTA_Bar renders nothing for a missing number; header and footer fall back to `config('app.name')`. |
| Invalid image upload | Rejected with a validation message; JPEG, PNG and WebP up to 5 MB. |
| Deleting a city used by a route or enquiry | Foreign key `restrictOnDelete`; the admin sees a validation-style message instead of a 500. |
| API requests | `ApiExceptionHandler` returns JSON without stack traces. |

## Testing Strategy

Property-based testing applies to the pure logic: phone normalisation and validation, rupee formatting, route search, slug building, WhatsApp message building and ordering. It does not apply to page rendering, routing, admin CRUD wiring, notifications and sitemap output; those use example-based feature tests. Library: Pest with the `pestphp/pest-plugin-faker` generators in loops of at least 100 iterations per property (Pest has no native PBT, so each property test is a single `it()` with a dataset of 100 generated inputs; no custom PBT engine is written). Each test carries the tag `Feature: rocky-cab-website, Property {n}: {text}`.

Placement follows the feature-under-test rule:

| Area | Location | Type |
|---|---|---|
| Services (formatter, normaliser, search, slug, message) | `tests/Feature/Cab/User/ServicesPropertyTest.php` | property |
| Booking submit: valid, missing fields, past date, rate limit | `tests/Feature/Cab/User/BookingEnquiryTest.php` | example |
| Route and vehicle public pages, search, filter, sitemap | `tests/Feature/Cab/User/PublicPagesTest.php` | example |
| Route, vehicle, city and enquiry admin CRUD, status, export | `tests/Feature/Cab/Admin/{CabRoute,Vehicle,Enquiry}Test.php` | example |
| Notification dispatch on enquiry | `tests/Feature/Cab/User/BookingEnquiryTest.php` with `Event::fake` and `Notification::fake` | example |
| Dusk smoke for every new public and admin page | `tests/Browser/Cab/{User,Admin}SmokeTest.php` using `visitAndAssertNoJsErrors()` | smoke |
| API smoke for every new API route | `tests/Api/Cab/{User,Admin}SmokeTest.php` | smoke |
| Isolation | `php artisan test --filter=CrossFeatureIsolationTest` after any cab change | architecture |

Notes:

- Dusk tests for pages gated by a subfeature flag are skipped only when that flag is off.
- Dusk and API smoke tests reuse `Admin::first() ?? Admin::factory()->create()`.
- The Dusk home test asserts no JS errors with the cab extension sections present, which covers the glob registry.
- Pint runs on PHP edits (`vendor/bin/pint --dirty --format agent`). No cab file adds a top-level `use` for another feature's class.
- Blade and TSX parity is checked by feeding the same controller payload to both in the feature test: the Blade response must contain each pre-formatted string (fare, duration, route title) that the Inertia props carry.
