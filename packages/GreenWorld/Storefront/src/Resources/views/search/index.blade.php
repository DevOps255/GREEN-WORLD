<x-shop::layouts>
    <x-slot:title>
        Recherche
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Recherche',
        'subtitle' => $query ? 'Résultats pour « '.$query.' »' : 'Que cherchez-vous ?',
    ])

    <div class="container">
        <form class="gw-coupon" style="max-width: 520px; margin: 40px auto 0;" action="{{ route('shop.search.index') }}" method="GET">
            <input type="search" name="query" value="{{ $query }}" placeholder="Rechercher un produit" aria-label="Rechercher un produit">
            <button type="submit" class="gw-btn gw-btn-dark">Rechercher</button>
        </form>
    </div>

    @include('greenworld::partials.catalogue', ['query' => ['query' => $query], 'limit' => 12])
</x-shop::layouts>
