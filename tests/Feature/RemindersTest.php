<?php

use App\Enums\ReminderKind;
use App\Mail\DailyDigest;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Matter;
use App\Models\Office;
use App\Models\Reminder;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Mail;

/**
 * @return array{0: User, 1: Matter}
 */
function lawOffice(): array
{
    test()->travelTo(CarbonImmutable::parse('2026-11-16 06:30', 'Europe/Sarajevo'));
    $office = Office::factory()->create(['name' => 'Kancelarija Hadžić']);
    $user = User::factory()->create(['office_id' => $office->id, 'email' => 'amila@example.test']);
    $matter = Matter::factory()->create(['office_id' => $office->id, 'case_number' => '65 0 P 111111 26 P', 'title' => 'Begić protiv Primjer d.o.o.', 'court' => 'Općinski sud u Sarajevu']);

    return [$user, $matter];
}

it('schedules a hearing with default reminders 7, 3 and 1 day before', function () {
    [$user, $matter] = lawOffice();

    $this->actingAs($user)->post("/predmeti/{$matter->id}/rocista", [
        'date' => '2026-12-01',
        'time' => '10:30',
        'location' => 'Sudnica 12',
    ])->assertRedirect("/predmeti/{$matter->id}");

    $event = Event::query()->firstOrFail();
    expect($event->status->value)->toBe('confirmed')
        ->and($event->venue)->toBe('Općinski sud u Sarajevu')
        ->and($event->starts_at->setTimezone('Europe/Sarajevo')->format('Y-m-d H:i'))->toBe('2026-12-01 10:30');

    expect(Reminder::query()->orderBy('remind_on')->get()->map(fn ($r) => [$r->remind_on->toDateString(), $r->text])->all())
        ->toBe([
            ['2026-11-24', 'Za 7 dana ročište: 65 0 P 111111 26 P'],
            ['2026-11-28', 'Za 3 dana ročište: 65 0 P 111111 26 P'],
            ['2026-11-30', 'Sutra ročište: 65 0 P 111111 26 P'],
        ]);
    expect(Reminder::query()->first()->detail)->toBe('Ročište 01.12.2026. u 10:30 · Sudnica 12 · Općinski sud u Sarajevu');
    expect(AuditLog::query()->where('action', 'event.created')->first()->description)->toBe('Ročište 01.12.2026. u 10:30 zakazao advokat.');
});

it('keeps only the hearing reminders the lawyer left on and skips days already past', function () {
    [$user, $matter] = lawOffice();

    $this->actingAs($user)->post("/predmeti/{$matter->id}/rocista", [
        'date' => '2026-11-19',
        'time' => '09:00',
        'remind_1_day' => false,
    ]);

    // 7 days before (12.11.) is past, 1 day before is switched off.
    expect(Reminder::query()->pluck('kind')->all())->toBe([ReminderKind::HearingThreeDays]);
});

it('does not schedule a hearing in the past', function () {
    [$user, $matter] = lawOffice();

    $this->actingAs($user)->post("/predmeti/{$matter->id}/rocista", ['date' => '2026-11-10', 'time' => '09:00'])
        ->assertSessionHasErrors(['date' => 'Datum ročišta ne može biti u prošlosti.']);
});

it('lets the lawyer add a reminder in a matter or on its own', function () {
    [$user, $matter] = lawOffice();

    $this->actingAs($user)->post('/podsjetnici', [
        'text' => 'Nazvati klijenta zbog punomoći',
        'remind_on' => '2026-11-18',
        'remind_at' => '14:00',
        'matter_id' => $matter->id,
    ])->assertRedirect('/podsjetnici');

    $this->actingAs($user)->post('/podsjetnici', [
        'text' => 'Platiti članarinu komori',
        'remind_on' => '2026-11-16',
    ])->assertRedirect('/podsjetnici');

    expect(Reminder::query()->orderBy('id')->get()->map(fn ($r) => [$r->matter_id, $r->remind_at, $r->kind])->all())
        ->toBe([[$matter->id, '14:00:00', ReminderKind::Manual], [null, null, ReminderKind::Manual]]);
    expect(AuditLog::query()->where('action', 'reminder.created')->count())->toBe(1);

    // Today's general reminder shows on the briefing and can be ticked off.
    $this->actingAs($user)->get('/danas')->assertInertia(fn ($page) => $page
        ->where('groups.2.key', 'court')
        ->where('groups.2.rows.0.title', 'Platiti članarinu komori'));

    $this->actingAs($user)->get('/podsjetnici')->assertInertia(fn ($page) => $page
        ->component('reminders/Index')
        ->has('reminders', 2)
        ->where('reminders.0.text', 'Platiti članarinu komori')
        ->where('reminders.1.time', '14:00')
        ->where('reminders.1.matter.caseNumber', '65 0 P 111111 26 P'));
});

it('rejects a reminder in the past or for another office\'s matter', function () {
    [$user] = lawOffice();
    $foreign = Matter::factory()->create();

    $this->actingAs($user)->post('/podsjetnici', ['text' => 'X', 'remind_on' => '2026-11-15'])
        ->assertSessionHasErrors(['remind_on' => 'Datum podsjetnika ne može biti u prošlosti.']);
    $this->actingAs($user)->post('/podsjetnici', ['text' => 'X', 'remind_on' => '2026-11-17', 'matter_id' => $foreign->id])
        ->assertSessionHasErrors('matter_id');

    expect(Reminder::query()->count())->toBe(0);
});

it('deletes only the lawyer\'s own reminders', function () {
    [$user, $matter] = lawOffice();
    $this->actingAs($user)->post("/predmeti/{$matter->id}/rocista", ['date' => '2026-12-01', 'time' => '10:30']);
    $this->actingAs($user)->post('/podsjetnici', ['text' => 'Nazvati klijenta', 'remind_on' => '2026-11-18']);

    $automatic = Reminder::query()->where('kind', ReminderKind::HearingOneDay)->firstOrFail();
    $own = Reminder::query()->where('kind', ReminderKind::Manual)->firstOrFail();

    $this->actingAs($user)->delete("/podsjetnici/{$automatic->id}")->assertSessionHasErrors('reminder');
    $this->actingAs($user)->delete("/podsjetnici/{$own->id}")->assertRedirect();

    expect(Reminder::query()->whereKey($own->id)->exists())->toBeFalse()
        ->and(Reminder::query()->whereKey($automatic->id)->exists())->toBeTrue();
});

it('does not let another office touch a reminder', function () {
    [$user] = lawOffice();
    $this->actingAs($user)->post('/podsjetnici', ['text' => 'Moje', 'remind_on' => '2026-11-18']);
    $reminder = Reminder::query()->firstOrFail();

    $stranger = User::factory()->create();
    $this->actingAs($stranger)->delete("/podsjetnici/{$reminder->id}")->assertNotFound();
});

it('e-mails the morning summary once, with hearings, deadlines and reminders', function () {
    Mail::fake();
    [$user, $matter] = lawOffice();
    $this->actingAs($user)->post("/predmeti/{$matter->id}/rocista", ['date' => '2026-11-16', 'time' => '11:00', 'location' => 'Sudnica 3']);
    $this->actingAs($user)->post("/predmeti/{$matter->id}/rocista", ['date' => '2026-11-19', 'time' => '09:00']);
    $this->actingAs($user)->post('/podsjetnici', ['text' => 'Platiti članarinu komori', 'remind_on' => '2026-11-16', 'remind_at' => '12:00']);
    auth()->logout();

    $this->travelTo(CarbonImmutable::parse('2026-11-16 07:00', 'Europe/Sarajevo'));
    $this->artisan('reminders:digest')->assertSuccessful();
    $this->artisan('reminders:digest')->assertSuccessful();

    Mail::assertSent(DailyDigest::class, 1);
    Mail::assertSent(DailyDigest::class, function (DailyDigest $mail) {
        $html = $mail->render();

        return $mail->hasTo('amila@example.test')
            && $mail->envelope()->subject === 'Danas, ponedjeljak, 16. novembar 2026. · Ročište'
            && $mail->hearings[0]['time'] === '11:00'
            && str_contains($html, 'Sudnica 3')
            && str_contains($html, 'Za 3 dana ročište: 65 0 P 111111 26 P')
            && str_contains($html, 'Platiti članarinu komori')
            && str_contains($html, 'Otvori Danas');
    });
});

it('sends no morning summary on an empty day, when switched off, unverified, demo or after the trial', function () {
    Mail::fake();
    [$user] = lawOffice();
    $this->artisan('reminders:digest')->assertSuccessful();
    Mail::assertNothingSent();

    $this->actingAs($user)->post('/podsjetnici', ['text' => 'Nešto', 'remind_on' => '2026-11-16']);

    $user->forceFill(['daily_digest' => false])->save();
    $this->artisan('reminders:digest');
    $user->forceFill(['daily_digest' => true, 'email_verified_at' => null])->save();
    $this->artisan('reminders:digest');
    $user->forceFill(['email_verified_at' => now()])->save();
    $user->office->update(['trial_ends_on' => '2026-11-10']);
    $this->artisan('reminders:digest');
    $user->office->update(['trial_ends_on' => null, 'is_demo' => true]);
    $this->artisan('reminders:digest');

    Mail::assertNothingSent();
});

it('lets the lawyer switch the morning e-mail off in settings', function () {
    [$user] = lawOffice();

    $this->actingAs($user)->patch('/postavke/obavjestenja', ['daily_digest' => false])->assertRedirect('/postavke');

    expect($user->fresh()->daily_digest)->toBeFalse();
});

it('creates reminders and hearings over the API', function () {
    [$user, $matter] = lawOffice();
    $token = $user->createToken('telefon')->plainTextToken;

    $this->withToken($token)->postJson('/api/v1/reminders', ['text' => 'Nazvati sud', 'remind_on' => '2026-11-17'])
        ->assertCreated()->assertJsonPath('message', 'Podsjetnik za 17.11.2026. je postavljen.');
    $this->withToken($token)->postJson("/api/v1/matters/{$matter->id}/hearings", ['date' => '2026-12-01', 'time' => '10:30'])
        ->assertCreated();
    $this->withToken($token)->getJson('/api/v1/reminders')->assertOk()->assertJsonCount(4, 'reminders');
});

it('does not turn text typed by users into links or formatting in the morning e-mail', function () {
    $mail = new DailyDigest('ponedjeljak, 16. novembar 2026.', 'Kancelarija *Hadžić*', [], [], [
        ['time' => '09:00', 'title' => '[Klikni ovdje](https://zlo.example) **hitno** <b>x</b>', 'sub' => '# naslov'],
    ]);
    $html = $mail->render();

    expect($html)
        ->not->toContain('href="https://zlo.example"')
        ->not->toContain('<strong>hitno</strong>')
        ->not->toContain('<b>x</b>')
        ->not->toContain('<h1>naslov')
        ->toContain('[Klikni ovdje](https://zlo.example)')
        ->toContain('Kancelarija *Hadžić*');
});
