<?php

namespace GreenWorld\Storefront\View\Composers;

use Illuminate\View\View;

class AccountComposer
{
    /**
     * Share the customer orders with the account pages.
     */
    public function compose(View $view): void
    {
        $customer = auth()->guard('customer')->user();

        if (! $customer) {
            return;
        }

        $view->with('gwOrders', $customer->orders()->latest()->paginate(10)->withQueryString());
    }
}
