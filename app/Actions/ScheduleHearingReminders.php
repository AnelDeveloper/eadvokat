<?php

namespace App\Actions;

use App\Enums\EventType;
use App\Enums\ItemStatus;
use App\Enums\ReminderKind;
use App\Models\Event;
use App\Models\Reminder;
use App\Models\User;
use App\Support\Clock;
use App\Support\Format;
use Carbon\CarbonImmutable;

/**
 * Default reminders before a confirmed hearing: 7, 3 and 1 day before, each
 * optional. Proposals never get reminders. Rescheduling replaces the earlier
 * ones; days already past are skipped.
 */
final class ScheduleHearingReminders
{
    /** @var array<int, ReminderKind> days before => kind */
    private const OFFSETS = [
        7 => ReminderKind::HearingSevenDays,
        3 => ReminderKind::HearingThreeDays,
        1 => ReminderKind::HearingOneDay,
    ];

    public function handle(Event $event, ?User $user): void
    {
        Reminder::query()
            ->where('source_type', $event->getMorphClass())
            ->where('source_id', $event->id)
            ->whereIn('kind', ReminderKind::forHearings())
            ->delete();

        if ($event->type !== EventType::Hearing || $event->status !== ItemStatus::Confirmed) {
            return;
        }

        $startsAt = CarbonImmutable::instance($event->starts_at)->setTimezone(config('app.timezone'));
        $day = $startsAt->startOfDay();
        $today = Clock::today();
        $enabled = [7 => $event->remind_7_days, 3 => $event->remind_3_days, 1 => $event->remind_1_day];

        foreach (self::OFFSETS as $days => $kind) {
            $on = $day->subDays($days);

            if (! $enabled[$days] || $on->lessThan($today)) {
                continue;
            }

            Reminder::query()->create([
                'office_id' => $event->office_id,
                'matter_id' => $event->matter_id,
                'remind_on' => $on->toDateString(),
                'text' => trans_choice('reminders.hearing', $days, ['case' => $event->matter->case_number, 'days' => $days]),
                'detail' => __('reminders.hearing_detail', [
                    'date' => Format::date($startsAt),
                    'time' => $startsAt->format('H:i'),
                    'place' => $event->place(),
                ]),
                'kind' => $kind,
                'source_type' => $event->getMorphClass(),
                'source_id' => $event->id,
                'created_by' => $user?->id,
            ]);
        }
    }
}
