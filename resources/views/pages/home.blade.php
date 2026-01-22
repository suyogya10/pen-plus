@extends('layouts.app')

@section('content')
    <section class="hero-grid relative overflow-hidden">
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl mix-blend-multiply animate-blob dark:bg-indigo-900/10 dark:mix-blend-screen"></div>
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-2000 dark:bg-purple-900/10 dark:mix-blend-screen"></div>
            <div class="absolute -bottom-32 left-1/3 w-96 h-96 bg-pink-500/10 rounded-full blur-3xl mix-blend-multiply animate-blob animation-delay-4000 dark:bg-pink-900/10 dark:mix-blend-screen"></div>
            <div class="absolute inset-0 bg-noise opacity-[0.03]"></div>
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 via-white/80 to-purple-50/50 -z-20"></div>
        <div class="relative mx-auto max-w-7xl px-6 py-20 lg:px-10 lg:py-28">
            @if ($hasError)
                <div class="mb-6">
                    @include('partials.fallback')
                </div>
            @endif

            <div class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
                <div class="space-y-8">
                    <p class="section-kicker">PEN-Plus</p>
                    <h1 class="text-shadow-soft text-4xl font-semibold leading-tight text-ink-900 sm:text-5xl lg:text-6xl">
                        {{ $hero['hero_title'] ?? 'A national platform for severe chronic NCD care' }}
                    </h1>
                    <p class="max-w-2xl text-lg text-ink-600">
                        {{ $hero['hero_subtitle'] ?? 'PEN-Plus Nepal strengthens diagnosis, treatment, and referral pathways for chronic NCDs, ensuring people with lifelong conditions receive continuous care close to home.' }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ $hero['cta_primary_url'] ?? route('about') }}"
                           class="inline-flex items-center justify-center rounded-full bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-4 text-sm font-bold uppercase tracking-[0.15em] text-white shadow-lg shadow-indigo-500/30 transition-all hover:-translate-y-1 hover:shadow-xl hover:shadow-indigo-500/40">
                            {{ $hero['cta_primary_label'] ?? 'Learn More' }}
                        </a>
                        <a href="{{ $hero['cta_secondary_url'] ?? route('news.index') }}"
                           class="inline-flex items-center justify-center rounded-full border border-indigo-200 bg-white/50 px-8 py-4 text-sm font-bold uppercase tracking-[0.15em] text-indigo-900 backdrop-blur-sm transition-all hover:-translate-y-1 hover:bg-white hover:text-indigo-700 hover:shadow-lg">
                            {{ $hero['cta_secondary_label'] ?? 'Latest News' }}
                        </a>
                    </div>
                </div>

                <div class="relative group">
                    <div class="absolute -inset-1 rounded-2xl bg-gradient-to-r from-indigo-500 to-purple-600 opacity-20 blur transition duration-1000 group-hover:opacity-40 group-hover:duration-200"></div>
                    <div class="glass-panel p-6 relative ring-1 ring-black/5 bg-white/60 backdrop-blur-xl shadow-2xl shadow-indigo-500/10">
                        @if ($heroImage)
                            <img
                                src="{{ $heroImage }}"
                                alt="PEN-Plus Nepal healthcare"
                                loading="lazy"
                                class="h-80 w-full rounded-2xl object-cover"
                            >
                        @else
                            <div class="flex h-80 items-center justify-center rounded-2xl bg-ink-100 text-ink-500">
                                Impactful care in every district
                            </div>
                        @endif
                        <div class="mt-6 grid grid-cols-2 gap-4 text-sm text-ink-600">
                            <div class="rounded-2xl bg-ink-50 p-4">
                                <p class="text-xl font-semibold text-ink-900">{{ $hero['hero_metric_one'] ?? '25+' }}</p>
                                <p>districts served</p>
                            </div>
                            <div class="rounded-2xl bg-ink-50 p-4">
                                <p class="text-xl font-semibold text-ink-900">{{ $hero['hero_metric_two'] ?? '10,000+' }}</p>
                                <p>patients supported</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    </section>

    <section class="section-padding relative overflow-hidden bg-white/30 backdrop-blur-sm">
        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
                <div>
                    <x-section-heading
                        kicker="What is PEN-Plus?"
                        title="PEN-Plus at a Glance"
                        subtitle=""
                    />
                </div>
                <div class="rich-text text-lg leading-relaxed text-slate-700">
                    {!! \App\Support\HtmlSanitizer::clean($hero['what_is'] ?? '<p>PEN-Plus Nepal brings specialized chronic care to first-referral level hospitals, combining training, mentorship, and referral pathways to improve outcomes for people with severe NCDs.</p>') !!}
                </div>
            </div>
        </div>
    </section>

    @include('partials.solution')

    <section class="section-padding relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-emerald-50/60">
        <div class="pointer-events-none absolute -top-24 right-6 h-64 w-64 rounded-full bg-emerald-200/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-8 h-64 w-64 rounded-full bg-sky-200/15 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <x-section-heading
                kicker="Key Focus"
                title="Conditions we prioritize"
                subtitle="Comprehensive coverage for severe chronic NCDs across Nepal."
            />

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($conditions as $condition)
                    <a href="{{ !empty($condition['slug']) ? route('conditions.show', $condition['slug']) : route('conditions.index') }}" 
                       class="group relative rounded-3xl border border-white/50 bg-white/40 p-6 shadow-sm backdrop-blur-md transition-all duration-300 hover:-translate-y-2 hover:bg-white/80 hover:shadow-2xl hover:shadow-indigo-500/10 hover:border-indigo-100">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50">
                            @if (!empty($condition['icon_url']))
                                <img src="{{ $condition['icon_url'] }}" alt="" class="h-8 w-8">
                            @else
                                <span class="text-sm font-semibold text-teal-600">{{ strtoupper(substr($condition['title'] ?? 'C', 0, 2)) }}</span>
                            @endif
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-ink-900">{{ $condition['title'] ?? 'Condition' }}</h3>
                        <p class="mt-2 text-sm text-ink-600">{{ $condition['summary'] ?? 'Dedicated pathways for diagnosis and treatment.' }}</p>
                    </a>
                @empty
                    <div class="col-span-full text-ink-500">Conditions will appear here once published.</div>
                @endforelse
            </div>
        </div>
    </section>

    </section>

    <section class="section-padding relative overflow-hidden bg-slate-50/50">
        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <x-section-heading
                kicker="Impact"
                title="Why it matters"
                subtitle="Lives improved when care is continuous, decentralized, and coordinated."
            />

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($stats as $stat)
                    <div class="group relative overflow-hidden rounded-3xl border border-white/50 bg-white/40 p-6 text-center shadow-sm backdrop-blur-md transition-all duration-300 hover:-translate-y-2 hover:bg-white/80 hover:shadow-2xl hover:shadow-indigo-500/10 hover:border-indigo-100">
                        <div class="absolute -right-6 -top-6 h-24 w-24 rounded-full bg-gradient-to-br from-indigo-50 to-purple-50 opacity-0 transition-opacity group-hover:opacity-100"></div>
                        <p class="relative text-5xl font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">{{ $stat['value'] ?? '—' }}</p>
                        <p class="relative mt-2 text-sm font-medium uppercase tracking-wider text-slate-500">{{ $stat['label'] ?? 'Impact statistic' }}</p>
                    </div>
                @empty
                    <div class="col-span-full text-ink-500">Impact statistics coming soon.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 right-10 h-64 w-64 rounded-full bg-emerald-200/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-8 h-64 w-64 rounded-full bg-sky-200/15 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <x-section-heading
                kicker="Sites"
                title="PEN-Plus services across Nepal"
                subtitle="Networked care delivery points supporting patients nationwide."
            />

            <div class="mt-10 grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="grid gap-4 sm:grid-cols-2">
                    @forelse ($sites as $site)
                        @php
                            $siteDescription = $site['description'] ?? 'Site description coming soon.';
                            $siteMapUrl = $site['map_url'] ?? null;
                        @endphp
                        <div class="flex items-start gap-4 rounded-2xl border border-white/60 bg-white/40 p-5 shadow-sm backdrop-blur-sm transition-colors hover:bg-white/60">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill="none" stroke="currentColor" stroke-width="2" d="M12 21s6-6.2 6-11a6 6 0 1 0-12 0c0 4.8 6 11 6 11Z"/>
                                    <circle cx="12" cy="10" r="2.5" fill="currentColor"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-base font-bold text-slate-900">{{ $site['name'] ?? 'Site' }}</p>
                                <p class="mt-1 text-sm text-slate-600 leading-relaxed">{{ $siteDescription }}</p>
                                @if ($siteMapUrl)
                                    <a href="{{ $siteMapUrl }}" class="mt-3 inline-flex items-center text-xs font-bold uppercase tracking-wider text-indigo-600 hover:text-indigo-700" target="_blank" rel="noopener">
                                        View map <span class="ml-1">&rarr;</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-ink-500">Sites will appear here once published.</div>
                    @endforelse
                </div>

                <div class="rounded-3xl border border-ink-100 bg-white p-6">
                    <div class="flex h-full min-h-[220px] items-center justify-center rounded-2xl bg-ink-50 p-4">
                        @if (!empty($sitesMapImage))
                            <img src="{{ $sitesMapImage }}" alt="Map of Nepal" class="h-full w-full object-contain">
                        @else
                            <div class="text-center text-sm text-ink-500">Nepal map coming soon.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-sky-50/60">
        <div class="pointer-events-none absolute -top-24 left-8 h-64 w-64 rounded-full bg-sky-200/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 right-8 h-64 w-64 rounded-full bg-emerald-200/15 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <x-section-heading
                    kicker="Latest News"
                    title="Updates from across the program"
                    subtitle=""
                />
                <a href="{{ route('news.index') }}" class="text-sm font-bold uppercase tracking-wider text-indigo-600 hover:text-indigo-700">View all &rarr;</a>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @forelse ($news as $item)
                    <article class="group overflow-hidden rounded-3xl border border-white/50 bg-white/40 shadow-sm backdrop-blur-md transition-all hover:-translate-y-1 hover:bg-white/80 hover:shadow-xl">
                        <a href="{{ route('news.show', $item['slug']) }}" class="block overflow-hidden">
                            @if (!empty($item['featured_image_url']))
                                <img src="{{ $item['featured_image_url'] }}" alt="" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                            @endif
                        </a>
                        <div class="p-8">
                            <p class="text-xs font-bold uppercase tracking-wider text-indigo-500">{{ $item['category'] ?? 'News' }}</p>
                            <h3 class="mt-3 text-xl font-bold leading-snug text-slate-900 transition-colors group-hover:text-indigo-700">
                                <a href="{{ route('news.show', $item['slug']) }}">{{ $item['title'] ?? 'News headline' }}</a>
                            </h3>
                            <p class="mt-4 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $item['excerpt'] ?? '' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-ink-500">News will appear here once published.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 right-10 h-64 w-64 rounded-full bg-emerald-200/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-8 h-64 w-64 rounded-full bg-sky-200/15 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <x-section-heading
                    kicker="Latest Blog"
                    title="Stories, insights, and field notes"
                    subtitle=""
                />
                <a href="{{ route('blog.index') }}" class="text-sm font-bold uppercase tracking-wider text-indigo-600 hover:text-indigo-700">View all &rarr;</a>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @forelse ($blogPosts as $post)
                    <article class="group overflow-hidden rounded-3xl border border-white/50 bg-white/40 shadow-sm backdrop-blur-md transition-all hover:-translate-y-1 hover:bg-white/80 hover:shadow-xl">
                        <a href="{{ route('blog.show', $post['slug']) }}" class="block overflow-hidden">
                            @if (!empty($post['featured_image_url']))
                                <img src="{{ $post['featured_image_url'] }}" alt="" class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">
                            @endif
                        </a>
                        <div class="p-8">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="h-6 w-6 rounded-full bg-purple-100 flex items-center justify-center text-xs font-bold text-purple-600">
                                    {{ substr($post['author'] ?? 'P', 0, 1) }}
                                </div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $post['author'] ?? 'PEN-Plus' }}</p>
                            </div>
                            <h3 class="text-xl font-bold leading-snug text-slate-900 transition-colors group-hover:text-purple-700">
                                <a href="{{ route('blog.show', $post['slug']) }}">{{ $post['title'] ?? 'Blog title' }}</a>
                            </h3>
                            <p class="mt-4 text-sm leading-relaxed text-slate-600 line-clamp-3">{{ $post['excerpt'] ?? '' }}</p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-ink-500">Blog posts will appear here once published.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding bg-ink-900 text-white">
        <div class="mx-auto max-w-7xl px-6 lg:px-10">
            <x-section-heading
                kicker="Partners"
                title="Supported by leaders in health systems and community care"
                subtitle=""
                align="center"
                tone="light"
            />

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($partners as $partner)
                    <a href="{{ $partner['url'] ?? '#' }}" class="flex items-center justify-center rounded-3xl border border-white/10 bg-white/5 p-6">
                        @if (!empty($partner['logo_url']))
                            <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['name'] ?? 'Partner' }}" class="h-10 object-contain">
                        @else
                            <span class="text-sm text-ink-100">{{ $partner['name'] ?? 'Partner' }}</span>
                        @endif
                    </a>
                @empty
                    <div class="col-span-full text-center text-ink-200">Partner logos coming soon.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
