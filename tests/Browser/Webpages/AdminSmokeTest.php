<?php

use App\Models\Auth\Admin;
use Laravel\Dusk\Browser;

beforeEach(function () {
    $this->admin = Admin::first() ?? Admin::factory()->create();
});

test('admin faq index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/faq');
    });
});

test('admin faq create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/faq/create');
    });
});

test('admin gallery index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/gallery');
    });
});

test('admin gallery create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/gallery/create');
    });
});

test('admin important links index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/important_links');
    });
});

test('admin important links create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/important_links/create');
    });
});

test('admin newsletter index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/newsletter');
    });
});

test('admin portfolio index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/portfolio');
    });
});

test('admin portfolio create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/portfolio/create');
    });
});

test('admin team index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/team');
    });
});

test('admin team create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/team/create');
    });
});

test('admin testimonial index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/testimonial');
    });
});

test('admin testimonial create has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/testimonial/create');
    });
});

test('admin user query index has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/userQuery');
    });
});

test('admin pages home has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pages/homePage');
    });
});

test('admin pages about has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pages/aboutPage');
    });
});

test('admin pages contact has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pages/contactPage');
    });
});

test('admin pages dpdp consent has no JS errors', function () {
    $this->browse(function (Browser $browser) {
        $browser->loginAs($this->admin, 'admin');
        visitAndAssertNoJsErrors($browser, '/admin/pages/dpdpPage');
    });
});
