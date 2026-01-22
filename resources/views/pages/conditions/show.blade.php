@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <div class="flex flex-wrap items-center gap-6">
                <div class="flex h-16 w-16 items-center justify-center rounded-3xl bg-teal-50">
                    @if (!empty($condition['icon_url']))
                        <img src="{{ $condition['icon_url'] }}" alt="" class="h-10 w-10">
                    @else
                        <span class="text-lg font-semibold text-teal-600">{{ strtoupper(substr($condition['title'] ?? 'C', 0, 2)) }}</span>
                    @endif
                </div>
                <div>
                    <p class="section-kicker">Condition</p>
                    <h1 class="text-4xl font-semibold text-ink-900">{{ $condition['title'] ?? '' }}</h1>
                </div>
            </div>

            @if ($hasError)
                <div class="mt-8">
                    @include('partials.fallback')
                </div>
            @endif

            @if (!empty($condition['summary']))
                <p class="mt-6 text-lg text-ink-600">{{ $condition['summary'] }}</p>
            @endif
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <div class="rich-text">
                {!! \App\Support\HtmlSanitizer::clean($condition['content'] ?? '<p>Detailed information will appear here once published.</p>') !!}
            </div>

            @if (!empty($condition['resources']) && is_array($condition['resources']))
                <div class="mt-12 rounded-3xl border border-ink-100 bg-ink-50 p-6">
                    <h2 class="text-2xl font-semibold text-ink-900">Resources</h2>
                    <ul class="mt-4 space-y-2 text-sm text-ink-600">
                        @foreach ($condition['resources'] as $resource)
                            <li>
                                <a href="{{ $resource['file_url'] ?? '#' }}" class="underline">{{ $resource['title'] ?? 'Resource' }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </section>
@endsection
