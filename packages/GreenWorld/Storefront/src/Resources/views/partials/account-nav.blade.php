@php
    $items = [
        ['route' => 'shop.customers.account.index', 'label' => 'Tableau de bord', 'icon' => 'fa-home'],
        ['route' => 'shop.customers.account.orders.index', 'label' => 'Mes commandes', 'icon' => 'fa-shopping-bag'],
        ['route' => 'shop.customers.account.addresses.index', 'label' => 'Mes adresses', 'icon' => 'fa-map-marker'],
        ['route' => 'shop.customers.account.profile.index', 'label' => 'Mon profil', 'icon' => 'fa-user'],
    ];
@endphp

<ul class="gw-account-nav">
    @foreach ($items as $item)
        <li>
            <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                <i class="fa {{ $item['icon'] }}"></i> {{ $item['label'] }}
            </a>
        </li>
    @endforeach
    <li>
        <form method="POST" action="{{ route('shop.customer.session.destroy') }}" id="gw-logout">
            @csrf
            @method('DELETE')
            <a href="#" onclick="document.getElementById('gw-logout').submit(); return false;"><i class="fa fa-sign-out"></i> Se déconnecter</a>
        </form>
    </li>
</ul>
