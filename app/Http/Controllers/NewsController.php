<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Support\Arr;

class NewsController extends Controller
{
    public function index(DirectusClient $directus)
    {
        $search = request('search');
        $category = request('category');
        $page = (int) request('page', 1);

        $params = [
            'sort' => '-date',
        ];

        if ($search) {
            $params['search'] = $search;
        }

        if ($category) {
            $params['filter'] = ['category' => ['_eq' => $category]];
        }

        $newsPaginator = $directus->paginate('news', $params, 6, $page);
        $newsPaginator->setPath(route('news.index'));

        $items = collect($newsPaginator->items())->map(function ($item) use ($directus) {
            $item['featured_image_url'] = $directus->getFileUrl($item['featured_image'] ?? null, ['width' => 900]);
            return $item;
        })->all();
        $newsPaginator->setCollection(collect($items));

        $categoriesResponse = $directus->getCollection('news_categories', ['sort' => 'name']);
        $categories = Arr::get($categoriesResponse, 'data', []);

        return view('pages.news.index', [
            'items' => $items,
            'paginator' => $newsPaginator,
            'categories' => $categories,
            'activeCategory' => $category,
            'search' => $search,
            'hasError' => ($categoriesResponse['error'] ?? false),
            'meta' => [
                'title' => 'News',
                'description' => 'Latest updates and announcements from PEN-Plus Nepal.',
            ],
        ]);
    }

    public function show(DirectusClient $directus, string $slug)
    {
        $newsResponse = $directus->getCollection('news', [
            'filter' => ['slug' => ['_eq' => $slug]],
            'limit' => 1,
        ]);

        $item = Arr::get($newsResponse, 'data.0');

        if (!$item) {
            abort(404);
        }

        $item['featured_image_url'] = $directus->getFileUrl($item['featured_image'] ?? null, ['width' => 1400]);

        return view('pages.news.show', [
            'item' => $item,
            'hasError' => $newsResponse['error'] ?? false,
            'meta' => [
                'title' => $item['seo_title'] ?? $item['title'],
                'description' => $item['seo_description'] ?? $item['excerpt'] ?? null,
                'image' => $item['featured_image_url'],
            ],
        ]);
    }
}
