<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;
use Laravel\Fortify\Http\Responses\FailedPasswordResetLinkRequestResponse as FortifyResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * An unknown address gets the same answer as a known one, so the form never
 * reveals who has an account; the same goes for throttling, which only
 * happens for existing accounts.
 */
class FailedPasswordResetLinkRequestResponse extends FortifyResponse
{
    public function toResponse($request): Response
    {
        // Throttling only happens for existing accounts, so it gets the same answer too.
        if (! in_array($this->status, [Password::INVALID_USER, Password::RESET_THROTTLED], true)) {
            return parent::toResponse($request);
        }

        $message = trans(Password::RESET_LINK_SENT);

        if ($request->wantsJson()) {
            return new JsonResponse(['message' => $message]);
        }

        return back()->with('status', $message);
    }
}
