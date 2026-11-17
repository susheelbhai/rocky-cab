<?php

namespace App\Services\Common;

use App\Models\Common\State;
use App\Support\InputSelectSource;
use Illuminate\Support\Facades\Route;

class StateOptions
{
    /**
     * @return array<int, array{id: int, name: string, gst_state_code: string, gst_state_short_name: string}>
     */
    public function list(): array
    {
        return State::query()
            ->orderBy('name')
            ->get(['id', 'name', 'gst_state_code', 'gst_state_short_name'])
            ->map(fn (State $state): array => [
                'id' => $state->id,
                'name' => $state->name,
                'gst_state_code' => $state->gst_state_code,
                'gst_state_short_name' => $state->gst_state_short_name,
            ])
            ->all();
    }

    /**
     * Build a conditional sync/async select-source payload for state fields.
     *
     * @param  array{label: string, value: string}|null  $selectedOption
     * @return array{
     *     options?: array<int, array{label: string, value: string}>,
     *     searchUrl?: string,
     *     value: string,
     *     selectedOption: array{label: string, value: string}|null
     * }
     */
    public function selectSource(
        string $value = '',
        ?array $selectedOption = null,
        bool $withGstCode = false,
    ): array {
        if ($value !== '' && $selectedOption === null) {
            $state = State::query()->select(['id', 'name', 'gst_state_code'])->find((int) $value);
            if ($state) {
                $selectedOption = [
                    'value' => (string) $state->id,
                    'label' => $this->formatLabel($state, $withGstCode),
                ];
            }
        }

        $searchUrl = null;
        if (Route::has('api.lookup.states.search')) {
            $searchUrl = $withGstCode
                ? route('api.lookup.states.search', ['with_gst_code' => 1])
                : route('api.lookup.states.search');
        }

        return InputSelectSource::make(
            useAsync: InputSelectSource::exceedsThreshold(State::query()),
            options: fn () => State::query()
                ->orderBy('name')
                ->get(['id', 'name', 'gst_state_code'])
                ->map(fn (State $state) => [
                    'value' => (string) $state->id,
                    'label' => $this->formatLabel($state, $withGstCode),
                ])
                ->values(),
            searchUrl: $searchUrl,
            value: $value,
            selectedOption: $selectedOption,
        );
    }

    /**
     * Async-select compatible state search results.
     *
     * @return list<array{id: int, label: string}>
     */
    public function search(string $q, bool $withGstCode = false): array
    {
        $q = trim($q);

        if ($q === '') {
            return [];
        }

        $escaped = '%'.addcslashes($q, '%_\\').'%';

        return State::query()
            ->select(['id', 'name', 'gst_state_code'])
            ->where(function ($query) use ($escaped, $q): void {
                if (ctype_digit($q)) {
                    $query->where('id', (int) $q);

                    return;
                }

                $query->where('name', 'like', $escaped);
            })
            ->orderBy('name')
            ->limit(30)
            ->get()
            ->map(fn (State $state) => [
                'id' => $state->id,
                'label' => $this->formatLabel($state, $withGstCode),
            ])
            ->values()
            ->all();
    }

    private function formatLabel(State $state, bool $withGstCode): string
    {
        if ($withGstCode && filled($state->gst_state_code)) {
            return "{$state->name} ({$state->gst_state_code})";
        }

        return $state->name;
    }
}
