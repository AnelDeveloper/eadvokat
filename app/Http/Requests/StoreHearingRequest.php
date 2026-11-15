<?php

namespace App\Http\Requests;

use App\Support\Clock;
use Illuminate\Foundation\Http\FormRequest;

class StoreHearingRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:'.Clock::today()->toDateString()],
            'time' => ['required', 'date_format:H:i'],
            'location' => ['nullable', 'string', 'max:60'],
            'venue' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
            'remind_7_days' => ['sometimes', 'boolean'],
            'remind_3_days' => ['sometimes', 'boolean'],
            'remind_1_day' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['date' => 'datum', 'time' => 'vrijeme', 'location' => 'sudnica', 'venue' => 'sud', 'description' => 'napomena'];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['date.after_or_equal' => __('reminders.hearing_past')];
    }

    /**
     * @return array{date: string, time: string, location: string|null, venue: string|null, description: string|null, remind_7_days: bool, remind_3_days: bool, remind_1_day: bool}
     */
    public function payload(): array
    {
        $text = fn (string $key): ?string => ($v = trim((string) $this->input($key))) !== '' ? $v : null;
        // Every default reminder is on unless the lawyer switched it off.
        $flag = fn (string $key): bool => $this->has($key) ? $this->boolean($key) : true;

        return [
            'date' => (string) $this->input('date'),
            'time' => (string) $this->input('time'),
            'location' => $text('location'),
            'venue' => $text('venue'),
            'description' => $text('description'),
            'remind_7_days' => $flag('remind_7_days'),
            'remind_3_days' => $flag('remind_3_days'),
            'remind_1_day' => $flag('remind_1_day'),
        ];
    }
}
