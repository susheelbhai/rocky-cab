<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Models\Webpages\PageAbout;
use App\Models\Webpages\PageAuth;
use App\Models\Webpages\PageContact;
use App\Models\Webpages\PageHome;
use App\Models\Webpages\PagePrivacy;
use App\Models\Webpages\PageRefund;
use App\Models\Webpages\PageTnc;
use App\Traits\HandlesMediaUploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class PagesController extends Controller
{
    use HandlesMediaUploads;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function authPage()
    {
        $data = PageAuth::firstOrCreate(['id' => 1]);

        $this->seo(title: 'Auth Page — Admin');

        $this->breadcrumbs([['title' => 'Edit Auth Page']]);

        return $this->render('webpages/admin/edit_pages/auth', compact('data'));
    }

    public function updateAuthPage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PageAuth::firstOrCreate(['id' => 1]);

        $data->save();

        $this->handleSingleFileUpload($data, $request, 'side_image');

        Cache::forget('page_auth_settings');

        return $this->respond('admin.dashboard', 'Auth Page Updated successfully');
    }

    public function homePage()
    {
        $data = PageHome::firstOrCreate(['id' => 1]);

        $this->seo(title: 'Home Page — Admin');

        $this->breadcrumbs([['title' => 'Edit Home Page']]);

        return $this->render('webpages/admin/edit_pages/home', compact('data'));
    }

    public function updateHomePage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PageHome::firstOrCreate(['id' => 1]);
        $data->banner_heading = $request->banner_heading;
        $data->banner_description = $request->banner_description;
        $data->about_heading = $request->about_heading;
        $data->about_description = $request->about_description;
        $data->why_us_heading = $request->why_us_heading;
        $data->why_us_description = $request->why_us_description;
        $data->update();

        $this->handleSingleFileUpload($data, $request, 'banner_image');
        $this->handleSingleFileUpload($data, $request, 'about_image');
        $this->handleSingleFileUpload($data, $request, 'why_us_image');

        return $this->respond('admin.dashboard', 'Updated successfully');
    }

    public function aboutPage()
    {
        $data = PageAbout::firstOrCreate(['id' => 1]);

        $this->seo(title: 'About Page — Admin');

        $this->breadcrumbs([['title' => 'Edit About Page']]);

        return $this->render('webpages/admin/edit_pages/about', compact('data'));
    }

    public function updateAboutPage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PageAbout::firstOrCreate(['id' => 1]);

        $data->para1 = $request->para1;
        $data->para2 = $request->para2;
        $data->objective = $request->objective;
        $data->mission = $request->mission;
        $data->vision = $request->vision;
        $data->founder_message = $request->founder_message;
        $data->update();

        $this->handleSingleFileUpload($data, $request, 'founder_image');
        $this->handleSingleFileUpload($data, $request, 'banner');

        return $this->respond('admin.dashboard', 'Updated successfully');
    }

    public function contactPage()
    {
        $data = PageContact::firstOrCreate(['id' => 1]);

        $this->seo(title: 'Contact Page — Admin');

        $this->breadcrumbs([['title' => 'Edit Contact Page']]);

        return $this->render('webpages/admin/edit_pages/contact', compact('data'));
    }

    public function updateContactPage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PageContact::firstOrCreate(['id' => 1]);

        $data->form_heading1 = $request->form_heading1;
        $data->form_paragraph1 = $request->form_paragraph1;
        $data->map_embad_url = $this->extractMapUrl($request->map_embad_url);
        $data->working_hour = $request->working_hour;
        $data->update();

        $this->handleSingleFileUpload($data, $request, 'banner');

        Cache::forget('shared_page_contact');

        return $this->respond('back', 'Updated successfully');
    }

    public function tncPage()
    {
        $data = PageTnc::firstOrCreate(['id' => 1]);

        $this->seo(title: 'Terms & Conditions Page — Admin');

        $this->breadcrumbs([['title' => 'Terms & Conditions']]);

        return $this->render('webpages/admin/edit_pages/tnc', compact('data'));
    }

    public function updateTncPage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PageTnc::firstOrCreate(['id' => 1]);
        $data->title = $request->title;
        $data->content = $request->content;
        $data->update();

        return $this->respond('back', 'Updated successfully');
    }

    public function privacyPage()
    {
        $data = PagePrivacy::firstOrCreate(['id' => 1]);

        $this->seo(title: 'Privacy Policy Page — Admin');

        $this->breadcrumbs([['title' => 'Privacy Policy']]);

        return $this->render('webpages/admin/edit_pages/privacy', compact('data'));
    }

    public function updatePrivacyPage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PagePrivacy::firstOrCreate(['id' => 1]);
        $data->title = $request->title;
        $data->content = $request->content;
        $data->update();

        return $this->respond('back', 'Updated successfully');
    }

    public function refundPage()
    {
        $data = PageRefund::firstOrCreate(['id' => 1]);

        $this->seo(title: 'Refund Policy Page — Admin');

        $this->breadcrumbs([['title' => 'Refund Policy']]);

        return $this->render('webpages/admin/edit_pages/refund', compact('data'));
    }

    public function updateRefundPage(Request $request): RedirectResponse|JsonResponse
    {
        $data = PageRefund::firstOrCreate(['id' => 1]);
        $data->title = $request->title;
        $data->content = $request->content;
        $data->update();

        return $this->respond('back', 'Updated successfully');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): RedirectResponse|JsonResponse
    {
        return $this->respond('back', 'Pages cannot be deleted.', [], 422);
    }

    /**
     * Extract the src URL from a full iframe embed tag, or return as-is if already a URL.
     */
    private function extractMapUrl(?string $input): ?string
    {
        if (! $input) {
            return null;
        }

        $input = trim($input);

        // If it contains an iframe tag, extract the src attribute
        if (stripos($input, '<iframe') !== false && preg_match('/src=["\']([^"\']+)["\']/i', $input, $matches)) {
            return $matches[1];
        }

        // Already a URL
        return $input;
    }
}
