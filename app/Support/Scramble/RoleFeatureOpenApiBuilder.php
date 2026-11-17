<?php

namespace App\Support\Scramble;

class RoleFeatureOpenApiBuilder
{
    /**
     * @param  array<string, mixed>  $document
     * @return array<string, mixed>
     */
    public static function apply(array $document): array
    {
        /** @var array<string, array<string, string>> $tagsByRole */
        $tagsByRole = [];

        foreach ($document['paths'] ?? [] as $methods) {
            if (! is_array($methods)) {
                continue;
            }

            foreach ($methods as $operation) {
                if (! is_array($operation) || ! isset($operation['tags'][0])) {
                    continue;
                }

                $tag = $operation['tags'][0];

                if (! str_contains($tag, '.')) {
                    continue;
                }

                [$role, $feature] = explode('.', $tag, 2);
                $tagsByRole[$role][$tag] = $feature;
            }
        }

        if ($tagsByRole === []) {
            return $document;
        }

        $document['tags'] = self::buildTags($tagsByRole);
        $document['x-tagGroups'] = self::buildTagGroups($tagsByRole);

        return $document;
    }

    /**
     * @param  array<string, array<string, string>>  $tagsByRole
     * @return list<array{name: string, x-displayName: string}>
     */
    private static function buildTags(array $tagsByRole): array
    {
        $tags = [];

        foreach ($tagsByRole as $roleTags) {
            foreach ($roleTags as $tag => $feature) {
                $tags[$tag] = [
                    'name' => $tag,
                    'x-displayName' => RoleFeatureApiTagResolver::featureDisplayName($feature),
                ];
            }
        }

        uasort($tags, fn (array $left, array $right) => self::compareTags($left['name'], $right['name']));

        return array_values($tags);
    }

    /**
     * @param  array<string, array<string, string>>  $tagsByRole
     * @return list<array{name: string, tags: list<string>}>
     */
    private static function buildTagGroups(array $tagsByRole): array
    {
        $groups = [];

        foreach ($tagsByRole as $role => $roleTags) {
            if (! array_key_exists($role, RoleFeatureApiTagResolver::roleWeights())) {
                continue;
            }

            $tags = array_keys($roleTags);

            usort($tags, self::compareTags(...));

            $groups[] = [
                'name' => RoleFeatureApiTagResolver::roleDisplayName($role),
                'tags' => $tags,
            ];
        }

        usort($groups, fn (array $left, array $right) => RoleFeatureApiTagResolver::roleWeight(
            strtolower($left['name'])
        ) <=> RoleFeatureApiTagResolver::roleWeight(strtolower($right['name'])));

        return $groups;
    }

    private static function compareTags(string $left, string $right): int
    {
        [$leftRole, $leftFeature] = explode('.', $left, 2);
        [$rightRole, $rightFeature] = explode('.', $right, 2);

        $roleComparison = RoleFeatureApiTagResolver::roleWeight($leftRole)
            <=> RoleFeatureApiTagResolver::roleWeight($rightRole);

        if ($roleComparison !== 0) {
            return $roleComparison;
        }

        return RoleFeatureApiTagResolver::featureWeight($leftFeature)
            <=> RoleFeatureApiTagResolver::featureWeight($rightFeature);
    }
}
