@props([
    'hasHeader' => true,
    'hasFeature' => true,
    'hasFooter' => true,
])

@php
    $channel = core()->getCurrentChannel();
    $locale = core()->getCurrentLocale();
    $theme = asset('themes/shop/greenworld');
    $contact = $gw['settings']['contact'] ?? [];
    $social = $gw['settings']['social'] ?? [];
    $categories = $gw['categories'] ?? [];
    $customer = auth()->guard('customer')->user();
    $whatsapp = preg_replace('/\D+/', '', $contact['whatsapp'] ?? '');
    $pageTitle = trim((string) ($title ?? ''));
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $locale->direction }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url()->to('/') }}">

    <title>{{ $pageTitle !== '' ? $pageTitle.' – '.$channel->name : $channel->name }}</title>

    @stack('meta')

    @if ($favicon = $channel->favicon_url)
        <link rel="icon" sizes="16x16" href="{{ $favicon }}">
    @else
        <link rel="icon" sizes="16x16" href="{{ $theme }}/images/logo.png">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap">
    <link rel="stylesheet" href="{{ $theme }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $theme }}/css/font-awesome.css">
    <link rel="stylesheet" href="{{ $theme }}/css/owl-carousel.css">
    <link rel="stylesheet" href="{{ $theme }}/css/hexashop.css">
    <link rel="stylesheet" href="{{ $theme }}/css/greenworld.css">

    @stack('styles')
</head>
<body>
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    @if ($hasHeader)
        <header class="header-area header-sticky">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <nav class="main-nav">
                            <a href="{{ route('shop.home.index') }}" class="logo">
                                <img src="{{ $theme }}/images/logo.png" alt="{{ $channel->name }}">
                            </a>

                            <ul class="nav">
                                <li><a href="{{ route('shop.home.index') }}" class="{{ request()->routeIs('shop.home.index') ? 'active' : '' }}">Accueil</a></li>
                                <li class="submenu">
                                    <a href="{{ route('greenworld.catalogue.index') }}">Boutique</a>
                                    <ul>
                                        <li><a href="{{ route('greenworld.catalogue.index') }}">Tous les produits</a></li>
                                        @foreach ($categories as $category)
                                            <li><a href="{{ $category['url'] }}">{{ $category['name'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </li>
                                <li><a href="{{ route('shop.cms.page', 'a-propos') }}">À propos</a></li>
                                <li><a href="{{ route('shop.home.contact_us') }}">Contact</a></li>
                                <li class="gw-account-link">
                                    <a href="{{ $customer ? route('shop.customers.account.index') : route('shop.customer.session.index') }}">
                                        <i class="fa fa-user-o"></i> {{ $customer ? $customer->first_name : 'Connexion' }}
                                    </a>
                                </li>
                                <li class="gw-cart-link">
                                    <a href="{{ route('shop.checkout.cart.index') }}" aria-label="Panier">
                                        <i class="fa fa-shopping-bag"></i> Panier
                                        <span class="gw-cart-badge" data-gw-cart-count hidden>0</span>
                                    </a>
                                </li>
                            </ul>

                            <a class="menu-trigger"><span>Menu</span></a>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
    @endif

    <main>
        {{ $slot }}
    </main>

    @if ($hasFooter)
        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-lg-3">
                        <div class="first-item">
                            <div class="logo">
                                <img src="{{ $theme }}/images/white-logo.png" alt="{{ $channel->name }}">
                            </div>
                            <ul>
                                @if (! empty($contact['address']))
                                    <li><a href="{{ route('shop.home.contact_us') }}">{{ $contact['address'] }}</a></li>
                                @endif
                                @if (! empty($contact['email']))
                                    <li><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                                @endif
                                @if (! empty($contact['phone']))
                                    <li><a href="tel:{{ preg_replace('/[^\d+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <h4>Nos catégories</h4>
                        <ul>
                            @foreach ($categories as $category)
                                <li><a href="{{ $category['url'] }}">{{ $category['name'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h4>Liens utiles</h4>
                        <ul>
                            <li><a href="{{ route('shop.home.index') }}">Accueil</a></li>
                            <li><a href="{{ route('greenworld.catalogue.index') }}">Tous les produits</a></li>
                            <li><a href="{{ route('shop.cms.page', 'a-propos') }}">À propos</a></li>
                            <li><a href="{{ route('shop.home.contact_us') }}">Contact</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3">
                        <h4>Mon espace</h4>
                        <ul>
                            <li><a href="{{ route('shop.checkout.cart.index') }}">Mon panier</a></li>
                            <li><a href="{{ $customer ? route('shop.customers.account.orders.index') : route('shop.customer.session.index') }}">Mes commandes</a></li>
                            <li><a href="{{ $customer ? route('shop.customers.account.index') : route('shop.customers.register.index') }}">{{ $customer ? 'Mon compte' : 'Créer un compte' }}</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-12">
                        <div class="under-footer">
                            <p>Copyright © {{ date('Y') }} – Revendeur indépendant de produits Green World.
                                <br>Green World est une marque appartenant à ses propriétaires. Ce site n’est pas le site officiel de la marque.
                                <br>Modèle de site : <a href="https://templatemo.com" target="_blank" rel="noopener" title="TemplateMo">TemplateMo</a> – Distribué par <a href="https://themewagon.com" target="_blank" rel="noopener" title="ThemeWagon">ThemeWagon</a>
                            </p>
                            <ul>
                                @if (! empty($social['facebook']))
                                    <li><a href="{{ $social['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa fa-facebook"></i></a></li>
                                @endif
                                @if (! empty($social['instagram']))
                                    <li><a href="{{ $social['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa fa-instagram"></i></a></li>
                                @endif
                                @if ($whatsapp !== '')
                                    <li><a href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa fa-whatsapp"></i></a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    @if ($whatsapp !== '')
        <a class="gw-whatsapp" href="https://wa.me/{{ $whatsapp }}" target="_blank" rel="noopener" aria-label="Nous écrire sur WhatsApp"><i class="fa fa-whatsapp"></i></a>
    @endif

    <div id="gw-toasts" aria-live="polite"></div>

    @foreach (['success' => 'success', 'info' => 'success', 'warning' => 'error', 'error' => 'error'] as $key => $type)
        @if (session()->has($key))
            <span hidden data-gw-flash data-type="{{ $type }}" data-message="{{ session($key) }}"></span>
        @endif
    @endforeach

    <script>
        window.GW_CONFIG = {
            routes: {
                home: @json(url('/')),
                catalogue: @json(route('greenworld.catalogue.index')),
                products: @json(route('shop.api.products.index')),
                cart: @json(route('shop.api.checkout.cart.index')),
                cartStore: @json(route('shop.api.checkout.cart.store')),
                cartUpdate: @json(route('shop.api.checkout.cart.update')),
                coupon: @json(route('shop.api.checkout.cart.coupon.apply')),
                cartPage: @json(route('shop.checkout.cart.index')),
                checkout: @json(route('shop.checkout.onepage.index')),
                addresses: @json(route('shop.checkout.onepage.addresses.store')),
                shippingMethods: @json(route('shop.checkout.onepage.shipping_methods.store')),
                paymentMethods: @json(route('shop.checkout.onepage.payment_methods.store')),
                orders: @json(route('shop.checkout.onepage.orders.store')),
                success: @json(route('shop.checkout.onepage.success'))
            }
        };
    </script>
    <script src="{{ $theme }}/js/jquery-2.1.0.min.js"></script>
    <script src="{{ $theme }}/js/owl-carousel.js"></script>
    <script src="{{ $theme }}/js/ui.js"></script>
    <script src="{{ $theme }}/js/store.js"></script>

    @stack('scripts')
</body>
</html>
