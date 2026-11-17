<?php

namespace App\Support;

final class Subfeatures
{
    /**
     * Nested flag tree shared with Inertia and used to gate menu items.
     *
     * @return array<string, mixed>
     */
    public static function tree(): array
    {
        return [
            'features' => [
                'cab' => (bool) config('features.cab', false),
                'pricing' => (bool) config('features.pricing', false),
            ],
            'auth' => [
                'two_factor' => TwoFactorAuth::flags(),
                'email_verification' => EmailVerification::flags(),
            ],
        ];
    }

    public static function enabled(?string $path): bool
    {
        if ($path === null || $path === '') {
            return true;
        }

        return (bool) data_get(self::tree(), $path);
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    public static function filterMenu(array $items): array
    {
        $filtered = [];

        foreach ($items as $item) {
            $path = isset($item['subfeature']) ? (string) $item['subfeature'] : null;

            if (! self::enabled($path)) {
                continue;
            }

            $hasChildren = ! empty($item['children']) && is_array($item['children']);
            $hasSubGroups = ! empty($item['sub_groups']) && is_array($item['sub_groups']);

            // Leaf item: drop it when its route no longer exists.
            // Mirrors the TSX route-existence filter (filterMenuItems / routeExists).
            if (! $hasChildren && ! $hasSubGroups) {
                if (! empty($item['route']) && ! \Illuminate\Support\Facades\Route::has($item['route'])) {
                    continue;
                }

                $filtered[] = $item;

                continue;
            }

            if ($hasChildren) {
                $item['children'] = self::filterMenu($item['children']);
            }

            if ($hasSubGroups) {
                foreach ($item['sub_groups'] as $i => $group) {
                    if (! empty($group['children']) && is_array($group['children'])) {
                        $item['sub_groups'][$i]['children'] = self::filterMenu($group['children']);
                    }
                }

                // Drop sub-groups whose children were all filtered out.
                $item['sub_groups'] = array_values(array_filter(
                    $item['sub_groups'],
                    static fn ($group) => ! empty($group['children'])
                ));
            }

            // Prune a parent left with no navigable children/sub-groups
            // and no route/href target of its own.
            $hasOwnTarget = ! empty($item['href'])
                || (! empty($item['route']) && \Illuminate\Support\Facades\Route::has($item['route']));

            if (empty($item['children']) && empty($item['sub_groups']) && ! $hasOwnTarget) {
                continue;
            }

            $filtered[] = $item;
        }

        return $filtered;
    }
}
