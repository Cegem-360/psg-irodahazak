<?php

declare(strict_types=1);

namespace App\Livewire\Pages\Guide;

use App\Enums\ArticlePageKey;
use App\Livewire\Concerns\RendersAsPage;
use App\Models\ArticlePage;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * The stand-alone service and guide pages at the root of the site (lease
 * renegotiation, office search, serviced or traditional office, office space
 * per person). Hungarian only.
 *
 * Each route is named after its ArticlePageKey, which picks the record; the
 * copy is edited in the admin (Díjak és cikkek), like the rental fee overview.
 */
final class Show extends Component
{
    use RendersAsPage;

    public ArticlePageKey $key;

    public function mount(): void
    {
        app()->setLocale('hu');

        $this->key = ArticlePageKey::from((string) request()->route()?->getName());
    }

    public function render(): View
    {
        $page = ArticlePage::for($this->key);

        return $this->asPage(view('pages.article-page', ['page' => $page]), [
            ['name' => $page->short_title, 'url' => $this->key->url()],
        ]);
    }
}
