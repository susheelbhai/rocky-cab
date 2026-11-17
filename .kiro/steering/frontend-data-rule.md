# Frontend Data Rule (MANDATORY)

## Core Principle

**The frontend (TSX and Blade) is for DISPLAY ONLY.** It must never define, construct, or hardcode any data — text content, lists, options, stats, card arrays, or business-specific copy. All displayable data MUST come from the controller.

## What Is Forbidden in Frontend Files

### TSX (.tsx)

```tsx
// ❌ Wrong — hardcoded data array in frontend
const stats = [
    { value: '500+', label: 'Happy Clients' },
    { value: '10+', label: 'Services' },
];

// ❌ Wrong — hardcoded select options
<option value="Service A">Service A</option>
<option value="Service B">Service B</option>

// ❌ Wrong — hardcoded card content
const cards = [
    { title: 'Fast Delivery', description: 'We ship in 24 hours' },
];

// ❌ Wrong — business-specific text
<p>We are the leading provider of speech therapy in Bihar.</p>
<p>Dr. John Smith, CEO & Founder</p>
```

### Blade (.blade.php)

```blade
{{-- ❌ Wrong — hardcoded stat values --}}
<p>500+</p>
<p>Happy Patients</p>

{{-- ❌ Wrong — hardcoded card content --}}
<h3>Certified Specialists</h3>
<p>RCI-registered audiologists with years of experience.</p>

{{-- ❌ Wrong — hardcoded select options --}}
<option value="Hearing Assessment">Hearing Assessment</option>
```

## What Is Correct

### TSX

```tsx
// ✅ Correct — data received as props from controller
export default function StatsSection({ data }: { data: StatData[] }) {
    return data.map((stat) => <p>{stat.value}</p>);
}

// ✅ Correct — options from controller prop
<select>
    {services.map((s, i) => <option key={i} value={s}>{s}</option>)}
</select>

// ✅ Correct — generic UI labels (not business content)
<span>Our Services</span>
<h1>About Us</h1>
<button>Submit</button>
```

### Blade

```blade
{{-- ✅ Correct — data from controller variable --}}
@foreach($statsData as $stat)
    <p>{{ $stat['value'] }}</p>
    <p>{{ $stat['label'] }}</p>
@endforeach

{{-- ✅ Correct — options from controller --}}
@foreach($appointmentServices as $service)
    <option value="{{ $service }}">{{ $service }}</option>
@endforeach

{{-- ✅ Correct — generic UI label --}}
<h2>Our Services</h2>
```

## What IS Allowed in Frontend

| Allowed | Example |
|---------|---------|
| Generic section labels | "Our Services", "About Us", "Blog", "Contact" |
| UI action text | "Submit", "Subscribe", "Read More", "View" |
| Empty/loading states | "No data found", "Loading..." |
| Format helpers | Date formatting, number formatting |
| Layout/structure | Grid columns, spacing, responsive breakpoints |

## What MUST Come From Controller

| Must be from controller | Where to define |
|------------------------|-----------------|
| Business name / tagline | `config('app.name')`, `config('app.xxx')` |
| Stats (values, labels) | Controller method → prop |
| Card content (title, description) | Controller method → prop |
| Select/dropdown options | Controller → prop (or from model query) |
| Feature highlights | Controller → prop |
| Testimonial/team data | Model query → prop |
| SEO descriptions | `$this->seo()` with `config('app.name')` |
| Founder name / credentials | `config('app.xxx')` → prop |
| Service-specific copy | Model data or config → prop |

## Controller Pattern

Define data in private methods with `config()` fallbacks:

```php
private function buildStatsData(): array
{
    return config('app.home_stats', [
        ['value' => '500+', 'label' => 'Happy Clients', 'icon' => 'users'],
    ]);
}
```

This ensures:
1. Frontend never hardcodes content
2. Data is customizable per project via `config/app.php`
3. The same controller serves both TSX (Inertia) and Blade renders

## Rules Summary

1. **NEVER** define data arrays, card content, stat values, or business copy in `.tsx` or `.blade.php` files
2. **ALWAYS** pass all displayable data from the controller as props/variables
3. **ALWAYS** use `config('app.xxx')` in controllers for project-customizable content
4. Generic UI labels ("Submit", "About Us", "Our Blog") are acceptable — they describe what a page IS, not business-specific content
5. If you find yourself writing text that only applies to one specific business — it must come from the controller
6. This rule applies to BOTH TSX and Blade equally — they must stay in sync
