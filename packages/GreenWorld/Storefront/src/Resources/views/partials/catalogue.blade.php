<section class="section gw-catalogue" data-gw-catalogue data-limit="{{ $limit ?? 12 }}" data-query="{{ json_encode((object) ($query ?? [])) }}">
    <div class="container">
        <div class="gw-toolbar">
            <p><strong data-gw-total>…</strong> produit(s)</p>
            <select data-gw-sort aria-label="Trier les produits" class="gw-select">
                <option value="created_at-desc">Nouveautés</option>
                <option value="price-asc">Prix croissant</option>
                <option value="price-desc">Prix décroissant</option>
                <option value="name-asc">Nom : A à Z</option>
                <option value="name-desc">Nom : Z à A</option>
            </select>
        </div>

        <div class="row gw-grid" data-gw-grid>
            <div class="col-12"><div class="gw-empty"><p>Chargement des produits…</p></div></div>
        </div>

        <div class="gw-pager" data-gw-pager></div>

        <noscript>
            <p class="gw-alert">Cette page a besoin de JavaScript pour afficher les produits.</p>
        </noscript>
    </div>
</section>
