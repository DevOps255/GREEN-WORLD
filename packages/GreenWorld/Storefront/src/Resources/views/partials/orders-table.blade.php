<div class="gw-table-wrap">
    <table class="gw-table">
        <thead>
            <tr>
                <th>Commande</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td><a href="{{ route('shop.customers.account.orders.view', $order->id) }}">#{{ $order->increment_id }}</a></td>
                    <td>{{ $order->created_at->format('d/m/Y') }}</td>
                    <td><span class="gw-status">{{ $order->status_label }}</span></td>
                    <td>{{ core()->formatPrice($order->grand_total, $order->order_currency_code) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
