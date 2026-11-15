<?php

namespace App\Console\Commands;

use App\Enums\DeadlineStatus;
use App\Enums\EventType;
use App\Enums\ItemStatus;
use App\Enums\ReminderKind;
use App\Mail\DailyDigest;
use App\Models\Deadline;
use App\Models\Event;
use App\Models\Office;
use App\Models\Reminder;
use App\Models\User;
use App\Support\Clock;
use App\Support\CurrentOffice;
use App\Support\Format;
use Carbon\CarbonImmutable;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Morning e-mail to each verified user who has it switched on: today's
 * confirmed hearings, confirmed deadlines ending today and today's open
 * reminders. Nothing is sent on an empty day. Runs repeatedly through the
 * morning; digest_sent_on makes sure each user gets it once a day.
 */
#[Signature('reminders:digest')]
#[Description('Send the morning e-mail summary of today\'s hearings, deadlines and reminders')]
class SendDailyDigest extends Command
{
    public function handle(): int
    {
        $sent = 0;

        Office::query()->where('is_demo', false)->each(function (Office $office) use (&$sent) {
            if ($office->trialExpired()) {
                return;
            }

            CurrentOffice::as($office->id, function () use ($office, &$sent) {
                $today = Clock::today();
                $users = User::query()
                    ->where('office_id', $office->id)
                    ->where('daily_digest', true)
                    ->whereNotNull('email_verified_at')
                    ->where(fn ($q) => $q->whereNull('digest_sent_on')->orWhere('digest_sent_on', '<', $today->toDateString()))
                    ->get();

                if ($users->isEmpty()) {
                    return;
                }

                $digest = $this->digestFor($office, $today);

                if ($digest === null) {
                    return;
                }

                foreach ($users as $user) {
                    try {
                        Mail::to($user->email)->send(clone $digest);
                        $user->forceFill(['digest_sent_on' => $today->toDateString()])->save();
                        $sent++;
                    } catch (Throwable $e) {
                        report($e);
                    }
                }
            });
        });

        $this->info("Sent {$sent} morning summaries.");

        return self::SUCCESS;
    }

    private function digestFor(Office $office, CarbonImmutable $today): ?DailyDigest
    {
        $tz = config('app.timezone');

        $hearings = Event::query()->with('matter')
            ->where('type', EventType::Hearing)
            ->where('status', ItemStatus::Confirmed)
            ->whereNull('outcome')
            ->where('starts_at', '>=', $today->startOfDay()->toIso8601String())
            ->where('starts_at', '<', $today->addDay()->startOfDay()->toIso8601String())
            ->orderBy('starts_at')
            ->get()
            ->map(fn (Event $e) => [
                'time' => CarbonImmutable::instance($e->starts_at)->setTimezone($tz)->format('H:i'),
                'title' => $e->matter->case_number.' · '.$e->matter->title,
                'sub' => $e->place(),
            ])->all();

        $deadlines = Deadline::query()->with('matter')
            ->where('status', DeadlineStatus::Confirmed)
            ->whereDate('due_date', $today->toDateString())
            ->orderBy('id')
            ->get()
            ->map(fn (Deadline $d) => [
                'title' => $d->title,
                'sub' => $d->matter->case_number.' · '.$d->matter->title,
            ])->all();

        // The last-day reminder repeats a deadline listed above.
        $reminders = Reminder::query()->with('matter')
            ->whereDate('remind_on', $today->toDateString())
            ->whereNull('checked_at')
            ->where('kind', '!=', ReminderKind::DeadlineDueDay)
            ->orderByRaw('remind_at nulls first')
            ->orderBy('id')
            ->get()
            ->map(fn (Reminder $r) => [
                'time' => $r->remind_at !== null ? substr($r->remind_at, 0, 5) : null,
                'title' => $r->text,
                'sub' => collect([$r->matter?->case_number, $r->detail])->filter()->implode(' · '),
            ])->all();

        if ($hearings === [] && $deadlines === [] && $reminders === []) {
            return null;
        }

        return new DailyDigest(Format::longDate($today), $office->name, $hearings, $deadlines, $reminders);
    }
}
