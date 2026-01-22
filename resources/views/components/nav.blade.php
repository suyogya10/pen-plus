@php
    $logo = $globals['logo'] ?? null;
    $siteName = $globals['site_name'] ?? 'PEN-Plus Nepal';
    $navLinks = [
        ['label' => 'About', 'url' => route('about')],
        ['label' => 'Program', 'url' => route('program')],
        ['label' => 'Conditions', 'url' => route('conditions.index')],
        ['label' => 'News', 'url' => route('news.index')],
        ['label' => 'Blog', 'url' => route('blog.index')],
        ['label' => 'Resources', 'url' => route('resources.index')],
        ['label' => 'Contact', 'url' => route('contact.show')],
    ];
@endphp

<header class="sticky top-0 z-50 border-b border-ink-100/80 bg-white/85 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-10">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            @if ($logo)
                <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10 w-10 rounded-full object-contain">
            @else
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-ink-900 text-white">
                    <span class="text-sm font-semibold">PN</span>
                </div>
            @endif
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-ink-400">Nepal</p>
                <p class="text-lg font-semibold text-ink-900">{{ $siteName }}</p>
            </div>
        </a>

        <nav class="hidden items-center gap-8 text-sm font-medium text-ink-700 lg:flex">
            @foreach ($navLinks as $link)
                <a href="{{ $link['url'] }}" class="hover:text-ink-900">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <button
            type="button"
            data-menu-toggle
            aria-expanded="false"
            class="relative z-10 inline-flex items-center justify-center rounded-full border border-ink-200 p-2 text-ink-600 lg:hidden"
        >
            <span class="sr-only">Open menu</span>
            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h14M3 10h14M3 14h14" />
            </svg>
        </button>
    </div>

    <div data-mobile-menu class="hidden border-t border-ink-100/80 bg-white/95 px-6 py-6 lg:hidden">
        <nav class="grid gap-4 text-base font-medium text-ink-700">
            @foreach ($navLinks as $link)
                <a href="{{ $link['url'] }}" class="hover:text-ink-900">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
