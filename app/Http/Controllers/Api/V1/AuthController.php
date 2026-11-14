<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\RegisterOffice;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterOfficeRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Issues a personal access token for the mobile app.
     */
    public function store(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ], attributes: ['email' => 'e-mail', 'password' => 'lozinka']);

        $user = User::query()->where('email', mb_strtolower($credentials['email']))->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        return response()->json([
            'token' => $user->createToken($credentials['device_name'])->plainTextToken,
            'user' => $this->userPayload($user),
        ]);
    }

    public function register(RegisterOfficeRequest $request, RegisterOffice $register): JsonResponse
    {
        $request->validate(['device_name' => ['required', 'string', 'max:100']]);
        $user = $register->handle($request->payload());

        return response()->json([
            'token' => $user->createToken((string) $request->input('device_name'))->plainTextToken,
            'user' => $this->userPayload($user),
        ]);
    }

    /**
     * Sends a new verification link to the signed-in user's address.
     */
    public function resendVerification(): JsonResponse
    {
        $user = $this->user();

        if ($user->hasVerifiedEmail()) {
            return response()->json(['message' => __('verification.already')]);
        }

        if (! $user->sendVerificationEmailSafely()) {
            return response()->json(['message' => __('verification.send_failed')], 503);
        }

        return response()->json(['message' => __('verification.sent', ['email' => $user->email])]);
    }

    public function show(): JsonResponse
    {
        return response()->json(['user' => $this->userPayload($this->user())]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => null]);
    }

    /**
     * @return array<string, mixed>
     */
    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'displayName' => $user->displayName(),
            'email' => $user->email,
            'emailVerified' => $user->hasVerifiedEmail(),
            'isDemo' => (bool) $user->office->is_demo,
        ];
    }
}
