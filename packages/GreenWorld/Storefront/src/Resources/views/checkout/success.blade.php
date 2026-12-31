@php
    $method = $order->payment->method ?? null;
    $instructions = match ($method) {
        'moneytransfer' => core()->getConfigData('sales.payment_methods.moneytransfer.mailing_address'),
        'cashondelivery' => core()->getConfigData('sales.payment_methods.cashondelivery.instructions'),
        default => null,
    };
@endphp

<x-shop::layouts>
    <x-slot:title>
        Commande confirmée
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Merci pour votre commande',
        'subtitle' => 'Nous l’avons bien reçue',
    ])

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-card gw-narrow" style="text-align: center;">
                <div class="gw-empty" style="padding: 20px 0;">
                    <i class="fa fa-check-circle"></i>
                    <h4>Commande n° {{ $order->increment_id }}</h4>
                    <p>Total : <strong>{{ core()->formatPrice($order->grand_total, $order->order_currency_code) }}</strong></p>
                </div>

                @if ($instructions)
                    <div class="gw-notice" style="text-align: left;">{!! nl2br(e($instructions)) !!}</div>
                @endif

                <p class="gw-muted" style="margin-top: 20px;">Nous vous contacterons pour confirmer la livraison.</p>

                <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; margin-top: 20px;">
                    <a class="gw-btn" href="{{ route('greenworld.catalogue.index') }}">Continuer mes achats</a>
                    @auth('customer')
                        <a class="gw-btn gw-btn-outline" href="{{ route('shop.customers.account.orders.view', $order->id) }}">Voir ma commande</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-shop::layouts>
