<section class="section-padding relative overflow-hidden">
    {{-- Background Blobs --}}
    <div class="pointer-events-none absolute -top-32 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-indigo-500/10 blur-3xl"></div>
    
    <div class="relative mx-auto max-w-7xl px-6 lg:px-10">
        <div class="mb-12 text-center">
            <x-section-heading
                kicker="The Model"
                :title="$solution['title'] ?? 'The Solution: PEN-Plus'"
                subtitle=""
                align="center"
            />
            <div class="mx-auto mt-6 max-w-3xl text-lg leading-relaxed text-slate-600">
                {{ $solution['subtitle'] ?? 'PEN-Plus is an integrated, decentralized, community-focused, and person-centered healthcare delivery model that bridges the service gap for people living with severe noncommunicable diseases by bringing lifesaving care closer to home.' }}
            </div>
        </div>

        {{-- Visualization of Levels --}}
        <div class="grid gap-8 md:grid-cols-3 md:gap-4 relative mt-16 mb-16">
            {{-- Connector Line (Desktop) --}}
            <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gradient-to-r from-transparent via-indigo-200 to-transparent -translate-y-1/2 -z-10"></div>

            {{-- Tertiary / Referral --}}
            <div class="group relative flex flex-col items-center text-center">
                <div class="relative mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-white border border-indigo-100 shadow-xl shadow-indigo-500/5 transition-transform duration-300 group-hover:-translate-y-2 group-hover:border-indigo-200">
                    <svg class="h-10 w-10 text-indigo-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Referral Hospital</h3>
                <p class="mt-2 text-sm text-slate-500">Tertiary Level</p>
            </div>

            {{-- First Level (PEN-Plus) - Highlighted --}}
            <div class="group relative flex flex-col items-center text-center">
                <div class="absolute -inset-4 rounded-3xl bg-indigo-50/50 -z-20 blur-xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative mb-6 flex h-32 w-32 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 shadow-2xl shadow-indigo-500/30 ring-4 ring-white transition-transform duration-300 group-hover:scale-110">
                    <svg class="h-14 w-14 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    <div class="absolute -bottom-3 rounded-full bg-white px-3 py-1 text-xs font-bold uppercase tracking-wider text-indigo-700 shadow-sm border border-indigo-100">
                        PEN-Plus
                    </div>
                </div>
                <h3 class="text-2xl font-bold text-indigo-900">First-Level Hospital</h3>
                <p class="mt-2 text-sm font-medium text-indigo-600">District Level</p>
                <div class="mt-4 max-w-xs text-sm leading-relaxed text-slate-600">
                    Bringing expertise, training, and equipment to bridge the gap.
                </div>
            </div>

            {{-- Health Centre --}}
            <div class="group relative flex flex-col items-center text-center">
                <div class="relative mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-white border border-emerald-100 shadow-xl shadow-emerald-500/5 transition-transform duration-300 group-hover:-translate-y-2 group-hover:border-emerald-200">
                    <svg class="h-10 w-10 text-emerald-400 group-hover:text-emerald-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">Health Centre</h3>
                <p class="mt-2 text-sm text-slate-500">Community Level</p>
            </div>
        </div>

        {{-- Detailed Description --}}
        <div class="mx-auto max-w-4xl rounded-3xl bg-white/60 p-8 shadow-sm ring-1 ring-black/5 backdrop-blur-xl md:p-12">
            <div class="grid gap-8 md:grid-cols-2">
                <div>
                    <h4 class="mb-4 text-lg font-bold text-indigo-900">Closing the Service Gap</h4>
                    <div class="prose prose-sm prose-indigo text-slate-600">
                        {!! \App\Support\HtmlSanitizer::clean($solution['description'] ?? '<p>PEN-Plus brings high-level expertise in the chronic care of severe noncommunicable diseases to First level referral (district-level) hospitals for the first time.</p>') !!}
                    </div>
                </div>
                <div class="relative rounded-2xl bg-indigo-50 p-6">
                    <div class="absolute -right-2 -top-2 h-12 w-12 rounded-full bg-indigo-100 blur-xl"></div>
                    <h4 class="mb-4 text-lg font-bold text-indigo-900">Optimizing Resources</h4>
                    <p class="text-sm leading-relaxed text-indigo-800/80">
                        To optimize scarce healthcare resources, PEN-Plus trains and equips health workers to deliver crucial services—including diagnosis, symptom management, and psychosocial support—across a range of severe noncommunicable diseases.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
