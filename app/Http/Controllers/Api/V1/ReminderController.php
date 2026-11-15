<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\CreateHearing;
use App\Actions\CreateReminder;
use App\Actions\DeleteReminder;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHearingRequest;
use App\Http\Requests\StoreReminderRequest;
use App\Models\Matter;
use App\Models\Reminder;
use App\Screens\RemindersScreen;
use App\Support\Format;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Reminders and hearings for the mobile app; same actions as the web.
 */
class ReminderController extends Controller
{
    public function index(RemindersScreen $screen): JsonResponse
    {
        return response()->json($screen->index());
    }

    public function create(Request $request, RemindersScreen $screen): JsonResponse
    {
        return response()->json($screen->create($request->integer('matter') ?: null));
    }

    public function store(StoreReminderRequest $request, CreateReminder $create): JsonResponse
    {
        $payload = $request->payload();
        $reminder = $create->handle($this->user(), $request->matter(), $payload);

        return response()->json([
            'message' => __('reminders.saved', ['date' => Format::date($payload['remind_on'])]),
            'id' => $reminder->id,
        ], 201);
    }

    public function destroy(Reminder $reminder, DeleteReminder $delete): JsonResponse
    {
        Gate::authorize('update', $reminder);
        $delete->handle($reminder);

        return response()->json(['message' => __('reminders.deleted')]);
    }

    public function storeHearing(StoreHearingRequest $request, Matter $matter, CreateHearing $create): JsonResponse
    {
        Gate::authorize('update', $matter);
        $event = $create->handle($this->user(), $matter, $request->payload());
        $startsAt = $event->starts_at->setTimezone(config('app.timezone'));

        return response()->json([
            'message' => __('reminders.hearing_saved', ['date' => Format::date($startsAt), 'time' => $startsAt->format('H:i')]),
            'next' => "/predmeti/{$matter->id}",
        ], 201);
    }
}
