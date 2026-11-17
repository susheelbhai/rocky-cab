---
inclusion: always
---

# UI Conventions

## Rounded Corners

- **Boxes/Containers**: Always use the `rounded-div` class for any box or container that needs rounded corners. Do NOT use Tailwind `rounded-*` utilities directly on containers.
- **Buttons**: Always use the `rounded-button` class for buttons. Do NOT use Tailwind `rounded-*` utilities directly on buttons.

These classes map to CSS custom properties (`--radius-div` and `--radius-button`) defined in `resources/css/app.css`, ensuring consistent theming across the app.

### Examples (TSX)

```tsx
// ✅ Correct — container
<div className="rounded-div border bg-card p-4">
    Content here
</div>

// ✅ Correct — button
<button className="rounded-button bg-primary text-primary-foreground px-4 py-2 cursor-pointer">
    Submit
</button>

// ❌ Wrong — never use rounded-* directly
<div className="rounded-lg border bg-card p-4">
    Content here
</div>

// ❌ Wrong — never use rounded-* directly on buttons
<button className="rounded-md bg-primary px-4 py-2">
    Submit
</button>
```

### Examples (Blade)

```blade
{{-- ✅ Correct — container --}}
<div class="rounded-div border bg-card p-4">
    Content here
</div>

{{-- ✅ Correct — button --}}
<button class="rounded-button bg-primary text-primary-foreground px-4 py-2 cursor-pointer">
    Submit
</button>

{{-- ✅ Correct — theme component (already uses rounded-div internally) --}}
<x-table.element.table-card>
    Content here
</x-table.element.table-card>

{{-- ❌ Wrong — never use rounded-* directly --}}
<div class="rounded-lg border bg-card p-4">
    Content here
</div>

{{-- ❌ Wrong — never use rounded-* directly on buttons --}}
<button class="rounded-md bg-primary px-4 py-2">
    Submit
</button>
```

## Colors

- **Always** use the color tokens defined in `resources/css/app.css` (e.g., `bg-primary`, `text-foreground`, `border-border`, `bg-card`, `text-muted-foreground`, etc.).
- **Never** use arbitrary/custom color values like `bg-[#ff0000]`, `text-[#333]`, or raw Tailwind palette colors like `bg-blue-500`, `text-gray-700`.
- The project defines a full design-token system with light and dark theme support. All colors must come from these tokens.

### Available Color Tokens

| Token | Usage |
|-------|-------|
| `background` / `background2` | Page backgrounds |
| `foreground` | Main text |
| `card` / `card-foreground` | Card surfaces |
| `primary` / `primary-foreground` | Primary actions, links |
| `secondary` / `secondary-foreground` | Secondary actions |
| `muted` / `muted-foreground` | Muted/subtle elements |
| `accent` / `accent-foreground` | Accent highlights |
| `destructive` / `destructive-foreground` | Destructive/error actions |
| `success` / `success-foreground` | Success states |
| `warning` / `warning-foreground` | Warning states |
| `border` | Borders |
| `input` / `input-bg` / `input-text` | Form inputs |
| `sidebar-*` | Sidebar elements |
| `header` / `header-foreground` | Header |
| `footer` / `footer-foreground` | Footer |

### Examples (TSX)

```tsx
// ✅ Correct
<div className="bg-card text-card-foreground border-border">
    <h2 className="text-foreground">Title</h2>
    <p className="text-muted-foreground">Description</p>
</div>

// ❌ Wrong — arbitrary colors
<div className="bg-white text-gray-900 border-gray-200">
    <h2 className="text-[#0e1339]">Title</h2>
</div>
```

### Examples (Blade)

```blade
{{-- ✅ Correct --}}
<div class="bg-card text-card-foreground border-border">
    <h2 class="text-foreground">Title</h2>
    <span class="text-muted-foreground">Description</span>
</div>

{{-- ❌ Wrong — arbitrary colors --}}
<div class="bg-white text-gray-900 border-gray-200">
    <h2 class="text-[#0e1339]">Title</h2>
</div>
```

## Paragraph Tags — Only for Real Paragraphs

**Never** use `<p>` for anything that is not an actual paragraph of prose. The project's base CSS applies `padding-bottom: 1.2rem` to every `<p>` (see the `base` layer in `resources/css/app.css`), so using `<p>` for short labels, single-line values, inline metadata, badges, or table-cell text introduces unwanted vertical spacing.

Use `<p>` ONLY for multi-sentence or flowing body text (descriptions, bios, article copy). For everything else use `<div>` or `<span>`:

- Labels and captions (e.g. "Consultation Fee", "Rating: 4.5 / 5") → `<div>` or `<span>`
- Single-line values / metadata (name subtitle, experience, status) → `<div>` or `<span>`
- Status text, counts, empty-state one-liners → `<div>` or `<span>`
- Anything inside a flex/grid row where you control spacing with gap/margin utilities → `<div>` or `<span>`

Rule of thumb: if you would not read it aloud as a sentence or two of prose, it is not a paragraph — do not use `<p>`.

### Examples (TSX)

```tsx
// ✅ Correct — labels/values are not paragraphs
<div className="text-sm text-muted-foreground">{doctor.specialization}</div>
<div className="text-sm text-muted-foreground">{experienceYears} years experience</div>
<span className="text-muted-foreground">Consultation Fee</span>

// ✅ Correct — a real paragraph of prose stays a <p>
<p className="text-sm text-muted-foreground">{doctor.bio}</p>

// ❌ Wrong — <p> on a one-line label picks up base padding-bottom: 1.2rem
<p className="text-sm text-muted-foreground">General Practice</p>
<p className="text-sm text-muted-foreground">No ratings yet</p>
```

### Examples (Blade)

```blade
{{-- ✅ Correct — label/value, not a paragraph --}}
<div class="text-sm text-muted-foreground">{{ $doctor->specialization }}</div>

{{-- ✅ Correct — real prose --}}
<p class="text-sm text-muted-foreground">{{ $doctor->bio }}</p>

{{-- ❌ Wrong — one-line label as <p> gains extra bottom spacing --}}
<p class="text-sm text-muted-foreground">No ratings yet</p>
```

## Cursor on Interactive Elements

**Every** element that is clickable or interactive **must** have `cursor-pointer` in its class list. No exceptions. This includes:

- `<button>` elements
- `<a>` links (including those styled as buttons)
- Clickable `<div>`, `<span>`, `<li>`, or any element with `onClick`, `onMouseDown`, or similar handlers
- Radio buttons, checkboxes, and their labels
- Dropdown triggers, toggles, tabs, accordions
- Icons or images that trigger actions
- Any element the user can click to do something

Disabled buttons must override with `disabled:cursor-not-allowed`:

### Examples (TSX)

```tsx
// ✅ Correct
<button className="cursor-pointer bg-primary text-primary-foreground rounded-button px-4 py-2">
    Submit
</button>

<a href="/about" className="cursor-pointer text-primary underline">
    About Us
</a>

<div onClick={handleClick} className="cursor-pointer bg-card p-4 rounded-div">
    Clickable card
</div>

<button disabled={loading} className="cursor-pointer disabled:cursor-not-allowed disabled:opacity-60 bg-primary rounded-button px-4 py-2">
    Loading...
</button>

// ❌ Wrong — missing cursor-pointer
<button className="bg-primary text-primary-foreground rounded-button px-4 py-2">
    Submit
</button>

<div onClick={handleClick} className="bg-card p-4 rounded-div">
    Clickable card
</div>
```

### Examples (Blade)

```blade
{{-- ✅ Correct --}}
<button type="submit" class="cursor-pointer bg-primary text-primary-foreground rounded-button px-4 py-2">
    Submit
</button>

<a href="{{ route('about') }}" class="cursor-pointer text-primary underline">
    About Us
</a>

<div @click="handleAction()" class="cursor-pointer bg-card p-4 rounded-div">
    Clickable card
</div>

{{-- ✅ Correct — disabled state --}}
<button type="submit" disabled class="cursor-pointer disabled:cursor-not-allowed disabled:opacity-60 bg-primary rounded-button px-4 py-2">
    Loading...
</button>

{{-- ❌ Wrong — missing cursor-pointer --}}
<button type="submit" class="bg-primary text-primary-foreground rounded-button px-4 py-2">
    Submit
</button>

<a href="{{ route('admin.resource.show', $id) }}" class="text-primary hover:underline">
    View
</a>
```

## Copy to Clipboard

**Always** use the `CopyButton` component from `@/components/Stock/CopyButton` for any copy-to-clipboard functionality. **Never** write inline clipboard logic (`navigator.clipboard.writeText()`, custom `useState` for copied state, etc.).

```tsx
import CopyButton from '@/components/Stock/CopyButton';

// ✅ Correct — use the shared component
<span>{someText}</span>
<CopyButton text={someText} />

// ✅ Correct — with extra spacing
<CopyButton text={serialNumber} className="ml-2" />

// ❌ Wrong — inline clipboard logic
const [copied, setCopied] = useState(false);
<button onClick={() => { navigator.clipboard.writeText(text); setCopied(true); }}>
    {copied ? <Check /> : <Copy />}
</button>
```

The `CopyButton` component accepts:
- `text` (required): the string to copy
- `className` (optional): additional CSS classes

## Confirmed Action Buttons

**Every** action button that performs a significant or irreversible operation (approve, reject, delete, scrap, exchange, submit, etc.) **must** use the `Button` component from `@/components/ui/button/button` with `method="post"` or `method="delete"` and custom confirm props. This ensures a SweetAlert2 confirmation dialog is shown before the action executes.

**Never** use raw `router.post()` or `router.delete()` with manual `useState` + `popAlert.confirm()` for simple action buttons. The `Button` component handles confirmation, processing state, and the router call internally.

### Available Props

| Prop | Type | Description |
|------|------|-------------|
| `method` | `'post'` \| `'delete'` | HTTP method (triggers confirmation + router call) |
| `href` | `string` | The route URL |
| `data` | `Record<string, unknown>` | Optional request body (defaults to `{}`) |
| `style` | `'primary'` \| `'success'` \| `'destructive'` \| `'warning'` \| `'secondary'` | Button color style |
| `confirmTitle` | `string` | Custom dialog title (optional, defaults to "Are you sure?") |
| `confirmText` | `string` | Custom dialog description (optional) |
| `confirmButtonText` | `string` | Custom confirm button label (optional) |
| `text` | `string` | Button label |
| `size` | `'small'` \| `'sm'` \| `'medium'` \| `'lg'` \| `'full'` | Button size |
| `disabled` | `boolean` | Disable the button |

### Examples

```tsx
import Button from '@/components/ui/button/button';

// ✅ Correct — simple post action with confirmation
<Button
    method="post"
    href={route('admin.resource.approve', id)}
    text="Approve"
    style="success"
    confirmTitle="Approve this request?"
    confirmText="The user will be notified."
    confirmButtonText="Yes, approve"
/>

// ✅ Correct — destructive action
<Button
    method="delete"
    href={route('admin.resource.destroy', id)}
    text="Delete"
    style="destructive"
    confirmTitle="Delete this record?"
    confirmText="This action cannot be undone."
    confirmButtonText="Yes, delete it"
/>

// ✅ Correct — post with body data
<Button
    method="post"
    href={route('admin.resource.exchange', id)}
    data={{ serial_number_id: selectedId }}
    text="Confirm Exchange"
    style="success"
    confirmTitle="Confirm Exchange?"
    confirmText="This will complete the exchange."
    confirmButtonText="Yes, exchange"
    disabled={!selectedId}
/>

// ❌ Wrong — manual router.post with useState
const [processing, setProcessing] = useState(false);
const handleApprove = () => {
    setProcessing(true);
    router.post(route('admin.resource.approve', id), {}, {
        onFinish: () => setProcessing(false),
    });
};
<button onClick={handleApprove} disabled={processing}>Approve</button>
```

### When to Use

- Approve / Reject actions
- Delete / Destroy actions
- Scrap / Archive actions
- Exchange / Transfer actions
- Any button that triggers a `router.post()` or `router.delete()` to a route with no complex form fields

### When NOT to Use

- Form submissions that use `useFormHandler` + `FormContainer` (use `popAlert.confirm()` directly in a `handleSubmit` wrapper for those)
- Actions that need `onSuccess` callbacks to reset complex local state that won't be reset by page reload
- Actions with conditional logic that can't be expressed as simple props

### Icon-Only Action Buttons (e.g., Delete in Table Rows)

For compact action buttons in table rows that show only an icon (no text label), pass the icon as a **child element** — never use `text=""`.

```tsx
import { Trash2 } from 'lucide-react';

// ✅ Correct — icon as child
<Button
    method="delete"
    href={route('admin.resource.destroy', id)}
    style="destructive"
    size="small"
    confirmTitle="Delete this record?"
    confirmText="This action cannot be undone."
    confirmButtonText="Yes, delete"
>
    <Trash2 className="h-4 w-4" />
</Button>

// ❌ Wrong — text="" renders a broken/empty button
<Button
    method="delete"
    href={route('admin.resource.destroy', id)}
    text=""
    style="destructive"
    size="small"
/>
```

## Page Container / Width

**Never hardcode an arbitrary page width** (`max-w-5xl`, `max-w-6xl`, `max-w-7xl`, `max-w-[...]`, `container mx-auto`, etc.) on a user-facing page's outer wrapper. **Always** wrap top-level page content in the shared container so every page shares one consistent width and horizontal padding. This applies to BOTH TSX and Blade and they must stay in sync.

- **TSX:** use `<Container>` from `@/components/ui/layout/container` (`mx-auto max-w-[1320px] px-4`) as the outer content wrapper. Pass spacing via `className` (e.g. `className="py-12"`); never override the max-width.
- **Blade:** use `<x-container>` (`resources/views/components/container.blade.php`, same `max-w-[1320px]`) — never a raw `mx-auto max-w-*` div.
- Full-bleed sections (hero backgrounds, colored bands) may span edge-to-edge, but their **inner** content still sits inside the container.
- For asymmetric two-column layouts (summary + form, sidebar + content), copy the ratio from an existing page — e.g. contact `info_form/v1.tsx` uses a single card with `grid md:grid-cols-5` → narrow side `md:col-span-2`, wide side `md:col-span-3`. Do NOT invent widths like `md:w-72` or `grid-cols-3`.

### Examples (TSX)

```tsx
// ✅ Correct
import { Container } from '@/components/ui/layout/container';
<Container className="py-12">
    {/* page content */}
</Container>

// ❌ Wrong — arbitrary hardcoded width
<div className="mx-auto max-w-6xl px-4 py-10">{/* ... */}</div>
<section className="container mx-auto max-w-5xl">{/* ... */}</section>
```

### Examples (Blade)

```blade
{{-- ✅ Correct --}}
<x-container class="py-12">
    {{-- page content --}}
</x-container>

{{-- ❌ Wrong — arbitrary hardcoded width --}}
<div class="mx-auto max-w-6xl px-4 py-10">{{-- ... --}}</div>
```
