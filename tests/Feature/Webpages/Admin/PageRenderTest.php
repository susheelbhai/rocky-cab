<?php

use App\Models\Auth\Admin;
use App\Models\Webpages\Faq;
use App\Models\Webpages\Gallery;
use App\Models\Webpages\ImportantLink;
use App\Models\Webpages\PageAbout;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PageDpdp;
use App\Models\Webpages\PageHome;
use App\Models\Webpages\PagePrivacy;
use App\Models\Webpages\PageRefund;
use App\Models\Webpages\PageTnc;
use App\Models\Webpages\Portfolio;
use App\Models\Webpages\Team;
use App\Models\Webpages\Testimonial;
use App\Models\Webpages\UserQuery;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

beforeEach(function () {
    $this->admin = Admin::factory()->create();
});

// FAQ
test('admin faq index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.faq.index'))
        ->assertOk();
});

test('admin faq create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.faq.create'))
        ->assertOk();
});

test('admin faq show page renders successfully', function () {
    $categoryId = DB::table('faq_categories')->insertGetId([
        'title' => 'General',
        'is_active' => 1,
    ]);
    $faq = Faq::unguarded(fn () => Faq::create([
        'faq_category_id' => $categoryId,
        'question' => 'Test question?',
        'answer' => 'Test answer.',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.faq.show', $faq))
        ->assertOk();
});

test('admin faq edit page renders successfully', function () {
    $categoryId = DB::table('faq_categories')->insertGetId([
        'title' => 'General',
        'is_active' => 1,
    ]);
    $faq = Faq::unguarded(fn () => Faq::create([
        'faq_category_id' => $categoryId,
        'question' => 'Test question?',
        'answer' => 'Test answer.',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.faq.edit', $faq))
        ->assertOk();
});

// Gallery
test('admin gallery index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.gallery.index'))
        ->assertOk();
});

test('admin gallery create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.gallery.create'))
        ->assertOk();
});

test('admin gallery show page renders successfully', function () {
    $gallery = Gallery::unguarded(fn () => Gallery::create([
        'title' => 'Test Gallery',
        'description' => 'A gallery',
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.gallery.show', $gallery))
        ->assertOk();
});

test('admin gallery edit page renders successfully', function () {
    $gallery = Gallery::unguarded(fn () => Gallery::create([
        'title' => 'Test Gallery',
        'description' => 'A gallery',
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.gallery.edit', $gallery))
        ->assertOk();
});

// Important Links
test('admin important links index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.important_links.index'))
        ->assertOk();
});

test('admin important links create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.important_links.create'))
        ->assertOk();
});

test('admin important links show page renders successfully', function () {
    $link = ImportantLink::unguarded(fn () => ImportantLink::create([
        'name' => 'Test Link',
        'href' => 'https://example.com',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.important_links.show', $link))
        ->assertOk();
});

test('admin important links edit page renders successfully', function () {
    $link = ImportantLink::unguarded(fn () => ImportantLink::create([
        'name' => 'Test Link',
        'href' => 'https://example.com',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.important_links.edit', $link))
        ->assertOk();
});

// Newsletter
test('admin newsletter index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.newsletter.index'))
        ->assertOk();
});

// Portfolio
test('admin portfolio index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.portfolio.index'))
        ->assertOk();
});

test('admin portfolio create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.portfolio.create'))
        ->assertOk();
});

test('admin portfolio show page renders successfully', function () {
    $portfolio = Portfolio::unguarded(fn () => Portfolio::create([
        'name' => 'Test Portfolio',
        'url' => 'https://example.com',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.portfolio.show', $portfolio))
        ->assertOk();
});

test('admin portfolio edit page renders successfully', function () {
    $portfolio = Portfolio::unguarded(fn () => Portfolio::create([
        'name' => 'Test Portfolio',
        'url' => 'https://example.com',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.portfolio.edit', $portfolio))
        ->assertOk();
});

// Team
test('admin team index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.team.index'))
        ->assertOk();
});

test('admin team create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.team.create'))
        ->assertOk();
});

test('admin team show page renders successfully', function () {
    $team = Team::unguarded(fn () => Team::create([
        'name' => 'Test Member',
        'designation' => 'Developer',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.team.show', $team))
        ->assertOk();
});

test('admin team edit page renders successfully', function () {
    $team = Team::unguarded(fn () => Team::create([
        'name' => 'Test Member',
        'designation' => 'Developer',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.team.edit', $team))
        ->assertOk();
});

// Testimonial
test('admin testimonial index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.testimonial.index'))
        ->assertOk();
});

test('admin testimonial create page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.testimonial.create'))
        ->assertOk();
});

test('admin testimonial show page renders successfully', function () {
    $testimonial = Testimonial::unguarded(fn () => Testimonial::create([
        'name' => 'Test Person',
        'designation' => 'Manager',
        'message' => 'Great service',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.testimonial.show', $testimonial))
        ->assertOk();
});

test('admin testimonial edit page renders successfully', function () {
    $testimonial = Testimonial::unguarded(fn () => Testimonial::create([
        'name' => 'Test Person',
        'designation' => 'Manager',
        'message' => 'Great service',
        'is_active' => 1,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.testimonial.edit', $testimonial))
        ->assertOk();
});

// User Queries
test('admin user query index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.userQuery.index'))
        ->assertOk();
});

test('admin user query show page renders successfully', function () {
    $statusId = DB::table('user_query_statuses')->insertGetId(['name' => 'Pending']);
    $query = UserQuery::unguarded(fn () => UserQuery::create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '1234567890',
        'subject' => 'Test Subject',
        'message' => 'Test Message',
        'status_id' => $statusId,
    ]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.userQuery.show', $query))
        ->assertOk();
});

// Pages
test('admin home page settings renders successfully', function () {
    PageHome::unguarded(fn () => PageHome::create([]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.homePage'))
        ->assertOk();
});

test('admin about page settings renders successfully', function () {
    PageAbout::unguarded(fn () => PageAbout::create([]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.aboutPage'))
        ->assertOk();
});

test('admin contact page settings renders successfully', function () {
    PageContact::unguarded(fn () => PageContact::create([]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.contactPage'))
        ->assertOk();
});

test('admin privacy page settings renders successfully', function () {
    PagePrivacy::unguarded(fn () => PagePrivacy::create([]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.privacyPage'))
        ->assertOk();
});

test('admin tnc page settings renders successfully', function () {
    PageTnc::unguarded(fn () => PageTnc::create([]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.tncPage'))
        ->assertOk();
});

test('admin refund page settings renders successfully', function () {
    PageRefund::unguarded(fn () => PageRefund::create([]));

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.refundPage'))
        ->assertOk();
});

test('admin dpdp consent settings renders successfully', function () {
    PageDpdp::factory()->create(['id' => 1]);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.dpdpPage'))
        ->assertOk();
});

test('admin auth page settings renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.pages.authPage'))
        ->assertOk();
});

// Notifications
test('admin notifications index page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.notification.index'))
        ->assertOk();
});

// Settings
test('admin general settings page renders successfully', function () {
    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.settings.general'))
        ->assertOk();
});

// Roles & Permissions (requires Super Admin role)
test('admin role index page renders successfully', function () {
    $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
    $this->admin->assignRole($role);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.role.index'))
        ->assertOk();
});

test('admin role create page renders successfully', function () {
    $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
    $this->admin->assignRole($role);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.role.create'))
        ->assertOk();
});

test('admin permission index page renders successfully', function () {
    $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
    $this->admin->assignRole($role);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.permission.index'))
        ->assertOk();
});

test('admin permission create page renders successfully', function () {
    $role = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'admin']);
    $this->admin->assignRole($role);

    $this->actingAs($this->admin, 'admin')
        ->get(route('admin.permission.create'))
        ->assertOk();
});
