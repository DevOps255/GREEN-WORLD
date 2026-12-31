(function (window, document, $) {
    'use strict';

    var GW = (window.GW = window.GW || {});
    var settings = window.GW_CONFIG || { routes: {} };
    var routes = settings.routes || {};

    function escapeHtml(value) {
        return String(value === null || value === undefined ? '' : value).replace(/[&<>"']/g, function (char) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[char];
        });
    }

    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');

        return meta ? meta.content : '';
    }

    function firstError(payload) {
        if (!payload) {
            return null;
        }

        if (payload.errors) {
            var keys = Object.keys(payload.errors);

            if (keys.length) {
                var messages = payload.errors[keys[0]];

                return Array.isArray(messages) ? messages[0] : messages;
            }
        }

        return payload.message || null;
    }

    GW.escapeHtml = escapeHtml;

    GW.request = function (method, url, body) {
        var options = {
            method: method,
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken(),
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        if (body !== undefined) {
            options.body = JSON.stringify(body);
        }

        return fetch(url, options).then(function (response) {
            return response.text().then(function (text) {
                var payload = null;

                try {
                    payload = text ? JSON.parse(text) : null;
                } catch (error) {
                    payload = null;
                }

                if (!response.ok) {
                    var failure = new Error(firstError(payload) || 'Une erreur est survenue. Merci de réessayer.');

                    failure.status = response.status;
                    failure.payload = payload;

                    throw failure;
                }

                return payload;
            });
        });
    };

    GW.toast = function (message, type) {
        var container = document.getElementById('gw-toasts');

        if (!container || !message) {
            return;
        }

        var toast = document.createElement('div');

        toast.className = 'gw-toast gw-toast-' + (type || 'success');
        toast.setAttribute('role', 'status');
        toast.textContent = message;
        container.appendChild(toast);

        window.setTimeout(function () {
            toast.classList.add('is-visible');
        }, 20);

        window.setTimeout(function () {
            toast.classList.remove('is-visible');
            window.setTimeout(function () {
                toast.remove();
            }, 300);
        }, 4500);
    };

    function cartCount(cart) {
        if (!cart) {
            return 0;
        }

        return Number(cart.items_qty || cart.items_count || 0);
    }

    GW.setCartCount = function (count) {
        document.querySelectorAll('[data-gw-cart-count]').forEach(function (badge) {
            badge.textContent = count;
            badge.hidden = !count;
        });
    };

    GW.fetchCart = function () {
        return GW.request('GET', routes.cart).then(function (response) {
            var cart = response && response.data ? response.data : null;

            GW.setCartCount(cartCount(cart));

            return cart;
        });
    };

    GW.addToCart = function (productId, quantity, goToCart) {
        return GW.request('POST', routes.cartStore, { product_id: productId, quantity: quantity || 1 })
            .then(function (response) {
                var cart = response && response.data ? response.data : null;

                GW.setCartCount(cartCount(cart));

                if (goToCart) {
                    window.location.href = routes.cartPage;

                    return;
                }

                GW.toast((response && response.message) || 'Produit ajouté au panier.', 'success');
            })
            .catch(function (error) {
                var target = error.payload && (error.payload.redirect_uri || error.payload.redirect_url);

                if (target) {
                    window.location.href = target;

                    return;
                }

                GW.toast(error.message, 'error');
            });
    };

    GW.productCard = function (product) {
        var image = product.base_image || {};
        var source = image.medium_image_url || image.large_image_url || image.small_image_url || '';
        var url = routes.home.replace(/\/$/, '') + '/' + product.url_key;
        var name = escapeHtml(product.name);
        var badge = '';
        var action = '<li><button type="button" data-gw-add="' + product.id + '" title="Ajouter au panier"><i class="fa fa-shopping-cart"></i></button></li>';

        if (product.is_saleable === false) {
            badge = '<span class="gw-badge gw-badge-out">Rupture de stock</span>';
            action = '';
        } else if (product.on_sale) {
            badge = '<span class="gw-badge">Promo</span>';
        } else if (product.is_new) {
            badge = '<span class="gw-badge">Nouveau</span>';
        }

        return '<div class="item">' +
            '<div class="thumb">' + badge +
            '<div class="hover-content"><ul>' +
            '<li><a href="' + url + '" title="Voir le produit"><i class="fa fa-eye"></i></a></li>' + action +
            '</ul></div>' +
            '<a href="' + url + '"><img src="' + escapeHtml(source) + '" alt="' + name + '" loading="lazy"></a>' +
            '</div>' +
            '<div class="down-content"><h4><a href="' + url + '">' + name + '</a></h4>' +
            '<span>' + escapeHtml(product.min_price) + '</span></div>' +
            '</div>';
    };

    GW.initCarousel = function (element) {
        var $element = $(element);

        $element.owlCarousel({
            loop: $element.children().length > 3,
            dots: true,
            nav: true,
            margin: 30,
            items: 3,
            responsive: { 0: { items: 1 }, 600: { items: 2 }, 1000: { items: 3 } }
        });
    };

    function productsUrl(query) {
        return routes.products + '?' + $.param(query);
    }

    function initCarousels() {
        document.querySelectorAll('[data-gw-carousel]').forEach(function (carousel) {
            var section = carousel.closest('[data-gw-section]');
            var query = JSON.parse(carousel.getAttribute('data-query') || '{}');

            query.limit = query.limit || 8;
            query.sort = query.sort || 'created_at-desc';

            GW.request('GET', productsUrl(query)).then(function (response) {
                var products = (response && response.data) || [];

                if (!products.length) {
                    if (section) {
                        section.hidden = true;
                    }

                    return;
                }

                carousel.innerHTML = products.map(GW.productCard).join('');
                GW.initCarousel(carousel);
            }).catch(function () {
                if (section) {
                    section.hidden = true;
                }
            });
        });
    }

    function initCatalogue(root) {
        var grid = root.querySelector('[data-gw-grid]');
        var pager = root.querySelector('[data-gw-pager]');
        var sort = root.querySelector('[data-gw-sort]');
        var total = root.querySelector('[data-gw-total]');
        var base = JSON.parse(root.getAttribute('data-query') || '{}');
        var limit = Number(root.getAttribute('data-limit') || 12);
        var params = new URLSearchParams(window.location.search);
        var state = { page: Number(params.get('page')) || 1, sort: params.get('sort') || (sort ? sort.value : 'created_at-desc') };

        if (sort) {
            sort.value = state.sort;
        }

        function renderPager(meta) {
            var last = Number(meta.last_page || 1);

            if (!pager || last <= 1) {
                if (pager) {
                    pager.innerHTML = '';
                }

                return;
            }

            var current = Number(meta.current_page || 1);
            var html = '';

            html += '<button type="button" class="gw-page" data-page="' + (current - 1) + '"' + (current <= 1 ? ' disabled' : '') + ' aria-label="Page précédente"><i class="fa fa-angle-left"></i></button>';

            for (var page = 1; page <= last; page++) {
                html += '<button type="button" class="gw-page' + (page === current ? ' is-active' : '') + '" data-page="' + page + '">' + page + '</button>';
            }

            html += '<button type="button" class="gw-page" data-page="' + (current + 1) + '"' + (current >= last ? ' disabled' : '') + ' aria-label="Page suivante"><i class="fa fa-angle-right"></i></button>';

            pager.innerHTML = html;
        }

        function render(response) {
            var products = (response && response.data) || [];
            var meta = (response && response.meta) || {};

            if (total) {
                total.textContent = meta.total !== undefined ? meta.total : products.length;
            }

            if (!products.length) {
                grid.innerHTML = '<div class="col-12"><div class="gw-empty"><i class="fa fa-leaf"></i><p>Aucun produit ne correspond à votre recherche pour le moment.</p><a class="gw-btn" href="' + routes.catalogue + '">Voir tous les produits</a></div></div>';
                renderPager({});

                return;
            }

            grid.innerHTML = products.map(function (product) {
                return '<div class="col-lg-4 col-md-6 col-12">' + GW.productCard(product) + '</div>';
            }).join('');

            renderPager(meta);
        }

        function load() {
            var query = $.extend({}, base, { sort: state.sort, limit: limit, page: state.page });

            grid.classList.add('is-loading');

            GW.request('GET', productsUrl(query)).then(render).catch(function (error) {
                grid.innerHTML = '<div class="col-12"><div class="gw-empty"><p>' + escapeHtml(error.message) + '</p></div></div>';
            }).then(function () {
                grid.classList.remove('is-loading');
            });
        }

        function sync(push) {
            var search = new URLSearchParams(window.location.search);

            search.set('sort', state.sort);
            search.set('page', state.page);

            if (push) {
                window.history.pushState(null, '', window.location.pathname + '?' + search.toString());
            }

            load();
        }

        if (sort) {
            sort.addEventListener('change', function () {
                state.sort = sort.value;
                state.page = 1;
                sync(true);
            });
        }

        if (pager) {
            pager.addEventListener('click', function (event) {
                var button = event.target.closest('[data-page]');

                if (!button || button.disabled) {
                    return;
                }

                state.page = Number(button.getAttribute('data-page'));
                sync(true);
                root.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        window.addEventListener('popstate', function () {
            var search = new URLSearchParams(window.location.search);

            state.page = Number(search.get('page')) || 1;
            state.sort = search.get('sort') || state.sort;

            if (sort) {
                sort.value = state.sort;
            }

            load();
        });

        load();
    }

    function initAddButtons() {
        document.addEventListener('click', function (event) {
            var button = event.target.closest('[data-gw-add]');

            if (!button) {
                return;
            }

            event.preventDefault();

            if (button.disabled) {
                return;
            }

            button.disabled = true;

            GW.addToCart(Number(button.getAttribute('data-gw-add')), 1).then(function () {
                button.disabled = false;
            });
        });
    }

    function initProductPage(root) {
        var input = root.querySelector('[data-gw-qty]');
        var add = root.querySelector('[data-gw-product-add]');
        var buy = root.querySelector('[data-gw-product-buy]');

        function quantity() {
            return Math.max(1, parseInt(input.value, 10) || 1);
        }

        root.addEventListener('click', function (event) {
            var step = event.target.closest('[data-gw-step]');

            if (!step) {
                return;
            }

            input.value = Math.max(1, quantity() + Number(step.getAttribute('data-gw-step')));
        });

        [add, buy].forEach(function (button) {
            if (!button) {
                return;
            }

            button.addEventListener('click', function () {
                button.disabled = true;

                GW.addToCart(Number(button.getAttribute('data-product-id')), quantity(), button === buy).then(function () {
                    button.disabled = false;
                });
            });
        });

        root.querySelectorAll('[data-gw-thumb]').forEach(function (thumb) {
            thumb.addEventListener('click', function () {
                var main = root.querySelector('[data-gw-main-image]');

                main.src = thumb.getAttribute('data-gw-thumb');
                root.querySelectorAll('[data-gw-thumb]').forEach(function (other) {
                    other.classList.toggle('is-active', other === thumb);
                });
            });
        });
    }

    function cartRow(item) {
        var image = item.base_image || {};
        var source = image.small_image_url || image.medium_image_url || '';
        var url = routes.home.replace(/\/$/, '') + '/' + item.product_url_key;
        var quantityInput = item.can_change_qty === false
            ? '<span>' + item.quantity + '</span>'
            : '<div class="gw-qty"><button type="button" data-gw-cart-step="-1" aria-label="Diminuer">−</button>' +
              '<input type="number" min="1" value="' + item.quantity + '" data-gw-cart-qty="' + item.id + '" aria-label="Quantité">' +
              '<button type="button" data-gw-cart-step="1" aria-label="Augmenter">+</button></div>';

        return '<tr>' +
            '<td class="gw-cart-product"><a href="' + url + '"><img src="' + escapeHtml(source) + '" alt=""></a>' +
            '<div><a href="' + url + '">' + escapeHtml(item.name) + '</a><span class="gw-muted">' + escapeHtml(item.formatted_price) + '</span></div></td>' +
            '<td>' + quantityInput + '</td>' +
            '<td class="gw-cart-total">' + escapeHtml(item.formatted_total) + '</td>' +
            '<td><button type="button" class="gw-link-button" data-gw-cart-remove="' + item.id + '" aria-label="Retirer du panier"><i class="fa fa-trash-o"></i></button></td>' +
            '</tr>';
    }

    function cartSummary(cart, withButton) {
        var lines = '<div class="gw-line"><span>Sous-total</span><strong>' + escapeHtml(cart.formatted_sub_total) + '</strong></div>';

        if (Number(cart.discount_amount) > 0) {
            lines += '<div class="gw-line"><span>Remise' + (cart.coupon_code ? ' (' + escapeHtml(cart.coupon_code) + ')' : '') + '</span><strong>− ' + escapeHtml(cart.formatted_discount_amount) + '</strong></div>';
        }

        if (cart.shipping_method && Number(cart.shipping_amount) >= 0) {
            lines += '<div class="gw-line"><span>Livraison</span><strong>' + escapeHtml(cart.formatted_shipping_amount) + '</strong></div>';
        }

        lines += '<div class="gw-line gw-line-total"><span>Total</span><strong>' + escapeHtml(cart.formatted_grand_total) + '</strong></div>';

        if (withButton) {
            lines += '<a class="gw-btn gw-btn-block" href="' + routes.checkout + '">Passer la commande</a>';
        }

        return lines;
    }

    function initCartPage(root) {
        var cart = null;

        function render() {
            if (!cart || !cart.items || !cart.items.length) {
                root.innerHTML = '<div class="gw-empty"><i class="fa fa-shopping-basket"></i><h4>Votre panier est vide</h4><p>Ajoutez des produits pour commencer votre commande.</p><a class="gw-btn" href="' + routes.catalogue + '">Voir les produits</a></div>';

                return;
            }

            var coupon = cart.coupon_code
                ? '<p class="gw-muted">Code appliqué : <strong>' + escapeHtml(cart.coupon_code) + '</strong> <button type="button" class="gw-link-button" data-gw-coupon-remove>Retirer</button></p>'
                : '<form class="gw-coupon" data-gw-coupon><input type="text" name="code" placeholder="Code promo" aria-label="Code promo"><button type="submit" class="gw-btn gw-btn-dark">Appliquer</button></form>';

            root.innerHTML = '<div class="row"><div class="col-lg-8">' +
                '<div class="gw-card"><div class="gw-table-wrap"><table class="gw-table"><thead><tr><th>Produit</th><th>Quantité</th><th>Total</th><th></th></tr></thead><tbody>' +
                cart.items.map(cartRow).join('') + '</tbody></table></div></div></div>' +
                '<div class="col-lg-4"><div class="gw-card gw-summary"><h4>Récapitulatif</h4>' + cartSummary(cart, true) + '<div class="gw-coupon-box">' + coupon + '</div></div></div></div>';
        }

        function reload() {
            return GW.fetchCart().then(function (fresh) {
                cart = fresh;
                render();
            });
        }

        function run(promise) {
            root.classList.add('is-loading');

            return promise.then(reload).catch(function (error) {
                GW.toast(error.message, 'error');
            }).then(function () {
                root.classList.remove('is-loading');
            });
        }

        function updateQuantity(id, quantity) {
            var qty = {};

            qty[id] = Math.max(1, quantity);

            return run(GW.request('PUT', routes.cartUpdate, { qty: qty }));
        }

        root.addEventListener('click', function (event) {
            var step = event.target.closest('[data-gw-cart-step]');
            var remove = event.target.closest('[data-gw-cart-remove]');
            var couponRemove = event.target.closest('[data-gw-coupon-remove]');

            if (step) {
                var input = step.parentNode.querySelector('[data-gw-cart-qty]');

                updateQuantity(input.getAttribute('data-gw-cart-qty'), Number(input.value) + Number(step.getAttribute('data-gw-cart-step')));
            }

            if (remove) {
                run(GW.request('DELETE', routes.cartUpdate, { cart_item_id: remove.getAttribute('data-gw-cart-remove') }));
            }

            if (couponRemove) {
                run(GW.request('DELETE', routes.coupon));
            }
        });

        root.addEventListener('change', function (event) {
            var input = event.target.closest('[data-gw-cart-qty]');

            if (input) {
                updateQuantity(input.getAttribute('data-gw-cart-qty'), Number(input.value) || 1);
            }
        });

        root.addEventListener('submit', function (event) {
            var form = event.target.closest('[data-gw-coupon]');

            if (!form) {
                return;
            }

            event.preventDefault();

            var code = form.querySelector('input[name="code"]').value.trim();

            if (code) {
                run(GW.request('POST', routes.coupon, { code: code }));
            }
        });

        reload().catch(function (error) {
            root.innerHTML = '<div class="gw-empty"><p>' + escapeHtml(error.message) + '</p></div>';
        });
    }

    function initCheckout(root) {
        var form = root.querySelector('[data-gw-address-form]');
        var shippingBox = root.querySelector('[data-gw-shipping]');
        var paymentBox = root.querySelector('[data-gw-payment]');
        var summary = root.querySelector('[data-gw-checkout-summary]');
        var placeButton = root.querySelector('[data-gw-place-order]');
        var prefill = JSON.parse(root.getAttribute('data-prefill') || '{}');
        var selected = { shipping: null, payment: null };
        var needsShipping = true;

        Object.keys(prefill).forEach(function (name) {
            var field = form.elements[name];

            if (field && prefill[name]) {
                field.value = Array.isArray(prefill[name]) ? prefill[name][0] : prefill[name];
            }
        });

        function setBusy(busy) {
            root.classList.toggle('is-loading', busy);
        }

        function refreshSummary() {
            return GW.fetchCart().then(function (cart) {
                if (!cart || !cart.items || !cart.items.length) {
                    window.location.href = routes.cartPage;

                    return;
                }

                summary.innerHTML = '<h4>Votre commande</h4>' + cart.items.map(function (item) {
                    return '<div class="gw-line"><span>' + escapeHtml(item.name) + ' × ' + item.quantity + '</span><strong>' + escapeHtml(item.formatted_total) + '</strong></div>';
                }).join('') + '<hr>' + cartSummary(cart, false);

                needsShipping = cart.have_stockable_items !== false;
            });
        }

        function clearErrors() {
            form.querySelectorAll('.gw-error').forEach(function (node) {
                node.remove();
            });
        }

        function showErrors(errors) {
            Object.keys(errors || {}).forEach(function (key) {
                var name = key.replace(/^billing\./, '').replace(/\.\d+$/, '').replace(/^address\.\d+$/, 'address');
                var field = form.elements[name] || form.elements[name.split('.')[0]];

                if (!field) {
                    return;
                }

                var message = document.createElement('p');

                message.className = 'gw-error';
                message.textContent = Array.isArray(errors[key]) ? errors[key][0] : errors[key];
                field.parentNode.appendChild(message);
            });
        }

        function choice(name, value, title, description, price) {
            return '<label class="gw-choice"><input type="radio" name="' + name + '" value="' + escapeHtml(value) + '">' +
                '<span><strong>' + escapeHtml(title) + '</strong>' +
                (description ? '<small>' + escapeHtml(description) + '</small>' : '') + '</span>' +
                (price ? '<em>' + escapeHtml(price) + '</em>' : '') + '</label>';
        }

        function renderShipping(groups) {
            var html = '';

            Object.keys(groups || {}).forEach(function (key) {
                (groups[key].rates || []).forEach(function (rate) {
                    html += choice('shipping', rate.method, rate.method_title, rate.method_description, rate.base_formatted_price);
                });
            });

            shippingBox.querySelector('[data-gw-options]').innerHTML = html || '<p class="gw-muted">Aucun mode de livraison disponible pour cette adresse.</p>';
            shippingBox.hidden = false;
            paymentBox.hidden = true;
            placeButton.hidden = true;
            selected.shipping = null;
            selected.payment = null;
        }

        function renderPayment(methods) {
            var html = (methods || []).map(function (method) {
                return choice('payment', method.method, method.method_title, method.description, '');
            }).join('');

            paymentBox.querySelector('[data-gw-options]').innerHTML = html || '<p class="gw-muted">Aucun moyen de paiement disponible.</p>';
            paymentBox.hidden = false;
            placeButton.hidden = true;
            selected.payment = null;
        }

        function addressPayload() {
            var data = {};

            new FormData(form).forEach(function (value, key) {
                data[key] = String(value).trim();
            });

            data.address = [data.address];
            data.use_for_shipping = true;

            return { billing: data };
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            clearErrors();
            setBusy(true);

            GW.request('POST', routes.addresses, addressPayload()).then(function (response) {
                var data = (response && response.data) || {};

                refreshSummary();

                if (data.shippingMethods) {
                    renderShipping(data.shippingMethods);
                } else {
                    shippingBox.hidden = true;
                    renderPayment(data.payment_methods);
                }

                (needsShipping ? shippingBox : paymentBox).scrollIntoView({ behavior: 'smooth', block: 'center' });
            }).catch(function (error) {
                if (error.status === 422 && error.payload) {
                    showErrors(error.payload.errors);
                }

                GW.toast(error.message, 'error');
            }).then(function () {
                setBusy(false);
            });
        });

        shippingBox.addEventListener('change', function (event) {
            if (event.target.name !== 'shipping') {
                return;
            }

            selected.shipping = event.target.value;
            setBusy(true);

            GW.request('POST', routes.shippingMethods, { shipping_method: selected.shipping }).then(function (response) {
                refreshSummary();
                renderPayment(response && response.data ? response.data.payment_methods : []);
            }).catch(function (error) {
                GW.toast(error.message, 'error');
            }).then(function () {
                setBusy(false);
            });
        });

        paymentBox.addEventListener('change', function (event) {
            if (event.target.name !== 'payment') {
                return;
            }

            selected.payment = event.target.value;
            setBusy(true);

            GW.request('POST', routes.paymentMethods, { payment: { method: selected.payment } }).then(function () {
                placeButton.hidden = false;

                return refreshSummary();
            }).catch(function (error) {
                GW.toast(error.message, 'error');
            }).then(function () {
                setBusy(false);
            });
        });

        placeButton.addEventListener('click', function () {
            placeButton.disabled = true;
            setBusy(true);

            GW.request('POST', routes.orders).then(function (response) {
                var data = (response && response.data) || {};

                window.location.href = data.redirect && data.redirect_url ? data.redirect_url : routes.success;
            }).catch(function (error) {
                var target = error.payload && error.payload.redirect_url;

                if (target) {
                    window.location.href = target;

                    return;
                }

                GW.toast(error.message, 'error');
                placeButton.disabled = false;
                setBusy(false);
            });
        });

        refreshSummary();
    }

    $(function () {
        GW.fetchCart().catch(function () {
            GW.setCartCount(0);
        });

        initAddButtons();
        initCarousels();

        document.querySelectorAll('[data-gw-catalogue]').forEach(initCatalogue);
        document.querySelectorAll('[data-gw-product]').forEach(initProductPage);
        document.querySelectorAll('[data-gw-cart]').forEach(initCartPage);
        document.querySelectorAll('[data-gw-checkout]').forEach(initCheckout);

        document.querySelectorAll('[data-gw-flash]').forEach(function (flash) {
            GW.toast(flash.getAttribute('data-message'), flash.getAttribute('data-type'));
        });
    });
})(window, document, window.jQuery);
