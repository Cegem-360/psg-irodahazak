<?php

declare(strict_types=1);

use App\Enums\ArticlePageKey;
use App\Models\ArticlePage;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

dataset('guide pages', [
    'lease renegotiation' => ['/berleti-szerzodes-ujratargyalas', 'Bérleti szerződés újratárgyalása sikerdíjjal | PSG Irodaházak', 'Bérleti szerződés újratárgyalása: jobb feltételek költözés nélkül', 'Service'],
    'office search' => ['/irodakereses', 'Irodakeresés Budapesten: folyamat és esettanulmányok | PSG Irodaházak', 'Irodakeresés Budapesten: így dolgozunk, öt esettanulmánnyal', 'Service'],
    'serviced or traditional office' => ['/szolgaltatott-vagy-hagyomanyos-iroda', 'Szolgáltatott vagy hagyományos iroda? Összehasonlítás | PSG Irodaházak', 'Szolgáltatott vagy hagyományos iroda? Költségek, futamidő és a 12–15 fős határ', 'Article'],
    'office space per person' => ['/hany-negyzetmeter-iroda-kell-egy-fore', 'Hány négyzetméter iroda kell egy főre? Kalkuláció | PSG Irodaházak', 'Hány négyzetméter iroda kell egy főre? Kalkuláció 10, 20, 50 és 100 fős cégre', 'Article'],
]);

it('publishes the page with its title, one heading, the quote button, the author line and its schema', function (string $path, string $title, string $headline, string $schemaType): void {
    /** @var TestCase $this */
    $html = $this->get($path)->assertOk()->assertSeeHtml('<title>'.e($title).'</title>')
        ->assertSeeText($headline)
        ->assertSeeHtml('href="'.route('fekete-richard').'" rel="author"')
        ->assertSeeHtml("Livewire.dispatch('open-request-quote-modal')")
        ->getContent();

    $organizationId = jsonLdNode($html, 'Organization')['@id'];

    expect(mb_substr_count($html, '<h1'))->toBe(1)
        ->and($html)->toContain('<blockquote>');

    if ($schemaType === 'Service') {
        expect(jsonLdNode($html, 'Service'))->toMatchArray(['url' => url($path), 'provider' => ['@id' => $organizationId]])
            ->and(jsonLdNode($html, 'Article'))->toBeNull()
            ->and($html)->not->toContain('Megjelent:');
    } else {
        expect(jsonLdNode($html, 'Article'))->toMatchArray(['headline' => $headline, 'mainEntityOfPage' => url($path)])
            ->and(jsonLdNode($html, 'Article')['author']['@id'])->toBe(jsonLdNode($html, 'Person')['@id'])
            ->and($html)->toContain('<table><thead><tr><th>');
    }
})->with('guide pages');

it('shows the six FAQ questions and answers word for word as in the FAQPage schema', function (string $path): void {
    /** @var TestCase $this */
    $html = $this->get($path)->assertOk()->getContent();
    $faqs = jsonLdNode($html, 'FAQPage')['mainEntity'];

    expect($faqs)->toHaveCount(6);

    foreach ($faqs as $faq) {
        expect($html)->toContain('<h3>'.e($faq['name']).'</h3>')
            ->toContain('<p>'.e($faq['acceptedAnswer']['text']).'</p>');
    }
})->with('guide pages');

it('links the four pages to each other and from the existing pages', function (): void {
    /** @var TestCase $this */
    $this->get('/irodakereses')
        ->assertSeeHtml('<a href="/hany-negyzetmeter-iroda-kell-egy-fore">hány négyzetméter kell egy főre</a>')
        ->assertSeeHtml('<a href="/szolgaltatott-vagy-hagyomanyos-iroda">szolgáltatott vagy hagyományos iroda</a>')
        ->assertSeeHtml('<a href="/berleti-szerzodes-ujratargyalas">bérleti szerződés újratárgyalása</a>');

    $this->get(route('rolunk'))
        ->assertSeeHtml('href="'.route('office-search').'">irodakeresés Budapesten</a>')
        ->assertSeeHtml('href="'.route('lease-renegotiation').'">bérleti szerződés újratárgyalása</a>');

    $this->get(route('fekete-richard'))
        ->assertSeeHtml('href="'.route('office-search').'">irodakeresés Budapesten</a>')
        ->assertSeeHtml('href="'.route('lease-renegotiation').'">bérleti szerződés újratárgyalása</a>');

    $this->get(route('kiado-irodak'))
        ->assertSeeHtml('href="'.route('office-search').'" class="font-semibold text-accent hover:underline">irodakeresés Budapesten</a>');

    $this->get(route('rental-fees'))
        ->assertSeeHtml('<a href="/szolgaltatott-vagy-hagyomanyos-iroda">szolgáltatott vagy hagyományos iroda</a>')
        ->assertSeeHtml('<a href="/hany-negyzetmeter-iroda-kell-egy-fore">hány négyzetméter kell egy főre</a>')
        ->assertSeeText('Az adatbázisunkban szereplő 28 budapesti szolgáltatott irodai ajánlat')
        ->assertDontSeeText('29 szolgáltatott');
});

it('does not link the English about page to the Hungarian-only pages', function (): void {
    /** @var TestCase $this */
    $this->get(route('en.rolunk'))
        ->assertOk()
        ->assertDontSeeHtml('href="'.route('office-search').'"')
        ->assertDontSeeHtml('href="'.route('lease-renegotiation').'"');
});

it('gives the serviced office the same 220–550 EUR band in the operating fee article', function (): void {
    expect(collect(ArticlePage::for(ArticlePageKey::OperatingFee)->faqs)->pluck('answer')->implode(' '))
        ->toContain('Budapesten 220–550 EUR/fő/hó')
        ->not->toContain('150–550');
});

it('lists the four pages in the sitemap and in llms.txt', function (): void {
    /** @var TestCase $this */
    $directory = sys_get_temp_dir().'/sitemap-test-'.bin2hex(random_bytes(6));
    File::ensureDirectoryExists($directory);

    $this->artisan('sitemap:generate', ['--path' => $directory.'/sitemap.xml'])->assertSuccessful();

    $pages = file_get_contents($directory.'/sitemap-oldalak.xml');
    File::deleteDirectory($directory);
    $llms = file_get_contents(public_path('llms.txt'));

    foreach (['/berleti-szerzodes-ujratargyalas', '/irodakereses', '/szolgaltatott-vagy-hagyomanyos-iroda', '/hany-negyzetmeter-iroda-kell-egy-fore'] as $path) {
        expect($pages)->toContain('<loc>'.url($path).'</loc>')
            ->and($llms)->toContain('](https://psg-irodahazak.hu'.$path.'): ');
    }
});
