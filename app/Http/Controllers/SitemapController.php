<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(DirectusClient $directus): Response
    {
        $staticPages = [
            route('home'),
            route('about'),
            route('program'),
            route('conditions.index'),
            route('news.index'),
            route('blog.index'),
            route('resources.index'),
            route('contact.show'),
        ];

        $newsResponse = $directus->getCollection('news', [
            'fields' => ['slug', 'date'],
            'limit' => 200,
        ]);
        $blogResponse = $directus->getCollection('blog_posts', [
            'fields' => ['slug', 'date'],
            'limit' => 200,
        ]);
        $conditionsResponse = $directus->getCollection('conditions', [
            'fields' => ['slug'],
            'limit' => 200,
        ]);

        $urls = collect($staticPages)
            ->merge(collect($newsResponse['data'] ?? [])->map(fn ($item) => route('news.show', $item['slug'])))
            ->merge(collect($blogResponse['data'] ?? [])->map(fn ($item) => route('blog.show', $item['slug'])))
            ->merge(collect($conditionsResponse['data'] ?? [])->map(fn ($item) => route('conditions.show', $item['slug'])))
            ->unique()
            ->values();

        $xml = view('pages.sitemap', [
            'urls' => $urls,
        ]);

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }
}
