<x-shop::layouts>
    <x-slot:title>
        Connexion
    </x-slot>

    @include('greenworld::partials.page-heading', ['title' => 'Connexion', 'subtitle' => 'Accédez à votre compte', 'about' => true])

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-card gw-narrow">
                <form method="POST" action="{{ route('shop.customer.session.create') }}">
                    @csrf

                    <div class="gw-field">
                        <label for="login-email">Adresse e-mail</label>
                        <input id="login-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="gw-field">
                        <label for="login-password">Mot de passe</label>
                        <input id="login-password" type="password" name="password" autocomplete="current-password" required>
                        @error('password')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="gw-btn gw-btn-block">Se connecter</button>
                </form>

                <p class="gw-form-links">
                    <a href="{{ route('shop.customers.forgot_password.create') }}">Mot de passe oublié ?</a><br>
                    Pas encore de compte ? <a href="{{ route('shop.customers.register.index') }}">Créer un compte</a>
                </p>
            </div>
        </div>
    </div>
</x-shop::layouts>
