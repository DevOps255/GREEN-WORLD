<?php

namespace GreenWorld\Storefront\Console\Commands;

use GreenWorld\Storefront\Services\CatalogueImporter;
use GreenWorld\Storefront\Services\PageInstaller;
use GreenWorld\Storefront\Services\StoreConfigurator;
use Illuminate\Console\Command;
use Webkul\Core\Repositories\ChannelRepository;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'greenworld:install
        {--catalogue= : Chemin d\'un fichier JSON de catalogue personnalisé}
        {--no-catalogue : Ne pas importer le catalogue}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Configure la boutique Green World : thème, paiement, livraison, page À propos et catalogue.';

    /**
     * Create a new command instance.
     */
    public function __construct(
        protected ChannelRepository $channelRepository,
        protected StoreConfigurator $configurator,
        protected PageInstaller $pageInstaller,
        protected CatalogueImporter $catalogueImporter,
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $channel = $this->channelRepository->first();

        if (! $channel) {
            $this->components->error('Aucune boutique trouvée. Lancez d’abord : php artisan bagisto:install');

            return self::FAILURE;
        }

        $this->components->task('Activation du thème Green World et réglages de la boutique', function () use ($channel) {
            $this->configurator->apply($channel);
        });

        $this->components->task('Création de la page « À propos »', function () use ($channel) {
            $this->pageInstaller->install($channel);
        });

        if (! $this->option('no-catalogue')) {
            $path = $this->option('catalogue') ?: dirname(__DIR__, 2).'/Data/catalogue.json';

            $this->components->task('Import du catalogue', function () use ($channel, $path, &$result) {
                $result = $this->catalogueImporter->import($channel, $path);
            });

            $this->newLine();
            $this->line(sprintf(
                '  %d catégorie(s) et %d produit(s) créés, dont %d à activer (prix à renseigner).',
                $result['categories'],
                $result['products'],
                $result['inactive'],
            ));
        }

        $this->callSilently('optimize:clear');

        $this->newLine();
        $this->components->info('Boutique prête. Administration : '.rtrim((string) config('app.url'), '/').'/admin');

        return self::SUCCESS;
    }
}
