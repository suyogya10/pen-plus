@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-4xl px-6 lg:px-10">
            <p class="section-kicker">Blog</p>
            <h1 class="mt-3 text-4xl font-semibold text-ink-900">{{ $post['title'] ?? '' }}</h1>
            <div class="mt-4 flex flex-wrap gap-4 text-sm text-ink-500">
                <span>{{ $post['date'] ?? '' }}</span>
                <span>{{ $post['author'] ?? 'PEN-Plus Team' }}</span>
            </div>
            @if ($hasError)
                <div class="mt-6">
                    @include('partials.fallback')
                </div>
            @endif
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-4xl px-6 lg:px-10">
            @if (!empty($post['featured_image_url']))
                <img src="{{ $post['featured_image_url'] }}" alt="" class="mb-8 h-80 w-full rounded-3xl object-cover">
            @endif
            <div class="rich-text">
                {!! \App\Support\HtmlSanitizer::clean($post['content'] ?? '') !!}
            </div>
        </div>
    </section>
@endsection
