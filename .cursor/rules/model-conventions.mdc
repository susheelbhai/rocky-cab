# Model Conventions

## Directory Structure

Models are organized by **feature** in subdirectories:

```
app/Models/{Feature}/
```

## Feature Groupings

| Feature | Models |
|---------|--------|
| Auth | Admin, User, Partner |
| Blog | Blog, BlogComment, BlogView |
| Product | Product, ProductCategory, ProductEnquiry |
| Webpages | Gallery, Faq, FaqCategory, Team, Testimonial, Portfolio, ImportantLink, Newsletter, UserQuery, UserQueryStatus, PageHome, PageAbout, PageContact, PagePrivacy, PageTnc, PageRefund, PageAuth, PageDpdp, DpdpConsentLog, Project |
| Service | Service |
| Dashboard | Setting |
| Common | State, MediaExternal, MediaInternal |
| BaseModels | BaseAuthenticatable, BaseExternalAuthenticatable, BaseExternalMediaModel, BaseInternalAuthenticatable, BaseInternalMediaModel, BaseMediaModel |
| Root | `Model` (base Eloquent class) |

## Base Class — MANDATORY

Never extend `Illuminate\Database\Eloquent\Model` directly. Never add `HasFormattedDates` manually — formatted dates are inherited.

| Model type | Extend |
|---|---|
| Standard model | `App\Models\Model` |
| With media | `BaseMediaModel`, `BaseInternalMediaModel`, or `BaseExternalMediaModel` |
| Authenticatable | `BaseAuthenticatable`, `BaseInternalAuthenticatable`, or `BaseExternalAuthenticatable` |

`App\Models\Model` is the only model at `app/Models/Model.php` (root level).

## Namespace Pattern

```php
namespace App\Models\{Feature};
```

Example: `App\Models\Blog\Blog`

## Rules

- Every model belongs to exactly one feature subdirectory (except `App\Models\Model`)
- Base models and media models stay in `app/Models/BaseModels/`
- **Always** extend `App\Models\Model` or a `BaseModels` class
- **Never** import `Illuminate\Database\Eloquent\Model` in feature models
- **Never** add `HasFormattedDates` on models that inherit it from the base class
- When referencing models, always use the full namespaced import
