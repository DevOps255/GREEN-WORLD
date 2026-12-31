<x-shop::layouts>
    <x-slot:title>
        {{ trim((string) ($title ?? '')) ?: 'Mon compte' }}
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Mon compte',
        'subtitle' => 'Vos commandes, vos adresses et vos informations',
        'about' => true,
    ])

    <div class="gw-page-body">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    @include('greenworld::partials.account-nav')
                </div>

                <div class="col-lg-9">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</x-shop::layouts>
