<?php
declare(strict_types=1);

namespace App\Controller;

use Meilisearch\Client;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

final class SearchController
{
    public function __construct(
        private readonly Client $meili,
        private readonly string $indexName = 'products', // переопределим через DI, если нужно
    ) {}

    #[Route('/api/search', name: 'api_search', methods: ['GET'])]
    public function __invoke(Request $request): JsonResponse
    {
        $q       = (string) $request->query->get('q', '');
        $limit   = max(1, min(50, (int) $request->query->get('limit', 10)));
        $offset  = max(0, (int) $request->query->get('offset', 0));
        $filters = (string) $request->query->get('filters', ''); // например: 'channel = "FASHION_WEB" AND in_stock = true'
        $sort    = (array)  $request->query->all('sort');        // например: sort[]=price:asc

        if ($q === '' && $filters === '') {
            return new JsonResponse(['error' => 'q or filters required'], 400);
        }

        $index = $this->meili->index($this->indexName);

        $params = [
            'limit'   => $limit,
            'offset'  => $offset,
            'filter'  => $filters !== '' ? $filters : null,
            'sort'    => $sort ?: null,
            'attributesToHighlight' => ['name'],
        ];

        $res = $index->search($q, array_filter($params, fn($v) => $v !== null));

        return new JsonResponse([
            'query'  => $q,
            'limit'  => $limit,
            'offset' => $offset,
            'hits'   => $res->getHits(),
            'total'  => $res->getEstimatedTotalHits(),
        ]);
    }
}
