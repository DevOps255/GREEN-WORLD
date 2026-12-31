@php
    $currency = $order->order_currency_code;
    $money = fn ($amount) => core()->formatPrice($amount, $currency);
    $paymentTitle = $order->payment ? core()->getConfigData('sales.payment_methods.'.$order->payment->method.'.title') : null;
@endphp

<x-shop::layouts.account>
    <x-slot:title>
        Commande #{{ $order->increment_id }}
    </x-slot>

    <div class="gw-card">
        <h4>Commande #{{ $order->increment_id }}</h4>
        <p class="gw-muted">Passée le {{ $order->created_at->format('d/m/Y à H:i') }} – <span class="gw-status">{{ $order->status_label }}</span></p>

        <div class="gw-table-wrap">
            <table class="gw-table">
                <thead>
                    <tr><th>Produit</th><th>Prix</th><th>Quantité</th><th>Total</th></tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->name }}<span class="gw-muted">{{ $item->sku }}</span></td>
                            <td>{{ $money($item->price) }}</td>
                            <td>{{ $item->qty_ordered }}</td>
                            <td class="gw-cart-total">{{ $money($item->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="gw-summary" style="max-width: 360px; margin-left: auto; margin-top: 20px;">
            <div class="gw-line"><span>Sous-total</span><strong>{{ $money($order->sub_total) }}</strong></div>
            @if ($order->shipping_amount > 0)
                <div class="gw-line"><span>Livraison</span><strong>{{ $money($order->shipping_amount) }}</strong></div>
            @endif
            @if ($order->discount_amount > 0)
                <div class="gw-line"><span>Remise</span><strong>− {{ $money($order->discount_amount) }}</strong></div>
            @endif
            @if ($order->tax_amount > 0)
                <div class="gw-line"><span>Taxes</span><strong>{{ $money($order->tax_amount) }}</strong></div>
            @endif
            <div class="gw-line gw-line-total"><span>Total</span><strong>{{ $money($order->grand_total) }}</strong></div>
        </div>
    </div>

    <div class="row">
        @if ($order->shipping_address)
            <div class="col-md-6">
                <div class="gw-card">
                    <h4>Livraison</h4>
                    <div class="gw-address" style="border: 0; padding: 0;">
                        @include('greenworld::partials.address-lines', ['address' => $order->shipping_address])
                    </div>
                    @if ($order->shipping_title)
                        <p class="gw-muted">{{ $order->shipping_title }}</p>
                    @endif
                </div>
            </div>
        @endif

        <div class="col-md-6">
            <div class="gw-card">
                <h4>Paiement</h4>
                <p>{{ $paymentTitle ?: '—' }}</p>
            </div>
        </div>
    </div>
</x-shop::layouts.account>
