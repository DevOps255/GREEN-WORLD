<x-shop::layouts>
    <x-slot:title>
        Tous les produits
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Nos produits',
        'subtitle' => 'Thés, vitamines, soins et hygiène de la marque Green World',
    ])

    <div class="container">
        <form class="gw-coupon" style="max-width: 520px; margin: 40px auto 0;" action="{{ route('shop.search.index') }}" method="GET">
            <input type="search" name="query" placeholder="Rechercher un produit" aria-label="Rechercher un produit">
            <button type="submit" class="gw-btn gw-btn-dark">Rechercher</button>
        </form>
    </div>

    @include('greenworld::partials.catalogue', ['query' => [], 'limit' => 12])
</x-shop::layouts>
