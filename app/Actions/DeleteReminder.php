<?php

namespace App\Actions;

use App\Enums\ReminderKind;
use App\Models\Reminder;
use App\Support\Audit;
use App\Support\Format;
use Illuminate\Validation\ValidationException;

/**
 * Only the lawyer's own reminders can be deleted. Deadline and hearing
 * reminders follow their source and are switched off there.
 */
final class DeleteReminder
{
    public function handle(Reminder $reminder): void
    {
        if ($reminder->kind !== ReminderKind::Manual) {
            throw ValidationException::withMessages(['reminder' => __('reminders.only_manual')]);
        }

        if ($reminder->matter !== null) {
            Audit::record($reminder->matter, 'reminder.deleted', __('audit.reminder_deleted', [
                'date' => Format::date($reminder->remind_on),
                'text' => $reminder->text,
            ]), $reminder, ['remind_on' => $reminder->remind_on->toDateString(), 'text' => $reminder->text], []);
        }

        $reminder->delete();
    }
}
