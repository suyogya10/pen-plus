<?php

namespace App\Http\Controllers;

use App\Services\DirectusClient;
use Illuminate\Support\Arr;

class ConditionsController extends Controller
{
    public function index(DirectusClient $directus)
    {
        $conditionsResponse = $directus->getCollection('conditions', [
            'sort' => 'order',
        ]);

        $conditions = Arr::get($conditionsResponse, 'data', []);
        if (empty($conditions)) {
            $conditions = [
                ['title' => 'Diabetes Mellitus: Type I & II', 'slug' => 'diabetes', 'summary' => 'Type I and II diabetes care and insulin access.'],
                ['title' => 'Cardiovascular Disease', 'slug' => 'cvd', 'summary' => 'RHD, CHD, IHD, and hypertension.'],
                ['title' => 'Chronic Respiratory Disease', 'slug' => 'crd', 'summary' => 'Asthma and COPD management.'],
                ['title' => 'Hemoglobinopathies', 'slug' => 'hemoglobinopathies', 'summary' => 'SCD and thalassemia care pathways.'],
                ['title' => 'Cancer', 'slug' => 'cancer', 'summary' => 'Childhood, cervical, and breast cancer referral care.'],
                ['title' => 'Neurodevelopmental', 'slug' => 'neurodevelopmental', 'summary' => 'ID, autism, ADHD, and epilepsy support.'],
            ];
        }

        $conditions = collect($conditions)->map(function ($item) use ($directus) {
            $item['icon_url'] = $directus->getFileUrl($item['icon'] ?? null, ['width' => 120]);
            return $item;
        })->all();

        return view('pages.conditions.index', [
            'conditions' => $conditions,
            'hasError' => $conditionsResponse['error'] ?? false,
            'meta' => [
                'title' => 'Conditions Covered',
                'description' => 'Severe chronic NCDs addressed by PEN-Plus Nepal.',
            ],
        ]);
    }

    public function show(DirectusClient $directus, string $slug)
    {
        $conditionResponse = $directus->getCollection('conditions', [
            'filter' => ['slug' => ['_eq' => $slug]],
            'limit' => 1,
        ]);

        $condition = Arr::get($conditionResponse, 'data.0');

        if (!$condition) {
            abort(404);
        }

        $condition['icon_url'] = $directus->getFileUrl($condition['icon'] ?? null, ['width' => 160]);
        if (!empty($condition['resources']) && is_array($condition['resources'])) {
            $condition['resources'] = collect($condition['resources'])->map(function ($resource) use ($directus) {
                if (is_array($resource)) {
                    $resource['file_url'] = $directus->getFileUrl($resource['file'] ?? null);
                }
                return $resource;
            })->all();
        }

        return view('pages.conditions.show', [
            'condition' => $condition,
            'hasError' => $conditionResponse['error'] ?? false,
            'meta' => [
                'title' => $condition['seo_title'] ?? $condition['title'],
                'description' => $condition['seo_description'] ?? $condition['summary'] ?? null,
            ],
        ]);
    }
}
