# Component Conventions

## Shared Components

Shared components live in `resources/js/components/` and are NOT organized by feature:

```
resources/js/components/
├── auth/          # Auth-related shared components (ContinueWithSocial, etc.)
├── form/          # Form components (input, container, etc.)
├── layout/        # Layout components
├── navigation/    # Navigation components
├── notification/  # Notification components
├── table/         # Table components
├── ui/            # UI primitives (button, checkbox, etc.)
└── user/          # User-facing shared components
```

## Shared Code Locations

| Type | Location |
|------|----------|
| Components | `resources/js/components/` |
| Hooks | `resources/js/hooks/` |
| Layouts | `resources/js/layouts/{role}/` |
| Utilities | `resources/js/lib/` |
| Types | `resources/js/types/` |
| Themes | `resources/js/themes/` |
| Contexts | `resources/js/contexts/` |

## Page-Specific Components (REQUIRED)

Any page TSX file — `show.tsx`, `index.tsx`, `create.tsx`, `edit.tsx`, or any other — that grows beyond ~100 lines or has multiple distinct sections **must** be split into focused section components under a `components/` subfolder next to the page file.

**No page TSX file should contain inline table rows, inline form blocks, inline card sections, or multiple unrelated UI regions all in one file.**

### Directory Structure

```
pages/{feature}/{role}/{page}/
├── show.tsx                  ← thin orchestrator, ~50-80 lines
├── index.tsx                 ← thin orchestrator
├── create.tsx                ← thin orchestrator
├── edit.tsx                  ← thin orchestrator
└── components/
    ├── types.ts              ← shared types + helper functions for this page
    ├── SectionOneTable.tsx
    ├── SectionTwoForm.tsx
    └── SectionThreeSection.tsx
```

### What Goes Where

| File | Contains |
|------|----------|
| `{page}.tsx` | Layout, breadcrumbs, `usePage()` call, feature flags, and composition of section components only |
| `components/types.ts` | All TypeScript types for the page + shared helper functions (`formatDate`, `formatMoney`, `getStatusColor`, etc.) |
| `components/{Section}.tsx` | One focused section — its own table/card/form UI, imports types from `./types` |

### Page File Pattern

```tsx
import { Head, usePage } from '@inertiajs/react';
import AppLayout from '@/layouts/admin/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { type Order } from './components/types';
import OrderDetailsTable from './components/OrderDetailsTable';
import DeliveryAddressTable from './components/DeliveryAddressTable';
import PaymentInfoTable from './components/PaymentInfoTable';
import OrderItemsTable from './components/OrderItemsTable';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Orders', href: '/admin/order' },
    { title: 'Order Detail', href: '#' },
];

export default function Show() {
    const { order } = usePage<SharedData>().props as any as { order: Order };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Order #${order.order_number}`} />
            <OrderDetailsTable order={order} />
            <DeliveryAddressTable address={order.address} />
            <PaymentInfoTable payments={order.payments} />
            <OrderItemsTable items={order.items} />
        </AppLayout>
    );
}
```

### types.ts Pattern

```ts
// All page-specific types
export type Order = { ... };
export type OrderItem = { ... };
export type Address = { ... };

// Shared helper functions used across section components
export const formatDate = (dateString: string) => { ... };
export const formatMoney = (amount: number) => { ... };
export const getStatusColor = (status: string) => { ... };
```

### Section Component Pattern

```tsx
import Table from '@/components/table/table';
import TableCard from '@/components/table/table-card';
import TBody from '@/components/table/tbody';
import THead from '@/components/table/thead';
import { type Order, formatDate, formatMoney } from './types';

export default function OrderDetailsTable({ order }: { order: Order }) {
    return (
        <TableCard>
            <Table>
                <THead data={[...]} />
                <TBody>
                    {/* rows */}
                </TBody>
            </Table>
        </TableCard>
    );
}
```

### Page-Specific Component Rules

1. **Always** use page-specific components to keep page files manageable — applies to `show`, `index`, `create`, `edit`, and any other page
2. **Always** create a `components/` subfolder when a page has 2+ distinct sections or exceeds ~100 lines
3. **Always** put shared types and helpers in `components/types.ts` — never duplicate them across section files
4. **Always** import types with `from './types'` (relative) inside the components folder
5. **Always** keep the page TSX as a thin orchestrator — no inline table rows, no inline form logic, no inline card sections
6. Section components that are conditionally rendered should handle their own null/empty return — keep conditional logic minimal in the page file
7. If a section has internal state (e.g., a toggle form, loading state), keep that state inside the section component, not in the page file
8. Naming convention: `{Noun}{Type}.tsx` — e.g., `OrderDetailsTable`, `DeliveryAddressTable`, `PaymentInfoTable`, `ManualShippingSection`, `ProductFilterForm`

## General Rules

- Shared components are imported with `@/components/...`
- Page-specific components stay within their feature page directory under a `components/` subfolder
- Layouts are organized by role (admin, user, partner)
- Do NOT create feature-based subdirectories in shared code locations
- New cross-feature utilities go in the appropriate shared directory

## One Function/Component Per File (STRICT)

**Every `.tsx` file must export exactly ONE React component. Every `.ts` file must export exactly ONE function.** No exceptions.

### `.tsx` files (Components)

- Never define multiple React components (function components, arrow function components) in a single `.tsx` file
- If you need a helper sub-component, create a separate `.tsx` file for it
- The only functions allowed in a `.tsx` file besides the exported component are internal hooks or event handlers that are part of that component's logic (inside the component body)

### `.ts` files (Utilities/Logic)

- Every `.ts` file must export exactly ONE function
- If you have multiple related functions, create a separate `.ts` file for each
- Group related files in a folder
- Interfaces and types used by multiple files go in `types.ts` (this is the only exception — `types.ts` can export multiple types/interfaces)

### Exceptions

- `types.ts` — can export multiple types, interfaces, and constants (config arrays, enums)
- Internal closures/variables inside the one exported function body are fine

```tsx
// ✅ Correct — one component per file
// QrPreview.tsx
export default function QrPreview({ ... }) { return <div>...</div>; }

// ✅ Correct — one function per .ts file
// buildFullLayout.ts
export function buildFullLayout(options: PrintStickerOptions): string { ... }

// ✅ Correct — types.ts can have multiple exports
// types.ts
export type QrType = '...';
export interface QrTypeConfig { ... }
export const QR_TYPES: QrTypeConfig[] = [...];

// ❌ Wrong — multiple components in one .tsx file
export default function Parent() { return <Child />; }
function Child() { return <div>child</div>; }

// ❌ Wrong — multiple functions in one .ts file
export function buildFullLayout() { ... }
export function buildMinimalLayout() { ... }
export function buildSerialOnlyLayout() { ... }
```
