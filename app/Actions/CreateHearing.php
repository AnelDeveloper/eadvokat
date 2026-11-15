<?php

namespace App\Actions;

use App\Enums\EventType;
use App\Enums\ItemStatus;
use App\Models\Event;
use App\Models\Matter;
use App\Models\User;
use App\Support\Audit;
use App\Support\Clock;
use App\Support\Format;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

/**
 * The lawyer schedules a hearing by hand. Entered by the lawyer, so it is
 * confirmed at once, and gets its default reminders (7, 3 and 1 day before).
 */
final class CreateHearing
{
    public function __construct(private readonly ScheduleHearingReminders $reminders) {}

    /**
     * @param  array{date: string, time: string, location: string|null, venue: string|null, description: string|null, remind_7_days: bool, remind_3_days: bool, remind_1_day: bool}  $input
     */
    public function handle(User $user, Matter $matter, array $input): Event
    {
        return DB::transaction(function () use ($user, $matter, $input) {
            $startsAt = CarbonImmutable::parse($input['date'].' '.$input['time'], config('app.timezone'));

            $event = Event::query()->create([
                'office_id' => $matter->office_id,
                'matter_id' => $matter->id,
                'type' => EventType::Hearing,
                'title' => __('reminders.hearing_title'),
                'description' => $input['description'],
                'starts_at' => $startsAt,
                'location' => $input['location'],
                'venue' => $input['venue'] ?? $matter->court,
                'status' => ItemStatus::Confirmed,
                'confirmed_by' => $user->id,
                'confirmed_at' => Clock::now(),
                'remind_7_days' => $input['remind_7_days'],
                'remind_3_days' => $input['remind_3_days'],
                'remind_1_day' => $input['remind_1_day'],
            ]);

            Audit::record($matter, 'event.created', __('audit.hearing_scheduled', [
                'date' => Format::date($startsAt),
                'time' => $startsAt->format('H:i'),
            ]), $event, [], [
                'starts_at' => $startsAt->toDateTimeString(),
                'location' => $event->location,
                'venue' => $event->venue,
            ]);

            $this->reminders->handle($event, $user);

            return $event;
        });
    }
}
