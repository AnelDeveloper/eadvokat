<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        return Inertia::render('settings/Settings');
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());
        $emailChanged = $user->isDirty('email');

        // Demo accounts are public: they must not be able to mail arbitrary addresses.
        if ($emailChanged && $user->office->is_demo) {
            throw ValidationException::withMessages(['email' => __('verification.demo_locked')]);
        }

        if ($emailChanged) {
            // A new address must be confirmed again before the app reopens.
            $user->email_verified_at = null;
        }

        $user->save();

        if ($emailChanged) {
            $user->sendVerificationEmailSafely();
            Inertia::flash('toast', __('verification.sent', ['email' => $user->email]));

            return to_route('verification.notice');
        }

        Inertia::flash('toast', __('messages.profile_updated'));

        return to_route('settings.edit');
    }

    public function updateNotifications(Request $request): RedirectResponse
    {
        $data = $request->validate(['daily_digest' => ['required', 'boolean']]);
        $request->user()->forceFill(['daily_digest' => (bool) $data['daily_digest']])->save();

        Inertia::flash('toast', __($data['daily_digest'] ? 'reminders.digest_on' : 'reminders.digest_off'));

        return to_route('settings.edit');
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update(['password' => $request->validated('password')]);

        Inertia::flash('toast', __('messages.password_updated'));

        return to_route('settings.edit');
    }
}
