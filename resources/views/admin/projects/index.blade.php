<x-layouts.admin title="Projects & Works" header="Projects & Works">

    <div class="space-y-6"
        x-data="{
            togglePublished(id, el) {
                fetch(`/admin/projects/${id}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        el.checked = d.is_published;
                    }
                });
            },
            toggleFeatured(id, el) {
                fetch(`/admin/projects/${id}/toggle-featured`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        el.checked = d.is_featured;
                    }
                });
            }
        }"
    >
        <!-- Filter & Search Controls Bar -->
        <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
            <form action="{{ route('admin.projects.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <!-- Search Input -->
                <div class="relative min-w-[240px]">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="{{ __('Search project title, location...') }}"
                        class="w-full ltr:pl-9 ltr:pr-4 rtl:pr-9 rtl:pl-4 py-2 text-xs rounded-xl border-stone-200 bg-stone-50/50 focus:border-stone-500 focus:ring-stone-500"
                    />
                    <svg class="w-4 h-4 text-stone-400 absolute ltr:left-3 rtl:right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <!-- Category Filter -->
                <select
                    name="category_id"
                    onchange="this.form.submit()"
                    class="text-xs rounded-xl border-stone-200 bg-stone-50/50 py-2 px-3 text-stone-700"
                >
                    <option value="">{{ __('All Categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ __($cat->name) }}
                        </option>
                    @endforeach
                </select>

                <!-- Status Filter -->
                <select
                    name="status"
                    onchange="this.form.submit()"
                    class="text-xs rounded-xl border-stone-200 bg-stone-50/50 py-2 px-3 text-stone-700"
                >
                    <option value="">{{ __('All Statuses') }}</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>{{ __('Published') }}</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                </select>

                <button type="submit" class="px-4 py-2 rounded-xl bg-stone-200 hover:bg-stone-300 text-stone-800 text-xs font-semibold uppercase tracking-wider transition-colors">
                    {{ __('Filter') }}
                </button>
            </form>

            <a
                href="{{ route('admin.projects.create') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-stone-900 hover:bg-stone-800 text-stone-100 text-xs font-medium uppercase tracking-wider transition-all shadow-sm"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ __('Add Architectural Project') }}</span>
            </a>
        </div>

        <!-- Projects Table -->
        <div class="bg-white rounded-3xl border border-stone-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full ltr:text-left rtl:text-right text-xs">
                    <thead class="bg-stone-50 border-b border-stone-200 text-stone-500 uppercase tracking-wider text-[10px] font-semibold">
                        <tr>
                            <th class="py-4 px-6">{{ __('Project & Renders') }}</th>
                            <th class="py-4 px-4">{{ __('Category & Discipline') }}</th>
                            <th class="py-4 px-4">{{ __('Location / Area') }}</th>
                            <th class="py-4 px-4 text-center">{{ __('Featured') }}</th>
                            <th class="py-4 px-4 text-center">{{ __('Status') }}</th>
                            <th class="py-4 px-6 ltr:text-right rtl:text-left">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-stone-700">
                        @forelse($projects as $project)
                            <tr class="hover:bg-stone-50/60 transition-colors">
                                <!-- Project Details -->
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-16 h-12 rounded-xl overflow-hidden bg-stone-100 border border-stone-200 shrink-0">
                                            <img
                                                src="{{ $project->cover_url ?: 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=200' }}"
                                                alt=""
                                                class="w-full h-full object-cover"
                                            />
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.projects.edit', $project) }}" class="font-serif text-sm font-semibold text-stone-900 hover:underline">
                                                {{ $project->title }}
                                            </a>
                                            <p class="text-[11px] text-stone-400 mt-0.5">
                                                {{ $project->images->count() }} media assets
                                                @if($project->has_before_after)
                                                    &bull; <span class="text-amber-700 font-semibold">{{ __('Before & After') }}</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Category -->
                                <td class="py-4 px-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-100 text-stone-800 border border-stone-200">
                                        {{ __($project->category->name ?? 'Uncategorized') }}
                                    </span>
                                    @if($project->architectural_style)
                                        <p class="text-[10px] text-stone-500 mt-1">{{ $project->architectural_style }}</p>
                                    @endif
                                </td>

                                <!-- Location & Area -->
                                <td class="py-4 px-4">
                                    <p class="font-medium text-stone-900">{{ $project->location ?: 'Not specified' }}</p>
                                    <p class="text-[11px] text-stone-400 font-mono mt-0.5">{{ $project->formatted_area ?: '-' }}</p>
                                </td>

                                <!-- Featured Switch -->
                                <td class="py-4 px-4 text-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input
                                            type="checkbox"
                                            {{ $project->is_featured ? 'checked' : '' }}
                                            @change="toggleFeatured({{ $project->id }}, $el)"
                                            class="sr-only peer"
                                        />
                                        <div class="w-9 h-5 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-600"></div>
                                    </label>
                                </td>

                                <!-- Published Status Switch -->
                                <td class="py-4 px-4 text-center">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input
                                            type="checkbox"
                                            {{ $project->is_published ? 'checked' : '' }}
                                            @change="togglePublished({{ $project->id }}, $el)"
                                            class="sr-only peer"
                                        />
                                        <div class="w-9 h-5 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-600"></div>
                                    </label>
                                </td>

                                <!-- Actions -->
                                <td class="py-4 px-6 ltr:text-right rtl:text-left space-x-2">
                                    <!-- View Live Public -->
                                    <a
                                        href="{{ route('portfolio.project', $project) }}"
                                        target="_blank"
                                        class="inline-flex p-1.5 rounded-lg text-stone-400 hover:text-stone-900 hover:bg-stone-100 transition-colors"
                                        title="{{ __('Live Portfolio') }}"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    <!-- Edit -->
                                    <a
                                        href="{{ route('admin.projects.edit', $project) }}"
                                        class="inline-flex p-1.5 rounded-lg text-stone-700 hover:text-stone-900 hover:bg-stone-100 transition-colors"
                                        title="Edit Project"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this project and all its optimized renders?');">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex p-1.5 rounded-lg text-red-500 hover:text-red-700 hover:bg-red-50 transition-colors"
                                            title="Delete Project"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-stone-400">
                                    No architectural projects found matching the criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($projects->hasPages())
                <div class="p-4 border-t border-stone-200">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>
    </div>

</x-layouts.admin>
