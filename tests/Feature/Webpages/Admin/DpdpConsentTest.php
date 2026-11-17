<?php

use App\Models\Auth\Admin;
use App\Models\Webpages\PageDpdp;
use Illuminate\Support\Facades\Cache;

beforeEach(function () {
    $this->admin = Admin::factory()->create();

    PageDpdp::factory()->create(['id' => 1]);
});

test('admin guests are redirected from the dpdp consent settings page', function () {
    $this->get(route('admin.pages.dpdpPage'))
        ->assertRedirect(route('admin.login', absolute: false));
});

test('admin can view the dpdp consent settings page', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.dpdpPage'))
        ->assertOk();
});

test('admin can update dpdp consent copy and purposes', function () {
    Cache::put('shared_dpdp_consent', ['title' => 'Stale'], 300);

    $this->actingAs($this->admin, 'admin')
        ->from(route('admin.pages.dpdpPage'))
        ->patch(route('admin.pages.updateDpdpPage'), [
            'is_active' => 1,
            'title' => 'Updated consent title',
            'description' => 'Updated notice text for visitors.',
            'data_fiduciary_name' => 'Example Fiduciary',
            'grievance_email' => 'privacy@example.com',
            'accept_label' => 'I agree',
            'reject_label' => 'Only necessary',
            'manage_label' => 'Choose',
            'save_label' => 'Save choices',
            'privacy_url' => '/privacy',
            'cookie_expiry_days' => 180,
            'purposes' => [
                [
                    'key' => 'necessary',
                    'title' => 'Necessary',
                    'description' => 'Required to run the site.',
                    'required' => 1,
                ],
                [
                    'key' => 'analytics',
                    'title' => 'Analytics',
                    'description' => 'Helps us improve the site.',
                    'required' => 0,
                ],
            ],
        ])
        ->assertRedirect(route('admin.pages.dpdpPage'));

    $this->assertDatabaseHas('page_dpdp', [
        'id' => 1,
        'title' => 'Updated consent title',
        'data_fiduciary_name' => 'Example Fiduciary',
        'cookie_expiry_days' => 180,
    ]);

    $record = PageDpdp::query()->find(1);
    expect($record?->purposes[0]['required'] ?? false)->toBeTrue();
    expect($record?->purposes[1]['required'] ?? true)->toBeFalse();
    expect(Cache::get('shared_dpdp_consent'))->toBeNull();
});

test('admin cannot save dpdp consent without a title', function () {
    $this->actingAs($this->admin, 'admin')
        ->from(route('admin.pages.dpdpPage'))
        ->patch(route('admin.pages.updateDpdpPage'), [
            'is_active' => 1,
            'title' => '',
            'description' => 'Notice',
            'data_fiduciary_name' => 'Example',
            'accept_label' => 'Accept all',
            'reject_label' => 'Reject optional',
            'manage_label' => 'Manage',
            'save_label' => 'Save',
            'cookie_expiry_days' => 365,
            'purposes' => [
                [
                    'key' => 'necessary',
                    'title' => 'Necessary',
                    'description' => 'Required.',
                    'required' => 1,
                ],
            ],
        ])
        ->assertSessionHasErrors('title');
});
