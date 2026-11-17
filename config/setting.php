<?php

return [
    'chat_enabled' => env('CHAT_ENABLED', 0),
    'video_call_enabled' => env('VIDEO_CALL_ENABLED', 0),
    'watermark' => env('WATERMARK', 0),
    'send_mail' => env('SEND_EMAIL', 0),
    'enable_captcha' => env('ENABLE_CAPTCHA', 0),
    // Active reCAPTCHA version: 'v2' (checkbox) or 'v3' (invisible, score-based).
    'captcha_version' => env('CAPTCHA_VERSION', 'v2'),
    // Minimum passing score for reCAPTCHA v3 (0.0 - 1.0).
    'captcha_v3_threshold' => (float) env('CAPTCHA_V3_THRESHOLD', 0.5),
    // reCAPTCHA v2 key pair (checkbox).
    'google_captcha_v2_key' => env('GOOGLE_CAPTCHA_V2_KEY'),
    'google_captcha_v2_secret' => env('GOOGLE_CAPTCHA_V2_SECRET'),
    // reCAPTCHA v3 key pair (invisible).
    'google_captcha_v3_key' => env('GOOGLE_CAPTCHA_V3_KEY'),
    'google_captcha_v3_secret' => env('GOOGLE_CAPTCHA_V3_SECRET'),
    // Legacy single key (kept for backward compatibility).
    'google_captcha_key' => env('GOOGLE_CAPTCHA_KEY', 0),
];
