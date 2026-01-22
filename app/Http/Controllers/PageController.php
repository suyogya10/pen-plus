<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Support\Arr;

class PageController extends Controller
{
    public function about(DirectusClient $directus)
    {
        $pageResponse = $directus->getCollection('pages', [
            'filter' => ['slug' => ['_eq' => 'about']],
            'limit' => 1,
        ]);
        $page = Arr::get($pageResponse, 'data.0', []);

        $timelineResponse = $directus->getCollection('timeline', [
            'sort' => 'year',
        ]);
        $timeline = Arr::get($timelineResponse, 'data', []);

        $teamResponse = $directus->getCollection('team', [
            'sort' => 'order',
        ]);
        $team = Arr::get($teamResponse, 'data', []);

        $team = collect($team)->map(function ($item) use ($directus) {
            $item['photo_url'] = $directus->getFileUrl($item['photo'] ?? null, ['width' => 400]);
            return $item;
        })->all();

        return view('pages.about', [
            'page' => $page,
            'timeline' => $timeline,
            'team' => $team,
            'hasError' => ($pageResponse['error'] ?? false) || ($timelineResponse['error'] ?? false),
            'meta' => [
                'title' => $page['seo_title'] ?? 'About PEN-Plus Nepal',
                'description' => $page['seo_description'] ?? null,
            ],
        ]);
    }

    public function program(DirectusClient $directus)
    {
        $pageResponse = $directus->getCollection('pages', [
            'filter' => ['slug' => ['_eq' => 'program']],
            'limit' => 1,
        ]);
        $page = Arr::get($pageResponse, 'data.0', []);

        $sectionsResponse = $directus->getCollection('page_sections', [
            'filter' => ['page' => ['_eq' => 'program']],
            'sort' => 'order',
        ]);
        $sections = Arr::get($sectionsResponse, 'data', []);

        return view('pages.program', [
            'page' => $page,
            'sections' => $sections,
            'hasError' => ($pageResponse['error'] ?? false) || ($sectionsResponse['error'] ?? false),
            'meta' => [
                'title' => $page['seo_title'] ?? 'PEN-Plus Program Model',
                'description' => $page['seo_description'] ?? null,
            ],
        ]);
    }
}
