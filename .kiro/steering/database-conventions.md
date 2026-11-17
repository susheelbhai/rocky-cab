# Database Conventions

## 🔴 SEEDER CONVENTION — ब्रह्मा की लकीर (ABSOLUTE, UNCROSSABLE LAW)

This is not a guideline. It is **Brahma's line** — a fixed, unchangeable law you MUST NOT cross under any circumstance, for any reason, **at any cost**. No cleverness, no "special case," no "the framework needs it," no silent deviation. If reality seems to force a crossing, you STOP and ask the human — you NEVER cross it yourself. Crossing this line without explicit human approval is a hard failure.

**Every seeder's `run()` body is EXACTLY TWO lines — no more, no less:**

```php
public function run(): void
{
    include __DIR__.'/../data/data.php';
    Partner::insert($partners);
}
```

1. **Line 1 is a VERBATIM COPY-PASTE — identical in every seeder, character-for-character:**

   ```php
   include __DIR__.'/../data/data.php';
   ```

   Exactly this string, byte-for-byte: same `include` (never `require`), same `__DIR__`, same `'/../data/data.php'` path, same quotes, same spacing, same semicolon. It NEVER changes between seeders — the shared data file is always at `{Testing|Production}/data/data.php`, one level up from every seeder, so the relative path is always identical. Copy-paste it. Do not retype it, do not "improve" it, do not vary it.

2. **Line 2 is the only line that changes** — the bulk insert of the ONE table variable:

   ```php
   Model::insert($table_variable);          // or:
   DB::table('pivot_table')->insert($pivot_variable);
   ```

3. **Every seeder includes ONLY `data/data.php`** — always, verbatim. What `data/data.php` itself includes is its own concern and irrelevant to the seeder.

4. **When you create a seeder, declare its `$table_name` array variable in `data/data.php`, ABOVE the `include` line.** New seeder variables live directly in `data/data.php` (above the include); the included base dump holds the pre-existing tables. Do this in BOTH Testing and Production. Each variable is ONE array per table (empty array `[]` when there are no rows), with hardcoded ids and foreign keys, so it is guaranteed to exist and the seeder needs no guard/fallback.

   ```php
   <?php

   // new seeder variables declared here, ABOVE the include
   $doctors = [ /* ... */ ];
   $doctor_language = [ /* ... */ ];

   include 'backup/project.php';
   ```

**FORBIDDEN in a seeder — always, no exceptions:**
- A third line of any kind.
- `if (! empty(...))` / any guard, `??= []` / any fallback, any conditional, any loop, any data shaping/transformation.
- Any post-insert call (e.g. `assignRole(...)`, `->update(...)`).
- More than one `insert()` (one table per seeder, one pivot per seeder).
- `Model::create()`, `updateOrCreate()`, `firstOrCreate()`, factories, or per-row model instantiation.
- `->sync()` / `->attach()`.
- Creating ANY other data file (no per-feature `data/data.php`, no `languages.php`, nothing).

If the two-line law seems impossible for some case, the answer is NEVER a third line — move whatever is needed into the data source that `data/data.php` includes. If that is genuinely not possible, STOP and get explicit human approval before doing anything else.

## Migration Directory Structure

Migrations are organized by **feature** in subdirectories:

```
database/migrations/{Feature}/
```

| Feature | Migrations |
|---------|-----------|
| Auth | create_users_table, create_admins_table, create_partners_table, create_permission_tables, add_two_factor_columns, add_social_provider_ids |
| Blog | create_blogs_table, create_blog_comments_table, create_blog_views_table |
| Product | create_product_categories_table, create_products_table, create_product_enquiries_table |
| Service | create_services_table |
| Project | create_projects_table |
| Webpages | create_important_links_table, create_team_table, create_testimonials_table, create_user_query_statuses_table, create_user_queries_table, create_page_*_tables, create_newsletters_table, create_portfolios_table, create_faq_categories_table, create_faqs_table, create_page_auth_table, create_galleries_table, create_page_dpdp_table, create_dpdp_consent_logs_table |
| Dashboard | create_settings_table |
| Common | create_states_table, create_cache_table, create_jobs_table, create_media_table, create_media_external_table, create_media_internal_table, create_notifications_table |

## Factory Directory Structure

Factories are organized by **feature** in subdirectories:

```
database/factories/{Feature}/
```

| Feature | Factories |
|---------|-----------|
| Auth | AdminFactory, UserFactory, PartnerFactory |
| Blog | BlogFactory, BlogCommentFactory, BlogViewFactory |
| Product | ProductFactory, ProductCategoryFactory, ProductEnquiryFactory |
| Webpages | PageHomeFactory, PageAboutFactory, PageContactFactory, PagePrivacyFactory, PageRefundFactory, PageTncFactory, PageDpdpFactory, DpdpConsentLogFactory, FaqFactory, FaqCategoryFactory, GalleryFactory, NewsletterFactory, PortfolioFactory, UserQueryFactory |
| Service | ServiceFactory |
| Common | StateFactory |

## Factory Namespace Pattern

```php
namespace Database\Factories\{Feature};
```

## Seeder Directory Structure

Seeders are organized by **environment** then **feature**:

```
database/seeders/{Testing|Production}/{Feature}/
```

| Feature | Seeders |
|---------|---------|
| Auth | AdminSeeder, UserSeeder, PartnerSeeder, RolesAndPermissionsSeeder |
| Blog | BlogSeeder, BlogCommentSeeder, BlogViewSeeder |
| Product | ProductSeeder, ProductCategorySeeder, ProductEnquirySeeder |
| Webpages | FaqSeeder, FaqCategorySeeder, GallerySeeder, ImportantLinkSeeder, NewsletterSeeder, PageSeeder, PageDpdpSeeder, DpdpConsentLogSeeder, PortfolioSeeder, TeamSeeder, TestimonialSeeder, UserQuerySeeder, UserQueryStatusSeeder |
| Project | ProjectSeeder |
| Service | ServiceSeeder |
| Dashboard | SettingSeeder |
| Common | StateSeeder, NotificationSeeder, MediaSeeder |

## Seeder Namespace Pattern

```php
namespace Database\Seeders\{Environment}\{Feature};
```

The seeder body and data-file rules are defined once, at the top — see **🔴 SEEDER CONVENTION — ब्रह्मा की लकीर**.

## 🔴 Every `create_*_table` migration MUST have a seeder chain

Backup dump rows are **not** loaded automatically. Seed data only reaches the DB through this chain:

1. `$table_name = [ … ];` in `database/seeders/{Testing|Production}/data/backup/*.php` (empty `[]` is OK)
2. `{Model}Seeder` in **both** Testing and Production that `insert`s that variable (two-line law above)
3. `{Feature}Publish::seederCalls()` lists `{Feature}\\{Model}Seeder`
4. `A_TestingDatabaseSeeder` / `A_ProductionDatabaseSeeder` call it (via SeederGenerator / publish)

**Mandatory when you add or edit any of these:**

| You touch… | You must also… |
|---|---|
| `create_{table}_table` migration | Create Testing + Production `{Model}Seeder`, backup `$table` var, and `seederCalls()` entry |
| Backup `$table` rows (dummy/seed data) | Confirm the matching `{Model}Seeder` exists **and** is in `seederCalls()` — editing the dump alone does nothing |
| New model / factory for a table | Same seeder chain as the migration |

`alter` / `add_column` migrations do **not** need a new seeder. Pivot/child tables still need their own seeder (even with `[]`).

**FORBIDDEN:** treating `data/backup/*.php` as a complete seed task. If the seeder class or `seederCalls()` entry is missing, the admin UI will stay empty after migrate+seed.

## 🔴 Seed data must not cross feature boundaries

A feature's seed rows in `data/backup/*.php` MUST be seedable with only that feature's own seeders. A row MUST NOT contain a foreign key pointing at a table owned by another feature.

Any test or install that seeds a valid feature subset must succeed. If `$stock_movements` (Stock) contains a row with `raw_material_id` (Purchase), then `StockMovementSeeder` can only run after Purchase's `RawMaterialSeeder`, and every Stock-only seed path dies on an FK violation. That is a seed-data isolation break, exactly like a cross-feature `use` import.

- Own-feature FKs are fine: `$stock_movements.product_id`, `$stock_records.rack_id`.
- Cross-feature FKs are forbidden: a Stock row referencing `raw_materials`, a B2B row referencing a Warranty table.
- Need cross-feature seed data for a demo? It belongs in neither dump. Build it in the test or command that needs it, guarded by `config('features.{feature}', false)`.

**Never paste runtime-dumped rows into a backup file.** Seed rows are authored by hand with stable hardcoded ids and timestamps. Rows carrying generated artefacts — a real document number (`PO-20260921111441-9EB5E6`), a random UUID batch id, today's date as `created_at`, null `creator_*` — are a database dump taken after exercising a flow, and they drag in FKs from whatever features that flow touched. Delete them; do not "fix" them by adding the other feature's seeder to the caller.

### Checklist

- [ ] Every row in a feature's seed array references only that feature's tables (plus Auth/Common core)
- [ ] The feature's seeders run green with no other feature's seeders called
- [ ] No hardcoded dates matching "today", no generated document numbers, no random UUIDs

## Rules

- Migrations are organized by feature in `database/migrations/{Feature}/` subdirectories
- Factories are organized by feature in `database/factories/{Feature}/` subdirectories
- Seeders are organized by environment then feature in `database/seeders/{Testing|Production}/{Feature}/`
- No database files at root level — everything goes in a feature subdirectory
- New migrations/factories/seeders for a feature go in the appropriate feature subdirectory
- The `A_TestingDatabaseSeeder` and `A_ProductionDatabaseSeeder` must import all seeders with full namespace
- Always use `__DIR__` in include paths for reliable resolution
- Every `create_*_table` migration must have the full seeder chain (backup var + both-env seeder + `seederCalls`) — see section above
- **NEVER write seed/data logic in migrations.** Migrations are ONLY for schema changes (create table, add column, add index, etc.). All seed data (permissions, roles, default settings, lookup data) belongs in seeders and `data/backup/ecom.php`. No `Model::create()`, `DB::table()->insert()`, or any data-insertion logic in migration files.
