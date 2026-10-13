<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Architectural Engineering & Interior Design Studio | Portfolio' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Luxury architectural engineering and bespoke interior architecture portfolio. Turnkey execution, Japandi, Warm Minimalism, and Neo-Classic residential and commercial spaces.' }}">

    <!-- Google Fonts: Editorial Serif, Clean Geometric Sans & Luxury Arabic Typography (Tajawal & Cairo) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700;800&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Outfit:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf7f2] text-stone-900 font-sans antialiased selection:bg-[#ded3c2] selection:text-stone-900 min-h-screen flex flex-col justify-between">

    <!-- Top Announcement / Quick Status -->
    <div class="bg-[#1f1b18] text-stone-300 text-xs py-2 px-4 border-b border-stone-800">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2 tracking-wide font-light">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>{{ __('Open for Luxury Residential & Commercial Commissions') }} {{ date('Y') }}</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-stone-400">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-stone-200 transition-colors flex items-center gap-1.5 underline decoration-stone-600 underline-offset-4">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    {{ __('Studio CMS Control Panel') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Architectural Glass Header -->
    <header
        x-data="{ mobileMenu: false, scrolled: false }"
        @scroll.window="scrolled = (window.pageYOffset > 20)"
        :class="scrolled ? 'bg-[#faf7f2]/95 shadow-sm border-stone-200/90' : 'bg-[#faf7f2]/75 border-transparent'"
        class="sticky top-0 z-40 backdrop-blur-md border-b transition-all duration-300"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Architectural Branding -->
                <a href="{{ route('portfolio.index') }}" class="flex flex-col group">
                    <span class="font-serif text-2xl tracking-tight text-stone-900 group-hover:text-stone-700 transition-colors font-medium">
                        {{ $settings['architect_name'] ?? 'ARCH. LAYLA AL-MANSOUR' }}
                    </span>
                    <span class="text-[10px] uppercase tracking-[0.25em] text-stone-500 font-sans">
                        {{ $settings['architect_title'] ?? 'Architectural Engineering & Interior Design' }}
                    </span>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center gap-7 lg:gap-9 text-xs font-medium uppercase tracking-wider text-stone-600">
                    <a href="{{ route('portfolio.index') }}#showcase" class="hover:text-stone-950 transition-colors py-1">{{ __('Works') }}</a>
                    <a href="{{ route('portfolio.index') }}#spotlight" class="hover:text-stone-950 transition-colors py-1">{{ __('Before & After') }}</a>
                    <a href="{{ route('portfolio.index') }}#profile" class="hover:text-stone-950 transition-colors py-1">{{ __('Studio Bio') }}</a>
                    <a href="{{ route('portfolio.index') }}#consultation" class="hover:text-stone-950 transition-colors py-1">{{ __('Consultation') }}</a>

                    <!-- Navbar Language Switcher -->
                    <div class="inline-flex items-center p-0.5 rounded-full bg-stone-200/70 border border-stone-300/80 text-[11px]">
                        <a href="{{ route('lang.switch', 'ar') }}" class="px-2.5 py-1 rounded-full transition-all {{ app()->getLocale() === 'ar' ? 'bg-stone-900 text-stone-100 shadow-sm font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                            العربية
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2.5 py-1 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-stone-900 text-stone-100 shadow-sm font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                            EN
                        </a>
                    </div>

                    <a href="{{ route('portfolio.index') }}#consultation" class="px-5 py-2.5 rounded-full bg-stone-900 hover:bg-stone-800 text-stone-100 text-xs tracking-wider uppercase transition-all shadow-md hover:shadow-lg">
                        {{ __('Inquire Project') }}
                    </a>
                </nav>

                <!-- Mobile Header Right Actions (Language + Hamburger) -->
                <div class="md:hidden flex items-center gap-2">
                    <div class="inline-flex items-center p-0.5 rounded-full bg-stone-200/80 border border-stone-300 text-[10px]">
                        <a href="{{ route('lang.switch', 'ar') }}" class="px-2 py-0.5 rounded-full {{ app()->getLocale() === 'ar' ? 'bg-stone-900 text-stone-100 font-semibold' : 'text-stone-600' }}">AR</a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-2 py-0.5 rounded-full {{ app()->getLocale() === 'en' ? 'bg-stone-900 text-stone-100 font-semibold' : 'text-stone-600' }}">EN</a>
                    </div>

                    <button
                        @click="mobileMenu = !mobileMenu"
                        class="p-2 rounded-xl text-stone-700 hover:bg-stone-200/50 focus:outline-none"
                    >
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenu" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div
            x-show="mobileMenu"
            x-collapse
            class="md:hidden border-b border-stone-200 bg-[#faf7f2] px-6 py-4 space-y-3 text-sm font-medium uppercase tracking-wider text-stone-700"
        >
            <a @click="mobileMenu = false" href="{{ route('portfolio.index') }}#showcase" class="block py-2 hover:text-stone-950">{{ __('Works') }}</a>
            <a @click="mobileMenu = false" href="{{ route('portfolio.index') }}#spotlight" class="block py-2 hover:text-stone-950">{{ __('Before & After') }}</a>
            <a @click="mobileMenu = false" href="{{ route('portfolio.index') }}#profile" class="block py-2 hover:text-stone-950">{{ __('Studio Bio') }}</a>
            <a @click="mobileMenu = false" href="{{ route('portfolio.index') }}#consultation" class="block py-2 hover:text-stone-950">{{ __('Consultation') }}</a>
            @if(!empty($settings['portfolio_pdf_path']))
                <a href="{{ route('portfolio.profile.download') }}" class="block py-2 text-stone-900 font-semibold">{{ __('Studio Profile PDF') }}</a>
            @endif
        </div>
    </header>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-init="setTimeout(() => show = false, 6000)"
            class="fixed top-24 ltr:right-6 rtl:left-6 z-50 max-w-md bg-stone-900 text-stone-100 px-5 py-4 rounded-2xl shadow-2xl border border-stone-700 flex items-start gap-3"
        >
            <svg class="w-5 h-5 text-amber-300 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <div class="text-xs">
                <p class="font-semibold text-sm mb-0.5">Notification</p>
                <p class="text-stone-300">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-stone-400 hover:text-white ltr:ml-auto rtl:mr-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif

    <!-- Main Content Slot -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Architectural Minimalist Footer -->
    <footer class="bg-[#1f1b18] text-stone-300 border-t border-stone-800 pt-16 pb-12 mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <!-- Brand & Philosophy -->
                <div class="md:col-span-2 space-y-4">
                    <h3 class="font-serif text-2xl text-stone-100 tracking-tight">
                        {{ $settings['architect_name'] ?? 'ARCH. LAYLA AL-MANSOUR' }}
                    </h3>
                    <p class="text-xs text-stone-400 font-sans uppercase tracking-widest">
                        {{ $settings['architect_title'] ?? 'Studio for Architecture & Turnkey Interior Design' }}
                    </p>
                    <p class="text-xs text-stone-400 leading-relaxed max-w-md font-light">
                        {{ $settings['bio_short'] ?? 'Crafting serene, timeless environments through architectural rigor, warm organic textures, and precise execution.' }}
                    </p>
                    
                    <div class="flex items-center gap-4 pt-2">
                        @if(!empty($settings['instagram']))
                            <a href="{{ $settings['instagram'] }}" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-300 hover:text-white flex items-center justify-center transition-colors">
                                <span class="sr-only">Instagram</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['behance']))
                            <a href="{{ $settings['behance'] }}" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-300 hover:text-white flex items-center justify-center transition-colors">
                                <span class="sr-only">Behance</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M22 7h-7v-2h7v2zm1.726 10c-.442 1.297-2.029 3-4.726 3-3.167 0-5.802-2.329-5.802-6.284 0-4.008 2.668-6.216 5.617-6.216 3.256 0 5.185 2.193 5.185 5.922 0 .584-.047 1.096-.134 1.578h-7.668c.119 1.83 1.341 3.09 3.213 3.09 1.477 0 2.502-.676 2.923-1.09l1.392 1.312zm-2.072-4.5c-.097-1.397-1.077-2.529-2.827-2.529-1.637 0-2.738 1.132-2.846 2.529h5.673zm-13.654 4.5h-5.000v-14h5.454c2.671 0 4.546 1.383 4.546 3.864 0 1.503-.787 2.639-2.036 3.253 1.632.553 2.536 1.954 2.536 3.731 0 2.695-2.052 4.152-5.5 4.152zm-2.5-8.5h2.464c1.472 0 2.457-.645 2.457-2.034 0-1.288-.938-1.966-2.39-1.966h-2.531v4zm0 6h2.805c1.558 0 2.766-.757 2.766-2.316 0-1.488-1.127-2.184-2.711-2.184h-2.86v4.5z"/></svg>
                            </a>
                        @endif
                        @if(!empty($settings['linkedin']))
                            <a href="{{ $settings['linkedin'] }}" target="_blank" class="w-9 h-9 rounded-full bg-stone-800 hover:bg-stone-700 text-stone-300 hover:text-white flex items-center justify-center transition-colors">
                                <span class="sr-only">LinkedIn</span>
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Studio Contact -->
                <div class="space-y-3">
                    <p class="text-xs uppercase tracking-widest text-stone-200 font-semibold">{{ __('Studio Inquiries') }}</p>
                    <p class="text-xs text-stone-400">{{ $settings['studio_address'] ?? 'Design District, Studio Suite 402' }}</p>
                    <p class="text-xs text-stone-400">Phone: {{ $settings['phone'] ?? '+20 (10) 000-0000' }}</p>
                    <p class="text-xs text-stone-400">Email: {{ $settings['email'] ?? 'studio@architecture-portfolio.com' }}</p>
                </div>

                <!-- Quick Navigation -->
                <div class="space-y-3">
                    <p class="text-xs uppercase tracking-widest text-stone-200 font-semibold">{{ __('Works') }}</p>
                    <ul class="text-xs text-stone-400 space-y-2">
                        <li><a href="{{ route('portfolio.index') }}#showcase" class="hover:text-stone-200 transition-colors">{{ __('All Works') }}</a></li>
                        <li><a href="{{ route('portfolio.index') }}#spotlight" class="hover:text-stone-200 transition-colors">{{ __('Before & After') }}</a></li>
                        @if(!empty($settings['portfolio_pdf_path']))
                            <li><a href="{{ route('portfolio.profile.download') }}" class="hover:text-stone-200 transition-colors">{{ __('Studio Profile PDF') }}</a></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-stone-800/80 flex flex-col sm:flex-row items-center justify-between text-[11px] text-stone-500 gap-4">
                <p>&copy; {{ date('Y') }} {{ $settings['architect_name'] ?? 'Arch. Layla Al-Mansour' }}. {{ __('All architectural renders & rights reserved.') ?? 'All architectural renders & rights reserved.' }}</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-stone-300 transition-colors">{{ __('Studio CMS Control Panel') }}</a>
                    <span>Warm Minimalism & Architectural Engineering</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Lightbox Component Modal -->
    <x-lightbox />

    <!-- Floating WhatsApp CTA (Direct Client Connect) -->
    @php
        $rawWa = preg_replace('/[^0-9]/', '', $settings['whatsapp'] ?? '201000000000');
        $waDefaultText = urlencode("Hello, I am interested in inquiring about an architectural or interior design project with your studio.");
    @endphp
    <a
        href="https://wa.me/{{ $rawWa }}?text={{ $waDefaultText }}"
        target="_blank"
        rel="noopener noreferrer"
        class="fixed bottom-6 ltr:right-6 rtl:left-6 z-40 group flex items-center gap-3 bg-[#25D366] hover:bg-[#20ba59] text-white p-3.5 sm:px-4 sm:py-3 rounded-full shadow-2xl transition-all duration-300 hover:scale-105 active:scale-95"
        title="{{ __('Direct Consultation') }}"
    >
        <svg class="w-6 h-6 shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.585 1.961.942 2.802.942 3.181 0 5.767-2.586 5.767-5.766.001-3.18-2.585-5.767-5.767-5.767zm7.531 5.766c-.002 4.148-3.376 7.521-7.525 7.521-1.309 0-2.589-.351-3.719-1.015l-4.318 1.133 1.155-4.21c-.729-1.189-1.116-2.56-1.117-3.967.002-4.148 3.376-7.521 7.525-7.521 4.149 0 7.523 3.373 7.525 7.521zm-4.321 3.523c-.197-.099-1.168-.577-1.349-.643-.181-.066-.313-.099-.445.099-.133.197-.513.643-.629.775-.115.132-.231.149-.428.05-.197-.099-.834-.307-1.589-.98-.588-.524-.985-1.171-1.101-1.369-.115-.198-.012-.305.087-.404.089-.088.197-.231.296-.346.099-.115.132-.198.197-.33.066-.132.033-.247-.016-.346-.05-.099-.445-1.072-.61-1.468-.161-.386-.324-.334-.445-.34l-.379-.007c-.132 0-.346.05-.527.247-.181.198-.693.677-.693 1.652 0 .974.71 1.914.809 2.046.099.132 1.398 2.134 3.387 2.992.473.204.843.326 1.131.418.475.152.907.13 1.248.079.38-.057 1.168-.478 1.333-.94.165-.462.165-.858.115-.94-.049-.083-.181-.132-.378-.231z"/>
        </svg>
        <span class="hidden sm:inline-block text-xs font-semibold tracking-wide">{{ __('Direct Consultation') }}</span>
    </a>

</body>
</html>
