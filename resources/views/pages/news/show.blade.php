@extends('layouts.app')

@section('content')
    <section class="section-padding hero-grid">
        <div class="mx-auto max-w-4xl px-6 lg:px-10">
            <p class="section-kicker">News</p>
            <h1 class="mt-3 text-4xl font-semibold text-ink-900">{{ $item['title'] ?? '' }}</h1>
            <p class="mt-4 text-sm text-ink-500">{{ $item['date'] ?? '' }}</p>
            @if ($hasError)
                <div class="mt-6">
                    @include('partials.fallback')
                </div>
            @endif
        </div>
    </section>

    <section class="section-padding">
        <div class="mx-auto max-w-4xl px-6 lg:px-10">
            @if (!empty($item['featured_image_url']))
                <img src="{{ $item['featured_image_url'] }}" alt="" class="mb-8 h-80 w-full rounded-3xl object-cover">
            @endif
            <div class="rich-text">
                {!! \App\Support\HtmlSanitizer::clean($item['content'] ?? '') !!}
            </div>
            <div class="mt-10 flex gap-4 text-sm">
                <span class="text-ink-500">Share:</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noreferrer" class="underline">Facebook</a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}" target="_blank" rel="noreferrer" class="underline">X</a>
                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}" target="_blank" rel="noreferrer" class="underline">LinkedIn</a>
            </div>
        </div>
    </section>
@endsection
