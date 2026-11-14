<?php

use App\Models\User;

beforeEach(fn () => config(['rokovnik.site_url' => 'https://rociste.test']));

it('gives the landing page its absolute site address', function () {
    $this->get('/')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Landing')->where('siteUrl', 'https://rociste.test'));
});

it('marks the landing page as indexable with structured data and a canonical fallback', function () {
    $html = $this->get('/')->getContent();

    expect($html)
        ->not->toContain('noindex')
        ->toContain('<script type="application/ld+json">')
        ->toContain('"@type":"SoftwareApplication"')
        ->toContain('"priceCurrency":"EUR"')
        ->toContain('<link rel="canonical" href="https://rociste.test/">')
        ->toContain('<meta name="description" content="'.__('seo.description').'">');
});

it('keeps the signed-in app out of search results', function () {
    $this->actingAs(User::factory()->create())->get('/danas')
        ->assertOk()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
        ->assertDontSee('application/ld+json', false);
});

it('lets search engines index the registration page', function () {
    $this->get('/registracija')->assertOk()->assertDontSee('noindex', false);
});

it('serves robots.txt that hides the demo and points to the sitemap', function () {
    $this->get('/robots.txt')
        ->assertOk()
        ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
        ->assertSee('Disallow: /demo')
        ->assertSee('Disallow: /api/')
        ->assertSee('Sitemap: https://rociste.test/sitemap.xml');
});

it('serves a sitemap with the public pages', function () {
    $response = $this->get('/sitemap.xml')->assertOk();

    expect($response->headers->get('Content-Type'))->toStartWith('application/xml');
    $xml = simplexml_load_string($response->getContent());
    $locs = [];
    foreach ($xml->url as $url) {
        $locs[] = (string) $url->loc;
    }
    expect($locs)
        ->toBe(['https://rociste.test/', 'https://rociste.test/registracija']);
});

it('keeps the meta description short enough for search results', function () {
    expect(mb_strlen(__('seo.description')))->toBeLessThanOrEqual(160);

    $ts = file_get_contents(resource_path('js/i18n/bs.ts'));
    expect($ts)->toContain(__('seo.description'));
});
