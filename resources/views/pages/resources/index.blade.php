@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Resources"
                title="Publications, toolkits, and guidance"
                subtitle="Downloadable resources curated for clinicians, partners, and communities."
            />
            @if ($hasError)
                <div class="mt-8">
                    @include('partials.fallback')
                </div>
            @endif
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('resources.index') }}" class="rounded-full border border-ink-200 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] {{ $activeType ? 'text-ink-600' : 'bg-ink-900 text-white' }}">All</a>
                @foreach ($types as $type)
                    <a href="{{ route('resources.index', ['type' => $type]) }}" class="rounded-full border border-ink-200 px-4 py-2 text-xs font-semibold uppercase tracking-[0.2em] {{ $activeType === $type ? 'bg-ink-900 text-white' : 'text-ink-600' }}">
                        {{ $type }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-padding bg-ink-50">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($resources as $resource)
                    <div class="rounded-3xl border border-ink-100 bg-white p-6">
                        <p class="text-xs uppercase tracking-[0.25em] text-ink-400">{{ $resource['type'] ?? 'Resource' }}</p>
                        <h3 class="mt-3 text-xl font-semibold text-ink-900">{{ $resource['title'] ?? '' }}</h3>
                        <p class="mt-3 text-sm text-ink-600">{{ $resource['description'] ?? '' }}</p>
                        @if (!empty($resource['file_url']))
                            <a href="{{ $resource['file_url'] }}" class="mt-4 inline-flex text-sm font-semibold text-ink-900 underline">Download</a>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full text-ink-500">Resources will appear here once published.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
