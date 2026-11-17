---
inclusion: always
---

# Form Conventions (React/Inertia)

## Pattern Overview

All forms in this project follow a consistent pattern using three building blocks:

1. **`useFormHandler`** hook — manages form state, submission, and errors
2. **`FormContainer`** component — wraps the form with submit handler and button
3. **`InputDiv`** component — renders the correct input type based on `type` prop

## Create Form Pattern

```tsx
import { Head } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { BreadcrumbItem } from '@/types';

type FormType = {
    title: string;
    description: string;
    is_active: number;
    image: string;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Resource', href: '/admin/resource' },
    { title: 'Create', href: '/dashboard' },
];

export default function Create() {
    const initialValues: FormType = {
        title: '',
        description: '',
        is_active: 1,
        image: '',
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.resource.store'),
        initialValues,
        method: 'POST',
        onSuccess: () => console.log('Created successfully!'),
    });

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create Resource" />
            <FormContainer onSubmit={submit} processing={processing} buttonLabel="Create Resource">
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="textarea" label="Description" name="description" inputDivData={inputDivData} />
                <InputDiv type="image" label="Image" name="image" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
```

## Edit Form Pattern

```tsx
import { Head, usePage } from '@inertiajs/react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import AppLayout from '@/layouts/admin/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';
import type { BreadcrumbItem, SharedData } from '@/types';

type FormType = {
    id: number;
    title: string;
    description: string;
    is_active: number;
    image: string | File;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Resource', href: '/admin/resource' },
    { title: 'Edit', href: '/dashboard' },
];

interface PageProps extends SharedData {
    data: FormType;
}

export default function Edit() {
    const resource = (usePage<PageProps>().props.data) || {} as FormType;

    const initialValues: FormType = {
        id: resource?.id || 0,
        title: resource?.title || '',
        description: resource?.description || '',
        is_active: resource?.is_active ?? 1,
        image: resource?.image || '',
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: route('admin.resource.update', resource?.id),
        initialValues,
        method: 'PUT',
        onSuccess: () => console.log('Updated successfully!'),
    });

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Edit Resource" />
            <FormContainer onSubmit={submit} processing={processing}>
                <InputDiv type="text" label="Title" name="title" inputDivData={inputDivData} />
                <InputDiv type="textarea" label="Description" name="description" inputDivData={inputDivData} />
                <InputDiv type="image" label="Image" name="image" inputDivData={inputDivData} />
                <InputDiv type="switch" label="Active" name="is_active" inputDivData={inputDivData} />
            </FormContainer>
        </AppLayout>
    );
}
```

## Available Input Types

| Type | Component | Usage |
|------|-----------|-------|
| `text`, `email`, `password`, `tel`, `number` | InputText | Standard text inputs |
| `hidden` | InputHidden | Hidden fields |
| `editor` | InputEditor | Rich text editor |
| `textarea` | InputTextarea | Multi-line text |
| `date`, `datetime-local` | InputDate | Date inputs |
| `date-picker` | InputDatePicker | Date picker UI |
| `date-range-picker` | InputDateRangePicker | Date range |
| `date-range-picker-expended` | InputDateRangePickerExpended | Expanded date range |
| `time-picker` | InputTimePicker | Time picker |
| `clock-time-picker` | InputClockTimePicker | Clock-style time picker |
| `date-time-picker` | InputDateTimePicker | Date + time picker |
| `radio` | InputRadio | Radio buttons |
| `select` | InputSelect | Dropdown select — inline `options`, for fixed capped sets only |
| `select-source` | InputSelectSource | Backend-driven dropdown for growable datasets — renders a plain select or async search automatically from a `source` payload (`App\Support\InputSelectSource`) |
| `multiselect` | InputMultiSelect | Multi-select dropdown |
| `async-select` | InputAsyncSelect | Async/searchable select |
| `checkbox` | InputCheckbox | Single checkbox |
| `multicheckbox` | InputMultiCheckbox | Multiple checkboxes |
| `image` | InputImage | Single image upload |
| `images` | InputMultiImage | Multiple image upload |
| `file` | InputFile | Single file upload |
| `files` | InputMultiFile | Multiple file upload |
| `switch` | InputSwitch | Toggle switch |
| `tags` | InputTags | Tag input |
| `recaptcha` | InputRecaptcha | Google reCAPTCHA v2/v3 — use `name="g-recaptcha-response"` and add it to `FormType`/`initialValues` as `''`; reads the shared `captcha` prop and renders nothing when disabled. Blade: `<x-form.element.input1 type="recaptcha" name="g-recaptcha-response" label="" div="1" />` |

## Rules Summary

1. **Always** use `useFormHandler` hook for form state — never use `useForm` from Inertia directly
2. **Always** wrap forms with `<FormContainer>` — never create raw `<form>` elements
3. **Always** use `<InputDiv>` for **every** form field — never hand-write a raw `<input>`, `<select>`, `<textarea>`, or any other native form control in a page/form file. Every field type has an `InputDiv` type (see the table above); a dropdown is `<InputDiv type="select">` or `<InputDiv type="select-source">`, never a raw `<select>`.
4. **There is NO case where a form field drops out of `InputDiv`.** If a field feels "special" and seems to need raw markup, you are wrong — check the input-types table first. If genuinely no existing type fits, STOP and ask; do not hand-roll a native control. Before writing any field, read `resources/js/components/form/container/input-div.tsx` (the type switch) and `resources/js/components/form/container/input-types.tsx` (the `InputDivProps` prop set). Never claim `InputDiv` "can't do X" without having read these — it is a pass-through switch over `{...props}`.
5. **A side effect on change is NOT a reason to use raw markup.** For dependent / cascading / pre-fill fields (selecting a catalog row fills other fields, country→state, etc.), the field stays an `InputDiv`. Do NOT pass `onChange` to a select `InputDiv` — `InputSelect`/`InputAsyncSelect`/`InputSelectSource` set the value themselves via `setData(name, value)` and ignore a consumer `onChange` (it type-checks but never fires). Run the side effect from a `useEffect` that watches `inputDivData.data[name]` and calls `setData(...)` for the dependent fields.
6. **`select` vs `select-source` is a data-category decision (see "Choosing `select` vs `select-source`").** Ask: can this kind of data ever exceed ~10 entries in any realistic situation? No (gender, blood group, marital status, status enums) → `type="select"` with inline `options`, no backend search endpoint. Yes / any chance it grows (catalog, dealers, products, states, any DB-backed list) → `type="select-source"`. The ~10 is a judgement about the data, not a threshold you configure; how `select-source` internally decides sync vs async is not your concern.
6a. **A growable `select-source` MUST also ship its search endpoint — it is not free.** Follow the standard convention (look for existing `*Options` services and an `AsyncSearchController` in the project and mirror them): (a) build the payload in a dedicated `{Model}Options` service `selectSource(...)` method — not inline in the controller — resolving `selectedOption` from the current value and passing a lazy `options` closure; (b) add a search action on an `AsyncSearchController` returning `{ results: [{ id, label }] }` for the query term; (c) register a named route under an `async-search` group — web route **and** its `api.` twin per api-conventions; (d) reference it via `InputSelectSource::searchUrl('the.route.name')` — never a hardcoded URL. With no route behind `source.searchUrl`, the field silently returns nothing once the dataset is large. A `select-source` without its search endpoint is an incomplete, broken feature.
7. **Always** define a `FormType` type for the form data
8. **Always** define `initialValues` matching the `FormType`
9. **Always** pass `inputDivData` from `useFormHandler` to each `<InputDiv>`
10. For **create** forms: use `method: 'POST'` and pass `buttonLabel` to `FormContainer`
11. For **edit** forms: use `method: 'PUT'`, get data from `usePage().props.data`, and use `string | File` for image/file fields
12. **Always** use `type="url"` for any field that expects a URL value (links, social media URLs, button URLs, href fields). **Never** use `type="text"` for URL fields — in both TSX (`<InputDiv type="url" .../>`) and Blade (`type="url"`).

## Choosing `select` vs `select-source`

The deciding question is a judgement about the **data category**: can the number of options ever exceed ~10 in any realistic situation?

| Situation | Use | Options come from | Backend search endpoint |
|-----------|-----|-------------------|-------------------------|
| Fixed, capped set that can **never** exceed ~10 (gender, blood group, marital status, yes/no, status enums, sample type) | `type="select"` | Inline `options` prop from the controller | Not needed |
| Any dataset that **can** exceed ~10, or is backed by a DB table that grows (tests, dealers, distributors, products, states, warehouses, users) | `type="select-source"` | A `source` payload built by a `*Options` service | **Required** |

- If there is **any** possibility the list grows, use `select-source` — even if it has only 8 rows today (e.g. a seeded catalog). A growable table is always `select-source`.
- The ~10 is only a judgement about the data. It is **not** the number `select-source` uses internally to switch between a plain select and async search — that is decided inside `App\Support\InputSelectSource` and is not your concern when authoring a form.
- Only truly fixed enum-style lists stay as plain `select`.

```tsx
// ✅ select — fixed, capped set (gender can never grow past a handful)
<InputDiv type="select" label="Gender" name="gender" inputDivData={inputDivData} options={genderOptions} />

// ✅ select-source — growable DB-backed list; source built by an *Options service
<InputDiv type="select-source" label="Category" name="category_id" inputDivData={inputDivData} source={categorySource} placeholder="Search category…" />

// ❌ select with an inline list from a growable table — wrong even if only 8 rows today
<InputDiv type="select" label="Category" name="category_id" inputDivData={inputDivData} options={categories.map(...)} />
```

### Dependent / pre-fill fields — still an InputDiv, side effect via `useEffect`

A field that reacts to another (selecting a row pre-fills other fields, a country→state cascade) is a **common** case, not a special one. It stays an `InputDiv`. Do NOT pass `onChange` to the select — the select components set the value via `setData(name, value)` internally and ignore a consumer `onChange` (it type-checks but never fires). Watch the value with `useEffect` instead.

**Important — where the pre-fill data comes from depends on the select type:**

- **Sync `select` (inline options):** the full list is in the component, so you may look the selected row up locally.
- **`select-source` that renders async:** the full list is **NOT** shipped to the frontend (`InputAsyncSelect` only knows the selected option's `{value, label}`). You cannot `.find()` it in a local array. If you need extra fields on selection, the backend must provide them — e.g. have the search endpoint return the extra fields and read them from the chosen option, or fetch the record by id in a small `useEffect`. Do not assume a local array exists.

```tsx
// ✅ Correct — SYNC select with inline options: local lookup is fine
const catId = inputDivData.data.category_id;
useEffect(() => {
    const selected = categoryOptions.find((c) => String(c.value) === String(catId));
    if (selected) {
        setData('slug', selected.slug);
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
}, [catId]);

<InputDiv type="select" label="Category" name="category_id" inputDivData={inputDivData} options={categoryOptions} />
```

```tsx
// ✅ Correct — ASYNC select-source: no local array; fetch the record by id when it changes
const parentId = inputDivData.data.parent_id;
useEffect(() => {
    if (!parentId) return;
    // the full list isn't in the client; ask the backend for this record's details
    axios.get(route('{route-prefix}.{entity}.show', parentId)).then(({ data }) => {
        setData('code', data.code);
    });
    // eslint-disable-next-line react-hooks/exhaustive-deps
}, [parentId]);

<InputDiv type="select-source" label="Parent" name="parent_id" inputDivData={inputDivData} source={parentSource} />
```

```tsx
// ❌ Wrong — raw <select> because the field "needs onChange"
<select value={inputDivData.data.parent_id ?? ''} onChange={(e) => handleSelect(e.target.value)}>...</select>

// ❌ Also wrong — onChange on a select InputDiv silently never fires
<InputDiv type="select-source" name="parent_id" inputDivData={inputDivData} source={parentSource} onChange={handleSelect} />

// ❌ Wrong for async select-source — parents array isn't shipped to the client, .find() returns nothing
const selected = parents.find((p) => String(p.id) === String(parentId));
```

### Backend for a growable `select-source` — the reference convention

Follow the standard convention — search the project for an existing `*Options` service and an `AsyncSearchController` and mirror their structure. Produce all three parts (`{Feature}`, `{Model}`, `{role}`, `{entity}`, `{route-prefix}` are placeholders to fill in per feature):

**1. A dedicated `*Options` service with a `selectSource(...)` method — builds the payload, NOT the controller inline.** It resolves `selectedOption` from the current value (so edit forms show a label, not a bare id), passes a lazy `options` closure, and points `searchUrl` at a route name.

```php
namespace App\Services\{Feature};

use App\Models\{Feature}\{Model};
use App\Support\InputSelectSource;

class {Model}Options
{
    public function selectSource(string $value = '', ?array $selectedOption = null): array
    {
        // Resolve the label for an already-selected value (edit forms / async mode)
        if ($value !== '' && $selectedOption === null) {
            $record = {Model}::query()->select(['id', 'name'])->find((int) $value);
            if ($record) {
                $selectedOption = ['value' => (string) $record->id, 'label' => $record->name];
            }
        }

        return InputSelectSource::make(
            useAsync: InputSelectSource::exceedsThreshold({Model}::query()),
            options: fn () => {Model}::query()          // lazy Closure — skipped in async mode
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn ({Model} $record) => ['value' => (string) $record->id, 'label' => $record->name])
                ->values(),
            searchUrl: InputSelectSource::searchUrl('{route-prefix}.async-search.{entity}'),
            value: $value,
            selectedOption: $selectedOption,
        );
    }
}
```

The controller injects the service and passes the payload as a prop. **On edit you MUST pass the current value** so the field shows the saved selection (in async mode the label comes from the resolved `selectedOption`; without `value` the field renders empty):

```php
// create — no current value
public function create({Model}Options $options)
{
    return $this->render('{feature}/{role}/create', [
        '{entity}Source' => $options->selectSource(),
    ]);
}

// edit — pass the record's current foreign key as value
public function edit({Parent} $record, {Model}Options $options)
{
    return $this->render('{feature}/{role}/edit', [
        'record' => $record,
        '{entity}Source' => $options->selectSource(
            value: $record->{entity}_id ? (string) $record->{entity}_id : '',
        ),
    ]);
}
```

**2. A search action on an `AsyncSearchController` (one method per entity), returning `{ results: [{ id, label }] }`.** Match this shape exactly — it is what `InputAsyncSelect` expects.

```php
public function {entity}(Request $request): JsonResponse
{
    $q = trim((string) $request->query('q', ''));
    if ($q === '') {
        return response()->json(['results' => []]);
    }

    $escaped = '%'.addcslashes($q, '%_\\').'%';

    $results = {Model}::query()
        ->select(['id', 'name'])
        ->where(fn ($query) => ctype_digit($q)
            ? $query->where('id', (int) $q)
            : $query->where('name', 'like', $escaped))
        ->orderBy('name')
        ->limit(30)
        ->get()
        ->map(fn ({Model} $record) => ['id' => $record->id, 'label' => $record->name]);

    return response()->json(['results' => $results]);
}
```

**3. A named route under an `async-search` group — web route AND its `api.` twin (per api-conventions).**

```php
// routes/{feature}/{role}.php
Route::prefix('async-search')->name('async-search.')->controller(AsyncSearchController::class)->group(function () {
    Route::get('/{entity}', '{entity}')->name('{entity}'); // => {route-prefix}.async-search.{entity}
});
// routes/{feature}/{role}_api.php — same path/action, api.* name so searchUrl() resolves for native/API too
```

Always reference the route via `InputSelectSource::searchUrl('route.name')` (never a hardcoded URL) — it returns null safely when the route isn't registered, so the payload degrades to a sync select when the owning feature is unpublished.

**4. Validate the submitted value in the Form Request.** A `select-source` submits an id (`{entity}_id`), not the label. The frontend/search endpoint is not a substitute for validation — always confirm the id exists (and is scoped, if applicable):

```php
// {Feature}Request::rules()
'{entity}_id' => ['required', 'integer', 'exists:{table},id'],
// nullable variant: ['nullable', 'integer', 'exists:{table},id']
```

## File Downloads / Exports — NEVER Use useFormHandler

File downloads (CSV, XLSX, PDF) return binary streams that Inertia cannot handle. Using `useFormHandler` or `router.post()` for export endpoints will silently fail (form resets, no download).

**Always use `window.open()` with a GET route for file downloads.**

```tsx
// ✅ Correct — direct browser download via GET
function handleExport() {
    const params = new URLSearchParams();
    params.append('date_from', dateFrom);
    params.append('date_to', dateTo);
    if (type) params.append('type', type);
    window.open(route('admin.feature.export') + '?' + params.toString(), '_blank');
}

// ❌ Wrong — Inertia can't handle binary responses
const { submit } = useFormHandler({
    url: route('admin.feature.export'),
    method: 'POST',  // Will reset form, no download
});
```

The corresponding controller route must be `GET`:
```php
Route::get('{feature}/export', [Controller::class, 'export'])->name('{feature}.export');
```


## Select Options — No Manual Placeholder

The `InputDiv` select component automatically adds a placeholder/empty-state option. **Never** manually add `{ label: 'Select ...', value: '' }` to the options array.

```tsx
// ✅ Correct — pass a pre-shaped options prop from the controller (no .map in the component)
<InputDiv
    type="select"
    label="Gender"
    name="gender"
    inputDivData={inputDivData}
    options={genderOptions}
/>

// ❌ Wrong — redundant placeholder option
<InputDiv
    type="select"
    label="Gender"
    name="gender"
    inputDivData={inputDivData}
    options={[
        { label: 'Select Gender', value: '' },
        ...genderOptions,
    ]}
/>
```


## Select Options — Always From Backend Props

**All select/dropdown options must be passed from the controller as props, already shaped as `[{ label, value }]`.** The frontend never hardcodes, constructs, or `.map()`s option arrays — it simply consumes the prop. Any mapping from a model to `{ label, value }` happens in the controller (for a fixed `select`) or the `*Options` service (for `select-source`), never in the `.tsx`.

**Note on entity lists:** the example below applies only to fixed, capped sets (`select`). A **growable** entity list (distributors, dealers, products, users) is NOT built this way — it uses `type="select-source"` with a `source` from an `*Options` service (see rule 6/6a). Do not `.map()` an entity collection into a `select`.

**Never pass PHP class names (fully-qualified or otherwise) to the frontend.** Use morph aliases, simple string identifiers, or numeric IDs as option values. The controller is responsible for mapping these back to actual classes.

```php
// ✅ Correct — controller builds a fixed, capped options set and passes it as a prop
return $this->render('{feature}/{role}/create', [
    'targetableTypes' => [
        ['label' => 'Distributor', 'value' => 'distributor'],
        ['label' => 'Dealer', 'value' => 'dealer'],
    ],
]);
```

```tsx
// ✅ Correct — frontend just uses the prop directly, no .map()
const { targetableTypes } = usePage<PageProps>().props;

<InputDiv
    type="select"
    label="Target Type"
    name="targetable_type"
    inputDivData={inputDivData}
    options={targetableTypes}
/>
```

```tsx
// ❌ Wrong — mapping a collection into options inside the component
<InputDiv
    type="select"
    label="Assignee"
    name="assignee_id"
    inputDivData={inputDivData}
    options={distributors.map((d) => ({ label: d.name, value: d.id }))}
/>
// ...and doubly wrong: distributors is a growable entity → use type="select-source" with a source
```

```tsx
// ❌ Wrong — hardcoded options with PHP class names in frontend
<InputDiv
    type="select"
    label="Target Type"
    name="targetable_type"
    inputDivData={inputDivData}
    options={[
        { label: 'Distributor', value: 'App\\Models\\Auth\\Distributor' },
        { label: 'Dealer', value: 'App\\Models\\Auth\\Dealer' },
    ]}
/>

// ❌ Wrong — hardcoded options array in frontend (even without class names)
<InputDiv
    type="select"
    label="Status"
    name="status"
    inputDivData={inputDivData}
    options={[
        { label: 'Active', value: 'active' },
        { label: 'Inactive', value: 'inactive' },
    ]}
/>
```


## File/Image Validation in Form Requests (Backend)

The frontend `useFormHandler` sends the existing image/file URL string (from `initialValues`) as FormData when the user does NOT upload a new file. This means Laravel receives a string like `"https://example.com/storage/image.jpg"` for file fields. If the validation rule includes `image` or `file`, it will **fail** because a string is not an uploaded file.

**Always use `$this->hasFile()` guards for file/image validation rules in Form Requests.** Only validate the field as a file when an actual file upload is present.

### Pattern

```php
// ✅ Correct — only validates when a new file is actually uploaded
public function rules(): array
{
    $rules = [
        'title' => 'required|string|max:255',
        'is_active' => 'required|in:0,1',
    ];

    if ($this->hasFile('image')) {
        $rules['image'] = 'image|mimes:jpeg,png,jpg,webp|max:5120';
    }

    if ($this->hasFile('attachment')) {
        $rules['attachment'] = 'file|max:5120|mimes:pdf,jpg,jpeg,png,xlsx';
    }

    return $rules;
}

// ❌ Wrong — fails when frontend sends existing URL string without new upload
public function rules(): array
{
    return [
        'title' => 'required|string|max:255',
        'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
        'is_active' => 'required|in:0,1',
    ];
}
```

### Rules

1. **Never** use `'nullable|image|...'` or `['nullable', 'image', ...]` directly — it fails when the frontend sends a URL string
2. **Always** wrap file/image validation in `if ($this->hasFile('field_name'))` OR strip the field in `prepareForValidation()`
3. For **Store** requests where the image is required: use `$this->hasFile('image')` with the rule (without `nullable`) — the controller/frontend already requires file selection on create
4. For **Update** requests: always use `hasFile()` guard — the image already exists and re-upload is optional
5. This applies to ALL file-type fields: `image`, `file`, `mimes`, `mimetypes`
