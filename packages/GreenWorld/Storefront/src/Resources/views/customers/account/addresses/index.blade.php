<x-shop::layouts.account>
    <x-slot:title>
        Mes adresses
    </x-slot>

    <div class="gw-card">
        <h4>Mes adresses</h4>

        @forelse ($addresses as $address)
            <div class="gw-address">
                <strong>{{ $address->default_address ? 'Adresse par défaut' : 'Adresse' }}</strong>
                @include('greenworld::partials.address-lines', ['address' => $address])

                <div class="gw-address-actions">
                    <a href="{{ route('shop.customers.account.addresses.edit', $address->id) }}">Modifier</a>

                    @unless ($address->default_address)
                        <form method="POST" action="{{ route('shop.customers.account.addresses.update.default', $address->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Définir par défaut</button>
                        </form>
                    @endunless

                    <form method="POST" action="{{ route('shop.customers.account.addresses.delete', $address->id) }}" onsubmit="return confirm('Supprimer cette adresse ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Supprimer</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="gw-muted">Vous n’avez pas encore enregistré d’adresse.</p>
        @endforelse

        <a class="gw-btn" href="{{ route('shop.customers.account.addresses.create') }}">Ajouter une adresse</a>
    </div>
</x-shop::layouts.account>
