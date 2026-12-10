<?php

declare(strict_types=1);

namespace App\Livewire\Pages\Company;

use App\Enums\ArticlePageKey;
use App\Livewire\Concerns\RendersAsPage;
use App\Models\ArticlePage;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * /fekete-richard: the founder and managing director, the author of the news
 * and of the rental fee overview. Hungarian only.
 *
 * The headline, the meta and the text are edited in the admin (Díjak és
 * cikkek); the photo, the contact box and the Person schema are fixed.
 */
final class Founder extends Component
{
    use RendersAsPage;

    public function mount(): void
    {
        app()->setLocale('hu');
    }

    public function render(): View
    {
        $page = ArticlePage::for(ArticlePageKey::Founder);

        return $this->asPage(view('pages.company.founder', ['page' => $page]), [
            ['name' => __('About Us'), 'url' => route('rolunk')],
            ['name' => $page->short_title, 'url' => route('fekete-richard')],
        ]);
    }
}
