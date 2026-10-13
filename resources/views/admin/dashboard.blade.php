<x-layouts.admin title="Studio Overview" header="Dashboard">

    <div class="space-y-8">
        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Projects -->
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('Portfolio Projects') }}</p>
                    <p class="font-serif text-3xl font-medium text-stone-900 mt-2">{{ $totalProjects }}</p>
                    <p class="text-[11px] text-stone-400 mt-1">{{ $publishedProjects }} {{ __('Published Live') }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-stone-100 flex items-center justify-center text-stone-700 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                </div>
            </div>

            <!-- New Consultation Leads -->
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('New Inquiries') }}</p>
                    <p class="font-serif text-3xl font-medium text-amber-700 mt-2">{{ $newInquiriesCount }}</p>
                    <p class="text-[11px] text-stone-400 mt-1">{{ $totalInquiries }} {{ __('Total Client Leads') }}</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-amber-50 flex items-center justify-center text-amber-800 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </div>
            </div>

            <!-- Architectural Categories -->
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('Sectors & Disciplines') }}</p>
                    <p class="font-serif text-3xl font-medium text-stone-900 mt-2">{{ $categoriesCount }}</p>
                    <p class="text-[11px] text-stone-400 mt-1">Residential, Commercial, Turnkey</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-stone-100 flex items-center justify-center text-stone-700 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" /></svg>
                </div>
            </div>

            <!-- PDF Download Status -->
            <div class="bg-white p-6 rounded-2xl border border-stone-200/90 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">{{ __('Portfolio PDF') }}</p>
                    <p class="text-xs font-medium text-stone-900 mt-3 truncate max-w-[140px]">
                        {{ !empty($settings['portfolio_pdf_path']) ? __('Configured & Active') : __('Not Uploaded Yet') }}
                    </p>
                    <a href="{{ route('admin.settings.index') }}" class="text-[11px] text-stone-600 underline mt-1 block">{{ __('Update Document') ?? 'Update Document' }}</a>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-stone-100 flex items-center justify-center text-stone-700 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Recent Projects (7 cols) -->
            <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-serif text-xl font-normal text-stone-900">{{ __('Recent Projects') }}</h2>
                        <p class="text-xs text-stone-500 font-light">{{ __('Latest architectural works in portfolio') ?? 'Latest architectural works in portfolio' }}</p>
                    </div>
                    <a href="{{ route('admin.projects.index') }}" class="text-xs font-semibold text-stone-700 hover:text-stone-950 uppercase tracking-wider">
                        {{ __('All Projects →') }}
                    </a>
                </div>

                <div class="divide-y divide-stone-100">
                    @forelse($recentProjects as $p)
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-stone-100 shrink-0">
                                    <img src="{{ $p->cover_url ?: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=200' }}" alt="" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <a href="{{ route('admin.projects.edit', $p) }}" class="font-medium text-xs text-stone-900 hover:underline">
                                        {{ $p->title }}
                                    </a>
                                    <p class="text-[11px] text-stone-500">{{ __($p->category->name ?? 'Architecture') }} &bull; {{ $p->location ?: 'Cairo' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $p->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">
                                    {{ $p->is_published ? __('Published') : __('Draft') }}
                                </span>
                                <a href="{{ route('admin.projects.edit', $p) }}" class="text-stone-400 hover:text-stone-900 p-1">
                                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-stone-400 py-4 text-center">{{ __('No projects created yet.') ?? 'No projects created yet.' }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Inquiries (5 cols) -->
            <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-stone-200/90 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-serif text-xl font-normal text-stone-900">{{ __('Recent Inquiries') }}</h2>
                        <p class="text-xs text-stone-500 font-light">{{ __('Client consultation requests') ?? 'Client consultation requests' }}</p>
                    </div>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-stone-700 hover:text-stone-950 uppercase tracking-wider">
                        {{ __('Inbox →') ?? 'Inbox →' }}
                    </a>
                </div>

                <div class="divide-y divide-stone-100">
                    @forelse($recentInquiries as $inq)
                        <div class="py-3 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-xs text-stone-900">{{ $inq->name }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $inq->status_badge_class }}">
                                    {{ __($inq->status) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-stone-500">{{ __($inq->space_type) }} &bull; {{ $inq->phone }}</p>
                            @if($inq->message)
                                <p class="text-[11px] text-stone-600 line-clamp-1 italic font-light">"{{ $inq->message }}"</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-stone-400 py-4 text-center">{{ __('No inquiries received yet.') ?? 'No inquiries received yet.' }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</x-layouts.admin>
