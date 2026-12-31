<?php

namespace GreenWorld\Storefront\Services;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\Str;
use Webkul\Attribute\Models\AttributeFamily;
use Webkul\Category\Models\CategoryTranslation;
use Webkul\Category\Repositories\CategoryRepository;
use Webkul\Core\Models\Channel;
use Webkul\Inventory\Models\InventorySource;
use Webkul\Product\Repositories\ProductRepository;

class CatalogueImporter
{
    /**
     * Create a new importer instance.
     */
    public function __construct(
        protected CategoryRepository $categoryRepository,
        protected ProductRepository $productRepository,
    ) {}

    /**
     * Import the categories and products of a catalogue file.
     *
     * Existing categories and products are left untouched so that changes made
     * from the admin panel are never overwritten.
     *
     * @return array{categories: int, products: int, inactive: int}
     */
    public function import(Channel $channel, string $path): array
    {
        $catalogue = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        $locale = $channel->default_locale->code;
        $result = ['categories' => 0, 'products' => 0, 'inactive' => 0];
        $categoryIds = [];

        foreach ($catalogue['categories'] ?? [] as $data) {
            [$categoryIds[$data['slug']], $created] = $this->category($channel, $data);

            $result['categories'] += (int) $created;
        }

        foreach ($catalogue['products'] ?? [] as $data) {
            if ($this->productRepository->findOneByField('sku', $data['sku'])) {
                continue;
            }

            $active = $this->product($channel, $locale, $data, $categoryIds[$data['category']] ?? null);

            $result['products']++;
            $result['inactive'] += $active ? 0 : 1;
        }

        return $result;
    }

    /**
     * Find or create a category and tell whether it was created.
     *
     * @return array{0: int, 1: bool}
     */
    protected function category(Channel $channel, array $data): array
    {
        $existing = CategoryTranslation::where('slug', $data['slug'])->first();

        if ($existing) {
            return [$existing->category_id, false];
        }

        Event::dispatch('catalog.category.create.before');

        $category = $this->categoryRepository->create([
            'locale' => 'all',
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? '',
            'position' => $data['position'] ?? 1,
            'status' => 1,
            'display_mode' => 'products_and_description',
            'parent_id' => $channel->root_category_id,
        ]);

        Event::dispatch('catalog.category.create.after', $category);

        return [$category->id, true];
    }

    /**
     * Create a simple product and tell whether it is visible in the shop.
     */
    protected function product(Channel $channel, string $locale, array $data, ?int $categoryId): bool
    {
        $family = AttributeFamily::where('code', 'default')->first() ?? AttributeFamily::first();
        $source = InventorySource::first();
        $price = (float) ($data['price'] ?? 0);
        $active = $price > 0;

        Event::dispatch('catalog.product.create.before');

        $product = $this->productRepository->create([
            'type' => 'simple',
            'attribute_family_id' => $family->id,
            'sku' => $data['sku'],
        ]);

        Event::dispatch('catalog.product.create.after', $product);

        Event::dispatch('catalog.product.update.before', $product->id);

        $product = $this->productRepository->update([
            'locale' => $locale,
            'channel' => $channel->code,
            'sku' => $data['sku'],
            'name' => $data['name'],
            'url_key' => Str::slug($data['name']),
            'short_description' => $data['short_description'] ?? '',
            'description' => $data['description'] ?? '',
            'meta_title' => $data['name'],
            'meta_description' => $data['short_description'] ?? '',
            'meta_keywords' => '',
            'price' => $price ?: null,
            'weight' => $data['weight'] ?? 0.2,
            'status' => $active ? 1 : 0,
            'visible_individually' => 1,
            'guest_checkout' => 1,
            'new' => 0,
            'featured' => 0,
            'channels' => [$channel->id],
            'categories' => $categoryId ? [$categoryId] : [],
            'inventories' => $source ? [$source->id => (int) ($data['quantity'] ?? 0)] : [],
        ], $product->id);

        Event::dispatch('catalog.product.update.after', $product);

        return $active;
    }
}
