@inject('structuredData', 'App\Services\StructuredDataService')
<x-slot name="title">{{ $page->meta_title }}</x-slot>
<x-slot name="metaDescription">{{ $page->meta_description }}</x-slot>
<x-slot name="meta">
    <meta property="og:type" content="profile">
    @if ($structuredData->founderPhotoUrl())
        <meta property="og:image" content="{{ $structuredData->founderPhotoUrl() }}">
    @endif
    {{ $structuredData->toScript($structuredData->profilePage(route('fekete-richard'))) }}
</x-slot>

<div>
    <x-page-section spacing="space-y-8">
        <x-slot:heading>{{ $page->headline }}</x-slot:heading>

        <x-glass-panel>
            <article class="p-4 md:p-8 grid grid-cols-1 lg:grid-cols-3 gap-10">
                @if ($structuredData->founderPhotoUrl())
                    <div>
                        <img src="{{ $structuredData->founderPhotoUrl() }}" width="1200" height="1360"
                            alt="{{ __('Fekete Richárd, managing director of PSG Irodaházak') }}"
                            class="w-full h-auto rounded-xl shadow-lg lg:sticky lg:top-8">
                    </div>
                @endif

                <div @class(['founder-page prose prose-lg max-w-none text-gray-700 prose-a:text-accent prose-headings:text-logogray', 'lg:col-span-2' => $structuredData->founderPhotoUrl(), 'lg:col-span-3' => ! $structuredData->founderPhotoUrl()])>
                    {{-- The owner's copy from the admin (Díjak és cikkek); its first paragraph is the lead --}}
                    {!! $page->body !!}

                    <p class="not-prose mt-10 rounded-xl bg-logogray/10 p-6 text-gray-800">
                        {{ __('Fekete Richárd, managing director') }} · Property Solution Group Kft. ·
                        <a href="tel:+36203813917" class="hover:text-accent">+36 20 381 3917</a> ·
                        <a href="mailto:info@psg-irodahazak.hu" class="hover:text-accent">info@psg-irodahazak.hu</a> ·
                        <a href="https://www.linkedin.com/in/richard-fekete-17371943/" rel="noopener" target="_blank" class="text-accent hover:underline">LinkedIn</a>
                    </p>
                </div>
            </article>
        </x-glass-panel>
    </x-page-section>
</div>
