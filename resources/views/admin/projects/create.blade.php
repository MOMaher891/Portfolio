<x-layouts.admin title="Create Project" header="Add New Architectural Work">

    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-stone-600 hover:text-stone-900 uppercase tracking-wider">
                &larr; Back to Projects
            </a>
        </div>

        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- 1. General Architectural Details Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">Project Identity & Parameters</h2>
                    <p class="text-xs text-stone-500 font-light">Title, location, classification, and architectural metadata.</p>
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
                            value="{{ old('title') }}"
                            required
                            placeholder="e.g. Palm Hills Horizon Villa | Minimalist Residence"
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
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->type }})
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Subtitle / Concept Pitch -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Editorial Subtitle / Tagline
                        </label>
                        <input
                            type="text"
                            name="subtitle"
                            value="{{ old('subtitle') }}"
                            placeholder="e.g. An ode to tactile limestone, cedar wood, and filtered daylight."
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
                            value="{{ old('location') }}"
                            placeholder="e.g. New Cairo, Palm Hills"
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
                            value="{{ old('area_sqm') }}"
                            placeholder="e.g. 520"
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
                            value="{{ old('architectural_style', 'Warm Minimalist') }}"
                            placeholder="e.g. Japandi, Warm Minimalist, Contemporary Neo-Classic"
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
                            value="{{ old('service_type', 'Turnkey Interior Architecture') }}"
                            placeholder="e.g. Full Fit-out, Turnkey Execution, Concept & Schematics"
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
                            value="{{ old('year', date('Y')) }}"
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
                            value="{{ old('client_name') }}"
                            placeholder="e.g. Private Residence / Corporate HQ"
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
                            placeholder="Comprehensive narrative of the space, spatial layout, material transitions..."
                            class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        >{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            Architectural Philosophy / Design Concept
                        </label>
                        <textarea
                            name="concept"
                            rows="3"
                            placeholder="Core architectural rationale, light orientation, tactile sensory choices..."
                            class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        >{{ old('concept') }}</textarea>
                    </div>
                </div>

                <!-- Primary Cover Render -->
                <div class="pt-4 border-t border-stone-100">
                    <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                        Primary Cover Image (Hero Render)
                    </label>
                    <input
                        type="file"
                        name="cover_image"
                        accept="image/*"
                        class="block w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800"
                    />
                    <p class="text-[11px] text-stone-400 mt-1">High-resolution render. Will be automatically scaled and converted to WebP.</p>
                </div>

                <!-- Visibility Toggles -->
                <div class="pt-4 border-t border-stone-100 flex flex-wrap items-center gap-8">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="rounded border-stone-300 text-stone-900 focus:ring-stone-500 w-4 h-4">
                        <span class="text-xs font-medium text-stone-800 uppercase tracking-wider">Publish Live Immediately</span>
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="rounded border-stone-300 text-amber-600 focus:ring-amber-500 w-4 h-4">
                        <span class="text-xs font-medium text-stone-800 uppercase tracking-wider">Highlight on Homepage</span>
                    </label>
                </div>
            </div>

            <!-- 2. Multi-Image Drag-and-Drop Uploader Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-4">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">Project Imagery & Visual Pipeline</h2>
                    <p class="text-xs text-stone-500 font-light">
                        Upload 4K renders, Before & After comparison frames, and 2D floor plans.
                    </p>
                </div>

                <!-- Blade Component Multi-Image Uploader -->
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
                    Create & Optimize Project Assets
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>
