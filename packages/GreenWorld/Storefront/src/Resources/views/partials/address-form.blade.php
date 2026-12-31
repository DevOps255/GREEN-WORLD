@php
    $lines = isset($address)
        ? (is_array($address->address) ? $address->address : preg_split('/\R/', (string) $address->address))
        : [];
    $value = fn ($key) => old($key, isset($address) ? $address->{$key} : '');
    $countries = \Webkul\Customer\AddressSettings::allowedCountries();
@endphp

<div class="row">
    <div class="col-md-6 gw-field">
        <label for="ad-first-name">Prénom</label>
        <input id="ad-first-name" type="text" name="first_name" value="{{ $value('first_name') }}" required>
        @error('first_name')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-last-name">Nom</label>
        <input id="ad-last-name" type="text" name="last_name" value="{{ $value('last_name') }}" required>
        @error('last_name')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-email">E-mail</label>
        <input id="ad-email" type="email" name="email" value="{{ $value('email') ?: auth()->guard('customer')->user()->email }}" required>
        @error('email')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-phone">Téléphone</label>
        <input id="ad-phone" type="tel" name="phone" value="{{ $value('phone') }}" required>
        @error('phone')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-12 gw-field">
        <label for="ad-address">Adresse</label>
        <input id="ad-address" type="text" name="address[0]" value="{{ old('address.0', $lines[0] ?? '') }}" placeholder="Quartier, rue, repère" required>
        @error('address')<p class="gw-error">{{ $message }}</p>@enderror
        @error('address.0')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-city">Ville</label>
        <input id="ad-city" type="text" name="city" value="{{ $value('city') }}" required>
        @error('city')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-state">Région ou préfecture</label>
        <input id="ad-state" type="text" name="state" value="{{ $value('state') }}">
        @error('state')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-country">Pays</label>
        <select id="ad-country" name="country" required>
            @foreach ($countries as $country)
                <option value="{{ $country->code }}" @selected($country->code === ($value('country') ?: 'TG'))>{{ $country->name }}</option>
            @endforeach
        </select>
        @error('country')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
    <div class="col-md-6 gw-field">
        <label for="ad-postcode">Code postal (facultatif)</label>
        <input id="ad-postcode" type="text" name="postcode" value="{{ $value('postcode') }}">
        @error('postcode')<p class="gw-error">{{ $message }}</p>@enderror
    </div>
</div>

<label class="gw-check gw-field">
    <input type="checkbox" name="default_address" value="1" @checked(old('default_address', isset($address) ? $address->default_address : false))>
    <span>Utiliser comme adresse par défaut</span>
</label>
