<?php

namespace App\Http\Controllers;

use App\Actions\CreateReminder;
use App\Actions\DeleteReminder;
use App\Http\Requests\StoreReminderRequest;
use App\Models\Reminder;
use App\Screens\RemindersScreen;
use App\Support\Clock;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ReminderController extends Controller
{
    public function index(RemindersScreen $screen): Response
    {
        return Inertia::render('reminders/Index', $screen->index());
    }

    public function create(Request $request, RemindersScreen $screen): Response
    {
        return Inertia::render('reminders/Create', $screen->create($request->integer('predmet') ?: null));
    }

    public function store(StoreReminderRequest $request, CreateReminder $create): RedirectResponse
    {
        $matter = $request->matter();
        $payload = $request->payload();
        $create->handle($this->user(), $matter, $payload);

        Inertia::flash('toast', __('reminders.saved', ['date' => Format::date($payload['remind_on'])]));

        return $matter !== null && $request->boolean('back_to_matter')
            ? to_route('matters.show', $matter)
            : to_route('reminders.index');
    }

    public function destroy(Reminder $reminder, DeleteReminder $delete): RedirectResponse
    {
        Gate::authorize('update', $reminder);
        $delete->handle($reminder);

        Inertia::flash('toast', __('reminders.deleted'));

        return back();
    }

    public function toggle(Reminder $reminder): RedirectResponse
    {
        Gate::authorize('update', $reminder);

        $reminder->update($reminder->checked_at === null
            ? ['checked_at' => Clock::now(), 'checked_by' => $this->user()->id]
            : ['checked_at' => null, 'checked_by' => null]);

        return back();
    }
}
