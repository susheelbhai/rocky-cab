<?php

namespace App\Http\Requests\Webpages;

use App\Models\Webpages\PageDpdp;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

class StoreDpdpConsentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'purposes' => ['required', 'array'],
            'purposes.*' => ['boolean'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $record = PageDpdp::query()->find(1);

                if (! $record || ! $record->is_active) {
                    $validator->errors()->add('purposes', 'Consent is not currently being collected.');

                    return;
                }

                foreach ($record->purposes ?? [] as $purpose) {
                    $key = $purpose['key'] ?? null;

                    if (! is_string($key) || $key === '') {
                        continue;
                    }

                    if (! empty($purpose['required']) && ! $this->boolean('purposes.'.$key)) {
                        $validator->errors()->add(
                            'purposes.'.$key,
                            ($purpose['title'] ?? 'This purpose').' is required.',
                        );
                    }
                }
            },
        ];
    }
}
