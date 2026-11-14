<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\FailedPasswordResetLinkRequestResponse;
use App\Http\Responses\VerifyEmailResponse;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse as FailedPasswordResetLinkRequestResponseContract;
use Laravel\Fortify\Contracts\VerifyEmailResponse as VerifyEmailResponseContract;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(VerifyEmailResponseContract::class, VerifyEmailResponse::class);
        $this->app->bind(FailedPasswordResetLinkRequestResponseContract::class, FailedPasswordResetLinkRequestResponse::class);
    }

    public function boot(): void
    {
        Fortify::loginView(fn (Request $request) => Inertia::render('auth/Login', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::verifyEmailView(fn (Request $request) => Inertia::render('auth/VerifyEmail', [
            'email' => $request->user()?->email,
            'status' => $request->session()->get('status'),
        ]));

        Fortify::requestPasswordResetLinkView(fn (Request $request) => Inertia::render('auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]));

        Fortify::resetPasswordView(fn (Request $request) => Inertia::render('auth/ResetPassword', [
            'token' => $request->route('token'),
            'email' => (string) $request->query('email', ''),
        ]));

        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        $this->configureMailMessages();

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower((string) $request->input(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
    }

    /**
     * The only e-mails the app sends: to the user's own address, about their
     * own account. Never to courts, clients or anyone else.
     */
    private function configureMailMessages(): void
    {
        VerifyEmail::toMailUsing(fn (object $notifiable, string $url) => (new MailMessage)
            ->subject(__('verification.mail_subject'))
            ->greeting(__('verification.mail_greeting'))
            ->line(__('verification.mail_intro'))
            ->action(__('verification.mail_action'), $url)
            ->line(__('verification.mail_expiry', ['minutes' => config('auth.verification.expire', 60)]))
            ->line(__('verification.mail_ignore'))
            ->salutation(__('verification.mail_salutation')));

        ResetPassword::toMailUsing(fn (CanResetPassword $notifiable, string $token) => (new MailMessage)
            ->subject(__('passwords.mail_subject'))
            ->greeting(__('verification.mail_greeting'))
            ->line(__('passwords.mail_intro'))
            ->action(__('passwords.mail_action'), route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]))
            ->line(__('passwords.mail_expiry', ['minutes' => config('auth.passwords.users.expire', 60)]))
            ->line(__('passwords.mail_ignore'))
            ->salutation(__('verification.mail_salutation')));
    }
}
