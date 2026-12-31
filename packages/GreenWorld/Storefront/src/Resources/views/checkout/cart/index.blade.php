<x-shop::layouts>
    <x-slot:title>
        Mon panier
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Mon panier',
        'subtitle' => 'Vérifiez vos produits avant de commander',
    ])

    <div class="gw-page-body">
        <div class="container">
            <div data-gw-cart>
                <div class="gw-empty"><p>Chargement du panier…</p></div>
            </div>
        </div>
    </div>
</x-shop::layouts>
