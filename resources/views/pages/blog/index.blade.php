@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <x-section-heading
                kicker="Blog"
                title="Stories from the field"
                subtitle="Insights, human stories, and program updates."
            />
            <form class="mt-8 flex flex-wrap gap-4" method="GET" action="{{ route('blog.index') }}">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Search blog"
                    class="w-full rounded-full border border-ink-200 px-4 py-2 text-sm sm:w-72"
                >
                <button class="rounded-full bg-ink-900 px-5 py-2 text-xs font-semibold uppercase tracking-[0.2em] text-white">Search</button>
            </form>
        </div>
    </section>

    <section class="section-padding bg-ink-50">
        <div class="mx-auto max-w-6xl px-6 lg:px-10">
            <div class="grid gap-6 lg:grid-cols-3">
                @forelse ($items as $item)
                    <article class="rounded-3xl border border-ink-100 bg-white overflow-hidden">
                        <a href="{{ route('blog.show', $item['slug']) }}">
                            @if (!empty($item['featured_image_url']))
                                <img src="{{ $item['featured_image_url'] }}" alt="" class="h-44 w-full object-cover">
                            @endif
                        </a>
                        <div class="p-6">
                            <p class="text-xs uppercase tracking-[0.25em] text-ink-400">{{ $item['author'] ?? 'PEN-Plus' }}</p>
                            <h3 class="mt-3 text-xl font-semibold text-ink-900">
                                <a href="{{ route('blog.show', $item['slug']) }}">{{ $item['title'] ?? '' }}</a>
                            </h3>
                            <p class="mt-3 text-sm text-ink-600">{{ $item['excerpt'] ?? '' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-ink-500">No blog posts found.</div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $paginator->links() }}
            </div>
        </div>
    </section>
@endsection
