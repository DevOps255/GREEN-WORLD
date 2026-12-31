@php
    $contact = $gw['settings']['contact'] ?? [];
    $whatsapp = preg_replace('/\D+/', '', $contact['whatsapp'] ?? '');
@endphp

<x-shop::layouts>
    <x-slot:title>
        Contact
    </x-slot>

    @include('greenworld::partials.page-heading', [
        'title' => 'Contact',
        'subtitle' => 'Une question ou une commande ? Écrivez-nous.',
        'about' => true,
    ])

    <div class="gw-page-body">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="gw-card">
                        <h4>Nos coordonnées</h4>
                        <ul style="list-style: none; padding: 0; margin: 0; color: var(--gw-text);">
                            @if (! empty($contact['address']))
                                <li style="margin-bottom: 12px;"><i class="fa fa-map-marker"></i> {{ $contact['address'] }}</li>
                            @endif
                            @if (! empty($contact['phone']))
                                <li style="margin-bottom: 12px;"><i class="fa fa-phone"></i> <a href="tel:{{ preg_replace('/[^\d+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></li>
                            @endif
                            @if (! empty($contact['email']))
                                <li style="margin-bottom: 12px;"><i class="fa fa-envelope-o"></i> <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                            @endif
                            @if (! empty($contact['hours']))
                                <li style="margin-bottom: 12px;"><i class="fa fa-clock-o"></i> {{ $contact['hours'] }}</li>
                            @endif
                        </ul>

                        @if ($whatsapp !== '')
                            <a class="gw-btn gw-btn-block" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener"><i class="fa fa-whatsapp"></i> Nous écrire sur WhatsApp</a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="gw-card">
                        <h4>Envoyez-nous un message</h4>

                        <form method="POST" action="{{ route('shop.home.contact_us.send_mail') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 gw-field">
                                    <label for="ct-name">Votre nom</label>
                                    <input id="ct-name" type="text" name="name" value="{{ old('name') }}" required>
                                    @error('name')<p class="gw-error">{{ $message }}</p>@enderror
                                </div>
                                <div class="col-md-6 gw-field">
                                    <label for="ct-email">Votre e-mail</label>
                                    <input id="ct-email" type="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')<p class="gw-error">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="gw-field">
                                <label for="ct-phone">Téléphone (facultatif)</label>
                                <input id="ct-phone" type="tel" name="contact" value="{{ old('contact') }}">
                                @error('contact')<p class="gw-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="gw-field">
                                <label for="ct-message">Votre message</label>
                                <textarea id="ct-message" name="message" required>{{ old('message') }}</textarea>
                                @error('message')<p class="gw-error">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit" class="gw-btn">Envoyer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-shop::layouts>
