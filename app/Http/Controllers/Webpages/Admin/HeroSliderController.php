<?php

namespace App\Http\Controllers\Webpages\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Webpages\HeroSliderRequest;
use App\Models\Webpages\HeroSlider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class HeroSliderController extends Controller
{
    public function index()
    {
        $data = HeroSlider::with('media')->orderBy('sort_order')->latest('id')->get();

        $this->seo(title: 'Hero Sliders — Admin');

        $this->breadcrumbs([['title' => 'Hero Slider']]);

        return $this->render('webpages/admin/hero-slider/index', compact('data'));
    }

    public function create()
    {
        $this->seo(title: 'Create Hero Slider — Admin');

        $this->breadcrumbs([
            ['title' => 'Hero Slider', 'href' => route('admin.hero-slider.index')],
            ['title' => 'Create'],
        ]);

        $positionOptions = $this->getPositionOptions();

        return $this->render('webpages/admin/hero-slider/create', compact('positionOptions'));
    }

    public function store(HeroSliderRequest $request): RedirectResponse|JsonResponse
    {
        $slider = new HeroSlider;
        $data = collect($request->safe()->except(['background_image', 'foreground_image', 'features']))
            ->filter(fn ($value) => $value !== null)
            ->toArray();

        // Convert features array to JSON
        $data['features_json'] = $this->buildFeaturesJson($request);

        $slider->fill($data);
        $slider->save();

        if ($request->hasFile('background_image')) {
            $slider->addMediaFromRequest('background_image')
                ->toMediaCollection('background_image');
        }

        if ($request->hasFile('foreground_image')) {
            $slider->addMediaFromRequest('foreground_image')
                ->toMediaCollection('foreground_image');
        }

        return $this->respond('admin.hero-slider.index', 'Hero slider created successfully');
    }

    public function show($id)
    {
        $data = HeroSlider::with('media')->findOrFail($id);

        $this->seo(title: 'Hero Slider Detail — Admin');

        $this->breadcrumbs([
            ['title' => 'Hero Slider', 'href' => route('admin.hero-slider.index')],
            ['title' => 'Detail'],
        ]);

        return $this->render('webpages/admin/hero-slider/show', compact('data'));
    }

    public function edit($id)
    {
        $data = HeroSlider::with('media')->findOrFail($id);

        $this->seo(title: 'Edit Hero Slider — Admin');

        $this->breadcrumbs([
            ['title' => 'Hero Slider', 'href' => route('admin.hero-slider.index')],
            ['title' => 'Edit'],
        ]);

        $positionOptions = $this->getPositionOptions();

        return $this->render('webpages/admin/hero-slider/edit', compact('data', 'positionOptions'));
    }

    public function update(HeroSliderRequest $request, $id): RedirectResponse|JsonResponse
    {
        $slider = HeroSlider::findOrFail($id);
        $data = collect($request->safe()->except(['background_image', 'foreground_image', 'features']))
            ->filter(fn ($value) => $value !== null)
            ->toArray();

        // Convert features array to JSON
        $data['features_json'] = $this->buildFeaturesJson($request);

        $slider->fill($data);
        $slider->save();

        if ($request->hasFile('background_image')) {
            $slider->clearMediaCollection('background_image');
            $slider->addMediaFromRequest('background_image')
                ->toMediaCollection('background_image');
        }

        if ($request->hasFile('foreground_image')) {
            $slider->clearMediaCollection('foreground_image');
            $slider->addMediaFromRequest('foreground_image')
                ->toMediaCollection('foreground_image');
        }

        return $this->respond('admin.hero-slider.index', 'Hero slider updated successfully');
    }

    public function destroy($id): RedirectResponse|JsonResponse
    {
        $slider = HeroSlider::findOrFail($id);
        $slider->clearMediaCollection('background_image');
        $slider->clearMediaCollection('foreground_image');
        $slider->delete();

        return $this->respond('admin.hero-slider.index', 'Hero slider deleted successfully');
    }

    private function getPositionOptions(): array
    {
        return [
            'text_position_x' => [
                ['label' => 'Left', 'value' => 'left'],
                ['label' => 'Center', 'value' => 'center'],
                ['label' => 'Right', 'value' => 'right'],
            ],
            'text_position_y' => [
                ['label' => 'Top', 'value' => 'top'],
                ['label' => 'Center', 'value' => 'center'],
                ['label' => 'Bottom', 'value' => 'bottom'],
            ],
            'text_alignment' => [
                ['label' => 'Left', 'value' => 'left'],
                ['label' => 'Center', 'value' => 'center'],
                ['label' => 'Right', 'value' => 'right'],
            ],
            'button_styles' => [
                ['label' => 'Filled', 'value' => 'filled'],
                ['label' => 'Outline', 'value' => 'outline'],
            ],
            'button_targets' => [
                ['label' => 'Same Tab', 'value' => '_self'],
                ['label' => 'New Tab', 'value' => '_blank'],
            ],
            'buttons_position' => [
                ['label' => 'Below Text', 'value' => 'below_text'],
                ['label' => 'Custom', 'value' => 'custom'],
            ],
            'foreground_position_x' => [
                ['label' => 'Left', 'value' => 'left'],
                ['label' => 'Center', 'value' => 'center'],
                ['label' => 'Right', 'value' => 'right'],
            ],
            'foreground_position_y' => [
                ['label' => 'Top', 'value' => 'top'],
                ['label' => 'Center', 'value' => 'center'],
                ['label' => 'Bottom', 'value' => 'bottom'],
            ],
        ];
    }

    private function buildFeaturesJson($request): ?array
    {
        $features = $request->input('features', []);

        if (empty($features)) {
            return null;
        }

        $parsed = [];
        foreach ($features as $item) {
            if (is_string($item)) {
                // From TSX FormData: each item is a JSON string
                $decoded = json_decode($item, true);
                if ($decoded && ! empty($decoded['label'])) {
                    $parsed[] = ['icon' => $decoded['icon'] ?? '', 'label' => $decoded['label']];
                }
            } elseif (is_array($item) && ! empty($item['label'])) {
                // From Blade form: each item is an associative array
                $parsed[] = ['icon' => $item['icon'] ?? '', 'label' => $item['label']];
            }
        }

        return ! empty($parsed) ? $parsed : null;
    }
}
