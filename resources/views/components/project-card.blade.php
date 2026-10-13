@props(['project'])

<article
    class="group relative flex flex-col bg-[#faf7f2] rounded-2xl overflow-hidden border border-stone-200/90 hover:border-stone-400/80 transition-all duration-300 hover:shadow-xl"
    data-category-id="{{ $project->category_id }}"
>
    <!-- Card Media Wrapper -->
    <a href="{{ route('portfolio.project', $project) }}" class="relative block aspect-[16/11] overflow-hidden bg-stone-100">
        <img
            src="{{ $project->cover_url ?: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=80' }}"
            alt="{{ $project->title }}"
            loading="lazy"
            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
        />

        <!-- Subtle Gradient for Meta Badges -->
        <div class="absolute inset-0 bg-gradient-to-t from-stone-900/60 via-transparent to-black/20 opacity-80 group-hover:opacity-90 transition-opacity"></div>

        <!-- Category & Style Badges (Top) -->
        <div class="absolute top-4 inset-x-4 flex items-center justify-between gap-2">
            <span class="px-3 py-1 rounded-full bg-stone-900/75 backdrop-blur-md text-[11px] font-medium tracking-wider text-stone-100 uppercase shadow-sm">
                {{ __($project->category->name ?? 'Architecture') }}
            </span>

            @if($project->has_before_after)
                <span class="px-2.5 py-1 rounded-full bg-[#3d3733]/85 backdrop-blur-md text-[10px] font-semibold text-amber-200 uppercase tracking-wider flex items-center gap-1 shadow-sm border border-amber-300/20">
                    <svg class="w-3 h-3 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l-3 3 3 3m8-6l3 3-3 3" />
                    </svg>
                    {{ __('Before & After') }}
                </span>
            @endif
        </div>

        <!-- Architectural Specs (Bottom inside media) -->
        <div class="absolute bottom-4 inset-x-4 flex items-center justify-between text-stone-200 text-xs">
            <div class="flex items-center gap-3">
                @if($project->area_sqm)
                    <span class="flex items-center gap-1 font-medium text-stone-100">
                        <svg class="w-3.5 h-3.5 text-stone-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                        </svg>
                        {{ $project->formatted_area }}
                    </span>
                @endif

                @if($project->architectural_style)
                    <span class="hidden sm:inline-block px-2 py-0.5 rounded bg-white/20 backdrop-blur-sm text-[10px] text-stone-100">
                        {{ $project->architectural_style }}
                    </span>
                @endif
            </div>

            @if($project->year)
                <span class="text-stone-300 font-mono text-[11px]">{{ $project->year }}</span>
            @endif
        </div>
    </a>

    <!-- Card Content / Editorial Summary -->
    <div class="p-6 flex flex-col flex-1 justify-between space-y-4">
        <div>
            @if($project->location)
                <p class="text-xs font-semibold tracking-wider uppercase text-stone-500 mb-1 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-stone-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ $project->location }}</span>
                </p>
            @endif

            <h3 class="font-serif text-2xl font-normal text-stone-900 group-hover:text-stone-700 transition-colors tracking-tight line-clamp-1">
                <a href="{{ route('portfolio.project', $project) }}">
                    {{ $project->title }}
                </a>
            </h3>

            @if($project->subtitle)
                <p class="text-xs text-stone-600 line-clamp-2 mt-2 leading-relaxed">
                    {{ $project->subtitle }}
                </p>
            @endif
        </div>

        <!-- Read Deep Dive CTA -->
        <div class="pt-4 border-t border-stone-200/60 flex items-center justify-between text-xs font-medium text-stone-800">
            <span class="tracking-wide uppercase text-[11px] text-stone-500 group-hover:text-stone-900 transition-colors">
                {{ __('Explore Project') }}
            </span>
            <span class="w-8 h-8 rounded-full bg-stone-200/80 group-hover:bg-stone-900 group-hover:text-white flex items-center justify-center transition-all duration-300">
                <svg class="w-4 h-4 transform rtl:rotate-180 group-hover:ltr:translate-x-0.5 group-hover:rtl:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </span>
        </div>
    </div>
</article>
