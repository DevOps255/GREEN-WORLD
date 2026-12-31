<?php

namespace GreenWorld\Storefront\Services;

use Illuminate\Support\Facades\DB;
use Webkul\Core\Models\Channel;
use Webkul\Core\Models\CoreConfig;

class StoreConfigurator
{
    /**
     * Configuration values applied to a fresh Green World store.
     *
     * @return array<string, mixed>
     */
    protected function settings(): array
    {
        return [
            'sales.payment_methods.cashondelivery.active' => 1,
            'sales.payment_methods.cashondelivery.title' => 'Paiement à la livraison',
            'sales.payment_methods.cashondelivery.description' => 'Vous payez en espèces à la réception de votre commande.',
            'sales.payment_methods.cashondelivery.instructions' => 'Vous réglez en espèces au livreur, à la réception de votre commande.',
            'sales.payment_methods.moneytransfer.active' => 1,
            'sales.payment_methods.moneytransfer.title' => 'Mobile money ou virement',
            'sales.payment_methods.moneytransfer.description' => 'Réglez par Mixx by Yas, Flooz ou virement. Nous vous envoyons les détails après votre commande.',
            'sales.payment_methods.moneytransfer.mailing_address' => 'Après votre commande, nous vous envoyons par message les informations pour régler par Mixx by Yas, Flooz ou virement. Votre commande est préparée dès réception du paiement.',
            'sales.carriers.free.active' => 1,
            'sales.carriers.free.title' => 'Livraison ou retrait à convenir',
            'sales.carriers.free.description' => 'Nous vous contactons pour convenir ensemble des modalités.',
            'sales.carriers.flatrate.active' => 0,
            'sales.checkout.shopping_cart.allow_guest_checkout' => 1,
            'catalog.products.settings.compare_option' => 0,
            'customer.settings.wishlist.wishlist_option' => 0,
            'customer.address.requirements.country' => 1,
            'customer.address.requirements.state' => 0,
            'customer.address.requirements.postcode' => 0,
            'customer.address.countries.allowed' => 'TG',
        ];
    }

    /**
     * Apply the Green World theme and configuration to the channel.
     */
    public function apply(Channel $channel): void
    {
        $channel->theme = 'greenworld';
        $channel->save();

        DB::table('channel_translations')
            ->where('channel_id', $channel->id)
            ->update(['name' => 'Green World']);

        $locale = $channel->default_locale->code;

        foreach ($this->settings() as $code => $value) {
            $this->store($code, $value, $channel->code, $locale);
        }
    }

    /**
     * Store a single configuration value the same way the admin panel does.
     */
    protected function store(string $code, mixed $value, string $channelCode, string $localeCode): void
    {
        $field = core()->getConfigField($code) ?? [];

        CoreConfig::updateOrCreate([
            'code' => $code,
            'channel_code' => ! empty($field['channel_based']) ? $channelCode : null,
            'locale_code' => ! empty($field['locale_based']) ? $localeCode : null,
        ], [
            'value' => (string) $value,
        ]);
    }
}
