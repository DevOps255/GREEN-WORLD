<?php

namespace GreenWorld\Storefront\Services;

use Webkul\CMS\Models\PageTranslation;
use Webkul\CMS\Repositories\PageRepository;
use Webkul\Core\Models\Channel;

class PageInstaller
{
    /**
     * Create a new installer instance.
     */
    public function __construct(protected PageRepository $pageRepository) {}

    /**
     * Create the "À propos" page when it does not exist yet.
     */
    public function install(Channel $channel): bool
    {
        if (PageTranslation::where('url_key', 'a-propos')->exists()) {
            return false;
        }

        $this->pageRepository->create([
            'channels' => [$channel->id],
            'page_title' => 'À propos',
            'url_key' => 'a-propos',
            'html_content' => $this->content(),
            'meta_title' => 'À propos',
            'meta_description' => 'Qui sommes-nous ? Un revendeur indépendant de produits Green World.',
            'meta_keywords' => 'Green World, revendeur, thés, vitamines, soins',
        ]);

        return true;
    }

    /**
     * Get the default page content.
     */
    protected function content(): string
    {
        return <<<'HTML'
<h3>Qui sommes-nous ?</h3>
<p>Nous revendons des produits de la marque Green World : thés et boissons, vitamines, soins et hygiène du quotidien.</p>
<p>Notre idée est simple : vous proposer des produits que vous connaissez déjà, avec des informations claires et une réponse rapide à vos questions.</p>
<p>Nous ne sommes pas le fabricant. Nous achetons les produits et nous vous les revendons. Pour la composition et le mode d’emploi d’un produit, reportez-vous à son emballage. Si vous suivez un traitement ou si vous avez un doute, demandez conseil à un médecin ou à un pharmacien avant de commencer.</p>
<h3>Comment commander</h3>
<ol>
<li><strong>Choisissez</strong> : parcourez les catégories et ajoutez vos produits au panier.</li>
<li><strong>Validez</strong> : indiquez votre adresse, choisissez la livraison et le moyen de paiement.</li>
<li><strong>Recevez</strong> : nous vous contactons pour convenir du retrait ou de la livraison.</li>
</ol>
HTML;
    }
}
