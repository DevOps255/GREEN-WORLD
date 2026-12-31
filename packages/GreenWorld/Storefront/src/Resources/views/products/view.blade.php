@php
    $type = $product->getTypeInstance();
    $images = product_image()->getGalleryImages($product);
    $prices = $type->getProductPrices();
    $hasDiscount = $type->haveDiscount();
    $saleable = $product->isSaleable();
    $buyable = in_array($product->type, ['simple', 'virtual'], true);
    $contact = $gw['settings']['contact'] ?? [];
    $whatsapp = preg_replace('/\D+/', '', $contact['whatsapp'] ?? '');
    $main = $images[0]['large_image_url'] ?? product_image()->getProductBaseImage($product)['large_image_url'] ?? '';
@endphp

<x-shop::layouts>
    <x-slot:title>
        {{ $product->meta_title ?: $product->name }}
    </x-slot>

    @push('meta')
        <meta name="description" content="{{ $product->meta_description ?: strip_tags((string) $product->short_description) }}">
        <meta name="keywords" content="{{ $product->meta_keywords }}">
        <meta property="og:title" content="{{ $product->name }}">
        <meta property="og:image" content="{{ $main }}">
    @endpush

    @include('greenworld::partials.page-heading', [
        'title' => $product->name,
        'subtitle' => 'Produit de la gamme Green World',
    ])

    <section class="section gw-product-page" data-gw-product>
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="gw-product-gallery">
                        <img class="gw-main" data-gw-main-image src="{{ $main }}" alt="{{ $product->name }}">

                        @if (count($images) > 1)
                            <div class="gw-thumbs">
                                @foreach ($images as $index => $image)
                                    <img src="{{ $image['small_image_url'] }}" data-gw-thumb="{{ $image['large_image_url'] }}" alt="" class="{{ $index === 0 ? 'is-active' : '' }}">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="gw-product-info">
                        <h1>{{ $product->name }}</h1>

                        <span class="gw-product-price">
                            {{ $prices['final']['formatted_price'] }}
                            @if ($hasDiscount)
                                <del>{{ $prices['regular']['formatted_price'] }}</del>
                            @endif
                        </span>

                        <div class="gw-product-short">{!! $product->short_description !!}</div>

                        @if ($buyable && $saleable)
                            <div class="gw-product-actions">
                                <div class="gw-qty">
                                    <button type="button" data-gw-step="-1" aria-label="Diminuer">−</button>
                                    <input type="number" min="1" value="1" data-gw-qty aria-label="Quantité">
                                    <button type="button" data-gw-step="1" aria-label="Augmenter">+</button>
                                </div>
                                <button type="button" class="gw-btn" data-gw-product-add data-product-id="{{ $product->id }}">Ajouter au panier</button>
                                <button type="button" class="gw-btn gw-btn-outline" data-gw-product-buy data-product-id="{{ $product->id }}">Commander maintenant</button>
                            </div>
                        @elseif (! $saleable)
                            <p class="gw-alert gw-alert-error">Ce produit est momentanément en rupture de stock.</p>
                        @else
                            <p class="gw-alert">Pour commander ce produit, contactez-nous.</p>
                        @endif

                        <div class="gw-notice">
                            Ce produit ne remplace pas un traitement. En cas de doute, demandez l’avis d’un médecin ou d’un pharmacien.
                        </div>

                        <div class="gw-product-meta">
                            <div>Référence : {{ $product->sku }}</div>
                            @if ($whatsapp !== '')
                                <div>Une question ? <a href="https://wa.me/{{ $whatsapp }}?text={{ rawurlencode('Bonjour, je souhaite des informations sur : '.$product->name) }}" target="_blank" rel="noopener">Écrivez-nous sur WhatsApp</a></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if (trim(strip_tags((string) $product->description)) !== '')
                <div class="gw-product-description">
                    <h4>Description</h4>
                    {!! $product->description !!}
                </div>
            @endif
        </div>
    </section>
</x-shop::layouts>
