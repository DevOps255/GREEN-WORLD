<x-shop::layouts>
    <x-slot:title>
        {{ $category->meta_title ?: $category->name }}
    </x-slot>

    @push('meta')
        <meta name="description" content="{{ $category->meta_description ?: strip_tags((string) $category->description) }}">
        <meta name="keywords" content="{{ $category->meta_keywords }}">
    @endpush

    @include('greenworld::partials.page-heading', [
        'title' => $category->name,
        'subtitle' => \Illuminate\Support\Str::limit(strip_tags((string) $category->description), 140),
    ])

    @include('greenworld::partials.catalogue', ['query' => ['category_id' => $category->id], 'limit' => 12])
</x-shop::layouts>
