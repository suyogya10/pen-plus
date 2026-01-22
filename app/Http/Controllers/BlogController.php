<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Support\Arr;

class BlogController extends Controller
{
    public function index(DirectusClient $directus)
    {
        $search = request('search');
        $page = (int) request('page', 1);

        $params = [
            'sort' => '-date',
        ];

        if ($search) {
            $params['search'] = $search;
        }

        $blogPaginator = $directus->paginate('blog_posts', $params, 6, $page);
        $blogPaginator->setPath(route('blog.index'));

        $items = collect($blogPaginator->items())->map(function ($item) use ($directus) {
            $item['featured_image_url'] = $directus->getFileUrl($item['featured_image'] ?? null, ['width' => 900]);
            return $item;
        })->all();
        $blogPaginator->setCollection(collect($items));

        return view('pages.blog.index', [
            'items' => $items,
            'paginator' => $blogPaginator,
            'search' => $search,
            'meta' => [
                'title' => 'Blog',
                'description' => 'Stories and insights from PEN-Plus Nepal.',
            ],
        ]);
    }

    public function show(DirectusClient $directus, string $slug)
    {
        $postResponse = $directus->getCollection('blog_posts', [
            'filter' => ['slug' => ['_eq' => $slug]],
            'limit' => 1,
        ]);

        $post = Arr::get($postResponse, 'data.0');

        if (!$post) {
            abort(404);
        }

        $post['featured_image_url'] = $directus->getFileUrl($post['featured_image'] ?? null, ['width' => 1400]);

        return view('pages.blog.show', [
            'post' => $post,
            'hasError' => $postResponse['error'] ?? false,
            'meta' => [
                'title' => $post['seo_title'] ?? $post['title'],
                'description' => $post['seo_description'] ?? $post['excerpt'] ?? null,
                'image' => $post['featured_image_url'],
            ],
        ]);
    }
}
