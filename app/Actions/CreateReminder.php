<?php

namespace App\Actions;

use App\Enums\ReminderKind;
use App\Models\Matter;
use App\Models\Reminder;
use App\Models\User;
use App\Support\Audit;
use App\Support\Format;

/**
 * A reminder the lawyer sets for themselves, in a matter or on its own.
 */
final class CreateReminder
{
    /**
     * @param  array{text: string, remind_on: string, remind_at: string|null, detail: string|null}  $input
     */
    public function handle(User $user, ?Matter $matter, array $input): Reminder
    {
        $reminder = Reminder::query()->create([
            'office_id' => $user->office_id,
            'matter_id' => $matter?->id,
            'remind_on' => $input['remind_on'],
            'remind_at' => $input['remind_at'],
            'text' => $input['text'],
            'detail' => $input['detail'],
            'kind' => ReminderKind::Manual,
            'created_by' => $user->id,
        ]);

        if ($matter !== null) {
            Audit::record($matter, 'reminder.created', __('audit.reminder_created', [
                'date' => Format::date($input['remind_on']),
                'text' => $input['text'],
            ]), $reminder, [], ['remind_on' => $input['remind_on'], 'remind_at' => $input['remind_at'], 'text' => $input['text']]);
        }

        return $reminder;
    }
}
