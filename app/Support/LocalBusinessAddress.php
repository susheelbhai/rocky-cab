<?php

namespace App\Support;

class LocalBusinessAddress
{
    /**
     * Split a single-line office address into schema.org PostalAddress fields.
     *
     * The last comma segment is the region, the segment before it is the city
     * (a trailing PIN is lifted into postalCode), and the rest stays the street.
     *
     * @return array{ '@type': string, streetAddress: string, addressLocality?: string, addressRegion?: string, postalCode?: string }|null
     */
    public static function fromString(?string $address): ?array
    {
        $address = trim((string) $address);

        if ($address === '') {
            return null;
        }

        $result = [
            '@type' => 'PostalAddress',
            'streetAddress' => $address,
        ];

        if (preg_match('/\b(\d{6})\b/', $address, $pin) === 1) {
            $result['postalCode'] = $pin[1];
        }

        $parts = array_values(array_filter(
            array_map(trim(...), explode(',', $address)),
            static fn (string $part): bool => $part !== '',
        ));

        if (count($parts) < 2) {
            return $result;
        }

        $region = (string) array_pop($parts);
        $cityPart = trim((string) preg_replace('/[-–]\s*\d{6}\b/', '', (string) array_pop($parts)));

        if ($cityPart !== '') {
            $result['addressLocality'] = $cityPart;
        }

        if ($region !== '' && preg_match('/\d/', $region) !== 1) {
            $result['addressRegion'] = $region;
        }

        if ($parts !== []) {
            $result['streetAddress'] = implode(', ', $parts);
        }

        return $result;
    }

    /**
     * schema.org LocalBusiness built from config('app.*'), or null when no phone or address is set.
     *
     * @return array<string, mixed>|null
     */
    public static function localBusiness(?string $url = null): ?array
    {
        $address = is_string(config('app.address')) ? trim((string) config('app.address')) : '';
        $phone = is_string(config('app.phone')) ? trim((string) config('app.phone')) : '';
        $hours = is_string(config('app.working_hours')) ? trim((string) config('app.working_hours')) : '';
        $postalAddress = self::fromString($address !== '' ? $address : null);

        if ($postalAddress === null && $phone === '') {
            return null;
        }

        $sameAs = array_values(array_filter(array_map(
            static fn ($value) => is_string($value) ? trim($value) : '',
            [
                config('app.facebook'),
                config('app.instagram'),
                config('app.linkedin'),
                config('app.youtube'),
                config('app.twitter'),
            ],
        )));

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => (string) config('app.name'),
            'url' => $url ?? url('/'),
            'telephone' => $phone !== '' ? $phone : null,
            'openingHours' => $hours !== '' ? $hours : null,
            'address' => $postalAddress,
            'sameAs' => $sameAs !== [] ? $sameAs : null,
        ], static fn ($value) => $value !== null);
    }

    /**
     * schema.org FAQPage from grouped FAQ data ([{faqs: [{question, answer}]}]).
     *
     * @param  iterable<int, array<string, mixed>>  $groups
     * @return array<string, mixed>|null
     */
    public static function faqPage(iterable $groups): ?array
    {
        $entities = [];

        foreach ($groups as $group) {
            foreach ($group['faqs'] ?? [] as $faq) {
                $entities[] = [
                    '@type' => 'Question',
                    'name' => strip_tags((string) $faq['question']),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => strip_tags((string) $faq['answer']),
                    ],
                ];
            }
        }

        if ($entities === []) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    /**
     * Lines shown on the site: the street, then "City, Region PostalCode".
     *
     * @return list<string>
     */
    public static function lines(?string $address): array
    {
        $parsed = self::fromString($address);

        if ($parsed === null) {
            return [];
        }

        $locality = trim(implode(', ', array_filter([
            $parsed['addressLocality'] ?? null,
            $parsed['addressRegion'] ?? null,
        ])));

        if (! empty($parsed['postalCode'])) {
            $locality = trim($locality.' '.$parsed['postalCode']);
        }

        return array_values(array_filter([
            $parsed['streetAddress'],
            $locality,
        ], static fn (string $line): bool => $line !== ''));
    }
}
