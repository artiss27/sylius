<?php
namespace App\Search;

use Meilisearch\Client;
use Sylius\Component\Channel\Repository\ChannelRepositoryInterface;
use Sylius\Component\Core\Model\ProductInterface;
use Sylius\Component\Core\Model\ChannelInterface;

final class ProductIndexer
{
    public function __construct(
        private readonly Client $client,
        private readonly ChannelRepositoryInterface $channels,
        private readonly string $indexName,
    ) {}

    public function ensureIndex(): void
    {
        // createIndex идемпотентен: упадёт, если есть — игнорируем
        try { $this->client->createIndex($this->indexName, ['primaryKey' => 'id']); } catch (\Throwable) {}
        $this->client->index($this->indexName)->updateSettings([
            'filterableAttributes' => ['taxons', 'in_stock', 'channel'],
            'sortableAttributes'   => ['price', 'created_at', 'name'],
            'searchableAttributes' => ['name', 'code', 'sku'],
        ]);
    }

    public function indexProduct(ProductInterface $product, string $channelCode): void
    {
        $index = $this->client->index($this->indexName);
        $docs = [];

        /** @var ChannelInterface|null $channel */
        $channel = $this->channels->findOneByCode($channelCode);
        if ($channel === null) {
            throw new \InvalidArgumentException("Channel '$channelCode' not found");
        }

        foreach ($product->getVariants() as $variant) {
            $pricing = $variant->getChannelPricingForChannel($channel);
            $price   = $pricing?->getPrice();
            $inStock = $variant->isTracked() ? $variant->getOnHand() > 0 : true;

            $docs[] = [
                'id'          => sprintf('%d-%d', $product->getId(), $variant->getId()),
                'product_id'  => (int) $product->getId(),
                'variant_id'  => (int) $variant->getId(),
                'code'        => $product->getCode(),
                'sku'         => $variant->getCode(),
                'name'        => $product->getName(),
                'slug'        => $product->getSlug(),
                'price'       => $price,
                'in_stock'    => $inStock,
                'taxons'      => array_map(fn($t) => $t->getCode(), $product->getTaxons()->toArray()),
                'channel'     => $channelCode,
                'created_at'  => $product->getCreatedAt()?->format('c'),
            ];
        }

        if ($docs) {
            $index->addDocuments($docs);
        }
    }
}
