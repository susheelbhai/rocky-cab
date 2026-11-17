<x-mail::message>
# Your Login Code

Hello {{ $recipientName }},

Use the code below to complete your sign-in to **{{ config('app.name') }}**.

<x-mail::panel>
<div style="text-align: center;">
<p style="margin: 0 0 8px; font-size: 13px; color: #718096; text-transform: uppercase; letter-spacing: 1px;">Verification Code</p>
<p style="margin: 0; font-size: 36px; font-weight: bold; letter-spacing: 10px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{{ $otp }}</p>
</div>
</x-mail::panel>

This code expires in **{{ $expiryMinutes }} {{ $expiryMinutes === 1 ? 'minute' : 'minutes' }}**.

**Important:** Do not share this code with anyone. {{ config('app.name') }} will never ask for your login code.

If you did not request this code, you can safely ignore this email.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
