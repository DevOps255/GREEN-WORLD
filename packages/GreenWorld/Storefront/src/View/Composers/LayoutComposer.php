<?php

namespace GreenWorld\Storefront\View\Composers;

use Illuminate\View\View;
use Webkul\Category\Repositories\CategoryRepository;

class LayoutComposer
{
    /**
     * Configuration fields exposed to the storefront, grouped by section.
     *
     * @var array<string, array<int, string>>
     */
    protected array $fields = [
        'contact' => ['phone', 'whatsapp', 'email', 'address', 'hours'],
        'social' => ['facebook', 'instagram', 'tiktok'],
        'home' => ['hero_title', 'hero_text', 'about_title', 'about_text'],
    ];

    /**
     * Storefront data computed once per request.
     */
    protected ?array $shared = null;

    /**
     * Create a new composer instance.
     */
    public function __construct(protected CategoryRepository $categoryRepository) {}

    /**
     * Share the storefront data with the master layout.
     */
    public function compose(View $view): void
    {
        $view->with('gw', $this->shared ??= $this->build());
    }

    /**
     * Build the storefront data shared with every view.
     */
    protected function build(): array
    {
        $settings = [];

        foreach ($this->fields as $group => $names) {
            foreach ($names as $name) {
                $settings[$group][$name] = (string) core()->getConfigData("greenworld.boutique.{$group}.{$name}");
            }
        }

        return [
            'categories' => $this->categories(),
            'settings' => $settings,
        ];
    }

    /**
     * Get the visible top-level categories of the current channel.
     */
    protected function categories(): array
    {
        $tree = $this->categoryRepository->getVisibleCategoryTree(core()->getCurrentChannel()->root_category_id);

        return collect($tree)
            ->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'url' => route('shop.product_or_category.index', $category->slug),
                'logo' => $category->logo_url,
            ])
            ->values()
            ->all();
    }
}
