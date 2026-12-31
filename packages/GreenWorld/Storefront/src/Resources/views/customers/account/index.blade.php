@php($customer = auth()->guard('customer')->user())

<x-shop::layouts.account>
    <x-slot:title>
        Tableau de bord
    </x-slot>

    <div class="gw-card">
        <h4>Bonjour {{ $customer->first_name }}</h4>
        <p class="gw-muted">Retrouvez ici vos commandes, vos adresses et vos informations personnelles.</p>
    </div>

    <div class="gw-card">
        <h4>Mes dernières commandes</h4>

        @if (isset($gwOrders) && $gwOrders->count())
            @include('greenworld::partials.orders-table', ['orders' => $gwOrders->take(5)])
            <p style="margin-top: 16px;"><a href="{{ route('shop.customers.account.orders.index') }}">Voir toutes mes commandes</a></p>
        @else
            <p class="gw-muted">Vous n’avez pas encore passé de commande.</p>
            <a class="gw-btn" href="{{ route('greenworld.catalogue.index') }}">Découvrir les produits</a>
        @endif
    </div>
</x-shop::layouts.account>
