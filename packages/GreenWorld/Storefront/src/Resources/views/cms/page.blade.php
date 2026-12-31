<x-shop::layouts>
    <x-slot:title>
        {{ $page->meta_title ?: $page->page_title }}
    </x-slot>

    @push('meta')
        <meta name="description" content="{{ $page->meta_description }}">
        <meta name="keywords" content="{{ $page->meta_keywords }}">
    @endpush

    @include('greenworld::partials.page-heading', ['title' => $page->page_title, 'about' => true])

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-card" style="color: var(--gw-text);">
                {!! $page->html_content !!}
            </div>
        </div>
    </div>
</x-shop::layouts>
