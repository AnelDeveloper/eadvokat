<?php

namespace App\Screens;

use App\Enums\ReminderKind;
use App\Models\Matter;
use App\Models\Reminder;
use App\Support\Clock;
use App\Support\Format;

/**
 * Podsjetnici: every reminder from today on, plus the forms' matter list.
 * Shared by the web pages and the API.
 */
final class RemindersScreen
{
    /**
     * @return array<string, mixed>
     */
    public function index(): array
    {
        $today = Clock::today();

        $reminders = Reminder::query()
            ->with('matter:id,case_number,title')
            ->where('remind_on', '>=', $today->toDateString())
            ->orderBy('remind_on')
            ->orderByRaw('remind_at nulls first')
            ->orderBy('id')
            ->get()
            ->map(fn (Reminder $r) => $this->row($r, $today->toDateString()));

        return [
            'reminders' => $reminders->values()->all(),
            'today' => $today->toDateString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function create(?int $matterId): array
    {
        return [
            'matters' => Matter::query()->orderBy('title')->get(['id', 'case_number', 'title'])
                ->map(fn (Matter $m) => ['id' => $m->id, 'caseNumber' => $m->case_number, 'title' => $m->title])
                ->all(),
            'matterId' => $matterId !== null && Matter::query()->whereKey($matterId)->exists() ? $matterId : null,
            'today' => Clock::today()->toDateString(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function row(Reminder $reminder, string $today): array
    {
        $date = $reminder->remind_on->toDateString();

        return [
            'id' => $reminder->id,
            'date' => $date,
            'dateLabel' => Format::date($date),
            'weekday' => Format::weekday($date),
            'isToday' => $date === $today,
            'time' => $reminder->remind_at !== null ? substr($reminder->remind_at, 0, 5) : null,
            'text' => $reminder->text,
            'detail' => $reminder->detail,
            'kind' => $reminder->kind->value,
            'manual' => $reminder->kind === ReminderKind::Manual,
            'checked' => $reminder->checked_at !== null,
            'matter' => $reminder->matter ? [
                'id' => $reminder->matter->id,
                'caseNumber' => $reminder->matter->case_number,
                'title' => $reminder->matter->title,
            ] : null,
        ];
    }
}
