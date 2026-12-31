<x-shop::layouts.account>
    <x-slot:title>
        Modifier l’adresse
    </x-slot>

    <div class="gw-card">
        <h4>Modifier l’adresse</h4>

        <form method="POST" action="{{ route('shop.customers.account.addresses.update', $address->id) }}">
            @csrf
            @method('PUT')
            @include('greenworld::partials.address-form')
            <button type="submit" class="gw-btn">Enregistrer</button>
            <a class="gw-btn gw-btn-outline" href="{{ route('shop.customers.account.addresses.index') }}">Annuler</a>
        </form>
    </div>
</x-shop::layouts.account>
