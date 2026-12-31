@php
    $messages = [
        404 => ['Page introuvable', 'La page que vous cherchez n’existe pas ou a été déplacée.'],
        403 => ['Accès refusé', 'Vous n’avez pas l’autorisation d’ouvrir cette page.'],
        401 => ['Connexion requise', 'Connectez-vous pour continuer.'],
        419 => ['Session expirée', 'Rechargez la page puis réessayez.'],
        503 => ['Boutique en maintenance', 'Nous revenons très vite.'],
    ];
    [$heading, $text] = $messages[$errorCode] ?? ['Une erreur est survenue', 'Merci de réessayer dans quelques instants.'];
@endphp

<x-shop::layouts>
    <x-slot:title>
        {{ $heading }}
    </x-slot>

    <div class="gw-page-body">
        <div class="container">
            <div class="gw-empty">
                <i class="fa fa-leaf"></i>
                <h4>{{ $errorCode }} – {{ $heading }}</h4>
                <p>{{ $text }}</p>
                <a class="gw-btn" href="{{ route('shop.home.index') }}">Retour à l’accueil</a>
            </div>
        </div>
    </div>
</x-shop::layouts>
