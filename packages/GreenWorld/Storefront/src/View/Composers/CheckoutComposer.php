<?php

namespace GreenWorld\Storefront\View\Composers;

use Illuminate\View\View;
use Webkul\Customer\AddressSettings;

class CheckoutComposer
{
    /**
     * Share the allowed countries and the customer details with the checkout page.
     */
    public function compose(View $view): void
    {
        $customer = auth()->guard('customer')->user();
        $address = $customer?->default_address;

        $view->with('gwCheckout', [
            'countries' => AddressSettings::allowedCountries()
                ->map(fn ($country) => ['code' => $country->code, 'name' => $country->name])
                ->values()
                ->all(),
            'prefill' => [
                'first_name' => $customer?->first_name,
                'last_name' => $customer?->last_name,
                'email' => $customer?->email,
                'phone' => $address?->phone ?: $customer?->phone,
                'address' => $address?->address,
                'city' => $address?->city,
                'state' => $address?->state,
                'country' => $address?->country,
                'postcode' => $address?->postcode,
            ],
        ]);
    }
}
