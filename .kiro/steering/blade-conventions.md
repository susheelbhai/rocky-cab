---
inclusion: always
---

# Blade Conventions

## Theme Directory

All reusable Blade components live in `resources/views/themes/theme1/` organized by category:

```
resources/views/themes/theme1/
├── auth/partials/       # Auth page partials (heading, social, OTP)
├── form/
│   ├── element/         # Input components (input1, input-img, button1, form-group)
│   │   └── inputs/      # Type-specific input partials (input-text, input-select, etc.)
│   ├── packages/        # Third-party integrations (CKEditor, TinyMCE, calendar)
│   └── type/            # Form wrappers (standard, login)
├── layout/              # App shell (app, guest, header, sidebar, footer)
│   ├── header/          # Header partials (logo, profile-box, alert)
│   └── sidebar/         # Sidebar item partials (li1, li2, li3, group)
├── table/
│   ├── element/         # Table primitives (table-card, thead, tbody, tr, th, td, edit-row, search-input)
│   └── type/            # Table wrappers (responsive, paginate, datatable)
└── ui/                  # UI primitives (badge, badge-light, breadcrumb, alert)
```

## Feature Views

Feature-specific views live in `resources/views/features/{feature}/{role}/`:

```
resources/views/features/blog/admin/index.blade.php
resources/views/features/blog/admin/create.blade.php
resources/views/features/blog/admin/show.blade.php
resources/views/features/blog/admin/edit.blade.php
```

## Component Naming — x-dot Syntax

Components are referenced using Blade's `x-` prefix with dot-separated paths:

| Category | Component | Usage |
|----------|-----------|-------|
| Layout | `x-layout.admin.app` | Admin app shell |
| Layout | `x-layout.admin.guest` | Guest/auth layout |
| Page | `x-admin.page` | Content wrapper |
| Table type | `x-table.type.responsive` | Index table with title + optional add button |
| Table type | `x-table.type.paginate` | Livewire paginated table |
| Table element | `x-table.element.table-card` | Card wrapper for tables |
| Table element | `x-table.element.thead` | Table head |
| Table element | `x-table.element.tbody` | Table body |
| Table element | `x-table.element.tr` | Table row (hover + border styling) |
| Table element | `x-table.element.th` | Table header cell |
| Table element | `x-table.element.td` | Table data cell |
| Table element | `x-table.element.edit-row` | Inline-editable row (Alpine.js) |
| Table element | `x-table.element.search-input` | Auto-submit search input |
| Form type | `x-form.type.standard` | Standard CRUD form card |
| Form type | `x-form.type.login` | Auth/login form |
| Form element | `x-form.element.input1` | Universal input (type-switched) |
| Form element | `x-form.element.input-img` | Image upload with preview |
| Form element | `x-form.element.input-login` | Auth-specific inputs |
| Form element | `x-form.element.button1` | Action/submit button |
| Form element | `x-form.element.form-group` | Grouped inputs card |
| Form | `x-form.validation-error` | Validation error message |
| UI | `x-ui.badge` | Status badge |
| UI | `x-ui.badge-light` | Light variant badge |
| UI | `x-ui.breadcrumb` | Public breadcrumb |

## Layout Pattern — Admin Pages

```blade
<x-layout.admin.app>
    <x-slot name="head">
        <title>Page Title | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        {{-- page content --}}
    </x-admin.page>
</x-layout.admin.app>
```

### Named Slots

| Slot | Purpose |
|------|---------|
| `head` | Extra `<head>` content (title, meta, scripts) |
| default (`$slot`) | Main page body |

## Index Page Pattern

```blade
<x-layout.admin.app>
    <x-slot name="head">
        <title>All Resources | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="All Resources" :addUrl="route('admin.resource.create')">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Title" />
                    <x-table.element.th data="Image" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Action" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="$i['title']" />
                        <x-table.element.td>
                            <img src="{{ $i['display_img'] }}" class="h-8 w-8 rounded-div object-cover" alt="">
                        </x-table.element.td>
                        <x-table.element.td>
                            @if ($i['is_active'] == 1)
                                <x-ui.badge title="Active" type="primary" />
                            @else
                                <x-ui.badge title="Not Active" type="danger" />
                            @endif
                        </x-table.element.td>
                        <x-table.element.td>
                            <a href="{{ route('admin.resource.show', $i['id']) }}" class="cursor-pointer text-primary hover:underline">
                                View
                            </a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="4" data="No Data Found" />
                    </x-table.element.tr>
                @endforelse
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>
```

## Show Page Pattern

```blade
<x-layout.admin.app>
    <x-slot name="head">
        <title>View Resource | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Resource Detail">
            <x-table.element.tbody>
                <x-table.element.tr>
                    <x-table.element.th data="Title" />
                    <x-table.element.td :data="$data->title" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Status" />
                    <x-table.element.td :data="$data->is_active ? 'Active' : 'Inactive'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Created" />
                    <x-table.element.td :data="$data->created_date" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.td colspan="2">
                        <a href="{{ route('admin.resource.edit', $data->id) }}"
                           class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Edit Detail
                        </a>
                    </x-table.element.td>
                </x-table.element.tr>
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>
```

## Create/Edit Form Pattern

```blade
<x-layout.admin.app>
    <x-slot name="head">
        <title>Add Resource | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Add Resource" action="{{ route('admin.resource.store') }}">
        <x-form.element.input1 name="title" label="Title" type="text" required="required" div="2" />
        <x-form.element.input1 name="description" label="Description" type="textarea" required="required" div="1" />
        <x-form.element.input1 name="category_id" label="Category" type="select" :options="$categories" div="2" />
        <x-form.element.input-img name="display_img" :value="asset('images/no-image.svg')" label="Image" type="image" div="2" ratio="56.25" />
        <x-form.element.input1 name="is_active" label="Status" type="switch" :value="1" />
    </x-form.type.standard>
</x-layout.admin.app>
```

## Form Input Props — `x-form.element.input1`

| Prop | Type | Description |
|------|------|-------------|
| `name` | string | Input name attribute |
| `label` | string | Label text |
| `type` | string | Input type (see list below) |
| `div` | int | Grid width: `1` = full (col-span-12), `2` = half (col-span-6) |
| `required` | string | `'required'` or `''` |
| `value` | mixed | Default/existing value (for edit forms) |
| `options` | collection/array | Options for select/radio types |
| `placeholder` | string | Placeholder text |

### Available Input Types

Same types as the React `InputDiv`: `text`, `email`, `password`, `tel`, `number`, `url`, `hidden`, `editor`, `textarea`, `date`, `datetime-local`, `date-picker`, `date-range-picker`, `time-picker`, `clock-time-picker`, `date-time-picker`, `radio`, `select`, `multiselect`, `checkbox`, `multicheckbox`, `image`, `images`, `file`, `files`, `switch`, `tags`, `color`

## `x-form.type.standard` Props

| Prop | Type | Description |
|------|------|-------------|
| `title` | string | Form card heading |
| `action` | string | Form action URL |
| `method` | string | HTTP method (default: `POST`) |
| `submitName` | string | Submit button text (default: `Submit`) |

The standard form wrapper automatically includes `@csrf`, validation error display, and the submit button.

## `x-table.type.responsive` Props

| Prop | Type | Description |
|------|------|-------------|
| `title` | string | Table header title |
| `addUrl` | string | "Add New" button URL (use `'#'` to hide) |
| `status` | slot | Optional filter/status slot in header |

## Table Element Props

| Component | Props | Description |
|-----------|-------|-------------|
| `x-table.element.th` | `data`, `colspan` | Header cell; pass text via `data` or use slot |
| `x-table.element.td` | `data`, `colspan` | Data cell; pass text via `data` or use slot for rich content |
| `x-table.element.table-card` | `header`, `footer` | Card wrapper with optional header/footer slots |

## Grouped Inputs — `x-form.element.form-group`

```blade
<x-form.element.form-group title="Contact Details">
    <x-form.element.input1 name="phone" label="Phone" type="tel" div="2" />
    <x-form.element.input1 name="email" label="Email" type="email" div="2" />
</x-form.element.form-group>
```

## Alpine.js for Client-Side Interactivity

Use Alpine.js (`x-data`, `x-show`, `@click`, etc.) for client-side state in Blade views. Never use vanilla JS event handlers in class attributes — use Alpine directives instead.

```blade
{{-- ✅ Correct — Alpine.js for toggle --}}
<div x-data="{ open: false }">
    <button @click="open = !open" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-primary-foreground">
        Toggle
    </button>
    <div x-show="open" class="mt-2 rounded-div border border-border bg-card p-4">
        Content
    </div>
</div>

{{-- ❌ Wrong — inline onclick with vanilla JS --}}
<button onclick="document.getElementById('panel').style.display = 'block'">Toggle</button>
```

Exception: Simple one-liner vanilla JS is acceptable for non-stateful operations (e.g., clipboard, file input triggers) where Alpine would be overkill.

## Blade `$attributes->merge()` Pattern

Theme components use `$attributes->merge()` to allow callers to add/override classes:

```blade
{{-- Component definition --}}
<div {{ $attributes->merge(['class' => 'rounded-div border border-border bg-card']) }}>
    {{ $slot }}
</div>

{{-- Usage — extra classes get merged --}}
<x-table.element.table-card class="mt-4">
    ...
</x-table.element.table-card>
```

## Livewire Integration

For Livewire paginated tables, use `x-table.type.paginate` with `wire:model.live` for search:

```blade
<x-table.type.paginate title="Resources" :data2="$data" :addUrl="route('admin.resource.create')" inputName="search">
    <x-table.element.thead>
        <x-table.element.tr>
            <x-table.element.th data="Title" />
            <x-table.element.th data="Action" />
        </x-table.element.tr>
    </x-table.element.thead>
    <x-table.element.tbody>
        @foreach ($data as $item)
            <x-table.element.tr>
                <x-table.element.td :data="$item->title" />
                <x-table.element.td>
                    <a href="{{ route('admin.resource.show', $item->id) }}" class="cursor-pointer text-primary hover:underline">View</a>
                </x-table.element.td>
            </x-table.element.tr>
        @endforeach
    </x-table.element.tbody>
</x-table.type.paginate>
```

## Rules

1. **Always** use theme components (`x-table.*`, `x-form.*`, `x-ui.*`) — never write raw `<table>`, `<form>`, `<input>` markup
2. **Always** use `x-layout.admin.app` as the outermost wrapper for admin pages
3. **Always** set `<title>` via the `head` slot — never in the body
4. **Always** use `x-form.element.input1` for all form fields — it handles type switching internally
5. **Always** use `@forelse` / `@empty` for list iteration (never just `@foreach` without an empty state)
6. **Always** use `:data="$variable"` for dynamic content and `data="static"` for static text in table cells
7. **Never** write raw `<input>` or `<select>` elements — use the form element components
8. **Never** create new theme components without adding them to `resources/views/themes/theme1/`
9. **Always** pass image alt text (can be empty string `alt=""` for decorative images)
10. **Always** include `cursor-pointer` on all interactive elements (see ui-conventions)
11. **Always** use `rounded-div` and `rounded-button` classes (see ui-conventions)
12. **Always** use design-token color classes (see ui-conventions)
13. **Always** use `$data->created_date` or `$data->created_date_time` for dates — never raw `created_at`
