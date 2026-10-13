<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full bg-stone-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Studio CMS' }} | Architectural CMS</title>

    <!-- Google Fonts: Geometric Sans & Luxury Arabic Typography (Tajawal & Cairo) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700;800&family=Outfit:wght@300;400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#f6f4f0] text-stone-900 font-sans antialiased" x-data="{ sidebarOpen: false }">

    <div class="min-h-screen flex">
        <!-- Sidebar Navigation (Fixed height to screen, pinned bottom section, RTL aware) -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '{{ app()->getLocale() === 'ar' ? 'translate-x-full' : '-translate-x-full' }} md:translate-x-0'"
            class="fixed inset-y-0 {{ app()->getLocale() === 'ar' ? 'right-0 border-l' : 'left-0 border-r' }} z-50 w-64 h-screen bg-[#1c1815] text-stone-300 flex flex-col justify-between transition-transform duration-300 ease-in-out md:sticky md:top-0 border-stone-800 shrink-0 select-none"
        >
            <div class="flex flex-col flex-1 min-h-0 overflow-y-auto no-scrollbar">
                <!-- Brand Header -->
                <div class="h-20 px-6 flex items-center justify-between border-b border-stone-800 shrink-0">
                    <a href="{{ route('admin.dashboard') }}" class="flex flex-col">
                        <span class="font-serif text-lg tracking-wider text-stone-100 uppercase font-semibold">STUDIO CMS</span>
                        <span class="text-[9px] uppercase tracking-[0.2em] text-stone-400">Architecture Control</span>
                    </a>
                    <button @click="sidebarOpen = false" class="md:hidden text-stone-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-4 space-y-1.5 text-xs font-medium uppercase tracking-wider flex-1">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-stone-800 text-stone-100 font-semibold' : 'text-stone-400 hover:bg-stone-900 hover:text-stone-200' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>

                    <a
                        href="{{ route('admin.projects.index') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.projects.*') ? 'bg-stone-800 text-stone-100 font-semibold' : 'text-stone-400 hover:bg-stone-900 hover:text-stone-200' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        <span>{{ __('Projects & Works') }}</span>
                    </a>

                    <a
                        href="{{ route('admin.inquiries.index') }}"
                        class="flex items-center justify-between px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.inquiries.*') ? 'bg-stone-800 text-stone-100 font-semibold' : 'text-stone-400 hover:bg-stone-900 hover:text-stone-200' }}"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ __('Leads & Inquiries') }}</span>
                        </div>
                        @php $newCount = \App\Models\Inquiry::new()->count(); @endphp
                        @if($newCount > 0)
                            <span class="px-2 py-0.5 rounded-full bg-amber-500 text-stone-950 font-bold text-[10px]">
                                {{ $newCount }}
                            </span>
                        @endif
                    </a>

                    <a
                        href="{{ route('admin.settings.index') }}"
                        class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-stone-800 text-stone-100 font-semibold' : 'text-stone-400 hover:bg-stone-900 hover:text-stone-200' }}"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ __('Profile & Settings') }}</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Live Portfolio & User Authentication -->
            <div class="p-4 border-t border-stone-800 shrink-0 bg-[#1c1815]">
                <a
                    href="{{ route('portfolio.index') }}"
                    target="_blank"
                    class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl bg-stone-800/80 hover:bg-stone-700 text-stone-200 text-xs font-medium uppercase tracking-wider transition-colors mb-3"
                >
                    <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    <span>{{ __('Live Portfolio') }}</span>
                </a>

                <!-- Authenticated User & Sign Out -->
                <div class="pt-3 border-t border-stone-800/80 flex items-center justify-between">
                    <div class="flex flex-col min-w-0 ltr:pr-2 rtl:pl-2">
                        <span class="text-xs text-stone-200 font-medium truncate">{{ \App\Models\SiteSetting::get('architect_name') ?: (auth()->user()->name ?? 'Architect') }}</span>
                        <span class="text-[10px] text-stone-500 font-mono truncate">{{ auth()->user()->email ?? 'admin@portfolio.com' }}</span>
                    </div>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="p-1.5 rounded-lg text-stone-400 hover:text-red-400 hover:bg-stone-800 transition-colors"
                            title="{{ __('Sign Out') }}"
                        >
                            <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            <!-- Top App Bar -->
            <header class="h-20 bg-white border-b border-stone-200/80 px-6 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button
                        @click="sidebarOpen = true"
                        class="md:hidden p-2 rounded-xl text-stone-600 hover:bg-stone-100"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg font-semibold text-stone-900 tracking-tight">{{ __($header ?? 'Dashboard') }}</h1>
                        <p class="text-xs text-stone-500 font-light">{{ __('Architectural Portfolio & Image Pipeline Control') ?? 'Architectural Portfolio & Image Pipeline Control' }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Bilingual Language Switcher in Admin Header -->
                    <div class="inline-flex items-center p-1 rounded-full bg-stone-100 border border-stone-200 text-xs font-medium">
                        <a href="{{ route('lang.switch', 'ar') }}" class="px-3 py-1 rounded-full transition-all {{ app()->getLocale() === 'ar' ? 'bg-stone-900 text-white shadow-sm font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                            العربية
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-stone-900 text-white shadow-sm font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                            EN
                        </a>
                    </div>

                    <a
                        href="{{ route('admin.projects.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-stone-900 hover:bg-stone-800 text-white text-xs font-medium uppercase tracking-wider shadow-sm transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>{{ __('New Project') }}</span>
                    </a>

                    <form action="{{ route('admin.logout') }}" method="POST" class="hidden sm:block">
                        @csrf
                        <button
                            type="submit"
                            class="px-3.5 py-1.5 rounded-full border border-stone-300 hover:border-stone-400 text-stone-700 hover:text-stone-900 text-xs font-medium uppercase tracking-wider transition-colors"
                        >
                            {{ __('Sign Out') }}
                        </button>
                    </form>
                </div>
            </header>

            <!-- Notification Messages -->
            @if(session('success'))
                <div class="mx-6 mt-6 p-4 rounded-2xl bg-stone-900 text-stone-100 border border-stone-800 flex items-center justify-between text-xs shadow-md">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-6 mt-6 p-4 rounded-2xl bg-red-950 text-red-100 border border-red-800 flex items-center justify-between text-xs shadow-md">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto p-6 lg:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>
