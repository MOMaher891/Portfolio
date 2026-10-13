<x-layouts.app
    :title="$project->title . ' | Architectural Engineering & Interior Design'"
    :meta-description="$project->subtitle ?? $project->description"
    :settings="$settings"
>

    <!-- Top Breadcrumbs & Back Navigation -->
    <div class="border-b border-stone-200/80 bg-white/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between text-xs text-stone-500">
            <a href="{{ route('portfolio.index') }}#showcase" class="inline-flex items-center gap-2 hover:text-stone-900 transition-colors uppercase tracking-wider font-medium">
                <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Return to Portfolio') }}
            </a>

            <div class="flex items-center gap-2 font-mono text-[11px] text-stone-400">
                <span>{{ __($project->category->name ?? 'Architecture') }}</span>
                <span>/</span>
                <span class="text-stone-700 font-sans font-medium">{{ $project->title }}</span>
            </div>
        </div>
    </div>

    <!-- Project Header Hero & Architectural Meta Badges -->
    <section class="pt-12 pb-16 border-b border-stone-200/70 bg-gradient-to-b from-[#faf7f2] to-[#f5f0e8]/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl space-y-6">
                <!-- Service Type & Category Badges -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="px-3.5 py-1 rounded-full bg-stone-900 text-stone-100 text-[11px] font-medium uppercase tracking-wider shadow-sm">
                        {{ __($project->category->name) }}
                    </span>

                    @if($project->service_type)
                        <span class="px-3 py-1 rounded-full bg-[#ded3c2]/80 text-stone-800 text-[11px] font-medium uppercase tracking-wider border border-stone-300">
                            {{ __($project->service_type) }}
                        </span>
                    @endif

                    @if($project->architectural_style)
                        <span class="px-3 py-1 rounded-full bg-white text-stone-700 text-[11px] font-medium uppercase tracking-wider border border-stone-200 shadow-sm">
                            {{ $project->architectural_style }}
                        </span>
                    @endif
                </div>

                <!-- Main Project Title & Subtitle -->
                <div class="space-y-3">
                    <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-stone-900 font-normal tracking-tight">
                        {{ $project->title }}
                    </h1>
                    @if($project->subtitle)
                        <p class="text-stone-600 text-lg sm:text-xl font-light leading-relaxed max-w-3xl">
                            {{ $project->subtitle }}
                        </p>
                    @endif
                </div>

                <!-- Architectural Project Meta Badges Bar -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-stone-200/80">
                    <!-- Location / Compound -->
                    <div class="p-4 rounded-2xl bg-white/80 border border-stone-200/80 shadow-sm">
                        <span class="block text-[10px] uppercase tracking-widest text-stone-400 font-medium mb-1">{{ __('Location / Compound') }}</span>
                        <span class="block text-sm font-semibold text-stone-900 truncate">{{ $project->location ?: 'Cairo, Egypt' }}</span>
                    </div>

                    <!-- Area -->
                    <div class="p-4 rounded-2xl bg-white/80 border border-stone-200/80 shadow-sm">
                        <span class="block text-[10px] uppercase tracking-widest text-stone-400 font-medium mb-1">{{ __('Built-Up Area') }}</span>
                        <span class="block text-sm font-semibold text-stone-900 font-mono">{{ $project->formatted_area ?: '380 m²' }}</span>
                    </div>

                    <!-- Year -->
                    <div class="p-4 rounded-2xl bg-white/80 border border-stone-200/80 shadow-sm">
                        <span class="block text-[10px] uppercase tracking-widest text-stone-400 font-medium mb-1">{{ __('Completion Year') }}</span>
                        <span class="block text-sm font-semibold text-stone-900 font-mono">{{ $project->year ?: '2025' }}</span>
                    </div>

                    <!-- Client Type -->
                    <div class="p-4 rounded-2xl bg-white/80 border border-stone-200/80 shadow-sm">
                        <span class="block text-[10px] uppercase tracking-widest text-stone-400 font-medium mb-1">{{ __('Commission') }}</span>
                        <span class="block text-sm font-semibold text-stone-900 truncate">{{ $project->client_name ?: 'Private Client' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Media Showcase: Main Cover or Before/After Split Slider -->
    <section class="py-12 border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <!-- 1. Interactive Before & After Split Slider (If project has both images) -->
            @if($project->beforeImage && $project->afterImage)
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-amber-800 font-mono font-semibold">{{ __('Comparative Analysis') }}</span>
                            <h2 class="font-serif text-2xl text-stone-900 font-normal">{{ __('Before & After Execution Split Screen') }}</h2>
                        </div>
                        <span class="text-xs text-stone-500 font-light">{{ __('Interactive draggable view') ?? 'Interactive draggable view' }}</span>
                    </div>

                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-stone-300/80">
                        <x-before-after-slider
                            :before-image="$project->beforeImage->url"
                            :after-image="$project->afterImage->url"
                            :before-label="__('Before Execution')"
                            :after-label="__('After Turnkey Handover')"
                            aspect-ratio="aspect-[16/9]"
                        />
                    </div>
                </div>
            @else
                <!-- Full Cover Hero Render -->
                <div class="relative aspect-[16/9] max-h-[700px] w-full rounded-3xl overflow-hidden shadow-2xl border border-stone-300/80 bg-stone-200">
                    <img
                        src="{{ $project->cover_url }}"
                        alt="{{ $project->title }}"
                        class="w-full h-full object-cover"
                    />
                </div>
            @endif

            <!-- 2. Architectural Concept & Narrative -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 pt-8">
                <!-- Concept Narrative (8 cols) -->
                <div class="lg:col-span-8 space-y-6">
                    <h2 class="font-serif text-3xl text-stone-900 font-normal tracking-tight">
                        {{ __('Design Concept & Spatial Rigor') }}
                    </h2>
                    
                    <div class="prose prose-stone max-w-none text-stone-700 leading-relaxed font-light space-y-4">
                        @if($project->description)
                            <p class="text-base">{{ $project->description }}</p>
                        @endif

                        @if($project->concept)
                            <div class="p-6 rounded-2xl bg-[#ede5d8]/40 ltr:border-l-4 rtl:border-r-4 border-stone-600 my-6">
                                <h3 class="font-serif text-lg text-stone-900 font-medium mb-1">{{ __('Architectural Philosophy') }}</h3>
                                <p class="text-sm text-stone-600 italic">{{ $project->concept }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Fast Inquiry Action Box (4 cols) -->
                <div class="lg:col-span-4">
                    <div class="p-6 rounded-3xl bg-white border border-stone-200 shadow-lg space-y-5 sticky top-28">
                        <span class="text-[11px] uppercase tracking-widest text-stone-400 font-semibold block">{{ __('Commission an Inquiry') }}</span>
                        <h3 class="font-serif text-2xl text-stone-900 font-normal leading-snug">
                            {{ __('Interested in a similar spatial outcome?') }}
                        </h3>
                        <p class="text-xs text-stone-600 leading-relaxed font-light">
                            {{ __('Directly connect with our studio with pre-filled parameters for this project.') ?? 'Directly connect with our studio with pre-filled parameters for this project.' }}
                        </p>

                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            class="w-full py-3.5 px-4 rounded-xl bg-[#25D366] hover:bg-[#20ba59] text-white font-medium text-xs uppercase tracking-wider flex items-center justify-center gap-2.5 transition-all shadow-md hover:shadow-lg"
                        >
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.942 2.802.942 3.181 0 5.767-2.586 5.767-5.766.001-3.18-2.585-5.767-5.767-5.767zm7.531 5.766c-.002 4.148-3.376 7.521-7.525 7.521-1.309 0-2.589-.351-3.719-1.015l-4.318 1.133 1.155-4.21c-.729-1.189-1.116-2.56-1.117-3.967.002-4.148 3.376-7.521 7.525-7.521 4.149 0 7.523 3.373 7.525 7.521z"/></svg>
                            {{ __('Direct WhatsApp Project Inquiry') }}
                        </a>

                        <a
                            href="{{ route('portfolio.index') }}#consultation"
                            class="w-full py-3 px-4 rounded-xl bg-stone-900 hover:bg-stone-800 text-stone-100 font-medium text-xs uppercase tracking-wider flex items-center justify-center transition-all"
                        >
                            {{ __('Submit Studio Consultation Form') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. High-Resolution Lightbox Gallery -->
            @php
                $galleryImages = $project->images->where('type', 'gallery');
            @endphp
            @if($galleryImages->count() > 0)
                <div class="pt-12 border-t border-stone-200"
                    x-data="{
                        projectImages: {{ json_encode($galleryImages->map(fn($img) => ['url' => $img->url, 'caption' => $img->caption])->values()) }}
                    }"
                >
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <span class="text-xs uppercase tracking-[0.2em] text-stone-500 font-semibold">{{ __('Renderings & Details') }}</span>
                            <h2 class="font-serif text-3xl text-stone-900 font-normal">{{ __('Architectural Gallery') }}</h2>
                        </div>
                        <span class="text-xs text-stone-400">{{ __('Click any image for full-screen lightbox') ?? 'Click any image for full-screen lightbox' }}</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($galleryImages as $index => $img)
                            <div
                                @click="$dispatch('open-lightbox', { images: projectImages, index: {{ $index }} })"
                                class="group relative aspect-[16/11] rounded-2xl overflow-hidden bg-stone-100 border border-stone-200/80 cursor-pointer shadow-sm hover:shadow-xl transition-all duration-300"
                            >
                                <img
                                    src="{{ $img->thumbnail_url ?: $img->url }}"
                                    alt="{{ $img->caption ?: $project->title }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                />
                                <div class="absolute inset-0 bg-stone-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="w-10 h-10 rounded-full bg-white/90 text-stone-900 flex items-center justify-center shadow-lg transform scale-90 group-hover:scale-100 transition-transform">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>
                                    </span>
                                </div>
                                @if($img->caption)
                                    <div class="absolute bottom-2 inset-x-2 p-2 rounded-lg bg-stone-900/70 backdrop-blur-sm text-[11px] text-stone-200 truncate">
                                        {{ $img->caption }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 4. 2D Floor Plan & Blueprint Viewer -->
            @php
                $floorPlans = $project->images->where('type', 'floor_plan');
            @endphp
            @if($floorPlans->count() > 0)
                <div class="pt-12 border-t border-stone-200"
                    x-data="{
                        planImages: {{ json_encode($floorPlans->map(fn($img) => ['url' => $img->url, 'caption' => $img->caption ?: 'Architectural Layout & Floor Plan'])->values()) }}
                    }"
                >
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <span class="text-xs uppercase tracking-[0.2em] text-stone-500 font-semibold">{{ __('Technical Schematics') }}</span>
                            <h2 class="font-serif text-3xl text-stone-900 font-normal">{{ __('2D Floor Plan & Layout') }}</h2>
                        </div>
                        <span class="text-xs text-stone-400">{{ __('Orthographic architectural documentation') ?? 'Orthographic architectural documentation' }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @foreach($floorPlans as $index => $plan)
                            <div
                                @click="$dispatch('open-lightbox', { images: planImages, index: {{ $index }} })"
                                class="group relative rounded-2xl overflow-hidden bg-[#f0ede6] border border-stone-300 p-4 cursor-pointer hover:border-stone-500 transition-colors shadow-md"
                            >
                                <div class="aspect-[16/10] overflow-hidden rounded-xl bg-white border border-stone-200 flex items-center justify-center">
                                    <img
                                        src="{{ $plan->url }}"
                                        alt="{{ $plan->caption ?: 'Floor plan blueprint' }}"
                                        class="w-full h-full object-contain p-2 group-hover:scale-105 transition-transform duration-300"
                                    />
                                </div>
                                <div class="mt-3 flex items-center justify-between text-xs text-stone-700">
                                    <span class="font-mono">{{ $plan->caption ?: 'General Spatial Arrangement Plan' }}</span>
                                    <span class="text-[11px] uppercase tracking-wider text-stone-400 group-hover:text-stone-900">{{ __('Enlarge Schema →') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 5. Related Projects -->
            @if($relatedProjects->count() > 0)
                <div class="pt-16 border-t border-stone-200">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <span class="text-xs uppercase tracking-[0.2em] text-stone-500 font-semibold">{{ __('Related Works') }}</span>
                            <h2 class="font-serif text-3xl text-stone-900 font-normal">{{ __('More') }} {{ __($project->category->name) }}</h2>
                        </div>
                        <a href="{{ route('portfolio.index') }}#showcase" class="text-xs font-semibold uppercase tracking-wider text-stone-800 hover:text-stone-950">
                            {{ __('All Projects →') }}
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        @foreach($relatedProjects as $rel)
                            <x-project-card :project="$rel" />
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </section>

</x-layouts.app>
