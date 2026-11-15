<?php

namespace App\Http\Requests;

use App\Models\Matter;
use App\Support\Clock;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReminderRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'max:200'],
            'remind_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.Clock::today()->toDateString()],
            'remind_at' => ['nullable', 'date_format:H:i'],
            'detail' => ['nullable', 'string', 'max:500'],
            'matter_id' => ['nullable', 'integer'],
        ];
    }

    /**
     * The matter must belong to the user's office (the query is office-scoped).
     *
     * @return array<int, Closure(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->filled('matter_id') && $this->matter() === null) {
                $validator->errors()->add('matter_id', __('reminders.unknown_matter'));
            }
        }];
    }

    public function matter(): ?Matter
    {
        return $this->filled('matter_id') ? Matter::query()->find((int) $this->input('matter_id')) : null;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['text' => 'tekst podsjetnika', 'remind_on' => 'datum', 'remind_at' => 'vrijeme', 'detail' => 'napomena', 'matter_id' => 'predmet'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['remind_on.after_or_equal' => __('reminders.past')];
    }

    /**
     * @return array{text: string, remind_on: string, remind_at: string|null, detail: string|null}
     */
    public function payload(): array
    {
        $detail = trim((string) $this->input('detail'));
        $at = trim((string) $this->input('remind_at'));

        return [
            'text' => trim((string) $this->input('text')),
            'remind_on' => (string) $this->input('remind_on'),
            'remind_at' => $at !== '' ? $at : null,
            'detail' => $detail !== '' ? $detail : null,
        ];
    }
}
