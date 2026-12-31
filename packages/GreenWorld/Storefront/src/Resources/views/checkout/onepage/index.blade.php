<x-shop::layouts :has-feature="false">
    <x-slot:title>
        Commande
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Finaliser la commande',
        'subtitle' => 'Livraison, paiement et confirmation',
    ])

    <div class="gw-page-body">
        <div class="container">
            <div class="row" data-gw-checkout data-prefill="{{ json_encode(array_filter($gwCheckout['prefill'])) }}">
                <div class="col-lg-8">
                    <div class="gw-card">
                        <h4 class="gw-step-title"><span>1</span> Vos coordonnées</h4>

                        <form data-gw-address-form novalidate>
                            <input type="hidden" name="company_name" value="">

                            <div class="row">
                                <div class="col-md-6 gw-field">
                                    <label for="co-first-name">Prénom</label>
                                    <input id="co-first-name" name="first_name" type="text" autocomplete="given-name" required>
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-last-name">Nom</label>
                                    <input id="co-last-name" name="last_name" type="text" autocomplete="family-name" required>
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-email">E-mail</label>
                                    <input id="co-email" name="email" type="email" autocomplete="email" required>
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-phone">Téléphone</label>
                                    <input id="co-phone" name="phone" type="tel" autocomplete="tel" required>
                                </div>
                                <div class="col-12 gw-field">
                                    <label for="co-address">Adresse de livraison</label>
                                    <input id="co-address" name="address" type="text" autocomplete="street-address" placeholder="Quartier, rue, repère" required>
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-city">Ville</label>
                                    <input id="co-city" name="city" type="text" autocomplete="address-level2" required>
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-state">Région ou préfecture</label>
                                    <input id="co-state" name="state" type="text" autocomplete="address-level1">
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-country">Pays</label>
                                    <select id="co-country" name="country" required>
                                        @foreach ($gwCheckout['countries'] as $country)
                                            <option value="{{ $country['code'] }}" @selected($country['code'] === ($gwCheckout['prefill']['country'] ?? 'TG'))>{{ $country['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="co-postcode">Code postal (facultatif)</label>
                                    <input id="co-postcode" name="postcode" type="text" autocomplete="postal-code">
                                </div>
                            </div>

                            <button type="submit" class="gw-btn">Continuer</button>
                        </form>
                    </div>

                    <div class="gw-card" data-gw-shipping hidden>
                        <h4 class="gw-step-title"><span>2</span> Mode de livraison</h4>
                        <div data-gw-options></div>
                    </div>

                    <div class="gw-card" data-gw-payment hidden>
                        <h4 class="gw-step-title"><span>3</span> Moyen de paiement</h4>
                        <div data-gw-options></div>
                    </div>

                    <button type="button" class="gw-btn gw-btn-block" data-gw-place-order hidden>Confirmer ma commande</button>
                </div>

                <div class="col-lg-4">
                    <div class="gw-card gw-checkout-summary" data-gw-checkout-summary>
                        <h4>Votre commande</h4>
                        <p class="gw-muted">Chargement…</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-shop::layouts>
