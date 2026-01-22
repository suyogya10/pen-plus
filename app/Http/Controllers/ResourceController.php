<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Support\Arr;

class ResourceController extends Controller
{
    public function index(DirectusClient $directus)
    {
        $type = request('type');

        $params = [
            'sort' => 'order',
        ];

        if ($type) {
            $params['filter'] = ['type' => ['_eq' => $type]];
        }

        $resourcesResponse = $directus->getCollection('resources', $params);
        $resources = Arr::get($resourcesResponse, 'data', []);

        $resources = collect($resources)->map(function ($item) use ($directus) {
            $item['file_url'] = $directus->getFileUrl($item['file'] ?? null);
            return $item;
        })->all();

        $types = collect($resources)->pluck('type')->filter()->unique()->values();

        return view('pages.resources.index', [
            'resources' => $resources,
            'types' => $types,
            'activeType' => $type,
            'hasError' => $resourcesResponse['error'] ?? false,
            'meta' => [
                'title' => 'Resources & Publications',
                'description' => 'Downloadable guidelines, reports, and toolkits.',
            ],
        ]);
    }
}
