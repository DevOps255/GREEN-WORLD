<x-shop::layouts>
    <x-slot:title>
        Nouveau mot de passe
    </x-slot>

    @include('greenworld::partials.page-heading', ['title' => 'Nouveau mot de passe', 'subtitle' => 'Choisissez un nouveau mot de passe', 'about' => true])

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-card gw-narrow">
                <form method="POST" action="{{ route('shop.customers.reset_password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="gw-field">
                        <label for="reset-email">Adresse e-mail</label>
                        <input id="reset-email" type="email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
                        @error('email')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="gw-field">
                        <label for="reset-password">Nouveau mot de passe</label>
                        <input id="reset-password" type="password" name="password" autocomplete="new-password" required>
                        @error('password')<p class="gw-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="gw-field">
                        <label for="reset-password-confirmation">Confirmer le mot de passe</label>
                        <input id="reset-password-confirmation" type="password" name="password_confirmation" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="gw-btn gw-btn-block">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</x-shop::layouts>
