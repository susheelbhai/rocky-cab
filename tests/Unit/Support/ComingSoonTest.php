<?php

use App\Support\ComingSoon;
use Illuminate\Support\Carbon;
use Tests\TestCase;

uses(TestCase::class);

afterEach(function () {
    Carbon::setTestNow();
    config(['app.live_at' => null]);
});

test('coming soon is inactive when live_at is empty', function () {
    config(['app.live_at' => null]);

    expect(ComingSoon::isActive())->toBeFalse()
        ->and(ComingSoon::formattedLiveAt())->toBeNull()
        ->and(ComingSoon::isoLiveAt())->toBeNull();
});

test('coming soon is inactive when live_at is in the past', function () {
    Carbon::setTestNow(Carbon::parse('2026-08-23 15:00:00', 'Asia/Kolkata'));
    config(['app.live_at' => '2026-08-23 14:59:59']);

    expect(ComingSoon::isActive())->toBeFalse();
});

test('coming soon is inactive at the exact live_at time', function () {
    Carbon::setTestNow(Carbon::parse('2026-08-23 15:00:00', 'Asia/Kolkata'));
    config(['app.live_at' => '2026-08-23 15:00:00']);

    expect(ComingSoon::isActive())->toBeFalse();
});

test('coming soon is active when live_at is in the future', function () {
    Carbon::setTestNow(Carbon::parse('2026-08-23 15:00:00', 'Asia/Kolkata'));
    config(['app.live_at' => '2026-08-23 15:00:01']);

    expect(ComingSoon::isActive())->toBeTrue()
        ->and(ComingSoon::formattedLiveAt())->toBe('23 Aug 2026, 03:00 PM')
        ->and(ComingSoon::isoLiveAt())->not->toBeNull();
});

test('coming soon accepts a unix timestamp', function () {
    Carbon::setTestNow(Carbon::parse('2026-08-23 15:00:00', 'Asia/Kolkata'));
    $liveAt = Carbon::parse('2026-08-24 10:00:00', 'Asia/Kolkata')->timestamp;
    config(['app.live_at' => $liveAt]);

    expect(ComingSoon::isActive())->toBeTrue()
        ->and(ComingSoon::formattedLiveAt())->toBe('24 Aug 2026, 10:00 AM');
});

test('coming soon is inactive when live_at is invalid', function () {
    config(['app.live_at' => 'not-a-date']);

    expect(ComingSoon::isActive())->toBeFalse()
        ->and(ComingSoon::formattedLiveAt())->toBeNull()
        ->and(ComingSoon::isoLiveAt())->toBeNull();
});
