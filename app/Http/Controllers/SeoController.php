<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

/**
 * Public pages for search engines: the landing page, robots.txt and the sitemap.
 */
class SeoController extends Controller
{
    public function landing(): InertiaResponse
    {
        $site = config('rokovnik.site_url');

        return Inertia::render('Landing', ['siteUrl' => $site])
            ->withViewData(['jsonLd' => $this->structuredData($site)]);
    }

    public function robots(): Response
    {
        $site = config('rokovnik.site_url');

        $lines = [
            'User-agent: *',
            'Allow: /',
            // The live demo creates a throwaway office on every visit.
            'Disallow: /demo',
            'Disallow: /api/',
            '',
            "Sitemap: {$site}/sitemap.xml",
            '',
        ];

        return response(implode("\n", $lines), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $site = config('rokovnik.site_url');
        $urls = [
            ['loc' => "{$site}/", 'priority' => '1.0'],
            ['loc' => "{$site}/registracija", 'priority' => '0.6'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url><loc>{$url['loc']}</loc><changefreq>monthly</changefreq><priority>{$url['priority']}</priority></url>\n";
        }

        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    /**
     * schema.org description of the product for search results.
     *
     * @return array<string, mixed>
     */
    private function structuredData(string $site): array
    {
        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => "{$site}/#website",
                    'url' => "{$site}/",
                    'name' => 'Ročište',
                    'inLanguage' => 'bs',
                ],
                [
                    '@type' => 'SoftwareApplication',
                    'name' => 'Ročište',
                    'url' => "{$site}/",
                    'description' => __('seo.description'),
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web',
                    'inLanguage' => 'bs',
                    'image' => "{$site}/brand/og-image.png",
                    'offers' => [
                        '@type' => 'Offer',
                        'price' => '14.99',
                        'priceCurrency' => 'EUR',
                        'category' => 'subscription',
                    ],
                    'audience' => [
                        '@type' => 'BusinessAudience',
                        'audienceType' => 'Advokatske kancelarije u Bosni i Hercegovini',
                    ],
                ],
            ],
        ];
    }
}
