@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Conditions"
                title="Severe chronic NCDs covered by PEN-Plus"
                subtitle="Comprehensive coverage across diabetes, cardiovascular, respiratory, hemoglobinopathies, cancer, and neurodevelopmental conditions."
            />
            @if ($hasError)
                <div class="mt-8">
                    @include('partials.fallback')
                </div>
            @endif
        </div>
    </section>

    <section class="section-padding bg-ink-50">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($conditions as $condition)
                    <a href="{{ !empty($condition['slug']) ? route('conditions.show', $condition['slug']) : route('conditions.index') }}" class="rounded-3xl border border-ink-100 bg-white p-6 transition hover:-translate-y-1 hover:shadow-xl">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50">
                            @if (!empty($condition['icon_url']))
                                <img src="{{ $condition['icon_url'] }}" alt="" class="h-7 w-7">
                            @else
                                <span class="text-sm font-semibold text-teal-600">{{ strtoupper(substr($condition['title'] ?? 'C', 0, 2)) }}</span>
                            @endif
                        </div>
                        <h3 class="mt-4 text-xl font-semibold text-ink-900">{{ $condition['title'] ?? '' }}</h3>
                        <p class="mt-2 text-sm text-ink-600">{{ $condition['summary'] ?? '' }}</p>
                        @if (!empty($condition['resources']))
                            <p class="mt-4 text-xs uppercase tracking-[0.2em] text-ink-400">Resources available</p>
                        @endif
                    </a>
                @empty
                    <div class="col-span-full text-ink-500">Conditions will appear here once published.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
