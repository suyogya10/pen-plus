@props(['kicker' => null, 'title', 'subtitle' => null, 'align' => 'left', 'tone' => 'dark'])

<div class="{{ $align === 'center' ? 'text-center' : 'text-left' }}">
    @if ($kicker)
        <p class="{{ $tone === 'light' ? 'section-kicker text-ink-100' : 'section-kicker' }}">{{ $kicker }}</p>
    @endif
    <h2 class="{{ $tone === 'light' ? 'section-title mt-3 text-white' : 'section-title mt-3' }}">{{ $title }}</h2>
    @if ($subtitle)
        <p class="{{ $tone === 'light' ? 'mt-4 text-lg text-ink-200' : 'mt-4 text-lg text-ink-600' }}">{{ $subtitle }}</p>
    @endif
</div>
