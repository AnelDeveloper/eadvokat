<?php

return [
    // Dev-only: pins "today" so the seeded demo scenario renders as in the
    // prototype. Ignored outside the local environment.
    'demo_today' => env('DEMO_TODAY'),

    // Days of access a newly registered office gets before the trial ends.
    // Public address used for canonical links, the sitemap and social previews.
    'site_url' => rtrim((string) env('SITE_URL', env('APP_URL', 'http://localhost')), '/'),

    // Off until a mail provider (Brevo) is configured, so sign-ups are never
    // stuck waiting for a verification e-mail that cannot be sent.
    'require_email_verification' => (bool) env('REQUIRE_EMAIL_VERIFICATION', true),

    'trial_days' => (int) env('TRIAL_DAYS', 10),
];
