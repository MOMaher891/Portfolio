<x-layouts.admin title="Edit {{ $project->title }}" header="Edit Project">

    <div class="max-w-5xl mx-auto space-y-6"
        x-data="{
            deleteImage(id, el) {
                if (!confirm('Permanently delete this optimized image from storage?')) return;
                fetch(`/admin/images/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        el.closest('.image-card').remove();
                    }
                });
            }
        }"
    >
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-stone-600 hover:text-stone-900 uppercase tracking-wider">
                &larr; Back to Projects
            </a>

            <a href="{{ route('portfolio.project', $project) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-stone-700 hover:underline">
                View Public Project Page
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>

        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <!-- 1. Metadata Details Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">Project Identity & Parameters</h2>
                    <p class="text-xs text-stone-500 font-light">Slug: <code class="font-mono text-stone-700">{{ $project->slug }}</code></p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Title -->
                    <div class="sm:col-span-2">
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Project Title <span class="text-amber-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $project->title) }}"
                            required
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                        @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Discipline / Category <span class="text-amber-600">*</span>
                        </label>
                        <select
                            name="category_id"
                            required
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        >
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $project->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Subtitle -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Editorial Subtitle / Tagline
                        </label>
                        <input
                            type="text"
                            name="subtitle"
                            value="{{ old('subtitle', $project->subtitle) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Location / Compound -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Location / Compound
                        </label>
                        <input
                            type="text"
                            name="location"
                            value="{{ old('location', $project->location) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Area in m² -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Built-Up Area (m²)
                        </label>
                        <input
                            type="number"
                            step="any"
                            name="area_sqm"
                            value="{{ old('area_sqm', $project->area_sqm) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Architectural Style -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Architectural Style
                        </label>
                        <input
                            type="text"
                            name="architectural_style"
                            value="{{ old('architectural_style', $project->architectural_style) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Service Scope -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Service Type
                        </label>
                        <input
                            type="text"
                            name="service_type"
                            value="{{ old('service_type', $project->service_type) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Year -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Year
                        </label>
                        <input
                            type="number"
                            name="year"
                            value="{{ old('year', $project->year) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Client Name / Commission -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Client / Commission
                        </label>
                        <input
                            type="text"
                            name="client_name"
                            value="{{ old('client_name', $project->client_name) }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>
                </div>

                <!-- Narrative & Concept Description -->
                <div class="space-y-4 pt-4 border-t border-stone-100">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Full Project Description
                        </label>
                        <textarea
                            name="description"
                            rows="4"
                            class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        >{{ old('description', $project->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Architectural Philosophy / Design Concept
                        </label>
                        <textarea
                            name="concept"
                            rows="3"
                            class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        >{{ old('concept', $project->concept) }}</textarea>
                    </div>
                </div>

                <!-- Cover Image Preview & Replacement -->
                <div class="pt-4 border-t border-stone-100 flex items-center gap-6">
                    @if($project->cover_url)
                        <div class="w-24 h-16 rounded-xl overflow-hidden bg-stone-100 border border-stone-300 shrink-0">
                            <img src="{{ $project->cover_url }}" alt="Cover" class="w-full h-full object-cover">
                        </div>
                    @endif
                    <div class="flex-1">
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-1">
                            Replace Primary Cover Image
                        </label>
                        <input
                            type="file"
                            name="cover_image"
                            accept="image/*"
                            class="block w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800"
                        />
                    </div>
                </div>

                <!-- Visibility Toggles -->
                <div class="pt-4 border-t border-stone-100 flex flex-wrap items-center gap-8">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', $project->is_published) ? 'checked' : '' }} class="rounded border-stone-300 text-stone-900 focus:ring-stone-500 w-4 h-4">
                        <span class="text-xs font-medium text-stone-800 uppercase tracking-wider">Published Live</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }} class="rounded border-stone-300 text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <span class="text-xs font-medium text-stone-800 uppercase tracking-wider">Highlight on Homepage</span>
                    </label>
                </div>
            </div>

            <!-- 2. Existing Media Assets Manager (Live Role & Delete) -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">Existing Media Assets ({{ $project->images->count() }})</h2>
                    <p class="text-xs text-stone-500 font-light">Assign roles (Gallery, Before, After, Floor Plan), edit captions, or remove images.</p>
                </div>

                @if($project->images->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($project->images as $img)
                            <div class="image-card relative bg-[#faf8f5] border border-stone-200 rounded-2xl p-3 space-y-3 shadow-sm">
                                <!-- Thumbnail Preview -->
                                <div class="relative aspect-[16/10] rounded-xl overflow-hidden bg-stone-100 border border-stone-200/80">
                                    <img src="{{ $img->thumbnail_url ?: $img->url }}" alt="" class="w-full h-full object-cover">
                                    
                                    <!-- Delete Button -->
                                    <button
                                        type="button"
                                        @click="deleteImage({{ $img->id }}, $el)"
                                        class="absolute top-2 right-2 w-7 h-7 rounded-full bg-stone-900/80 hover:bg-red-700 text-white flex items-center justify-center transition-colors shadow-md"
                                        title="Delete image permanently"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>

                                    <!-- Current Type Badge -->
                                    <div class="absolute bottom-2 left-2 px-2 py-0.5 rounded bg-stone-900/70 text-[10px] text-stone-200 uppercase font-mono">
                                        {{ str_replace('_', ' ', $img->type) }}
                                    </div>
                                </div>

                                <!-- Role Selector -->
                                <div>
                                    <label class="block text-[11px] font-semibold text-stone-500 uppercase tracking-wider mb-1">
                                        Asset Purpose:
                                    </label>
                                    <select
                                        name="existing_images[{{ $img->id }}][type]"
                                        class="w-full text-xs rounded-lg border-stone-200 bg-white py-1.5 px-2.5 font-medium text-stone-800"
                                    >
                                        <option value="gallery" {{ $img->type === 'gallery' ? 'selected' : '' }}>Gallery Render</option>
                                        <option value="before" {{ $img->type === 'before' ? 'selected' : '' }}>Before (Raw Shell)</option>
                                        <option value="after" {{ $img->type === 'after' ? 'selected' : '' }}>After (Turnkey Space)</option>
                                        <option value="floor_plan" {{ $img->type === 'floor_plan' ? 'selected' : '' }}>2D / 3D Floor Plan</option>
                                    </select>
                                </div>

                                <!-- Caption Input -->
                                <div>
                                    <input
                                        type="text"
                                        name="existing_images[{{ $img->id }}][caption]"
                                        value="{{ $img->caption }}"
                                        placeholder="Caption..."
                                        class="w-full text-xs rounded-lg border-stone-200 bg-white py-1.5 px-2.5 text-stone-700 placeholder-stone-400"
                                    />
                                </div>

                                <!-- Sort Order -->
                                <div class="flex items-center justify-between text-[11px] text-stone-500 pt-1">
                                    <span>Sort Order:</span>
                                    <input
                                        type="number"
                                        name="existing_images[{{ $img->id }}][sort_order]"
                                        value="{{ $img->sort_order }}"
                                        class="w-16 text-xs text-center py-1 rounded-md border-stone-200"
                                    />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-xs text-stone-400 py-4 italic">No gallery or before/after assets uploaded for this project yet.</p>
                @endif
            </div>

            <!-- 3. Add New Images Drag-and-Drop Uploader -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-4">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">Upload Additional Renders & Plans</h2>
                    <p class="text-xs text-stone-500 font-light">New files will be optimized to WebP and added to the project on save.</p>
                </div>

                <x-image-uploader />
            </div>

            <!-- Submit Button Bar -->
            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-3 rounded-full border border-stone-300 text-stone-700 hover:bg-stone-100 text-xs uppercase tracking-wider font-semibold transition-colors">
                    Cancel
                </a>
                <button
                    type="submit"
                    class="px-8 py-3.5 rounded-full bg-stone-900 hover:bg-stone-800 text-stone-100 text-xs uppercase tracking-widest font-semibold transition-all shadow-md hover:shadow-xl"
                >
                    Save Changes & Media Pipeline
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>
