<x-shop::layouts.account>
    <x-slot:title>
        Mes commandes
    </x-slot>

    <div class="gw-card">
        <h4>Mes commandes</h4>

        @if (isset($gwOrders) && $gwOrders->count())
            @include('greenworld::partials.orders-table', ['orders' => $gwOrders])

            @if ($gwOrders->hasPages())
                <div class="gw-pagination">
                    <span>@if ($gwOrders->previousPageUrl())<a href="{{ $gwOrders->previousPageUrl() }}">← Précédent</a>@endif</span>
                    <span>@if ($gwOrders->nextPageUrl())<a href="{{ $gwOrders->nextPageUrl() }}">Suivant →</a>@endif</span>
                </div>
            @endif
        @else
            <p class="gw-muted">Vous n’avez pas encore passé de commande.</p>
            <a class="gw-btn" href="{{ route('greenworld.catalogue.index') }}">Découvrir les produits</a>
        @endif
    </div>
</x-shop::layouts.account>
