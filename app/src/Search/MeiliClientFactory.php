<?php
namespace App\Search;

use Meilisearch\Client;

final class MeiliClientFactory
{
    public function __construct(
        private readonly string $host,
        private readonly ?string $key = null,
    ) {}

    public function create(): Client
    {
        return new Client($this->host, $this->key);
    }
}
