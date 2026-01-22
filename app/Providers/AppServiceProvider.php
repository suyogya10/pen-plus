<?php

namespace App\Providers;

use App\Services\DirectusClient;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(DirectusClient::class, function () {
            return new DirectusClient();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            try {
                $directus = app(DirectusClient::class);
                $response = $directus->getSingleton('globals');
                $globals = $response['data'] ?? [];

                $globals['logo'] = $directus->getFileUrl($globals['logo'] ?? null);
                $globals['favicon'] = $directus->getFileUrl($globals['favicon'] ?? null);
                $globals['seo_image'] = $directus->getFileUrl($globals['seo_image'] ?? null);

                if (isset($globals['social_links']) && is_array($globals['social_links'])) {
                    $globals['social_links'] = collect($globals['social_links'])
                        ->filter(fn ($item) => is_array($item) && !empty($item['url']))
                        ->mapWithKeys(fn ($item) => [$item['platform'] ?? 'social' => $item['url']])
                        ->all();
                }

                $view->with('globals', $globals);
            } catch (\Throwable $exception) {
                $view->with('globals', []);
            }
        });
    }
}
