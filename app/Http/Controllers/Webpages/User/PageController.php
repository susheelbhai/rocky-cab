<?php

namespace App\Http\Controllers\Webpages\User;

use App\Events\Webpages\ContactFormSubmitted;
use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\UserQueryRequest;
use App\Models\Webpages\Faq;
use App\Models\Webpages\Newsletter;
use App\Models\Webpages\PageAbout;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PagePrivacy;
use App\Models\Webpages\PageRefund;
use App\Models\Webpages\PageTnc;
use App\Models\Webpages\UserQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $data = PageAbout::firstOrFail();

        $hero = [
            'tagline' => config('app.about_tagline', 'About Us'),
            'title' => config('app.about_title', 'We Build'),
            'title_highlight' => config('app.about_title_highlight', 'What Matters'),
            'subtitle' => config('app.about_subtitle', 'More than a company — a collective of thinkers, builders, and dreamers shaping digital experiences.'),
            'cta_title' => config('app.about_cta_title', 'Ready to work with us?'),
            'cta_subtitle' => config('app.about_cta_subtitle', "Let's build something meaningful together."),
            'founder_name' => config('app.about_founder_name', 'The Founder'),
            'founder_designation' => config('app.about_founder_designation', 'Leading with Purpose'),
        ];

        $aboutSections = config('versionSwitcher.about', []);

        $this->seo(
            title: 'About Us',
            description: config('app.name').' — learn about our team, values, and mission.',
            canonical: route('about'),
        );

        return $this->render('webpages/user/about/index', compact('data', 'hero', 'aboutSections'));
    }

    public function contact()
    {
        $data = PageContact::firstOrFail();

        $contactSections = config('versionSwitcher.contact', []);

        $this->seo(
            title: 'Contact Us',
            description: 'Contact '.config('app.name').'. Reach our team by phone, email, or message — we typically reply within 24–48 business hours.',
            canonical: route('contact'),
        );

        $structuredData = \App\Support\LocalBusinessAddress::localBusiness(route('contact'));

        return $this->render('webpages/user/contact/index', compact('data', 'contactSections', 'structuredData'));
    }

    public function contactSubmit(UserQueryRequest $request): RedirectResponse|JsonResponse
    {
        $data = new UserQuery;
        $data->name = $request['name'];
        $data->email = $request['email'];
        $data->phone = $request['phone'];
        $data->subject = $request['subject'];
        $data->message = $request['message'];
        $data->save();
        event(new ContactFormSubmitted($data));

        return $this->respond('back', 'You have successfully submitted the form');
    }

    public function newsletter(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'email' => 'required|email|max:255',
        ]);
        Newsletter::updateOrCreate(
            ['email' => $request['email']],
            ['unsubscribed_at' => null]
        );

        return $this->respond('back', 'You have successfully subscribed to our newsletter');
    }

    public function privacy()
    {
        $data = PagePrivacy::findOrFail(1);

        $this->seo(
            title: 'Privacy Policy',
            description: 'Learn how '.config('app.name').' collects, uses, and protects your personal data.',
            canonical: route('privacy'),
        );

        return $this->render('webpages/user/privacy', compact('data'));
    }

    public function tnc()
    {
        $data = PageTnc::findOrFail(1);

        $this->seo(
            title: 'Terms and Conditions',
            description: 'Read '.config('app.name')."'s terms and conditions — billing, service scope, and your responsibilities.",
            canonical: route('tnc'),
        );

        return $this->render('webpages/user/tnc', compact('data'));
    }

    public function refund()
    {
        $data = PageRefund::findOrFail(1);

        $this->seo(
            title: 'Refund Policy',
            description: 'Understand '.config('app.name')."'s refund and cancellation policy — eligibility, timelines, and how to request a refund.",
            canonical: route('refund'),
        );

        return $this->render('webpages/user/refund', compact('data'));
    }

    public function downloadApp()
    {
        $apps = collect(config('downloadApps.apps', []))
            ->filter(fn ($app) => ! empty($app['play_store']) || ! empty($app['app_store']))
            ->map(fn ($app) => [
                'name' => $app['name'] ?? '',
                'play_store' => $app['play_store'] ?? '',
                'app_store' => $app['app_store'] ?? '',
            ])
            ->values()
            ->all();

        $this->seo(
            title: 'Download App',
            description: 'Download the '.config('app.name').' apps for Android and iOS — scan the QR code or tap the store buttons.',
            canonical: route('download-app'),
        );

        return $this->render('webpages/user/download-app/index', compact('apps'));
    }

    public function faq()
    {
        $faqs = Faq::where('is_active', 1)
            ->with('category')
            ->orderBy('faq_category_id')
            ->get()
            ->groupBy('faq_category_id')
            ->map(function ($items) {
                return [
                    'category_title' => $items->first()->category->title,
                    'faqs' => $items->map(function ($faq) {
                        return [
                            'id' => $faq->id,
                            'question' => $faq->question,
                            'answer' => $faq->answer,
                        ];
                    })->values(),
                ];
            });

        $data = $faqs->values();

        $this->seo(
            title: 'FAQ',
            description: 'Find answers about '.config('app.name').' services, pricing, delivery, and support.',
            canonical: route('faq'),
        );

        $structuredData = \App\Support\LocalBusinessAddress::faqPage($data);

        return $this->render('webpages/user/faq', compact('data', 'structuredData'));
    }
}
