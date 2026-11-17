<?php

namespace App\Http\Controllers\Common\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Common\FormWizardRequest;
use App\Support\InputSelectSource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FormsController extends Controller
{
    public function simpleCreate()
    {
        $this->seo(title: 'Simple Form — Admin');

        $this->breadcrumbs([['title' => 'Simple Form']]);

        return $this->render('common/admin/forms/simple-create');
    }

    public function editorCreate()
    {
        $this->seo(title: 'Editor Form — Admin');

        $this->breadcrumbs([['title' => 'Editor Form']]);

        return $this->render('common/admin/forms/editor-create');
    }

    public function dateCreate()
    {
        $this->seo(title: 'Date Form — Admin');

        $this->breadcrumbs([['title' => 'Date Form']]);

        return $this->render('common/admin/forms/date-create');
    }

    public function selectCreate()
    {
        $states = $this->demoStates();
        $stateSource = InputSelectSource::make(
            useAsync: false,
            options: fn () => collect($states)
                ->map(fn (array $state): array => [
                    'value' => $state['id'],
                    'label' => $state['title'],
                ])
                ->values(),
        );

        $this->seo(title: 'Select Form — Admin');

        $this->breadcrumbs([['title' => 'Select Form']]);

        return $this->render('common/admin/forms/select-create', compact('states', 'stateSource'));
    }

    public function fileCreate()
    {
        $this->seo(title: 'File Form — Admin');

        $this->breadcrumbs([['title' => 'File Form']]);

        return $this->render('common/admin/forms/file-create');
    }

    public function imageCreate()
    {
        $this->seo(title: 'Image Form — Admin');

        $this->breadcrumbs([['title' => 'Image Form']]);

        return $this->render('common/admin/forms/image-create');
    }

    public function otherCreate()
    {
        $this->seo(title: 'Other Form — Admin');

        $this->breadcrumbs([['title' => 'Other Form']]);

        return $this->render('common/admin/forms/other-create');
    }

    public function search(Request $request): JsonResponse
    {
        $term = strtolower((string) $request->query('q', $request->query('search', '')));

        $results = collect($this->demoStates())
            ->filter(fn (array $state): bool => $term === '' || str_contains(strtolower($state['title']), $term))
            ->map(fn (array $state): array => [
                'id' => $state['id'],
                'value' => $state['id'],
                'label' => $state['title'],
                'title' => $state['title'],
            ])
            ->values();

        return response()->json([
            'results' => $results,
            'data' => $results,
        ]);
    }

    public function storeSimpleForm(Request $request): \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
    {
        return $this->respond('admin.forms.simple', 'Simple form submitted successfully!');
    }

    public function wizardForm()
    {
        $data = [];

        $this->seo(title: 'Wizard Form — Admin');

        $this->breadcrumbs([['title' => 'Wizard Form']]);

        return $this->render('common/admin/forms/wizard/create', compact('data'));
    }

    public function partialUpdateWizard(FormWizardRequest $request): \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
    {
        return $this->respond('back', ucfirst(str_replace('_', ' ', $request['field'])).' updated successfully!');
    }

    public function submitWizard(Request $request): \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
    {
        return $this->respond('admin.dashboard', 'Wizard form submitted successfully!');
    }

    /**
     * @return list<array{title: string, id: string}>
     */
    private function demoStates(): array
    {
        return [
            ['title' => 'Alabama', 'id' => 'AL'],
            ['title' => 'Alaska', 'id' => 'AK'],
            ['title' => 'Arizona', 'id' => 'AZ'],
            ['title' => 'Arkansas', 'id' => 'AR'],
            ['title' => 'California', 'id' => 'CA'],
            ['title' => 'Colorado', 'id' => 'CO'],
            ['title' => 'Connecticut', 'id' => 'CT'],
            ['title' => 'Delaware', 'id' => 'DE'],
            ['title' => 'Florida', 'id' => 'FL'],
            ['title' => 'Georgia', 'id' => 'GA'],
        ];
    }
}
