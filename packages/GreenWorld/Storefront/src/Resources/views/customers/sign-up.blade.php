<x-shop::layouts>
    <x-slot:title>
        Créer un compte
    </x-slot>

    @include('greenworld::partials.page-heading', ['title' => 'Créer un compte', 'subtitle' => 'Commandez plus vite et suivez vos commandes', 'about' => true])

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-card gw-narrow">
                <form method="POST" action="{{ route('shop.customers.register.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 gw-field">
                            <label for="reg-first-name">Prénom</label>
                            <input id="reg-first-name" type="text" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required>
                            @error('first_name')<p class="gw-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="col-md-6 gw-field">
                            <label for="reg-last-name">Nom</label>
                            <input id="reg-last-name" type="text" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required>
                            @error('last_name')<p class="gw-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="gw-field">
                        <label for="reg-email">Adresse e-mail</label>
                        <input id="reg-email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="gw-field">
                        <label for="reg-password">Mot de passe (6 caractères minimum)</label>
                        <input id="reg-password" type="password" name="password" autocomplete="new-password" required>
                        @error('password')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="gw-field">
                        <label for="reg-password-confirmation">Confirmer le mot de passe</label>
                        <input id="reg-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="gw-btn gw-btn-block">Créer mon compte</button>
                </form>

                <p class="gw-form-links">Déjà inscrit ? <a href="{{ route('shop.customer.session.index') }}">Se connecter</a></p>
            </div>
        </div>
    </div>
</x-shop::layouts>
