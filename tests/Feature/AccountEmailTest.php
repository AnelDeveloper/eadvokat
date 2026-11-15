<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

function signUp(string $email = 'nova@example.test'): User
{
    test()->post('/registracija', [
        'office_name' => 'Kancelarija Nova',
        'title' => 'adv.',
        'name' => 'Nova Advokatica',
        'email' => $email,
        'password' => 'tajna-lozinka-123',
        'password_confirmation' => 'tajna-lozinka-123',
    ])->assertRedirect('/potvrda-emaila');

    return User::query()->where('email', $email)->firstOrFail();
}

it('sends a Bosnian verification e-mail on sign-up and keeps the app closed until it is confirmed', function () {
    Notification::fake();
    $user = signUp();

    expect($user->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentTo($user, VerifyEmail::class, function (VerifyEmail $n) use ($user) {
        $mail = $n->toMail($user);

        return $mail->subject === 'Potvrdite e-mail adresu · Ročište'
            && $mail->actionText === 'Potvrdi e-mail adresu'
            && str_contains($mail->actionUrl, '/potvrda-emaila/');
    });

    $this->get('/danas')->assertRedirect('/potvrda-emaila');
    $this->get('/potvrda-emaila')->assertOk()
        ->assertInertia(fn ($page) => $page->component('auth/VerifyEmail')->where('email', 'nova@example.test'));
});

it('opens the app after the link in the e-mail is clicked', function () {
    Notification::fake();
    $user = signUp();

    $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
        'id' => $user->id,
        'hash' => sha1($user->email),
    ]);

    $this->get($url)->assertRedirect('/danas');
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $this->get('/danas')->assertOk();
});

it('resends the verification link', function () {
    Notification::fake();
    $user = signUp();

    $this->post('/potvrda-emaila/posalji')->assertRedirect();
    Notification::assertSentToTimes($user, VerifyEmail::class, 2);
});

it('still registers the office when the mail server is down', function () {
    config(['mail.default' => 'failing']);
    config(['mail.mailers.failing' => ['transport' => 'smtp', 'host' => '127.0.0.1', 'port' => 1, 'timeout' => 1]]);

    $user = signUp();

    expect($user->office)->not->toBeNull();
});

it('closes the API until the address is verified', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create();
    $token = $user->createToken('test')->plainTextToken;

    $this->withToken($token)->getJson('/api/v1/today')
        ->assertForbidden()
        ->assertJson(['code' => 'email_unverified']);
    $this->withToken($token)->getJson('/api/v1/me')
        ->assertOk()
        ->assertJsonPath('user.emailVerified', false);
    $this->withToken($token)->postJson('/api/v1/auth/email/verification-notification')->assertOk();
    Notification::assertSentTo($user, VerifyEmail::class);
});

it('asks to confirm a changed e-mail address again', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)
        ->patch('/postavke/profil', ['name' => $user->name, 'email' => 'nova-adresa@example.test'])
        ->assertRedirect('/potvrda-emaila');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
    Notification::assertSentTo($user, VerifyEmail::class);
});

it('keeps accounts that existed before verification was introduced open', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/danas')->assertOk();
});

it('sends a password reset link without revealing whether the account exists', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'postoji@example.test']);

    $this->get('/zaboravljena-lozinka')->assertOk()
        ->assertInertia(fn ($page) => $page->component('auth/ForgotPassword'));

    $known = $this->post('/zaboravljena-lozinka', ['email' => 'postoji@example.test']);
    $unknown = $this->post('/zaboravljena-lozinka', ['email' => 'nepostoji@example.test']);

    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use ($user) {
        $mail = $n->toMail($user);

        return $mail->subject === 'Promjena lozinke · Ročište' && str_contains($mail->actionUrl, '/nova-lozinka/');
    });

    $message = 'Ako postoji račun s tom adresom, poslali smo link za promjenu lozinke.';
    $known->assertSessionHas('status', $message)->assertSessionHasNoErrors();
    $unknown->assertSessionHas('status', $message)->assertSessionHasNoErrors();
});

it('sets a new password from the reset link', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'postoji@example.test']);
    $this->post('/zaboravljena-lozinka', ['email' => 'postoji@example.test']);

    $token = null;
    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use (&$token) {
        $token = $n->token;

        return true;
    });

    $this->get('/nova-lozinka/'.$token.'?email=postoji@example.test')->assertOk()
        ->assertInertia(fn ($page) => $page->component('auth/ResetPassword')->where('email', 'postoji@example.test'));

    $this->post('/nova-lozinka', [
        'token' => $token,
        'email' => 'postoji@example.test',
        'password' => 'potpuno-nova-123',
        'password_confirmation' => 'potpuno-nova-123',
    ])->assertRedirect('/login');

    $this->post('/login', ['email' => 'postoji@example.test', 'password' => 'potpuno-nova-123'])->assertRedirect('/danas');
});

it('renders the account e-mails in Bosnian', function () {
    $user = User::factory()->unverified()->create();
    $html = (string) (new VerifyEmail)->toMail($user)->render();

    expect($html)
        ->toContain('Poštovani,')
        ->toContain('Potvrdi e-mail adresu')
        ->toContain('Ako dugme „Potvrdi e-mail adresu“ ne radi')
        ->toContain('Sva prava zadržana.')
        ->not->toContain('Hello')
        ->not->toContain('Regards');
});

it('signs the user out everywhere after a password reset', function () {
    Notification::fake();
    $user = User::factory()->create(['email' => 'postoji@example.test']);
    $user->createToken('telefon');
    $this->post('/zaboravljena-lozinka', ['email' => 'postoji@example.test']);

    $token = null;
    Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $n) use (&$token) {
        $token = $n->token;

        return true;
    });

    $this->post('/nova-lozinka', [
        'token' => $token,
        'email' => 'postoji@example.test',
        'password' => 'potpuno-nova-123',
        'password_confirmation' => 'potpuno-nova-123',
    ]);

    expect($user->tokens()->count())->toBe(0);
});

it('does not let a demo account change its e-mail address', function () {
    Notification::fake();
    $user = User::factory()->create();
    $user->office->update(['is_demo' => true]);

    $this->actingAs($user)
        ->patch('/postavke/profil', ['name' => $user->name, 'email' => 'zrtva@example.test'])
        ->assertSessionHasErrors('email');

    Notification::assertNothingSent();
});

it('opens the app right after sign-up while e-mail verification is switched off', function () {
    Notification::fake();
    config(['rokovnik.require_email_verification' => false]);

    $this->post('/registracija', [
        'office_name' => 'Kancelarija Nova',
        'title' => 'adv.',
        'name' => 'Nova Advokatica',
        'email' => 'nova@example.test',
        'password' => 'tajna-lozinka-123',
        'password_confirmation' => 'tajna-lozinka-123',
    ])->assertRedirect('/predmeti/novi');

    $this->get('/danas')->assertOk();
});
