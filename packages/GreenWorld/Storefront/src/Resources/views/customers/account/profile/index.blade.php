<x-shop::layouts.account>
    <x-slot:title>
        Mon profil
    </x-slot>

    <div class="gw-card">
        <h4>Mon profil</h4>

        <div class="gw-table-wrap">
            <table class="gw-table">
                <tbody>
                    <tr><td>Prénom</td><td>{{ $customer->first_name }}</td></tr>
                    <tr><td>Nom</td><td>{{ $customer->last_name }}</td></tr>
                    <tr><td>E-mail</td><td>{{ $customer->email }}</td></tr>
                    <tr><td>Téléphone</td><td>{{ $customer->phone ?: '—' }}</td></tr>
                </tbody>
            </table>
        </div>

        <p style="margin-top: 20px;"><a class="gw-btn" href="{{ route('shop.customers.account.profile.edit') }}">Modifier mes informations</a></p>
    </div>
</x-shop::layouts.account>
