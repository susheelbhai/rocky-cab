<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * File-based store for the in-app "sent mail" inbox (/mail_mock) — the
 * application equivalent of Mailpit, but reachable anywhere the app is (e.g.
 * other devices on the LAN). Every email the app sends is mirrored here in
 * addition to the real mailer (Mailpit/SMTP); this is additive and never
 * intercepts delivery.
 *
 * Messages are stored as individual JSON files under storage/app/mail_mock so
 * they survive `cache:clear` and can hold large HTML bodies + attachments.
 */
class MailInbox
{
    /** Maximum number of messages to retain (oldest are pruned). */
    private const MAX_MESSAGES = 100;

    public static function directory(): string
    {
        return storage_path('app/mail_mock');
    }

    /**
     * Persist a captured message and return its generated id.
     *
     * @param  array<string, mixed>  $message
     */
    public static function store(array $message): string
    {
        $dir = self::directory();
        File::ensureDirectoryExists($dir);

        $id = now()->format('YmdHisv').'-'.Str::random(6);
        $message['id'] = $id;
        $message['sent_at'] = $message['sent_at'] ?? now()->toDateTimeString();
        $message['read'] = false;

        // Precompute a plain-text snippet + size for the list view.
        $plain = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) ($message['text'] ?? $message['html'] ?? ''))));
        $message['snippet'] = Str::limit($plain, 140);
        $message['size'] = strlen((string) ($message['raw'] ?? $message['html'] ?? $message['text'] ?? ''));

        File::put($dir.'/'.$id.'.json', json_encode($message, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        self::prune();

        return $id;
    }

    /**
     * Return message summaries (without heavy bodies), newest first.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        $messages = [];

        foreach (self::files() as $file) {
            $data = self::decode($file);

            if ($data === null) {
                continue;
            }

            // Summary only — omit large bodies from the list view (snippet/size
            // are precomputed on store and kept).
            unset($data['html'], $data['text'], $data['raw'], $data['attachments']);
            $data['read'] = (bool) ($data['read'] ?? false);
            $messages[] = $data;
        }

        return $messages;
    }

    /**
     * Return a single full message by id.
     *
     * @return array<string, mixed>|null
     */
    public static function find(string $id): ?array
    {
        $id = basename($id); // guard against path traversal
        $path = self::directory().'/'.$id.'.json';

        if (! File::exists($path)) {
            return null;
        }

        return self::decode($path);
    }

    public static function clear(): void
    {
        $dir = self::directory();

        if (File::isDirectory($dir)) {
            File::cleanDirectory($dir);
        }
    }

    public static function delete(string $id): void
    {
        $id = basename($id); // guard against path traversal
        $path = self::directory().'/'.$id.'.json';

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public static function markRead(string $id): void
    {
        $message = self::find($id);

        if ($message === null || ($message['read'] ?? false) === true) {
            return;
        }

        $message['read'] = true;
        $path = self::directory().'/'.basename($id).'.json';
        File::put($path, json_encode($message, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public static function markAllRead(): void
    {
        foreach (self::files() as $file) {
            $data = self::decode($file);

            if ($data === null || ($data['read'] ?? false) === true) {
                continue;
            }

            $data['read'] = true;
            File::put($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        }
    }

    public static function unreadCount(): int
    {
        $count = 0;

        foreach (self::files() as $file) {
            $data = self::decode($file);

            if ($data !== null && ($data['read'] ?? false) !== true) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @return array<int, string> absolute file paths, newest first
     */
    private static function files(): array
    {
        $dir = self::directory();

        if (! File::isDirectory($dir)) {
            return [];
        }

        $files = glob($dir.'/*.json') ?: [];

        // Filenames are timestamp-prefixed, so reverse-sort = newest first.
        rsort($files);

        return $files;
    }

    /**
     * @return array<string, mixed>|null
     */
    private static function decode(string $path): ?array
    {
        $contents = File::get($path);
        $data = json_decode($contents, true);

        return is_array($data) ? $data : null;
    }

    private static function prune(): void
    {
        $files = self::files();

        foreach (array_slice($files, self::MAX_MESSAGES) as $old) {
            File::delete($old);
        }
    }
}
