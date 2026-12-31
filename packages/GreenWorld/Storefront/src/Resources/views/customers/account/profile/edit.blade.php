<x-shop::layouts.account>
    <x-slot:title>
        Modifier mon profil
    </x-slot>

    <div class="gw-card">
        <h4>Modifier mon profil</h4>

        <form method="POST" action="{{ route('shop.customers.account.profile.update') }}">
            @csrf

            <div class="row">
                <div class="col-md-6 gw-field">
                    <label for="pr-first-name">Prénom</label>
                    <input id="pr-first-name" type="text" name="first_name" value="{{ old('first_name', $customer->first_name) }}" required>
                    @error('first_name')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6 gw-field">
                    <label for="pr-last-name">Nom</label>
                    <input id="pr-last-name" type="text" name="last_name" value="{{ old('last_name', $customer->last_name) }}" required>
                    @error('last_name')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6 gw-field">
                    <label for="pr-email">E-mail</label>
                    <input id="pr-email" type="email" name="email" value="{{ old('email', $customer->email) }}" required>
                    @error('email')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6 gw-field">
                    <label for="pr-phone">Téléphone</label>
                    <input id="pr-phone" type="tel" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                    @error('phone')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6 gw-field">
                    <label for="pr-gender">Genre</label>
                    <select id="pr-gender" name="gender" required>
                        @foreach (['Female' => 'Femme', 'Male' => 'Homme', 'Other' => 'Autre'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('gender', $customer->gender) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('gender')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-6 gw-field">
                    <label for="pr-birth">Date de naissance</label>
                    <input id="pr-birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $customer->date_of_birth) }}">
                    @error('date_of_birth')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
            </div>

            <h4 style="margin-top: 10px;">Changer de mot de passe <span class="gw-muted" style="display: inline;">(facultatif)</span></h4>

            <div class="row">
                <div class="col-md-4 gw-field">
                    <label for="pr-current">Mot de passe actuel</label>
                    <input id="pr-current" type="password" name="current_password" autocomplete="current-password">
                    @error('current_password')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-4 gw-field">
                    <label for="pr-new">Nouveau mot de passe</label>
                    <input id="pr-new" type="password" name="new_password" autocomplete="new-password">
                    @error('new_password')<p class="gw-error">{{ $message }}</p>@enderror
                </div>
                <div class="col-md-4 gw-field">
                    <label for="pr-confirm">Confirmation</label>
                    <input id="pr-confirm" type="password" name="new_password_confirmation" autocomplete="new-password">
                </div>
            </div>

            <label class="gw-check gw-field">
                <input type="checkbox" name="subscribed_to_news_letter" value="1" @checked(old('subscribed_to_news_letter', $customer->subscribed_to_news_letter))>
                <span>Recevoir les nouveautés par e-mail</span>
            </label>

            <button type="submit" class="gw-btn">Enregistrer</button>
            <a class="gw-btn gw-btn-outline" href="{{ route('shop.customers.account.profile.index') }}">Annuler</a>
        </form>
    </div>
</x-shop::layouts.account>
