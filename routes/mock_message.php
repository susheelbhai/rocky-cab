<?php

use App\Http\Controllers\MailInboxController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mock Message Inbox (development only)
|--------------------------------------------------------------------------
|
| A Mailpit-style in-app viewer for mock Email / SMS / WhatsApp messages at
| /mock_message. Registered only when not in production, so captured message
| contents (including OTPs) are never exposed on a live site.
|
| The SMS and WhatsApp tabs light up automatically when the laravel-sms /
| laratsapp packages are installed (the controller resolves them via
| class_exists), so this file is safe even if those packages are absent.
|
*/

if (! app()->environment('production')) {
    Route::middleware('web')->group(function () {
        Route::get('/mock_message', [MailInboxController::class, 'index'])->name('mock.message.inbox');

        Route::get('/mock_message/messages', [MailInboxController::class, 'messages'])->name('mock.message.messages');
        Route::get('/mock_message/messages/{id}', [MailInboxController::class, 'message'])->name('mock.message.message');
        Route::post('/mock_message/read-all', [MailInboxController::class, 'markAllRead'])->name('mock.message.read-all');

        Route::delete('/mock_message', [MailInboxController::class, 'clear'])->name('mock.message.clear');
        Route::delete('/mock_message/{id}', [MailInboxController::class, 'destroy'])->name('mock.message.destroy');

        // Backward-compatible redirects for the old standalone inboxes.
        Route::redirect('/mail_mock', '/mock_message?channel=email');
        Route::redirect('/sms_mock', '/mock_message?channel=sms');
        Route::redirect('/whatsapp_mock', '/mock_message?channel=whatsapp');
    });
}
