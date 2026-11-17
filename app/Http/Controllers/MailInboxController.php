<?php

namespace App\Http\Controllers;

use App\Support\MailInbox;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Unified in-app mock message inbox (/mock_message) — a Mailpit-style two-pane
 * viewer with a channel tab bar (Email | SMS | WhatsApp). Email is backed by
 * this package's MailInbox; SMS and WhatsApp are backed by the laravel-sms and
 * laratsapp packages when installed (resolved via class_exists so basekit never
 * hard-depends on them). Registered only in non-production.
 */
class MailInboxController extends Controller
{
    private const SMS_INBOX = \Susheelbhai\Sms\Support\MockInbox::class;

    private const WHATSAPP_INBOX = \Susheelbhai\WhatsApp\Support\MockInbox::class;

    public function index(): Response
    {
        return response($this->shell())
            ->header('Content-Type', 'text/html')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    public function messages(Request $request): JsonResponse
    {
        $channel = $this->channel($request->query('channel'));
        $store = $this->store($channel);

        if ($store === null) {
            return response()->json(['unread' => 0, 'total' => 0, 'messages' => []]);
        }

        $search = trim((string) $request->query('q', ''));
        $messages = $store::all();

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $messages = array_values(array_filter($messages, fn (array $m) => str_contains(
                mb_strtolower($this->haystack($channel, $m)),
                $needle
            )));
        }

        return response()->json([
            'unread' => $store::unreadCount(),
            'total' => count($messages),
            'counts' => $this->allUnreadCounts(),
            'messages' => array_map(fn (array $m) => $this->summary($channel, $m), $messages),
        ]);
    }

    public function message(Request $request, string $id): JsonResponse
    {
        $channel = $this->channel($request->query('channel'));
        $store = $this->store($channel);

        if ($store === null) {
            return response()->json(['error' => 'Channel unavailable'], 404);
        }

        $m = $store::find($id);

        if ($m === null) {
            return response()->json(['error' => 'Message not found'], 404);
        }

        $store::markRead($id);

        return response()->json([
            'id' => $m['id'] ?? '',
            'html_fragment' => $channel === 'email'
                ? $this->renderMailFragment($m)
                : $this->renderTextFragment($channel, $m),
            'unread' => $store::unreadCount(),
            'counts' => $this->allUnreadCounts(),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $store = $this->store($this->channel($request->query('channel')));

        if ($store !== null) {
            $store::markAllRead();
        }

        return response()->json(['unread' => 0, 'counts' => $this->allUnreadCounts()]);
    }

    public function destroy(Request $request, string $id): RedirectResponse|JsonResponse
    {
        $store = $this->store($this->channel($request->query('channel')));

        if ($store !== null) {
            $store::delete($id);
        }

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'counts' => $this->allUnreadCounts()]);
        }

        return redirect()->route('mock.message.inbox');
    }

    public function clear(Request $request): RedirectResponse|JsonResponse
    {
        $store = $this->store($this->channel($request->query('channel')));

        if ($store !== null) {
            $store::clear();
        }

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'counts' => $this->allUnreadCounts()]);
        }

        return redirect()->route('mock.message.inbox');
    }

    // ---- channel resolution -------------------------------------------------

    private function channel(?string $channel): string
    {
        $channel = strtolower((string) $channel);

        return in_array($channel, ['email', 'sms', 'whatsapp'], true) ? $channel : 'email';
    }

    /**
     * @return class-string|null the inbox store class for the channel, or null
     *                           if the backing package isn't installed
     */
    private function store(string $channel): ?string
    {
        return match ($channel) {
            'sms' => class_exists(self::SMS_INBOX) ? self::SMS_INBOX : null,
            'whatsapp' => class_exists(self::WHATSAPP_INBOX) ? self::WHATSAPP_INBOX : null,
            default => MailInbox::class,
        };
    }

    /**
     * @return array<string, mixed> available channels (present + unread counts)
     */
    private function availableChannels(): array
    {
        return [
            'email' => ['label' => 'Email', 'available' => true],
            'sms' => ['label' => 'SMS', 'available' => class_exists(self::SMS_INBOX)],
            'whatsapp' => ['label' => 'WhatsApp', 'available' => class_exists(self::WHATSAPP_INBOX)],
        ];
    }

    /**
     * @return array<string, int>
     */
    private function allUnreadCounts(): array
    {
        $counts = ['email' => MailInbox::unreadCount()];
        $counts['sms'] = class_exists(self::SMS_INBOX) ? (self::SMS_INBOX)::unreadCount() : 0;
        $counts['whatsapp'] = class_exists(self::WHATSAPP_INBOX) ? (self::WHATSAPP_INBOX)::unreadCount() : 0;

        return $counts;
    }

    /**
     * @param  array<string, mixed>  $m
     */
    private function haystack(string $channel, array $m): string
    {
        if ($channel === 'email') {
            return implode(' ', [$m['subject'] ?? '', $m['snippet'] ?? '', implode(' ', $m['to'] ?? []), implode(' ', $m['from'] ?? [])]);
        }

        return implode(' ', [$m['message'] ?? '', $m['phone'] ?? '']);
    }

    /**
     * @param  array<string, mixed>  $m
     * @return array<string, mixed>
     */
    private function summary(string $channel, array $m): array
    {
        if ($channel === 'email') {
            return [
                'id' => $m['id'] ?? '',
                'title' => implode(', ', $m['from'] ?? []),
                'subtitle' => 'to '.implode(', ', $m['to'] ?? []),
                'subject' => $m['subject'] ?: '(no subject)',
                'snippet' => $m['snippet'] ?? '',
                'read' => (bool) ($m['read'] ?? false),
                'size' => $this->formatBytes((int) ($m['size'] ?? 0)),
                'sent_at' => $m['sent_at'] ?? '',
            ];
        }

        $label = $channel === 'sms' ? 'SMS' : 'WhatsApp';
        $otp = $this->resolveOtp($m);

        return [
            'id' => $m['id'] ?? '',
            'title' => 'to +'.($m['phone'] ?? ''),
            'subtitle' => strtoupper((string) ($m['type'] ?? 'text')),
            'subject' => $otp ? $label.' code: '.$otp : $label.' message',
            'snippet' => $m['snippet'] ?? '',
            'read' => (bool) ($m['read'] ?? false),
            'size' => $this->formatBytes((int) ($m['size'] ?? 0)),
            'sent_at' => $m['sent_at'] ?? '',
        ];
    }

    // ---- reading-pane fragments --------------------------------------------

    /**
     * @param  array<string, mixed>  $m
     */
    private function renderMailFragment(array $m): string
    {
        $subject = e($m['subject'] ?: '(no subject)');
        $from = e(implode(', ', $m['from'] ?? []));
        $to = e(implode(', ', $m['to'] ?? []));
        $cc = e(implode(', ', $m['cc'] ?? []));
        $sentAt = e($m['sent_at'] ?? '');
        $id = e((string) ($m['id'] ?? ''));
        $html = (string) ($m['html'] ?? '');
        $text = (string) ($m['text'] ?? '');
        $raw = (string) ($m['raw'] ?? '');

        $htmlAttr = e($html);
        $textEsc = e($text !== '' ? $text : '(no plain-text part)');
        $rawEsc = e($raw !== '' ? $raw : '(raw source unavailable)');

        $otpBlock = $this->otpBlock($this->detectOtp($text !== '' ? $text : strip_tags($html)));
        $ccRow = $cc !== '' ? '<div class="hrow"><span class="k">Cc</span><span class="v">'.$cc.'</span></div>' : '';
        $attachmentsBlock = $this->attachmentsBlock($m['attachments'] ?? []);

        return <<<HTML
        <div class="msg-toolbar">
            <div class="msg-subject">{$subject}</div>
            <button type="button" class="danger" onclick="deleteMessage('{$id}')">Delete</button>
        </div>
        <div class="headers">
            <div class="hrow"><span class="k">From</span><span class="v">{$from}</span></div>
            <div class="hrow"><span class="k">To</span><span class="v">{$to}</span></div>
            {$ccRow}
            <div class="hrow"><span class="k">Date</span><span class="v">{$sentAt}</span></div>
        </div>
        {$otpBlock}
        {$attachmentsBlock}
        <div class="tabs">
            <button class="tab active" onclick="showTab(event,'html')">HTML</button>
            <button class="tab" onclick="showTab(event,'text')">Text</button>
            <button class="tab" onclick="showTab(event,'raw')">Raw</button>
        </div>
        <div id="tab-html" class="panel active">
            <iframe id="mail-frame" class="mail-frame" sandbox="allow-same-origin allow-popups allow-popups-to-escape-sandbox" srcdoc="{$htmlAttr}" onload="resizeFrame(this)"></iframe>
        </div>
        <div id="tab-text" class="panel"><pre>{$textEsc}</pre></div>
        <div id="tab-raw" class="panel"><pre>{$rawEsc}</pre></div>
        HTML;
    }

    /**
     * @param  array<string, mixed>  $m
     */
    private function renderTextFragment(string $channel, array $m): string
    {
        $label = $channel === 'sms' ? 'SMS' : 'WhatsApp';
        $phone = e((string) ($m['phone'] ?? ''));
        $type = e(strtoupper((string) ($m['type'] ?? 'text')));
        $sentAt = e($m['sent_at'] ?? '');
        $id = e((string) ($m['id'] ?? ''));
        $body = e((string) ($m['message'] ?? ''));
        $otpBlock = $this->otpBlock($this->resolveOtp($m));

        return <<<HTML
        <div class="msg-toolbar">
            <div class="msg-subject">{$label} message</div>
            <button type="button" class="danger" onclick="deleteMessage('{$id}')">Delete</button>
        </div>
        <div class="headers">
            <div class="hrow"><span class="k">To</span><span class="v">+{$phone}</span></div>
            <div class="hrow"><span class="k">Type</span><span class="v">{$type}</span></div>
            <div class="hrow"><span class="k">Date</span><span class="v">{$sentAt}</span></div>
        </div>
        {$otpBlock}
        <div class="sms-body">{$body}</div>
        HTML;
    }

    private function otpBlock(?string $otp): string
    {
        if ($otp === null) {
            return '';
        }

        $otpVal = e($otp);

        return <<<OTP
        <div class="otp-row">
            <span class="otp-label">Detected code</span>
            <span class="otp">{$otpVal}</span>
            <button type="button" class="copy" onclick="copyOtp(this, '{$otpVal}')" title="Copy code">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
            </button>
        </div>
        OTP;
    }

    /**
     * @param  mixed  $attachments
     */
    private function attachmentsBlock($attachments): string
    {
        if (! is_array($attachments) || $attachments === []) {
            return '';
        }

        $items = '';
        foreach ($attachments as $att) {
            $name = e($att['filename'] ?? 'attachment');
            $ctype = e($att['content_type'] ?? '');
            $size = (int) ($att['size'] ?? 0);
            $items .= '<li>'.$name.' <span class="att-meta">'.$ctype.' · '.e($this->formatBytes($size)).'</span></li>';
        }

        return '<div class="attachments"><div class="k">Attachments</div><ul>'.$items.'</ul></div>';
    }

    private function shell(): string
    {
        $appName = e(config('app.name', 'App'));
        $csrf = e(csrf_token());

        $tabs = '';
        foreach ($this->availableChannels() as $key => $meta) {
            if (! $meta['available']) {
                continue;
            }
            $active = $key === 'email' ? ' active' : '';
            $label = e($meta['label']);
            $tabs .= '<button class="ch-tab'.$active.'" data-channel="'.$key.'" onclick="switchChannel(\''.$key.'\')">'.$label.' <span class="tab-badge" id="badge-'.$key.'">0</span></button>';
        }

        return <<<HTML
        <!doctype html>
        <html lang="en">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Message Inbox — {$appName}</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            {$this->styles()}
        </head>
        <body>
            <div class="topbar">
                <div class="topbar-brand">Message Inbox</div>
                <div class="ch-tabs">{$tabs}</div>
                <button type="button" class="theme-toggle" id="theme-toggle" onclick="cycleTheme()" title="Toggle theme">
                    <span class="theme-icon" id="theme-icon"></span>
                    <span class="theme-label" id="theme-label"></span>
                </button>
            </div>
            <div class="app">
                <aside class="sidebar">
                    <button class="nav active"><span class="nav-icon">✉</span> Inbox <span class="badge" id="unread-badge">0</span></button>
                    <button class="nav" onclick="markAllRead()"><span class="nav-icon">✓</span> Mark all read</button>
                    <button class="nav danger-text" onclick="clearAll()"><span class="nav-icon">🗑</span> Delete all</button>
                    <div class="side-foot">{$appName}</div>
                </aside>
                <section class="list-col">
                    <div class="list-head">
                        <input type="search" id="search" placeholder="Search…" oninput="debouncedLoad()">
                        <span class="count" id="count"></span>
                    </div>
                    <div id="list" class="list"></div>
                </section>
                <section class="body-col">
                    <button type="button" class="back-btn" onclick="backToList()">&larr; Inbox</button>
                    <div id="body" class="body-empty">Select a message to read it here.</div>
                </section>
            </div>
            <script>
                const CSRF = '{$csrf}';
                let channel = 'email';
                let currentId = null;

                // ---- appearance (light / dark / system) ----
                const THEME_KEY = 'mock_message_theme';
                const THEME_ORDER = ['light', 'dark', 'system'];
                const THEME_ICONS = {
                    light: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path></svg>',
                    dark: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>',
                    system: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><path d="M8 21h8M12 17v4"></path></svg>',
                };
                const THEME_LABELS = { light: 'Light', dark: 'Dark', system: 'System' };
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)');

                function storedTheme() {
                    const t = localStorage.getItem(THEME_KEY);
                    return THEME_ORDER.includes(t) ? t : 'system';
                }
                function applyTheme(theme) {
                    const resolved = theme === 'system' ? (prefersDark.matches ? 'dark' : 'light') : theme;
                    document.documentElement.setAttribute('data-theme', resolved);
                    const icon = document.getElementById('theme-icon');
                    const label = document.getElementById('theme-label');
                    if (icon) icon.innerHTML = THEME_ICONS[theme];
                    if (label) label.textContent = THEME_LABELS[theme];
                }
                function cycleTheme() {
                    const next = THEME_ORDER[(THEME_ORDER.indexOf(storedTheme()) + 1) % THEME_ORDER.length];
                    localStorage.setItem(THEME_KEY, next);
                    applyTheme(next);
                }
                prefersDark.addEventListener('change', () => { if (storedTheme() === 'system') applyTheme('system'); });
                applyTheme(storedTheme());

                // ---- confirmation dialog (SweetAlert2, mirrors app popAlert.confirm) ----
                function cssVar(name, fallback) {
                    const v = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
                    return v || fallback;
                }
                async function popConfirm(title, text, confirmButtonText) {
                    if (!window.Swal) return window.confirm(text || title);
                    const result = await Swal.fire({
                        title,
                        text,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: cssVar('--danger', '#dc2626'),
                        cancelButtonColor: cssVar('--text-muted', '#64748b'),
                        confirmButtonText: confirmButtonText || 'Yes, proceed',
                        cancelButtonText: 'Cancel',
                    });
                    return result.isConfirmed;
                }

                function api(path) { return path + (path.includes('?') ? '&' : '?') + 'channel=' + channel; }

                function timeAgo(dt) {
                    const then = new Date(dt.replace(' ', 'T'));
                    const s = Math.floor((Date.now() - then.getTime()) / 1000);
                    if (isNaN(s)) return dt;
                    if (s < 60) return s + 's ago';
                    if (s < 3600) return Math.floor(s/60) + 'm ago';
                    if (s < 86400) return Math.floor(s/3600) + 'h ago';
                    return Math.floor(s/86400) + 'd ago';
                }

                function switchChannel(ch) {
                    if (ch === channel) return;
                    channel = ch;
                    currentId = null;
                    document.body.classList.remove('viewing');
                    document.querySelectorAll('.ch-tab').forEach(t => t.classList.toggle('active', t.dataset.channel === ch));
                    document.getElementById('body').className = 'body-empty';
                    document.getElementById('body').innerHTML = 'Select a message to read it here.';
                    document.getElementById('search').value = '';
                    loadList();
                }

                function applyCounts(counts) {
                    if (!counts) return;
                    ['email','sms','whatsapp'].forEach(c => {
                        const b = document.getElementById('badge-' + c);
                        if (b) b.textContent = counts[c] ?? 0;
                    });
                    document.getElementById('unread-badge').textContent = counts[channel] ?? 0;
                }

                async function loadList() {
                    const q = document.getElementById('search').value;
                    const res = await fetch(api('/mock_message/messages?q=' + encodeURIComponent(q)), { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    applyCounts(data.counts);
                    document.getElementById('count').textContent = data.total + ' message' + (data.total === 1 ? '' : 's');
                    const list = document.getElementById('list');
                    if (!data.messages.length) { list.innerHTML = '<div class="empty">No messages captured yet.</div>'; return; }
                    list.innerHTML = data.messages.map(m => `
                        <div class="row \${m.read ? 'read' : 'unread'} \${m.id === currentId ? 'selected' : ''}" onclick="openMessage('\${m.id}')">
                            <div class="row-top">
                                <span class="dot"></span>
                                <span class="from">\${escapeHtml(m.title)}</span>
                                <span class="time">\${timeAgo(m.sent_at)}</span>
                            </div>
                            <div class="subject">\${escapeHtml(m.subject)}</div>
                            <div class="snippet">\${escapeHtml(m.snippet)}</div>
                            <div class="row-meta">
                                <span class="to">\${escapeHtml(m.subtitle)}</span>
                                <span class="size">\${m.size}</span>
                            </div>
                        </div>
                    `).join('');
                }

                async function openMessage(id) {
                    currentId = id;
                    document.querySelectorAll('.row').forEach(r => r.classList.remove('selected'));
                    const res = await fetch(api('/mock_message/messages/' + id), { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) { document.getElementById('body').innerHTML = '<div class="body-empty">Message not found.</div>'; return; }
                    const data = await res.json();
                    const body = document.getElementById('body');
                    body.className = '';
                    body.innerHTML = data.html_fragment;
                    applyCounts(data.counts);
                    const frame = document.getElementById('mail-frame');
                    if (frame) frame.addEventListener('load', () => resizeFrame(frame));
                    document.body.classList.add('viewing');
                    const bodyCol = document.querySelector('.body-col');
                    if (bodyCol) bodyCol.scrollTop = 0;
                    window.scrollTo(0, 0);
                    loadList();
                }
                function backToList() {
                    document.body.classList.remove('viewing');
                    currentId = null;
                    document.querySelectorAll('.row').forEach(r => r.classList.remove('selected'));
                }

                async function markAllRead() {
                    await fetch(api('/mock_message/read-all'), { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
                    loadList();
                }
                async function clearAll() {
                    if (!await popConfirm('Delete all messages?', 'Delete all messages in this channel? This cannot be undone.', 'Yes, delete all')) return;
                    await fetch(api('/mock_message'), { method: 'POST', headers: mutHeaders(), body: JSON.stringify({ _method: 'DELETE' }) });
                    resetBody(); loadList();
                }
                async function deleteMessage(id) {
                    if (!await popConfirm('Delete this message?', "You won't be able to revert this!", 'Yes, delete')) return;
                    await fetch(api('/mock_message/' + id), { method: 'POST', headers: mutHeaders(), body: JSON.stringify({ _method: 'DELETE' }) });
                    if (currentId === id) resetBody();
                    loadList();
                }
                function mutHeaders() { return { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }; }
                function resetBody() { currentId = null; document.body.classList.remove('viewing'); const b = document.getElementById('body'); b.className = 'body-empty'; b.innerHTML = 'Select a message to read it here.'; }

                function showTab(e, name) {
                    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                    document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
                    e.target.classList.add('active');
                    document.getElementById('tab-' + name).classList.add('active');
                    if (name === 'html') resizeFrame(document.getElementById('mail-frame'));
                }
                function resizeFrame(frame) {
                    if (!frame) return;
                    try {
                        const doc = frame.contentDocument || frame.contentWindow.document;
                        const h = Math.max(doc.body ? doc.body.scrollHeight : 0, doc.documentElement ? doc.documentElement.scrollHeight : 0);
                        if (h > 0) frame.style.height = (h + 24) + 'px';
                        prepareMailLinks(doc);
                    } catch (e) {}
                }
                function prepareMailLinks(doc) {
                    if (!doc) return;
                    doc.querySelectorAll('a[href]').forEach(a => {
                        const href = a.getAttribute('href') || '';
                        if (!/^https?:/i.test(href)) return;
                        a.setAttribute('target', '_blank');
                        a.setAttribute('rel', 'noopener noreferrer');
                    });
                }
                function copyOtp(btn, code) {
                    const done = () => { btn.classList.add('copied'); setTimeout(() => btn.classList.remove('copied'), 1200); };
                    if (navigator.clipboard && navigator.clipboard.writeText) navigator.clipboard.writeText(code).then(done).catch(() => fallbackCopy(code, done));
                    else fallbackCopy(code, done);
                }
                function fallbackCopy(code, done) {
                    const ta = document.createElement('textarea'); ta.value = code; ta.style.position='fixed'; ta.style.opacity='0';
                    document.body.appendChild(ta); ta.select();
                    try { document.execCommand('copy'); done(); } catch (e) {}
                    document.body.removeChild(ta);
                }
                function escapeHtml(s) { return (s || '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }

                let debounceTimer = null;
                function debouncedLoad() { clearTimeout(debounceTimer); debounceTimer = setTimeout(loadList, 250); }

                loadList();
                setInterval(loadList, 5000);
            </script>
        </body>
        </html>
        HTML;
    }

    /**
     * Resolve the OTP for an SMS/WhatsApp message: trust an explicitly recorded
     * code (e.g. from Sms::sendOtp), otherwise detect one from the body with the
     * keyword-aware matcher so phone numbers are not misread as codes.
     *
     * @param  array<string, mixed>  $m
     */
    private function resolveOtp(array $m): ?string
    {
        $explicit = $m['otp'] ?? null;

        if ($explicit !== null && $explicit !== '') {
            return (string) $explicit;
        }

        return $this->detectOtp((string) ($m['message'] ?? ''));
    }

    private function detectOtp(string $body): ?string
    {
        $normalized = (string) preg_replace('/\s+/', ' ', $body);

        if (preg_match('/(?:verification\s*code|one[\s-]*time\s*(?:code|password)|otp|pin|code)\b(?:[a-z\s:\-]{0,45})?(?<![\d+(\-])(\d{4,8})(?![\d)\-])/i', $normalized, $m)) {
            return $m[1];
        }

        return null;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes.' B';
        }

        if ($bytes < 1024 * 1024) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / (1024 * 1024), 1).' MB';
    }

    private function styles(): string
    {
        return <<<'CSS'
        <style>
            :root {
                color-scheme: dark;
                --bg: #0f1720;
                --topbar-bg: #0c141c;
                --panel-bg: #131c26;
                --surface: #1b2733;
                --border: #22303c;
                --border-soft: #1a2530;
                --input-bg: #131c26;
                --input-border: #2a3946;
                --text: #e9edef;
                --text-strong: #ffffff;
                --text-muted: #8696a0;
                --text-subtle: #c7d0d9;
                --text-faint: #62727f;
                --text-snippet: #7d8b98;
                --subject: #dfe6ec;
                --accent: #4f9cf9;
                --accent-text: #ffffff;
                --hover: #1c2733;
                --nav-active: #223140;
                --row-hover: #16212c;
                --row-selected: #1c2c3a;
                --otp-bg: #0f1720;
                --copy-bg: #2a3946;
                --copy-hover: #34434f;
                --danger: #ef5350;
                --danger-text: #ef7a7a;
                --success: #16a34a;
            }
            :root[data-theme="light"] {
                color-scheme: light;
                --bg: #f3f4f6;
                --topbar-bg: #ffffff;
                --panel-bg: #ffffff;
                --surface: #f8fafc;
                --border: #e2e8f0;
                --border-soft: #eef2f6;
                --input-bg: #ffffff;
                --input-border: #cbd5e1;
                --text: #1e293b;
                --text-strong: #0f172a;
                --text-muted: #64748b;
                --text-subtle: #334155;
                --text-faint: #94a3b8;
                --text-snippet: #64748b;
                --subject: #1e293b;
                --accent: #2563eb;
                --accent-text: #ffffff;
                --hover: #f1f5f9;
                --nav-active: #e2e8f0;
                --row-hover: #f1f5f9;
                --row-selected: #e0edff;
                --otp-bg: #f1f5f9;
                --copy-bg: #e2e8f0;
                --copy-hover: #cbd5e1;
                --danger: #ef4444;
                --danger-text: #dc2626;
                --success: #16a34a;
            }
            * { box-sizing: border-box; }
            body { font-family: ui-sans-serif, system-ui, -apple-system, sans-serif; margin: 0; background: var(--bg); color: var(--text); overflow-x: hidden; }
            .topbar { display: flex; align-items: center; gap: 20px; background: var(--topbar-bg); border-bottom: 1px solid var(--border); padding: 0 16px; height: 52px; }
            .topbar-brand { font-weight: 700; font-size: 15px; }
            .ch-tabs { display: flex; gap: 4px; }
            .ch-tab { background: transparent; border: 0; color: var(--text-muted); padding: 8px 14px; border-radius: 8px 8px 0 0; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; border-bottom: 2px solid transparent; }
            .ch-tab:hover { color: var(--text-subtle); }
            .ch-tab.active { color: var(--text-strong); border-bottom-color: var(--accent); }
            .tab-badge { background: var(--accent); color: var(--accent-text); font-size: 10px; font-weight: 700; padding: 1px 7px; border-radius: 999px; }
            .theme-toggle { margin-left: auto; display: inline-flex; align-items: center; gap: 6px; background: transparent; border: 1px solid var(--border); color: var(--text-subtle); padding: 6px 12px; border-radius: 8px; font-size: 13px; cursor: pointer; line-height: 0; }
            .theme-toggle:hover { background: var(--hover); color: var(--text-strong); }
            .theme-toggle .theme-label { line-height: 1; font-size: 13px; }
            .app { display: grid; grid-template-columns: 220px 360px 1fr; height: calc(100vh - 52px); }
            .sidebar { background: var(--panel-bg); border-right: 1px solid var(--border); padding: 16px 12px; display: flex; flex-direction: column; gap: 4px; }
            .nav { display: flex; align-items: center; gap: 8px; background: transparent; border: 0; color: var(--text-subtle); text-align: left; padding: 9px 10px; border-radius: 8px; font-size: 14px; cursor: pointer; width: 100%; }
            .nav:hover { background: var(--hover); }
            .nav.active { background: var(--nav-active); color: var(--text-strong); font-weight: 600; }
            .nav-icon { width: 18px; text-align: center; }
            .badge { margin-left: auto; background: var(--accent); color: var(--accent-text); font-size: 11px; font-weight: 700; padding: 1px 8px; border-radius: 999px; }
            .danger-text { color: var(--danger-text); }
            .side-foot { margin-top: auto; font-size: 11px; color: var(--text-faint); padding: 10px; }
            .list-col { border-right: 1px solid var(--border); display: flex; flex-direction: column; min-width: 0; }
            .list-head { display: flex; align-items: center; gap: 10px; padding: 12px; border-bottom: 1px solid var(--border); }
            .list-head input { flex: 1; background: var(--input-bg); border: 1px solid var(--input-border); color: var(--text); border-radius: 8px; padding: 8px 12px; font-size: 13px; }
            .count { font-size: 12px; color: var(--text-faint); white-space: nowrap; }
            .list { overflow: auto; flex: 1; }
            .row { padding: 12px 14px; border-bottom: 1px solid var(--border-soft); cursor: pointer; }
            .row:hover { background: var(--row-hover); }
            .row.selected { background: var(--row-selected); }
            .row-top { display: flex; align-items: center; gap: 8px; }
            .dot { width: 8px; height: 8px; border-radius: 50%; background: transparent; flex-shrink: 0; }
            .row.unread .dot { background: var(--accent); }
            .from { font-size: 13px; color: var(--text-subtle); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .row.unread .from { color: var(--text-strong); }
            .time { margin-left: auto; font-size: 11px; color: var(--text-faint); white-space: nowrap; }
            .subject { font-size: 14px; margin-top: 3px; color: var(--subject); }
            .row.unread .subject { font-weight: 700; color: var(--text-strong); }
            .snippet { font-size: 12px; color: var(--text-snippet); margin-top: 2px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .row-meta { display: flex; justify-content: space-between; margin-top: 5px; font-size: 11px; color: var(--text-faint); gap: 8px; }
            .row-meta .to { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .empty { color: var(--text-faint); padding: 40px 16px; text-align: center; }
            .body-col { overflow: auto; }
            .back-btn { display: none; align-items: center; gap: 6px; background: var(--surface); color: var(--text); border: 1px solid var(--border); border-radius: 8px; padding: 8px 12px; margin: 12px 12px 0; font-size: 13px; cursor: pointer; }
            .back-btn:hover { background: var(--hover); color: var(--text-strong); }
            .body-empty { color: var(--text-faint); display: flex; align-items: center; justify-content: center; height: 100%; }
            #body { padding: 20px; }
            .msg-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
            .msg-subject { font-size: 18px; font-weight: 700; word-break: break-word; }
            button.danger { background: var(--danger); color: #fff; border: 0; border-radius: 8px; padding: 8px 14px; font-size: 13px; cursor: pointer; }
            .headers { background: var(--surface); border-radius: 10px; padding: 14px 16px; margin-bottom: 12px; }
            .hrow { display: flex; gap: 12px; padding: 3px 0; font-size: 13px; }
            .hrow .k { width: 56px; color: var(--text-muted); flex-shrink: 0; }
            .hrow .v { word-break: break-word; }
            .otp-row { display: flex; align-items: center; gap: 10px; background: var(--surface); border-radius: 10px; padding: 12px 16px; margin-bottom: 12px; }
            .otp-label { font-size: 12px; color: var(--text-muted); }
            .otp { font-size: 20px; font-weight: 700; letter-spacing: 5px; font-family: ui-monospace, Menlo, monospace; background: var(--otp-bg); padding: 6px 12px; border-radius: 8px; }
            .copy { background: var(--copy-bg); color: var(--text); padding: 8px; display: inline-flex; line-height: 0; border: 0; border-radius: 8px; cursor: pointer; }
            .copy:hover { background: var(--copy-hover); }
            .copy.copied { background: var(--success); color: #fff; }
            .sms-body { background: var(--surface); border-radius: 10px; padding: 16px; font-size: 15px; line-height: 1.5; white-space: pre-wrap; word-break: break-word; }
            .attachments { background: var(--surface); border-radius: 10px; padding: 12px 16px; margin-bottom: 12px; font-size: 13px; }
            .attachments .k { color: var(--text-muted); margin-bottom: 6px; }
            .attachments ul { margin: 0; padding-left: 18px; }
            .att-meta { color: var(--text-muted); font-size: 12px; }
            .tabs { display: flex; gap: 6px; margin-bottom: 10px; }
            .tab { background: var(--surface); color: var(--text-muted); border: 0; border-radius: 8px; padding: 8px 14px; font-size: 13px; cursor: pointer; }
            .tab.active { background: var(--accent); color: var(--accent-text); }
            .panel { display: none; }
            .panel.active { display: block; }
            .mail-frame { width: 100%; min-height: 300px; border: 0; background: #fff; border-radius: 10px; display: block; }
            pre { background: var(--surface); border-radius: 10px; padding: 14px; overflow: auto; font-size: 13px; white-space: pre-wrap; word-break: break-word; }
            @media (max-width: 900px) {
                .app { grid-template-columns: 1fr; grid-template-rows: auto auto 1fr; height: auto; }
                .sidebar { flex-direction: row; flex-wrap: wrap; }
                .side-foot { display: none; }
                /* Topbar wraps instead of overflowing the viewport on small screens. */
                .topbar { flex-wrap: wrap; gap: 8px 16px; height: auto; padding: 10px 16px; }
                .ch-tabs { flex-wrap: wrap; row-gap: 4px; }
                .theme-toggle { margin-left: auto; }
                /* Master/detail: while reading a message, hide the list and show only the body. */
                body.viewing .sidebar,
                body.viewing .list-col { display: none; }
                body.viewing .back-btn { display: inline-flex; }
                body:not(.viewing) .body-col { display: none; }
            }
            @media (max-width: 480px) {
                .topbar { gap: 8px; }
                .topbar-brand { width: 100%; }
                .ch-tabs { width: 100%; order: 3; }
                .ch-tab { padding: 8px 10px; }
                .theme-toggle { order: 2; }
            }
        </style>
        CSS;
    }
}
