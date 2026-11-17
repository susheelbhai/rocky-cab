<?php

/**
 * Sorting Conventions Test
 *
 * Enforces `sorting-conventions`: no query may be ordered by `created_at` or
 * `updated_at`. Sorting must use the auto-increment `id`, so that rows written
 * inside one request/transaction — which share a timestamp to the second — come
 * back in a deterministic order.
 *
 * Scans the published app code, and the package sources too when running inside
 * the development workspace.
 */

use Illuminate\Support\Facades\File;

// ─── Forbidden patterns → why ─────────────────────────────────────────────────

$forbiddenSortPatterns = [
    '/->latest\(\s*\)/' => "bare ->latest() sorts by created_at — use ->latest('id')",
    '/->oldest\(\s*\)/' => "bare ->oldest() sorts by created_at — use ->oldest('id')",
    "/->(?:latest|oldest)\(\s*'(?:created_at|updated_at)'\s*\)/" => "latest()/oldest() on a timestamp — use ->latest('id') / ->oldest('id')",
    "/->orderBy(?:Desc)?\(\s*'(?:created_at|updated_at)'/" => "orderBy()/orderByDesc() on a timestamp — use ->orderBy('id') / ->orderByDesc('id')",
    '/\border\s+by\s+(?:created_at|updated_at)\b/i' => 'raw SQL ORDER BY on a timestamp — use ORDER BY id',
];

// ─── Approved exceptions ──────────────────────────────────────────────────────
// Only add an entry here with explicit human approval, and say why.
// Format: 'relative/path/To/File.php'

$allowedSortViolations = [
    //
];

// ─── Helpers ──────────────────────────────────────────────────────────────────

function sortingScanRoots(): array
{
    $roots = [
        base_path('app'),
        base_path('database'),
        base_path('routes'),
    ];

    // Development workspace: also guard the package sources these are published from.
    foreach (['susheelbhai/laravel-basekit', 'susheelbhai/laravel-ecom'] as $package) {
        foreach (['src', 'database', 'routes'] as $dir) {
            $path = base_path("{$package}/{$dir}");

            if (is_dir($path)) {
                $roots[] = $path;
            }
        }
    }

    return array_values(array_filter($roots, 'is_dir'));
}

function sortingPhpFiles(): array
{
    $files = [];

    foreach (sortingScanRoots() as $root) {
        foreach (File::allFiles($root) as $file) {
            if ($file->getExtension() === 'php') {
                $files[] = $file->getPathname();
            }
        }
    }

    return $files;
}

function sortingRelativePath(string $absolute): string
{
    return ltrim(str_replace(base_path(), '', $absolute), DIRECTORY_SEPARATOR);
}

/**
 * Comment lines are documentation, not queries — a rule explanation quoting
 * `ORDER BY created_at` must not fail the build.
 */
function sortingIsCommentLine(string $line): bool
{
    $trimmed = ltrim($line);

    foreach (['//', '*', '/*', '#'] as $prefix) {
        if (str_starts_with($trimmed, $prefix)) {
            return true;
        }
    }

    return false;
}

// ─── Test ─────────────────────────────────────────────────────────────────────

test('PHP: no query is sorted by created_at or updated_at', function () use ($forbiddenSortPatterns, $allowedSortViolations) {
    $violations = [];

    foreach (sortingPhpFiles() as $file) {
        $relativePath = sortingRelativePath($file);

        if (in_array($relativePath, $allowedSortViolations, true)) {
            continue;
        }

        // This test file states the forbidden patterns, so it must not scan itself.
        if (str_contains($relativePath, 'SortingConventionsTest.php')) {
            continue;
        }

        $lines = file($file, FILE_IGNORE_NEW_LINES);

        foreach ($lines as $index => $line) {
            if (sortingIsCommentLine($line)) {
                continue;
            }

            foreach ($forbiddenSortPatterns as $pattern => $reason) {
                if (preg_match($pattern, $line)) {
                    $lineNumber = $index + 1;
                    $violations[] = "{$relativePath}:{$lineNumber} — {$reason}";
                }
            }
        }
    }

    expect($violations)->toBeEmpty(
        'Found '.count($violations)." sorting-convention violation(s).\n".
        "Sort on the auto-increment `id`, never on a timestamp. If the table has no\n".
        "auto-increment `id`, ask before choosing a column — see `sorting-conventions`.\n\n".
        implode("\n", $violations)
    );
});
