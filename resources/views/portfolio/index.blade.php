<x-layouts.app :settings="$settings">

    <!-- 1. HERO & ARCHITECT PROFILE SECTION -->
    <section class="relative pt-12 pb-20 lg:pt-20 lg:pb-32 overflow-hidden border-b border-stone-200/70">
        <!-- Subtle architectural ambient background glow -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[400px] bg-[#ded3c2]/25 blur-[120px] rounded-full pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                
                <!-- Architect Bio & Presentation (Left 7 cols) -->
                <div class="lg:col-span-7 space-y-8">
                    <!-- Specialty Tags -->
                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $tags = explode(',', $settings['specialty_tags'] ?? 'Interior Architecture,Turnkey Execution,Japandi & Warm Minimalism');
                        @endphp
                        @foreach($tags as $tag)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-medium uppercase tracking-wider bg-stone-200/80 text-stone-800 border border-stone-300/60">
                                {{ __(trim($tag)) }}
                            </span>
                        @endforeach
                    </div>

                    <!-- Main Architectural Title -->
                    <div class="space-y-4">
                        <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl text-stone-900 font-normal tracking-tight leading-[1.12]">
                            {{ $settings['hero_title'] ?? __('Calm, Contemporary Spaces Shaped by Precision & Organic Warmth.') }}
                        </h1>
                        <p class="text-stone-600 text-base sm:text-lg leading-relaxed max-w-2xl font-light">
                            {{ $settings['bio_short'] ?? __('Crafting serene, timeless environments through architectural rigor, warm organic textures, and precise execution.') }}
                        </p>
                    </div>

                    <!-- Experience Metrics Bar -->
                    <div class="grid grid-cols-3 gap-6 py-6 border-y border-stone-200/80 max-w-xl">
                        <div>
                            <span class="block font-serif text-3xl sm:text-4xl text-stone-900 font-normal">
                                {{ $settings['years_experience'] ?? '12+' }}
                            </span>
                            <span class="text-[11px] uppercase tracking-wider text-stone-500 font-medium">{{ __('Years Practice') }}</span>
                        </div>
                        <div>
                            <span class="block font-serif text-3xl sm:text-4xl text-stone-900 font-normal">
                                {{ $settings['projects_completed'] ?? '85+' }}
                            </span>
                            <span class="text-[11px] uppercase tracking-wider text-stone-500 font-medium">{{ __('Completed Projects') }}</span>
                        </div>
                        <div>
                            <span class="block font-serif text-3xl sm:text-4xl text-stone-900 font-normal">
                                {{ $settings['awards_count'] ?? '14' }}
                            </span>
                            <span class="text-[11px] uppercase tracking-wider text-stone-500 font-medium">{{ __('Design Awards') }}</span>
                        </div>
                    </div>

                    <!-- CTA Actions & PDF Download -->
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a
                            href="#consultation"
                            class="px-7 py-3.5 rounded-full bg-stone-900 hover:bg-stone-800 text-stone-100 text-xs font-medium uppercase tracking-widest transition-all shadow-md hover:shadow-xl"
                        >
                            {{ __('Book Consultation') }}
                        </a>

                        @if(!empty($settings['portfolio_pdf_path']))
                            <a
                                href="{{ route('portfolio.profile.download') }}"
                                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white hover:bg-stone-100 text-stone-800 text-xs font-medium uppercase tracking-widest border border-stone-300 transition-all shadow-sm"
                            >
                                <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                {{ __('Studio Profile PDF') }}
                            </a>
                        @endif

                        <a
                            href="#showcase"
                            class="px-5 py-3.5 text-xs font-semibold text-stone-600 hover:text-stone-900 uppercase tracking-widest transition-colors flex items-center gap-2"
                        >
                            {{ __('View Works') }}
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Architect Headshot / Studio Portrait (Right 5 cols) -->
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <!-- Architectural Backplate -->
                        <div class="absolute -inset-4 bg-gradient-to-tr from-[#ede4d8] to-[#f5eee6] rounded-3xl -rotate-2 -z-10 shadow-lg border border-stone-200/50"></div>
                        
                        <!-- Portrait Container -->
                        <div class="relative aspect-[4/5] rounded-2xl overflow-hidden shadow-2xl border border-stone-300/80 bg-stone-200">
                            @php
                                $avatar = \App\Models\SiteSetting::imageUrl('avatar_path', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=1000&q=80');
                            @endphp
                            <img
                                src="{{ $avatar }}"
                                alt="{{ $settings['architect_name'] ?? 'Architect' }}"
                                class="w-full h-full object-cover grayscale contrast-[1.05] hover:grayscale-0 transition-all duration-700"
                            />

                            <!-- Floating Studio Badge -->
                            <div class="absolute bottom-6 inset-x-6 p-4 rounded-xl bg-stone-900/85 backdrop-blur-md text-stone-200 border border-white/10 shadow-xl flex items-center justify-between">
                                <div>
                                    <p class="font-serif text-sm font-medium text-stone-100">{{ $settings['architect_name'] ?? 'Arch. Layla Al-Mansour' }}</p>
                                    <p class="text-[10px] uppercase tracking-widest text-stone-400">{{ __('Principal Design Engineer') }}</p>
                                </div>
                                <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. INTERACTIVE BEFORE & AFTER SPOTLIGHT SECTION -->
    @if($spotlightProject && $spotlightProject->beforeImage && $spotlightProject->afterImage)
        <section id="spotlight" class="py-20 lg:py-28 bg-[#f5efe6] border-b border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div class="max-w-2xl space-y-3">
                        <span class="text-xs uppercase tracking-[0.2em] text-stone-500 font-semibold">{{ __('Transformative Craftsmanship') }}</span>
                        <h2 class="font-serif text-3xl sm:text-4xl text-stone-900 font-normal tracking-tight">
                            {{ __('Raw Construction to Turnkey Reality') }}
                        </h2>
                        <p class="text-sm text-stone-600 font-light leading-relaxed">
                            {{ __('Drag the interactive divider to witness the architectural evolution from concrete shell and MEP infrastructure to bespoke tactile living.') }}
                        </p>
                    </div>

                    <a
                        href="{{ route('portfolio.project', $spotlightProject) }}"
                        class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-stone-800 hover:text-stone-950 transition-colors"
                    >
                        {{ __('Project Deep-Dive & Blueprint') }}
                        <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <!-- Split Slider Component -->
                <div class="max-w-5xl mx-auto space-y-3">
                    <div class="flex items-center justify-between text-xs px-1">
                        <span class="inline-flex items-center gap-2 font-mono uppercase tracking-wider text-stone-700 font-medium">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            {{ $spotlightProject->title }}
                        </span>
                        @if($spotlightProject->location)
                            <span class="text-stone-500">{{ $spotlightProject->location }}</span>
                        @endif
                    </div>

                    <x-before-after-slider
                        :before-image="$spotlightProject->beforeImage->url"
                        :after-image="$spotlightProject->afterImage->url"
                        :before-label="__('Before Execution')"
                        :after-label="__('After Turnkey Handover')"
                        aspect-ratio="aspect-[16/9]"
                    />
                </div>
            </div>
        </section>
    @endif

    <!-- 3. FILTERABLE PROJECT SHOWCASE (MASONRY / GRID) -->
    <section id="showcase" class="py-20 lg:py-32" x-data="{ activeFilter: 'all' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <!-- Section Header & Filter Tabs -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-6 border-b border-stone-200">
                <div class="space-y-3">
                    <span class="text-xs uppercase tracking-[0.2em] text-stone-500 font-semibold">{{ __('Curated Portfolio') }}</span>
                    <h2 class="font-serif text-3xl sm:text-5xl text-stone-900 font-normal tracking-tight">
                        {{ __('Selected Architectural Works') }}
                    </h2>
                </div>

                <!-- Category Filter Pills -->
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-2 lg:pb-0">
                    <button
                        type="button"
                        @click="activeFilter = 'all'"
                        :class="activeFilter === 'all' ? 'bg-stone-900 text-stone-100 shadow-sm' : 'bg-stone-200/70 hover:bg-stone-300 text-stone-700'"
                        class="px-4 py-2 rounded-full text-xs font-medium uppercase tracking-wider transition-all duration-200 shrink-0"
                    >
                        {{ __('All Works') }} ({{ $allProjects->count() }})
                    </button>

                    @foreach($categories as $cat)
                        <button
                            type="button"
                            @click="activeFilter = '{{ $cat->id }}'"
                            :class="activeFilter === '{{ $cat->id }}' ? 'bg-stone-900 text-stone-100 shadow-sm' : 'bg-stone-200/70 hover:bg-stone-300 text-stone-700'"
                            class="px-4 py-2 rounded-full text-xs font-medium uppercase tracking-wider transition-all duration-200 shrink-0"
                        >
                            {{ __($cat->name) }} ({{ $cat->projects_count }})
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($allProjects as $project)
                    <div
                        x-show="activeFilter === 'all' || activeFilter === '{{ $project->category_id }}'"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-95"
                        x-transition:enter-end="opacity-100 transform scale-100"
                    >
                        <x-project-card :project="$project" />
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center text-stone-500">
                        <p class="font-serif text-xl">{{ __('No projects published yet.') ?? 'No projects published yet.' }}</p>
                        <p class="text-xs mt-2">{{ __('Visit the Studio CMS to add your architectural masterpieces.') ?? 'Visit the Studio CMS to add your architectural masterpieces.' }}</p>
                    </div>
                @endforelse
            </div>

        </div>
    </section>

    <!-- 4. CONSULTATION / LEAD GENERATION FORM -->
    <section id="consultation" class="py-20 lg:py-32 bg-[#1c1815] text-stone-200 relative overflow-hidden">
        <!-- Ambient Warm Sand Accent -->
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-[#cca882]/10 blur-[140px] rounded-full pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">
                
                <!-- Left Editorial Text -->
                <div class="lg:col-span-5 space-y-6">
                    <span class="text-xs uppercase tracking-[0.25em] text-amber-200/80 font-mono">{{ __('Commission an Inquiry') }}</span>
                    <h2 class="font-serif text-3xl sm:text-5xl text-stone-100 font-normal tracking-tight leading-tight">
                        {{ __('Let us materialize your spatial vision.') }}
                    </h2>
                    <p class="text-stone-400 text-sm leading-relaxed font-light">
                        {{ __('Every project begins with understanding your rituals, light, and architectural aspirations. Submit your space details below for a private design review and consultation.') }}
                    </p>

                    <div class="space-y-4 pt-4 border-t border-stone-800 text-xs text-stone-300">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-stone-800 flex items-center justify-center text-amber-300 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </span>
                            <span>{{ __('Direct response within 24 business hours') }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-stone-800 flex items-center justify-center text-amber-300 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            </span>
                            <span>{{ __('Comprehensive BOQ & Turnkey Project Guarantee') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Right Form Container -->
                <div class="lg:col-span-7 bg-[#25201c] p-8 sm:p-10 rounded-3xl border border-stone-800 shadow-2xl"
                    x-data="{
                        isSubmitting: false,
                        submitted: false,
                        submitForm(e) {
                            this.isSubmitting = true;
                            const formData = new FormData(e.target);
                            fetch('{{ route('portfolio.inquiry.store') }}', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: formData
                            })
                            .then(res => res.json())
                            .then(data => {
                                this.isSubmitting = false;
                                if(data.success) {
                                    this.submitted = true;
                                    e.target.reset();
                                }
                            })
                            .catch(err => {
                                this.isSubmitting = false;
                                alert('There was an issue submitting your request. Please try contacting via WhatsApp directly.');
                            });
                        }
                    }"
                >
                    <!-- Success Banner -->
                    <div x-show="submitted" class="p-6 rounded-2xl bg-stone-900 border border-amber-300/30 text-center space-y-3">
                        <div class="w-12 h-12 rounded-full bg-amber-400/20 text-amber-300 flex items-center justify-center mx-auto">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        </div>
                        <h3 class="font-serif text-xl text-stone-100">{{ __('Consultation Request Received') }}</h3>
                        <p class="text-xs text-stone-400 max-w-md mx-auto">
                            {{ __("Thank you for reaching out. Arch. Layla Al-Mansour's studio will review your project parameters and reach out within 24 hours.") ?? "Thank you for reaching out. Arch. Layla Al-Mansour's studio will review your project parameters and reach out within 24 hours." }}
                        </p>
                        <button type="button" @click="submitted = false" class="text-xs text-amber-300 underline pt-2">{{ __('Send another inquiry') ?? 'Send another inquiry' }}</button>
                    </div>

                    <!-- Consultation Request Form -->
                    <form x-show="!submitted" @submit.prevent="submitForm($event)" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div>
                                <label class="block text-xs uppercase tracking-wider font-medium text-stone-300 mb-2">
                                    {{ __('Full Name') }} <span class="text-amber-400">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="name"
                                    required
                                    placeholder="e.g. Eng. Karim Soliman"
                                    class="w-full px-4 py-3 rounded-xl bg-stone-900/80 border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                />
                            </div>

                            <!-- Phone / WhatsApp -->
                            <div>
                                <label class="block text-xs uppercase tracking-wider font-medium text-stone-300 mb-2">
                                    {{ __('Phone / WhatsApp') }} <span class="text-amber-400">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="phone"
                                    required
                                    placeholder="+20 100 000 0000"
                                    class="w-full px-4 py-3 rounded-xl bg-stone-900/80 border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <!-- Space Type -->
                            <div>
                                <label class="block text-xs uppercase tracking-wider font-medium text-stone-300 mb-2">
                                    {{ __('Space Type') }} <span class="text-amber-400">*</span>
                                </label>
                                <select
                                    name="space_type"
                                    required
                                    class="w-full px-4 py-3 rounded-xl bg-stone-900/80 border border-stone-700 text-stone-100 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                >
                                    <option value="Private Villa">{{ __('Private Villa') }}</option>
                                    <option value="Penthouse / Duplex">{{ __('Penthouse / Duplex') }}</option>
                                    <option value="Luxury Apartment">{{ __('Luxury Apartment') }}</option>
                                    <option value="Boutique Office">{{ __('Boutique Office') }}</option>
                                    <option value="Retail / Hospitality">{{ __('Retail / Hospitality') }}</option>
                                    <option value="Medical / Specialized Clinic">{{ __('Medical / Specialized Clinic') }}</option>
                                </select>
                            </div>

                            <!-- Approximate Area -->
                            <div>
                                <label class="block text-xs uppercase tracking-wider font-medium text-stone-300 mb-2">
                                    {{ __('Approx. Area (m²)') }}
                                </label>
                                <input
                                    type="text"
                                    name="approx_area"
                                    placeholder="e.g. 350 m²"
                                    class="w-full px-4 py-3 rounded-xl bg-stone-900/80 border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                />
                            </div>

                            <!-- Budget Range -->
                            <div>
                                <label class="block text-xs uppercase tracking-wider font-medium text-stone-300 mb-2">
                                    {{ __('Estimated Budget') }}
                                </label>
                                <input
                                    type="text"
                                    name="budget_range"
                                    placeholder="e.g. $60k - $120k"
                                    class="w-full px-4 py-3 rounded-xl bg-stone-900/80 border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                                />
                            </div>
                        </div>

                        <!-- Message / Spatial Requirements -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-medium text-stone-300 mb-2">
                                {{ __('Space Vision & Location Requirements') }}
                            </label>
                            <textarea
                                name="message"
                                rows="3"
                                placeholder="{{ __('Describe compound/location, desired aesthetic (Japandi, Warm Minimalist, Neo-Classic), and preferred timeline...') ?? 'Describe compound/location, desired aesthetic...' }}"
                                class="w-full px-4 py-3 rounded-xl bg-stone-900/80 border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                            ></textarea>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button
                                type="submit"
                                :disabled="isSubmitting"
                                class="w-full py-4 rounded-xl bg-[#d8cdbf] hover:bg-[#c5b8a5] text-stone-950 font-semibold text-xs uppercase tracking-widest transition-all duration-200 shadow-lg flex items-center justify-center gap-2"
                            >
                                <span x-show="!isSubmitting">{{ __('Request Architectural Consultation') }}</span>
                                <span x-show="isSubmitting" class="flex items-center gap-2">
                                    <svg class="animate-spin h-4 w-4 text-stone-950" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    {{ __('Transmitting Consultation Details...') ?? 'Transmitting Consultation Details...' }}
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>

</x-layouts.app>
