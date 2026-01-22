@php
    $social = $globals['social_links'] ?? [];
    $footerText = $globals['footer_text'] ?? 'Supporting equitable NCD care through PEN-Plus Nepal.';
@endphp

<footer class="border-t border-ink-100 bg-ink-900 text-white">
    <div class="mx-auto max-w-7xl px-6 py-12 lg:px-10">
        <div class="grid gap-10 lg:grid-cols-[1.2fr_1fr_1fr]">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-ink-300">PEN-Plus Nepal</p>
                <p class="mt-4 text-2xl font-semibold text-white">Building lifelong care pathways.</p>
                <p class="mt-4 max-w-md text-sm text-ink-200">{{ $footerText }}</p>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-ink-300">Explore</p>
                <ul class="mt-4 space-y-2 text-sm text-ink-100">
                    <li><a href="{{ route('about') }}">About</a></li>
                    <li><a href="{{ route('program') }}">Program Model</a></li>
                    <li><a href="{{ route('conditions.index') }}">Conditions</a></li>
                    <li><a href="{{ route('news.index') }}">News</a></li>
                </ul>
            </div>
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-ink-300">Connect</p>
                <div class="mt-4 space-y-2 text-sm text-ink-100">
                    @foreach ($social as $platform => $url)
                        <a href="{{ $url }}" target="_blank" rel="noreferrer">{{ ucfirst($platform) }}</a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-10 border-t border-white/10 pt-6 text-xs text-ink-300">
            <p>&copy; {{ date('Y') }} PEN-Plus. All rights reserved.</p>
        </div>
    </div>
</footer>
