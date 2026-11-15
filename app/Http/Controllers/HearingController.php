<?php

namespace App\Http\Controllers;

use App\Actions\CreateHearing;
use App\Http\Requests\StoreHearingRequest;
use App\Models\Matter;
use App\Support\Clock;
use App\Support\Format;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class HearingController extends Controller
{
    public function create(Matter $matter): Response
    {
        Gate::authorize('update', $matter);

        return Inertia::render('matters/CreateHearing', [
            'matter' => ['id' => $matter->id, 'caseNumber' => $matter->case_number, 'title' => $matter->title, 'court' => $matter->court],
            'today' => Clock::today()->toDateString(),
        ]);
    }

    public function store(StoreHearingRequest $request, Matter $matter, CreateHearing $create): RedirectResponse
    {
        Gate::authorize('update', $matter);
        $event = $create->handle($this->user(), $matter, $request->payload());
        $startsAt = $event->starts_at->setTimezone(config('app.timezone'));

        Inertia::flash('toast', __('reminders.hearing_saved', ['date' => Format::date($startsAt), 'time' => $startsAt->format('H:i')]));

        return to_route('matters.show', $matter);
    }
}
