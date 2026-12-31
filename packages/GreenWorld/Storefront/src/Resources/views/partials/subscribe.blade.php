@php($contact = $gw['settings']['contact'] ?? [])

<div class="subscribe">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="section-heading">
                    <h2>Soyez prévenu des nouveautés</h2>
                    <span>Laissez votre e-mail : nous vous écrirons quand un nouveau produit arrive.</span>
                </div>
                <form id="subscribe" action="{{ route('shop.subscription.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-lg-8">
                            <fieldset>
                                <input name="email" type="email" id="subscribe-email" placeholder="Votre adresse e-mail" required>
                            </fieldset>
                        </div>
                        <div class="col-lg-4">
                            <fieldset>
                                <button type="submit" id="form-submit" class="main-dark-button" aria-label="S’abonner"><i class="fa fa-paper-plane"></i></button>
                            </fieldset>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <div class="row">
                    <div class="col-6">
                        <ul>
                            @if (! empty($contact['address']))
                                <li>Adresse :<br><span>{{ $contact['address'] }}</span></li>
                            @endif
                            @if (! empty($contact['phone']))
                                <li>Téléphone :<br><span>{{ $contact['phone'] }}</span></li>
                            @endif
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul>
                            @if (! empty($contact['hours']))
                                <li>Horaires :<br><span>{{ $contact['hours'] }}</span></li>
                            @endif
                            @if (! empty($contact['email']))
                                <li>E-mail :<br><span>{{ $contact['email'] }}</span></li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
