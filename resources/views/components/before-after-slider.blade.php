@props([
    'beforeImage',
    'afterImage',
    'beforeLabel' => 'Bare / Raw Construction',
    'afterLabel' => 'Finished & Furnished Space',
    'aspectRatio' => 'aspect-[16/10]',
    'initialPosition' => 50,
    'id' => null,
])

@php
    $sliderId = $id ?? 'slider_' . uniqid();
@endphp

<div
    x-data="{
        position: {{ $initialPosition }},
        isDragging: false,
        startDrag(e) {
            this.isDragging = true;
            this.updatePosition(e);
        },
        stopDrag() {
            this.isDragging = false;
        },
        drag(e) {
            if (this.isDragging) {
                this.updatePosition(e);
            }
        },
        updatePosition(e) {
            if (!this.$refs.sliderContainer) return;
            const rect = this.$refs.sliderContainer.getBoundingClientRect();
            const clientX = (e.touches && e.touches.length > 0) ? e.touches[0].clientX : e.clientX;
            if (typeof clientX === 'undefined') return;
            const x = clientX - rect.left;
            let percent = (x / rect.width) * 100;
            this.position = Math.round(Math.max(0, Math.min(100, percent)) * 10) / 10;
        }
    }"
    @mouseup.window="stopDrag()"
    @touchend.window="stopDrag()"
    @mousemove.window="drag($event)"
    @touchmove.window="if(isDragging) { $event.preventDefault(); drag($event); }"
    @mousedown="startDrag($event)"
    @touchstart="startDrag($event)"
    @keydown.left.prevent="position = Math.max(0, position - 2)"
    @keydown.right.prevent="position = Math.min(100, position + 2)"
    tabindex="0"
    dir="ltr"
    class="relative select-none overflow-hidden rounded-3xl shadow-2xl border border-stone-800/15 bg-stone-900 group cursor-ew-resize focus:outline-none focus:ring-2 focus:ring-amber-500/50"
    x-ref="sliderContainer"
    id="{{ $sliderId }}"
>
    <!-- Main Frame / After Image (Underneath, Full Width) -->
    <div class="relative w-full {{ $aspectRatio }} overflow-hidden pointer-events-none select-none">
        <img
            src="{{ $afterImage }}"
            alt="{{ $afterLabel }}"
            class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none"
            loading="eager"
        />

        <!-- After Badge (Right side) -->
        <div class="absolute top-4 sm:top-5 right-4 sm:right-5 z-10 px-3.5 sm:px-4 py-1.5 rounded-full bg-stone-950/85 backdrop-blur-md text-stone-100 text-[11px] sm:text-xs font-medium tracking-wide shadow-xl border border-white/10 uppercase flex items-center gap-2 pointer-events-none select-none">
            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
            <span>{{ $afterLabel }}</span>
        </div>
    </div>

    <!-- Before Image (Clipped Overlay on Left using CSS clip-path) -->
    <div
        class="absolute inset-0 overflow-hidden pointer-events-none select-none z-10"
        :style="`clip-path: inset(0 ${100 - position}% 0 0); -webkit-clip-path: inset(0 ${100 - position}% 0 0);`"
    >
        <img
            src="{{ $beforeImage }}"
            alt="{{ $beforeLabel }}"
            class="absolute inset-0 w-full h-full object-cover pointer-events-none select-none"
            loading="eager"
        />

        <!-- Before Badge (Left side) -->
        <div class="absolute top-4 sm:top-5 left-4 sm:left-5 z-10 px-3.5 sm:px-4 py-1.5 rounded-full bg-stone-950/85 backdrop-blur-md text-amber-200 text-[11px] sm:text-xs font-medium tracking-wide shadow-xl border border-white/10 uppercase flex items-center gap-2 pointer-events-none select-none">
            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
            <span>{{ $beforeLabel }}</span>
        </div>
    </div>

    <!-- Divider Line & Interactive Handle -->
    <div
        class="absolute top-0 bottom-0 z-20 pointer-events-none flex items-center justify-center -ml-0.5"
        :style="`left: ${position}%`"
    >
        <!-- Vertical Bar -->
        <div class="w-0.5 h-full bg-white shadow-[0_0_12px_rgba(0,0,0,0.8)]"></div>

        <!-- Center Knob -->
        <div class="absolute w-11 h-11 sm:w-12 sm:h-12 -ml-0.5 rounded-full bg-stone-900/95 backdrop-blur-md border border-white/40 shadow-2xl flex items-center justify-center text-white transform active:scale-95 group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 9l-3 3 3 3m8-6l3 3-3 3" />
            </svg>
        </div>
    </div>

    <!-- Drag Hint Overlay (fades out on interaction) -->
    <div
        x-show="position === 50 && !isDragging"
        x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="pointer-events-none absolute bottom-4 sm:bottom-5 left-1/2 -translate-x-1/2 px-4 py-2 rounded-full bg-stone-950/85 backdrop-blur-md text-stone-200 text-[11px] sm:text-xs tracking-wider flex items-center gap-2 shadow-2xl border border-white/10 z-20"
    >
        <span>{{ __('Drag to compare bare shell vs turnkey finish') }}</span>
    </div>
</div>
