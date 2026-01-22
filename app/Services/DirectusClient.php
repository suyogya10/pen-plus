<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DirectusClient
{
    protected string $baseUrl;
    protected ?string $token;
    protected int $cacheTtl;
    protected int $errorCacheTtl;

    public function __construct()
    {
        $this->baseUrl = rtrim(config('directus.url'), '/');
        $this->token = config('directus.token');
        $this->cacheTtl = (int) config('directus.cache_ttl', 300);
        $this->errorCacheTtl = (int) config('directus.error_cache_ttl', 30);
    }

    public function getCollection(string $collection, array $params = [], ?int $ttl = null): array
    {
        $cacheKey = $this->cacheKey('collection', $collection, $params);

        return $this->remember($cacheKey, $ttl, function () use ($collection, $params) {
            $params = $this->appendMeta($params);
            $response = $this->request("/items/{$collection}", $params);

            if (!$response || !isset($response['data'])) {
                return $this->errorPayload('Unable to fetch collection.');
            }

            return [
                'data' => $response['data'],
                'meta' => $response['meta'] ?? [],
                'error' => false,
            ];
        });
    }

    public function getSingleton(string $collection, array $params = [], ?int $ttl = null): array
    {
        $cacheKey = $this->cacheKey('singleton', $collection, $params);

        return $this->remember($cacheKey, $ttl, function () use ($collection, $params) {
            $response = $this->request("/items/{$collection}", $params);

            if (!$response || !isset($response['data'])) {
                return $this->errorPayload('Unable to fetch singleton.');
            }

            return [
                'data' => $response['data'],
                'meta' => $response['meta'] ?? [],
                'error' => false,
            ];
        });
    }

    public function getItem(string $collection, string|int $id, array $params = [], ?int $ttl = null): array
    {
        $cacheKey = $this->cacheKey('item', $collection, $params + ['id' => $id]);

        return $this->remember($cacheKey, $ttl, function () use ($collection, $id, $params) {
            $response = $this->request("/items/{$collection}/{$id}", $params);

            if (!$response || !isset($response['data'])) {
                return $this->errorPayload('Unable to fetch item.');
            }

            return [
                'data' => $response['data'],
                'meta' => $response['meta'] ?? [],
                'error' => false,
            ];
        });
    }

    public function paginate(string $collection, array $params = [], int $perPage = 9, int $page = 1): LengthAwarePaginator
    {
        $params = array_merge($params, [
            'limit' => $perPage,
            'page' => $page,
        ]);

        $response = $this->getCollection($collection, $params);
        $items = $response['data'] ?? [];
        $total = Arr::get($response, 'meta.total_count', count($items));

        return new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
    }

    public function getFileUrl(array|string|null $file, array $transform = []): ?string
    {
        if (!$file) {
            return null;
        }

        $fileId = is_array($file) ? ($file['id'] ?? null) : $file;

        if (!$fileId) {
            return null;
        }

        $query = $transform ? ('?' . http_build_query($transform)) : '';
        return $this->baseUrl . '/assets/' . $fileId . $query;
    }

    protected function request(string $endpoint, array $query = []): ?array
    {
        try {
            $client = Http::acceptJson()->timeout(8);

            if ($this->token) {
                $client = $client->withToken($this->token);
            }

            $response = $client->get($this->baseUrl . $endpoint, $query);

            if ($response->failed()) {
                Log::warning('Directus request failed', [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                ]);

                return null;
            }

            return $response->json();
        } catch (\Throwable $exception) {
            Log::warning('Directus request error', [
                'endpoint' => $endpoint,
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    protected function remember(string $key, ?int $ttl, callable $callback): array
    {
        $ttl = $ttl ?? $this->cacheTtl;
        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        $result = $callback();
        $cacheFor = !empty($result['error']) ? $this->errorCacheTtl : $ttl;

        Cache::put($key, $result, $cacheFor);

        return $result;
    }

    protected function cacheKey(string $prefix, string $collection, array $params): string
    {
        return 'directus:' . $prefix . ':' . $collection . ':' . md5(json_encode($params));
    }

    protected function errorPayload(string $message): array
    {
        return [
            'data' => [],
            'meta' => [],
            'error' => true,
            'message' => $message,
        ];
    }

    protected function appendMeta(array $params): array
    {
        if (isset($params['limit']) || isset($params['page'])) {
            $params['meta'] = $params['meta'] ?? 'total_count';
        }

        return $params;
    }

    
}
