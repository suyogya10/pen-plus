<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Support\Arr;

class HomeController extends Controller
{
    public function index(DirectusClient $directus)
    {
        $heroResponse = $directus->getSingleton('home');
        $hero = Arr::get($heroResponse, 'data', []);

        $conditionsResponse = $directus->getCollection('conditions', [
            'sort' => 'order',
            'limit' => 8,
        ]);
        $conditions = Arr::get($conditionsResponse, 'data', []);

        $statsResponse = $directus->getCollection('impact_stats', [
            'sort' => 'order',
        ]);
        $stats = Arr::get($statsResponse, 'data', []);

        $newsResponse = $directus->getCollection('news', [
            'sort' => '-date',
            'limit' => 3,
        ]);
        $news = Arr::get($newsResponse, 'data', []);

        $blogResponse = $directus->getCollection('blog_posts', [
            'sort' => '-date',
            'limit' => 3,
        ]);
        $blogPosts = Arr::get($blogResponse, 'data', []);

        $sitesResponse = $directus->getCollection('sites', [
            'sort' => 'order',
            'limit' => 8,
        ]);
        $sites = Arr::get($sitesResponse, 'data', []);

        $partnersResponse = $directus->getCollection('partners', [
            'sort' => 'order',
        ]);
        $partners = Arr::get($partnersResponse, 'data', []);

        $solutionResponse = $directus->getSingleton('home_solution');
        $solution = Arr::get($solutionResponse, 'data', []);

        $heroImage = $directus->getFileUrl($hero['hero_image'] ?? null, ['width' => 1200]);
        $sitesMapImage = $directus->getFileUrl($hero['sites_image'] ?? null, ['width' => 800]);

        if (empty($conditions)) {
            $conditions = [
                ['title' => 'Type 1 Diabetes', 'slug' => 'type-1-diabetes', 'summary' => 'Insulin access and monitoring.'],
                ['title' => 'Rheumatic Heart Disease', 'slug' => 'rhd', 'summary' => 'Prevention, diagnosis, and referral.'],
                ['title' => 'Congenital Heart Disease', 'slug' => 'chd', 'summary' => 'Early screening and care pathways.'],
                ['title' => 'Sickle Cell Disease', 'slug' => 'scd', 'summary' => 'Lifelong monitoring and support.'],
                ['title' => 'Hypertension', 'slug' => 'hypertension', 'summary' => 'Screening and chronic management.'],
                ['title' => 'Asthma', 'slug' => 'asthma', 'summary' => 'Diagnosis and long-term control.'],
                ['title' => 'Thalassemia', 'slug' => 'thalassemia', 'summary' => 'Transfusion support and follow-up.'],
                ['title' => 'Childhood Cancer', 'slug' => 'childhood-cancer', 'summary' => 'Early detection and referral.'],
            ];
        }

        $conditions = collect($conditions)->map(function ($item) use ($directus) {
            $item['icon_url'] = $directus->getFileUrl($item['icon'] ?? null, ['width' => 120]);
            return $item;
        })->all();

        $news = collect($news)->map(function ($item) use ($directus) {
            $item['featured_image_url'] = $directus->getFileUrl($item['featured_image'] ?? null, ['width' => 800]);
            return $item;
        })->all();

        $blogPosts = collect($blogPosts)->map(function ($item) use ($directus) {
            $item['featured_image_url'] = $directus->getFileUrl($item['featured_image'] ?? null, ['width' => 800]);
            return $item;
        })->all();

        $sites = collect($sites)->all();

        $partners = collect($partners)->map(function ($item) use ($directus) {
            $item['logo_url'] = $directus->getFileUrl($item['logo'] ?? null, ['width' => 240]);
            return $item;
        })->all();

        $hasError = ($heroResponse['error'] ?? false)
            || ($conditionsResponse['error'] ?? false)
            || ($statsResponse['error'] ?? false)
            || ($newsResponse['error'] ?? false)
            || ($blogResponse['error'] ?? false)
            || ($sitesResponse['error'] ?? false)
            || ($partnersResponse['error'] ?? false);

        return view('pages.home', [
            'hero' => $hero,
            'heroImage' => $heroImage,
            'conditions' => $conditions,
            'stats' => $stats,
            'news' => $news,
            'blogPosts' => $blogPosts,
            'sites' => $sites,
            'sitesMapImage' => $sitesMapImage,
            'partners' => $partners,
            'solution' => $solution,
            'hasError' => $hasError,
            'meta' => [
                'title' => $hero['seo_title'] ?? 'PEN-Plus Nepal',
                'description' => $hero['seo_description'] ?? null,
                'image' => $heroImage,
            ],
        ]);
    }
}
