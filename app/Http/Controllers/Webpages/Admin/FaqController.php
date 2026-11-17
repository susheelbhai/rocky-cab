<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\FaqRequest;
use App\Models\Webpages\Faq;
use App\Models\Webpages\FaqCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class FaqController extends Controller
{
    public function index()
    {
        $data = Faq::with('category')->latest('id')->paginate(15)->through(fn ($faq) => [
            'id' => $faq->id,
            'question' => $faq->question,
            'category' => $faq->category ? ['title' => $faq->category->title] : ['title' => '—'],
            'is_active' => $faq->is_active,
            'created_date' => $faq->created_date,
        ]);

        $this->seo(title: 'FAQs — Admin');

        $this->breadcrumbs([['title' => 'FAQ']]);

        return $this->render('webpages/admin/faq/index', compact('data'));
    }

    public function create()
    {
        $categories = FaqCategory::get();

        $this->seo(title: 'Create FAQ — Admin');

        $this->breadcrumbs([['title' => 'FAQ', 'href' => route('admin.faq.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/faq/create', compact('categories'));
    }

    public function store(FaqRequest $request): RedirectResponse|JsonResponse
    {
        $faq = new Faq;

        $faq->faq_category_id = $request->faq_category_id;
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->is_active = $request->is_active;
        $faq->save();

        return $this->respond('admin.faq.index', 'New Faq created successfully');
    }

    public function show($id)
    {
        $data = Faq::with('category')->findOrFail($id);

        $this->seo(title: 'FAQ Detail — Admin');

        $this->breadcrumbs([['title' => 'FAQ', 'href' => route('admin.faq.index')], ['title' => 'Detail']]);

        return $this->render('webpages/admin/faq/show', compact('data'));
    }

    public function edit($id)
    {
        $categories = FaqCategory::get();
        $data = Faq::findOrFail($id);

        $this->seo(title: 'Edit FAQ — Admin');

        $this->breadcrumbs([['title' => 'FAQ', 'href' => route('admin.faq.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/faq/edit', compact('data', 'categories'));
    }

    public function update(FaqRequest $request, $id): RedirectResponse|JsonResponse
    {
        $faq = Faq::findOrFail($id);

        $faq->faq_category_id = $request->faq_category_id;
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->is_active = $request->is_active;
        $faq->update();

        return $this->respond('admin.faq.index', 'Faq updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        Faq::findOrFail($id)->delete();

        return $this->respond('admin.faq.index', 'Faq deleted successfully');
    }
}
