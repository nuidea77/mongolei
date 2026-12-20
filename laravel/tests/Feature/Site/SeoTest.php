<?php

namespace Tests\Feature\Site;

use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return array_map(fn ($j) => json_decode($j, true, 512, JSON_THROW_ON_ERROR), $m[1]);
    }

    public function test_head_has_social_tags_hreflang_and_valid_json_ld(): void
    {
        $html = $this->get('/de')->assertOk()->getContent();
        foreach (['og:title', 'og:description', 'og:image', 'og:url', 'twitter:card'] as $tag) {
            $this->assertStringContainsString($tag, $html);
        }
        $this->assertStringContainsString('<meta property="og:locale" content="de_DE">', $html);
        $this->assertStringContainsString('hreflang="x-default"', $html);
        $types = collect($this->jsonLd($html))->flatMap(fn ($o) => $o['@graph'] ?? [$o])->pluck('@type');
        $this->assertContains('TravelAgency', $types);
    }

    public function test_tour_page_has_trip_offer_breadcrumbs_and_description(): void
    {
        $tour = Tour::published()->first();
        $html = $this->get('/ko/tours/'.$tour->slug)->assertOk()->getContent();
        $graph = collect($this->jsonLd($html))->flatMap(fn ($o) => $o['@graph'] ?? [$o]);
        $trip = $graph->firstWhere('@type', 'TouristTrip');
        $this->assertNotNull($trip);
        $this->assertSame('EUR', $trip['offers']['priceCurrency']);
        $this->assertNotNull($graph->firstWhere('@type', 'BreadcrumbList'));
        $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]{20,}">/u', $html);
    }

    public function test_every_tour_has_a_description_and_short_title(): void
    {
        foreach (Tour::published()->pluck('slug') as $slug) {
            foreach (['', '/de', '/ko'] as $p) {
                $html = $this->get($p.'/tours/'.$slug)->getContent();
                preg_match('#<title>(.*?)</title>#', $html, $t);
                $this->assertLessThanOrEqual(65, mb_strlen(html_entity_decode($t[1])), $p.'/tours/'.$slug);
                $this->assertDoesNotMatchRegularExpression('/<meta name="description" content="">/', $html, $p.'/tours/'.$slug);
            }
        }
    }

    public function test_faq_page_has_faq_schema(): void
    {
        $types = collect($this->jsonLd($this->get('/faq')->getContent()))->pluck('@type');
        $this->assertContains('FAQPage', $types);
    }

    public function test_sitemap_lists_pages_in_three_languages(): void
    {
        $tour = Tour::published()->first();
        $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
        $doc = simplexml_load_string($xml);
        $this->assertNotFalse($doc);
        $this->assertStringContainsString(url('/de/tours/'.$tour->slug), $xml);
        $this->assertStringContainsString('hreflang="x-default"', $xml);
        $this->assertStringNotContainsString('/admin', $xml);
    }

    public function test_robots_blocks_admin_and_points_to_sitemap(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_trailing_slash_redirects_permanently(): void
    {
        // the test client strips trailing slashes itself, so call the middleware directly
        $mw = new \App\Http\Middleware\RemoveTrailingSlash;
        $next = fn () => response('ok');

        $r = $mw->handle(\Illuminate\Http\Request::create('/de/blog/?x=1'), $next);
        $this->assertSame(301, $r->getStatusCode());
        $this->assertSame(url('/de/blog?x=1'), $r->headers->get('Location'));

        $this->assertSame('ok', $mw->handle(\Illuminate\Http\Request::create('/'), $next)->getContent());
        $this->assertSame('ok', $mw->handle(\Illuminate\Http\Request::create('/tours'), $next)->getContent());
        $this->assertSame('ok', $mw->handle(\Illuminate\Http\Request::create('/tours/', 'POST'), $next)->getContent());
    }

    public function test_404_is_noindex(): void
    {
        $this->get('/no-such-page')->assertNotFound()->assertSee('noindex', false);
    }
}
