<x-layouts.admin title="Studio Settings & Profile" header="Profile & Settings">

    <div class="max-w-4xl mx-auto space-y-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- 1. Architect Identity & Bio -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">{{ __('Architectural Identity & Bio') }}</h2>
                    <p class="text-xs text-stone-500 font-light">{{ __('Lead designer name, professional title, and studio ethos.') }}</p>
                </div>

                <!-- Avatar Photo -->
                <div class="flex flex-col sm:flex-row items-center gap-6 p-4 rounded-2xl bg-[#faf8f5] border border-stone-200"
                    x-data="{
                        preview: '{{ \App\Models\SiteSetting::imageUrl('avatar_path', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300') }}',
                        updatePreview(e) {
                            const file = e.target.files[0];
                            if (file) {
                                this.preview = URL.createObjectURL(file);
                            }
                        }
                    }"
                >
                    <div class="w-24 h-24 rounded-2xl overflow-hidden bg-stone-200 border-2 border-stone-300 shadow-sm shrink-0">
                        <img :src="preview" alt="Avatar" class="w-full h-full object-cover">
                    </div>
                    <div class="space-y-1.5 flex-1">
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700">
                            {{ __('Architect Headshot / Studio Portrait') }}
                        </label>
                        <input
                            type="file"
                            name="avatar_file"
                            accept="image/*"
                            @change="updatePreview($event)"
                            class="block w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800"
                        />
                        <p class="text-[11px] text-stone-400">{{ __('Square ratio recommended. Automatically optimized to WebP.') }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Architect / Lead Designer Name') }}
                        </label>
                        <input
                            type="text"
                            name="architect_name"
                            value="{{ old('architect_name', $settings['architect_name'] ?? 'ARCH. LAYLA AL-MANSOUR') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Professional Title') }}
                        </label>
                        <input
                            type="text"
                            name="architect_title"
                            value="{{ old('architect_title', $settings['architect_title'] ?? 'Architectural Engineering & Interior Design') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                        {{ __('Main Hero Headline') }}
                    </label>
                    <input
                        type="text"
                        name="hero_title"
                        value="{{ old('hero_title', $settings['hero_title'] ?? 'Calm, Contemporary Spaces Shaped by Precision & Organic Warmth.') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        placeholder="Calm, Contemporary Spaces Shaped by Precision & Organic Warmth."
                    />
                    <p class="text-[11px] text-stone-400 mt-1">{{ __('Main title displayed prominently at the top of the homepage.') }}</p>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                        {{ __('Specialty Tags (Comma separated)') }}
                    </label>
                    <input
                        type="text"
                        name="specialty_tags"
                        value="{{ old('specialty_tags', $settings['specialty_tags'] ?? 'Interior Architecture, Turnkey Execution, Japandi & Warm Minimalism') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                    />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                        {{ __('Brief Hero Statement') }}
                    </label>
                    <textarea
                        name="bio_short"
                        rows="2"
                        class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                    >{{ old('bio_short', $settings['bio_short'] ?? 'Calm, contemporary spaces shaped by precision, architectural rigor, and organic warmth.') }}</textarea>
                </div>
            </div>

            <!-- 2. Studio Metrics & Experience Numbers -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">{{ __('Experience Counters & Metrics') }}</h2>
                    <p class="text-xs text-stone-500 font-light">{{ __('Key numbers displayed on the hero section.') }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Years in Practice') }}
                        </label>
                        <input
                            type="text"
                            name="years_experience"
                            value="{{ old('years_experience', $settings['years_experience'] ?? '12+') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-mono focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Completed Projects') }}
                        </label>
                        <input
                            type="text"
                            name="projects_completed"
                            value="{{ old('projects_completed', $settings['projects_completed'] ?? '85+') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-mono focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Design Awards') }}
                        </label>
                        <input
                            type="text"
                            name="awards_count"
                            value="{{ old('awards_count', $settings['awards_count'] ?? '14') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm font-mono focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>
                </div>
            </div>

            <!-- 3. Official Portfolio PDF Replacement -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-4">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">{{ __('Official Portfolio / Company Profile PDF') }}</h2>
                    <p class="text-xs text-stone-500 font-light">{{ __('Available for direct download by potential clients on the hero and footer.') }}</p>
                </div>

                <div class="p-4 rounded-2xl bg-[#faf8f5] border border-stone-200 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold text-stone-800">
                                {{ __('Current PDF:') }} {{ !empty($settings['portfolio_pdf_path']) ? basename($settings['portfolio_pdf_path']) : __('Not Uploaded Yet') }}
                            </p>
                            <p class="text-[11px] text-stone-400">{{ __('Upload a fresh PDF to automatically replace the live download file.') }}</p>
                        </div>
                    </div>

                    @if(!empty($settings['portfolio_pdf_path']))
                        <a href="{{ route('portfolio.profile.download') }}" target="_blank" class="px-4 py-1.5 rounded-lg border border-stone-300 text-xs text-stone-700 hover:bg-stone-100 font-medium">
                            {{ __('Test Download') }}
                        </a>
                    @endif
                </div>

                <div>
                    <input
                        type="file"
                        name="portfolio_pdf"
                        accept="application/pdf"
                        class="block w-full text-xs text-stone-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800"
                    />
                </div>
            </div>

            <!-- 4. Studio Contact Details & Social Links -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
                <div>
                    <h2 class="font-serif text-2xl font-normal text-stone-900">{{ __('Contact Details & Social Presence') }}</h2>
                    <p class="text-xs text-stone-500 font-light">{{ __('Client routing and WhatsApp automation numbers.') }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('WhatsApp Number (International format)') }}
                        </label>
                        <input
                            type="text"
                            name="whatsapp"
                            value="{{ old('whatsapp', $settings['whatsapp'] ?? '+201000000000') }}"
                            placeholder="+20 100 000 0000"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                        <p class="text-[11px] text-stone-400 mt-1">{{ __('Used for pre-filled project click-to-chat CTA buttons.') }}</p>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Direct Studio Phone') }}
                        </label>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone', $settings['phone'] ?? '+20 (10) 000-0000') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Inquiry Email') }}
                        </label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', $settings['email'] ?? 'studio@architecture-portfolio.com') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Studio Address') }}
                        </label>
                        <input
                            type="text"
                            name="studio_address"
                            value="{{ old('studio_address', $settings['studio_address'] ?? 'Design District, Studio Suite 402, New Cairo') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-4 border-t border-stone-100">
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Instagram Profile URL') }}
                        </label>
                        <input
                            type="url"
                            name="instagram"
                            value="{{ old('instagram', $settings['instagram'] ?? 'https://instagram.com/studio.architecture') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Behance Portfolio URL') }}
                        </label>
                        <input
                            type="url"
                            name="behance"
                            value="{{ old('behance', $settings['behance'] ?? 'https://behance.net/studio-arch') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('LinkedIn Profile URL') }}
                        </label>
                        <input
                            type="url"
                            name="linkedin"
                            value="{{ old('linkedin', $settings['linkedin'] ?? 'https://linkedin.com/in/architect-designer') }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>
                </div>
            </div>

            <!-- Submit Button Bar -->
            <div class="flex items-center justify-end">
                <button
                    type="submit"
                    class="px-8 py-3.5 rounded-full bg-stone-900 hover:bg-stone-800 text-stone-100 text-xs uppercase tracking-widest font-semibold transition-all shadow-md hover:shadow-xl"
                >
                    {{ __('Save Studio Settings & Profile') }}
                </button>
            </div>
        </form>

        <!-- 5. Admin Account Security & Credentials Form -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-stone-200/90 shadow-sm space-y-6">
            <div class="border-b border-stone-100 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-800 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <div>
                        <h2 class="font-serif text-2xl font-normal text-stone-900">{{ __('Admin Account Security & Credentials') }}</h2>
                        <p class="text-xs text-stone-500 font-light">{{ __('Change the email and password used to log in to Studio CMS.') }}</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.settings.security') }}" method="POST" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Admin Name -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Admin Name') }}
                        </label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', auth()->user()->name) }}"
                            required
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>

                    <!-- Login Email -->
                    <div>
                        <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                            {{ __('Login Email Address') }} <span class="text-amber-600">*</span>
                        </label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email', auth()->user()->email) }}"
                            required
                            class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                        />
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <p class="text-xs text-stone-500 font-light mb-4">{{ __('Leave password fields blank if you only want to change the email.') }}</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <!-- Current Password -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                                {{ __('Current Password') }}
                            </label>
                            <input
                                type="password"
                                name="current_password"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                            />
                        </div>

                        <!-- New Password -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                                {{ __('New Password') }}
                            </label>
                            <input
                                type="password"
                                name="new_password"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                            />
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">
                                {{ __('Confirm New Password') }}
                            </label>
                            <input
                                type="password"
                                name="new_password_confirmation"
                                placeholder="••••••••"
                                class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:border-stone-600 focus:ring-stone-600"
                            />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-2">
                    <button
                        type="submit"
                        class="px-8 py-3.5 rounded-full bg-stone-900 hover:bg-stone-800 text-stone-100 text-xs uppercase tracking-widest font-semibold transition-all shadow-md hover:shadow-xl"
                    >
                        {{ __('Update Login Credentials') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

</x-layouts.admin>
