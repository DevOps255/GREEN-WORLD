@php
    $settings = $gw['settings'] ?? [];
    $home = $settings['home'] ?? [];
    $categories = collect($gw['categories'] ?? []);
    $theme = asset('themes/shop/greenworld');
    $fallbacks = ['categorie-boissons.jpg', 'categorie-vitamines.jpg', 'categorie-soins.jpg'];
@endphp

<x-shop::layouts>
    <x-slot:title>
        Accueil
    </x-slot>

    <div class="main-banner" id="top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6">
                    <div class="left-content">
                        <div class="thumb">
                            <div class="inner-content">
                                <h4>{{ $home['hero_title'] ?? '' }}</h4>
                                <span>{{ $home['hero_text'] ?? '' }}</span>
                                <div class="main-border-button">
                                    <a href="{{ route('greenworld.catalogue.index') }}">Voir les produits</a>
                                </div>
                            </div>
                            <img src="{{ $theme }}/images/banniere-accueil.jpg" alt="{{ core()->getCurrentChannel()->name }}">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="right-content">
                        <div class="row">
                            @foreach ($categories->take(3) as $index => $category)
                                <div class="col-lg-6">
                                    <div class="right-first-image">
                                        <div class="thumb">
                                            <div class="inner-content">
                                                <h4>{{ $category['name'] }}</h4>
                                                <span>Découvrir la gamme</span>
                                            </div>
                                            <div class="hover-content">
                                                <div class="inner">
                                                    <h4>{{ $category['name'] }}</h4>
                                                    <div class="main-border-button">
                                                        <a href="{{ $category['url'] }}">Découvrir</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <img src="{{ $category['logo'] ?: $theme.'/images/'.$fallbacks[$index] }}" alt="{{ $category['name'] }}">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div class="col-lg-6">
                                <div class="right-first-image">
                                    <div class="thumb">
                                        <div class="inner-content">
                                            <h4>Tous les produits</h4>
                                            <span>Tout le catalogue</span>
                                        </div>
                                        <div class="hover-content">
                                            <div class="inner">
                                                <h4>Tous les produits</h4>
                                                <div class="main-border-button">
                                                    <a href="{{ route('greenworld.catalogue.index') }}">Tout voir</a>
                                                </div>
                                            </div>
                                        </div>
                                        <img src="{{ $theme }}/images/categorie-autres.jpg" alt="Tous les produits">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php
        $carousels = collect([
            ['title' => 'Nouveautés', 'text' => 'Les derniers produits arrivés en boutique.', 'query' => ['new' => 1]],
            ['title' => 'Notre sélection', 'text' => 'Les produits que nous mettons en avant.', 'query' => ['featured' => 1]],
        ])->concat($categories->take(3)->map(fn ($category) => [
            'title' => $category['name'],
            'text' => null,
            'query' => ['category_id' => $category['id']],
            'url' => $category['url'],
        ]));
    @endphp

    @foreach ($carousels as $carousel)
        <section class="section gw-section" data-gw-section>
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="section-heading">
                            <h2>{{ $carousel['title'] }}</h2>
                            @if (! empty($carousel['text']))
                                <span>{{ $carousel['text'] }}</span>
                            @elseif (! empty($carousel['url']))
                                <span><a href="{{ $carousel['url'] }}">Voir toute la catégorie</a></span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="men-item-carousel">
                            <div class="owl-carousel" data-gw-carousel data-query="{{ json_encode($carousel['query']) }}"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <section class="section gw-explore">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="left-content">
                        <h2>{{ $home['about_title'] ?? '' }}</h2>
                        <span>{{ $home['about_text'] ?? '' }}</span>
                        <div class="quote">
                            <i class="fa fa-quote-left"></i><p>Nous sommes un revendeur indépendant : nous ne fabriquons pas les produits, nous vous les proposons.</p>
                        </div>
                        <p>La composition et le mode d’emploi se trouvent sur l’emballage de chaque produit. Une question avant de choisir ? Écrivez-nous depuis la <a href="{{ route('shop.home.contact_us') }}">page contact</a>.</p>
                        <div class="main-border-button">
                            <a href="{{ route('greenworld.catalogue.index') }}">Voir tous les produits</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="right-content">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="leather">
                                    <h4>Commande simple</h4>
                                    <span>Panier, livraison, paiement</span>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="first-image">
                                    <img src="{{ $theme }}/images/decouverte-01.jpg" alt="">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="second-image">
                                    <img src="{{ $theme }}/images/decouverte-02.jpg" alt="">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="types">
                                    <h4>Plusieurs catégories</h4>
                                    <span>Boissons, vitamines, soins</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('greenworld::partials.subscribe')
</x-shop::layouts>
