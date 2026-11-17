<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\MarqueeRequest;
use App\Models\Webpages\Marquee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MarqueeController extends Controller
{
    public function index()
    {
        $data = Marquee::orderBy('sort_order')->latest('id')->paginate(15)->through(fn ($item) => [
            'id' => $item->id,
            'text' => $item->text,
            'url' => $item->url,
            'target' => $item->target,
            'sort_order' => $item->sort_order,
            'is_active' => $item->is_active,
            'created_date' => $item->created_date,
        ]);

        $this->seo(title: 'Marquee — Admin');

        $this->breadcrumbs([['title' => 'Marquee']]);

        return $this->render('webpages/admin/marquee/index', compact('data'));
    }

    public function create()
    {
        $targetOptions = [
            ['label' => 'Same Window', 'value' => '_self'],
            ['label' => 'New Tab', 'value' => '_blank'],
        ];

        $this->seo(title: 'Create Marquee — Admin');

        $this->breadcrumbs([['title' => 'Marquee', 'href' => route('admin.marquee.index')], ['title' => 'Create']]);

        return $this->render('webpages/admin/marquee/create', compact('targetOptions'));
    }

    public function store(MarqueeRequest $request): RedirectResponse|JsonResponse
    {
        $marquee = new Marquee;

        $marquee->text = $request->text;
        $marquee->url = $request->url;
        $marquee->target = $request->target;
        $marquee->sort_order = $request->sort_order;
        $marquee->is_active = $request->is_active;
        $marquee->save();

        return $this->respond('admin.marquee.index', 'Marquee item created successfully');
    }

    public function edit($id)
    {
        $data = Marquee::findOrFail($id);

        $targetOptions = [
            ['label' => 'Same Window', 'value' => '_self'],
            ['label' => 'New Tab', 'value' => '_blank'],
        ];

        $this->seo(title: 'Edit Marquee — Admin');

        $this->breadcrumbs([['title' => 'Marquee', 'href' => route('admin.marquee.index')], ['title' => 'Edit']]);

        return $this->render('webpages/admin/marquee/edit', compact('data', 'targetOptions'));
    }

    public function update(MarqueeRequest $request, $id): RedirectResponse|JsonResponse
    {
        $marquee = Marquee::findOrFail($id);

        $marquee->text = $request->text;
        $marquee->url = $request->url;
        $marquee->target = $request->target;
        $marquee->sort_order = $request->sort_order;
        $marquee->is_active = $request->is_active;
        $marquee->update();

        return $this->respond('admin.marquee.index', 'Marquee item updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        Marquee::findOrFail($id)->delete();

        return $this->respond('admin.marquee.index', 'Marquee item deleted successfully');
    }
}
