<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="h-full" style="background-color: #171513 !important;">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Studio CMS Authentication | Architectural Engineering</title>

    <!-- Google Fonts: Editorial Serif, Plus Jakarta Sans & Luxury Arabic Typography (Tajawal & Cairo) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700;800&family=Cormorant+Garamond:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles & Scripts via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #171513 !important;
        }
        /* Prevent glaring browser autofill white background */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #f5efe6 !important;
            -webkit-box-shadow: 0 0 0px 1000px #26221f inset !important;
            box-shadow: 0 0 0px 1000px #26221f inset !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="min-h-full flex flex-col justify-between py-8 px-4 sm:px-6 lg:px-8 text-stone-200 antialiased selection:bg-[#ded3c2] selection:text-stone-900" style="background-color: #171513 !important;">

    <!-- Top Navigation Bar (Branding + Language Toggle) -->
    <header class="max-w-4xl mx-auto w-full flex items-center justify-between pb-6 border-b border-stone-800/80">
        <a href="{{ route('portfolio.index') }}" class="flex items-center gap-2 group">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
            <span class="font-serif text-lg tracking-wider text-stone-200 group-hover:text-amber-200 transition-colors uppercase font-medium">
                {{ \App\Models\SiteSetting::get('architect_name', 'ARCHITECTURAL STUDIO') }}
            </span>
        </a>

        <!-- Bilingual Switcher -->
        <div class="inline-flex items-center p-0.5 rounded-full bg-stone-900 border border-stone-800 text-xs shadow-inner">
            <a href="{{ route('lang.switch', 'ar') }}" class="px-3 py-1 rounded-full transition-all {{ app()->getLocale() === 'ar' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-stone-400 hover:text-stone-200' }}">
                العربية
            </a>
            <a href="{{ route('lang.switch', 'en') }}" class="px-3 py-1 rounded-full transition-all {{ app()->getLocale() === 'en' ? 'bg-amber-400 text-stone-950 font-bold shadow' : 'text-stone-400 hover:text-stone-200' }}">
                EN
            </a>
        </div>
    </header>

    <!-- Main Login Card Container -->
    <div class="my-auto sm:mx-auto sm:w-full sm:max-w-md py-8">
        <div class="bg-[#211e1b] py-9 px-6 sm:px-9 rounded-3xl border border-stone-800 shadow-2xl space-y-6">
            
            <div class="text-center space-y-1.5 border-b border-stone-800/80 pb-5">
                <span class="text-[10px] uppercase tracking-[0.25em] text-amber-300/80 font-mono font-medium block">
                    {{ __('Studio CMS Control Panel') }}
                </span>
                <h1 class="font-serif text-2xl sm:text-3xl text-stone-100 font-medium">
                    {{ __('Restricted Access') }}
                </h1>
                <p class="text-xs text-stone-400 font-light max-w-xs mx-auto">
                    {{ __('Please authenticate to manage architectural works & leads.') }}
                </p>
            </div>

            <!-- Flash Error / Success Notifications -->
            @if(session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-950/70 border border-emerald-800/80 text-emerald-200 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3.5 rounded-xl bg-red-950/70 border border-red-800/80 text-red-200 text-xs space-y-1">
                    @foreach($errors->all() as $err)
                        <p class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-400 shrink-0"></span>
                            <span>{{ $err }}</span>
                        </p>
                    @endforeach
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs uppercase tracking-wider font-semibold text-stone-300 mb-2">
                        {{ __('Studio Admin Email') }}
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="name@domain.com"
                        class="w-full px-4 py-3 rounded-xl bg-[#171412] border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors"
                    />
                </div>

                <!-- Password Input with Reveal Toggle -->
                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-xs uppercase tracking-wider font-semibold text-stone-300 mb-2">
                        {{ __('Password') }}
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full px-4 py-3 ltr:pr-11 rtl:pl-11 rounded-xl bg-[#171412] border border-stone-700 text-stone-100 placeholder-stone-500 text-sm focus:border-amber-400 focus:ring-1 focus:ring-amber-400 transition-colors"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute ltr:right-3 rtl:left-3 top-3 text-stone-400 hover:text-stone-200 focus:outline-none p-0.5"
                            title="Toggle password visibility"
                        >
                            <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me Checkbox -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-stone-400 hover:text-stone-200">
                        <input
                            type="checkbox"
                            name="remember"
                            class="rounded border-stone-700 bg-stone-900 text-amber-500 focus:ring-amber-400 w-4 h-4"
                        />
                        <span>{{ __('Remember this terminal') }}</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full py-3.5 rounded-xl bg-[#d8cdbf] hover:bg-[#c5b8a5] text-stone-950 font-semibold text-xs uppercase tracking-widest transition-all shadow-lg hover:shadow-xl active:scale-[0.99]"
                    >
                        {{ __('Authenticate & Enter CMS') }}
                    </button>
                </div>
            </form>

            <!-- Return Link -->
            <div class="text-center pt-1">
                <a href="{{ route('portfolio.index') }}" class="text-xs text-stone-400 hover:text-stone-200 transition-colors uppercase tracking-wider inline-flex items-center gap-1.5 font-medium">
                    <span class="rtl:rotate-180">&larr;</span>
                    <span>{{ __('Return to Public Portfolio') }}</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Bottom Minimal Footer -->
    <footer class="text-center text-[11px] text-stone-500 pt-6 border-t border-stone-900">
        &copy; {{ date('Y') }} {{ \App\Models\SiteSetting::get('architect_name', 'Architectural Studio') }}. {{ __('All architectural renders & rights reserved.') ?? 'All architectural renders & rights reserved.' }}
    </footer>

</body>
</html>
