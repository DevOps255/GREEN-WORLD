<x-shop::layouts>
    <x-slot:title>
        Mot de passe oublié
    </x-slot>

    @include('greenworld::partials.page-heading', ['title' => 'Mot de passe oublié', 'subtitle' => 'Recevez un lien pour le réinitialiser', 'about' => true])

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-card gw-narrow">
                <form method="POST" action="{{ route('shop.customers.forgot_password.store') }}">
                    @csrf

                    <div class="gw-field">
                        <label for="forgot-email">Adresse e-mail</label>
                        <input id="forgot-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="gw-btn gw-btn-block">Envoyer le lien</button>
                </form>

                <p class="gw-form-links"><a href="{{ route('shop.customer.session.index') }}">Retour à la connexion</a></p>
            </div>
        </div>
    </div>
</x-shop::layouts>
